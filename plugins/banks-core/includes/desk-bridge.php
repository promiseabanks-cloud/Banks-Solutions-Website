<?php
/**
 * Hands a paid Christmas deposit to Project Desk, the client portal Banks Solutions already runs.
 *
 * Project Desk creates the client, their login and invite email, the project with its phases and
 * the agreement to sign. This file only adds the deposit as a paid invoice, so the client signs
 * and work starts. No portal lives in Banks Core.
 *
 * @package Banks_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Where clients sign in: Project Desk's portal address, or /client/ on this site. */
function banks_core_portal_url() {
	if ( function_exists( 'pd_settings' ) ) {
		$url = (string) ( pd_settings()['portal_url'] ?? '' );
		if ( '' !== $url ) {
			return $url;
		}
	}
	return home_url( '/client/' );
}

/** Tell the studio something needs a person. */
function banks_core_desk_alert( $subject, $body ) {
	wp_mail( banks_core_brief_recipient(), $subject, $body );
}

/**
 * Open the client, project and paid deposit in Project Desk once Paystack confirms the deposit.
 *
 * @param int   $claim_id Claim post ID.
 * @param array $pay      Payment record (amount in naira, reference).
 */
function banks_core_desk_open( $claim_id, array $pay ) {
	if ( get_post_meta( $claim_id, '_banks_santa_project', true ) ) {
		return;
	}
	$claim = (array) get_post_meta( $claim_id, '_banks_santa', true );
	$ref   = (string) get_post_meta( $claim_id, '_banks_brief_ref', true );
	$edit  = admin_url( 'post.php?post=' . $claim_id . '&action=edit' );
	if ( ! function_exists( 'pd_onboard_client' ) ) {
		banks_core_desk_alert( 'Deposit paid but Project Desk is not active (' . $ref . ')', $claim['name'] . ' paid ' . banks_core_naira( $pay['amount'] ) . ' (Paystack ' . $pay['reference'] . '). Switch on the Project Desk plugin and onboard them by hand.' . "\nClaim: " . $edit );
		return;
	}

	$offer   = banks_core_santa_offer();
	$quote   = (array) ( $claim['quote'] ?? array() );
	$package = (string) ( $claim['package'] ?? '' );
	$label   = $offer['packages'][ $package ]['label'] ?? 'Website';
	$price   = (int) ( $offer['packages'][ $package ]['price'] ?? 0 );
	$price   = (int) round( $price * ( 100 - (int) $offer['discount'] ) / 100 );
	$deposit = (int) $pay['amount'];
	$pct     = $price > 0 ? max( 1, min( 100, (int) round( $deposit / $price * 100 ) ) ) : 0;
	$names   = array();
	foreach ( (array) ( $claim['addons'] ?? array() ) as $key ) {
		if ( isset( $offer['addons'][ $key ] ) ) {
			$names[] = $offer['addons'][ $key ][0];
		}
	}
	$summary = 'Christmas offer ' . $ref . ' (' . $label . ').' .
		( $names ? "\nExtras asked for: " . implode( '; ', $names ) . '.' : '' ) .
		( ! empty( $claim['backend'] ) ? "\nWants the custom back-end." : '' ) .
		( ! empty( $claim['problem'] ) ? "\nIn their words: " . $claim['problem'] : '' ) .
		( ! empty( $quote ) ? "\nQuoted range: " . banks_core_santa_range( (int) $quote['offer_low'], (int) $quote['offer_high'] ) . ' (add-ons to be confirmed).' : '' );

	// Project Desk only lets money managers set a price, so act as the first owner for this one call.
	$previous = get_current_user_id();
	$owners   = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID', 'orderby' => 'ID' ) );
	if ( $owners ) {
		wp_set_current_user( (int) $owners[0] );
	}
	// Project Desk's invite greets the account by its display name. An existing ordinary customer
	// account takes the name they gave us; the team's own accounts are never renamed.
	$known = get_user_by( 'email', (string) $claim['email'] );
	if ( $known && ! user_can( $known, 'edit_posts' ) && ! user_can( $known, 'manage_options' ) && (string) $claim['name'] !== $known->display_name ) {
		wp_update_user( array( 'ID' => $known->ID, 'display_name' => (string) $claim['name'], 'first_name' => (string) strtok( (string) $claim['name'], ' ' ) ) );
	}
	$in = array(
		'company'        => (string) $claim['business'],
		'contactName'    => (string) $claim['name'],
		'email'          => (string) $claim['email'],
		'phone'          => (string) ( $claim['phone'] ?? '' ),
		'service'        => 'app' === $package ? 'web_app' : 'website',
		'projectName'    => $claim['business'] . ' — ' . $label . ' (Christmas offer)',
		'summary'        => $summary,
		'price'          => $price,
		'depositPercent' => $pct,
	);
	$res = pd_onboard_client( $in );

	if ( is_wp_error( $res ) && 409 === (int) ( $res->get_error_data()['status'] ?? 0 ) ) {
		// Already a client: add a project to them instead of a second client.
		global $wpdb;
		$row = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . pd_table( 'clients' ) . ' WHERE email = %s', strtolower( $in['email'] ) ), ARRAY_A ); // phpcs:ignore WordPress.DB
		if ( $row ) {
			$pid = pd_create_project( (int) $row['id'], $in['projectName'], $in['service'], $summary, null, null, (int) pd_money( $price ), $pct );
			if ( ! is_wp_error( $pid ) ) {
				$doc = pd_create_document( (int) $row['id'], $pid, 'Service agreement — ' . $label, pd_agreement_text( (string) $row['company'], $label, (int) pd_money( $price ), $pct ) );
				$res = array( 'clientId' => (int) $row['id'], 'projectId' => $pid, 'documentId' => $doc );
			} else {
				$res = $pid;
			}
		}
	}
	if ( is_wp_error( $res ) ) {
		wp_set_current_user( $previous );
		banks_core_desk_alert( 'Deposit paid but Project Desk could not open the project (' . $ref . ')', $res->get_error_message() . "\n" . $claim['name'] . ' paid ' . banks_core_naira( $pay['amount'] ) . ' (Paystack ' . $pay['reference'] . ").\nClaim: " . $edit );
		return;
	}

	// The deposit is already paid: record it as a paid deposit invoice, which also emails the receipt.
	global $wpdb;
	$project_id = (int) $res['projectId'];
	$project    = pd_get_row( 'projects', $project_id );
	$wpdb->insert(
		pd_table( 'payments' ),
		array(
			'project_id' => $project_id,
			'client_id'  => (int) $res['clientId'],
			'label'      => 'Christmas offer deposit — ' . $ref,
			'kind'       => 'deposit',
			'amount'     => (int) pd_money( $deposit ),
			'currency'   => pd_settings()['currency'],
			'status'     => 'due',
			'created_at' => pd_now(),
		)
	);
	$payment_id = (int) $wpdb->insert_id;
	if ( $payment_id && $project ) {
		pd_mark_payment_paid( $payment_id, 'Paystack ' . $pay['reference'] );
	}
	wp_set_current_user( $previous );

	update_post_meta( $claim_id, '_banks_santa_project', $project_id );
	update_post_meta( $claim_id, '_banks_santa_desk', $res );
	banks_core_desk_alert(
		'Christmas deposit paid, project opened in Project Desk (' . $ref . ')',
		$claim['name'] . ' (' . $claim['business'] . ') paid ' . banks_core_naira( $pay['amount'] ) . ' by Paystack (' . $pay['reference'] . ").\nProject Desk has emailed them their sign-in and the agreement to sign. Work starts when they sign.\nAgreed price used: " . banks_core_naira( $price ) . ' (the base package; confirm any add-ons with them).' . "\nClaim: " . $edit
	);
}
add_action( 'banks_core_santa_paid', 'banks_core_desk_open', 10, 2 );
