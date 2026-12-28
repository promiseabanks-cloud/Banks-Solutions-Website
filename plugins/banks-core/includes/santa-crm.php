<?php
/**
 * The Christmas offer as a small CRM: the first step saves a visitor's name, email and phone
 * straight away, a welcome email goes out, and people who have not paid get reminders.
 *
 * A lead is a banks_brief post with _banks_santa_kind = lead. When the visitor finishes the form
 * the same post becomes a slot (see banks_core_santa_claim). Leads are mirrored into Project
 * Desk's own leads list, so the team sees them where they already work.
 *
 * @package Banks_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Hours after which each reminder is due. */
function banks_core_santa_nudge_plan() {
	return array(
		'lead'  => array( 'lead24' => 24, 'lead48' => 48 ),
		'slot'  => array( 'slot24' => 24, 'slot48' => 48 ),
	);
}

/** Link back into the form for someone who has left their details. */
function banks_core_santa_continue_url( $ref ) {
	return add_query_arg(
		array(
			'lead' => $ref,
			'lk'   => banks_core_santa_pay_token( $ref ),
		),
		home_url( '/santa/' )
	) . '#build';
}

/** One-click "stop emailing me" link. */
function banks_core_santa_stop_url( $ref ) {
	return add_query_arg(
		array(
			'santa_stop' => $ref,
			'k'          => banks_core_santa_pay_token( $ref ),
		),
		home_url( '/' )
	);
}

/** Mirror a lead into Project Desk's leads list, when Project Desk is active. */
function banks_core_santa_desk_lead( $id, array $lead ) {
	if ( ! function_exists( 'pd_table' ) ) {
		return;
	}
	global $wpdb;
	$existing = (int) get_post_meta( $id, '_banks_santa_pd_lead', true );
	$fields   = array(
		'company'      => (string) ( $lead['business'] ?? '' ),
		'contact_name' => (string) $lead['name'],
		'email'        => (string) $lead['email'],
		'phone'        => (string) $lead['phone'],
		'service'      => '',
		'budget'       => '',
		'message'      => 'Christmas offer (' . ( $lead['stage'] ?? 'step 1' ) . ')',
		'source'       => 'santa-offer',
	);
	if ( $existing ) {
		$wpdb->update( pd_table( 'leads' ), $fields, array( 'id' => $existing ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return;
	}
	$wpdb->insert( pd_table( 'leads' ), $fields + array( 'status' => 'new', 'created_at' => gmdate( 'Y-m-d H:i:s' ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	if ( $wpdb->insert_id ) {
		update_post_meta( $id, '_banks_santa_pd_lead', (int) $wpdb->insert_id );
	}
}

/**
 * Save the first step: name, email and phone.
 *
 * @param array $raw Unslashed request fields.
 * @return array|WP_Error
 */
function banks_core_santa_lead( array $raw ) {
	if ( ! banks_core_santa_open() ) {
		return new WP_Error( 'closed', 'The Christmas offer has ended. You can still start a project from our brief form.' );
	}
	if ( ! empty( $raw['banks_hp'] ) ) {
		return new WP_Error( 'spam', 'Something went wrong. Please try again.' );
	}
	$limit_key = 'banks_santa_lead_' . md5( banks_core_visitor() . wp_salt( 'nonce' ) );
	$count     = (int) get_transient( $limit_key );
	if ( $count >= 10 ) {
		return new WP_Error( 'rate_limited', 'Please wait a little and try again.' );
	}
	$text  = function ( $key, $max ) use ( $raw ) {
		return mb_substr( isset( $raw[ $key ] ) && is_scalar( $raw[ $key ] ) ? sanitize_text_field( (string) $raw[ $key ] ) : '', 0, $max );
	};
	$lead  = array(
		'name'  => $text( 'name', 100 ),
		'email' => sanitize_email( $text( 'email', 200 ) ),
		'phone' => preg_replace( '/[^0-9+ ()-]/', '', $text( 'phone', 30 ) ),
	);
	$missing = array();
	if ( '' === $lead['name'] ) {
		$missing[] = 'name';
	}
	if ( ! is_email( $lead['email'] ) ) {
		$missing[] = 'email';
	}
	if ( strlen( preg_replace( '/\D/', '', $lead['phone'] ) ) < 7 ) {
		$missing[] = 'phone';
	}
	if ( $missing ) {
		return new WP_Error( 'missing', 'Please add your name, a valid email and your phone or WhatsApp number.', array( 'fields' => $missing ) );
	}
	set_transient( $limit_key, $count + 1, HOUR_IN_SECONDS );

	// Same email already left details and has not gone further: update that record, do not stack another.
	$found = get_posts(
		array(
			'post_type'   => 'banks_brief',
			'post_status' => array( 'private', 'publish', 'draft', 'pending' ),
			'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				'relation' => 'AND',
				array( 'key' => '_banks_santa_kind', 'value' => 'lead' ),
				array( 'key' => '_banks_brief_email', 'value' => $lead['email'] ),
			),
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	$fresh = ! $found;
	if ( $found ) {
		$id = (int) $found[0];
	} else {
		$id = wp_insert_post(
			array(
				'post_type'   => 'banks_brief',
				'post_status' => 'private',
				'post_title'  => 'Christmas lead: ' . $lead['name'],
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			return new WP_Error( 'save_failed', 'We could not save that. Please try again, or email us instead.' );
		}
		$ref = 'XM-' . wp_date( 'ymd' ) . '-' . str_pad( (string) $id, 4, '0', STR_PAD_LEFT );
		update_post_meta( $id, '_banks_santa_kind', 'lead' );
		update_post_meta( $id, '_banks_brief_ref', $ref );
		update_post_meta( $id, '_banks_brief_status', 'new' );
		update_post_meta( $id, '_banks_santa_lead_at', time() );
		update_post_meta( $id, '_banks_brief', array( 'needs' => array( 'website' ), 'business' => '', 'industry' => '', 'problem' => 'Left their details on the Christmas page and has not picked a service yet.', 'success' => '', 'budget' => '', 'timeline' => 'asap' ) );
	}
	$ref = (string) get_post_meta( $id, '_banks_brief_ref', true );
	update_post_meta( $id, '_banks_brief_email', $lead['email'] );
	$old = (array) get_post_meta( $id, '_banks_santa', true );
	update_post_meta( $id, '_banks_santa', $lead + $old );
	banks_core_santa_desk_lead( $id, $lead + array( 'stage' => 'step 1, no service picked yet' ) );

	if ( $fresh ) {
		banks_core_santa_welcome( $ref, $lead );
		wp_mail(
			banks_core_brief_recipient(),
			'New Christmas lead: ' . $lead['name'],
			$lead['name'] . ' (' . $lead['email'] . ', ' . $lead['phone'] . ") left their details on the Christmas page.\nThey have not picked a service yet; reminders go out after 24 and 48 hours.\n" . admin_url( 'post.php?post=' . $id . '&action=edit' )
		);
	}
	return array(
		'ref'   => $ref,
		'k'     => banks_core_santa_pay_token( $ref ),
		'name'  => $lead['name'],
		'email' => $lead['email'],
		'phone' => $lead['phone'],
		'left'  => banks_core_santa_left(),
	);
}

/** Sign-off for every email in this flow. */
function banks_core_santa_sign( $ref ) {
	return "\n\nWarmly,\nThe Banks Solutions team\n" . home_url( '/' ) . "\n\nNo more emails like this? " . banks_core_santa_stop_url( $ref );
}

/** The first email: sent the moment someone leaves their details. */
function banks_core_santa_welcome( $ref, array $lead ) {
	$first  = (string) strtok( $lead['name'], ' ' );
	$offer  = banks_core_santa_offer();
	$left   = banks_core_santa_left();
	$body   = 'Hi ' . $first . ",\n\n" .
		"Welcome to Banks Solutions, and Merry Christmas.\n\n" .
		'You just stepped into our Christmas offer: ' . $offer['discount'] . "% off every website, store and custom build until 31 December, with a year of hosting on us.\n\n" .
		'There are only ' . $offer['slots'] . ' places, and ' . $left . " are still open. Your details are saved, so you can pick up exactly where you stopped.\n\n" .
		"What happens next:\n" .
		"1. Choose what you want built. It takes about a minute, and you see your Christmas price before you commit.\n" .
		'2. Pay the ' . banks_core_naira( $offer['deposit'] ) . " deposit to secure your spot.\n" .
		"3. The moment your payment lands, your private client portal opens so you can upload your logo, photos and text and watch your project move.\n\n" .
		'Pick your service: ' . banks_core_santa_continue_url( $ref ) . banks_core_santa_sign( $ref );
	wp_mail( $lead['email'], 'Welcome, ' . $first . '! Your Christmas place is waiting', $body, array( 'Reply-To: Banks Solutions <' . banks_core_brief_recipient() . '>' ) );
}

/** A reminder email by key. */
function banks_core_santa_nudge_mail( $key, $id, $ref, array $claim ) {
	$first = (string) strtok( (string) $claim['name'], ' ' );
	$offer = banks_core_santa_offer();
	$left  = banks_core_santa_left();
	switch ( $key ) {
		case 'lead24':
			$subject = $first . ', your Christmas price is still saved';
			$body    = 'Hi ' . $first . ",\n\nYou left your details yesterday, and your place in our Christmas offer is still open.\n\n" .
				'Pick what you want built and you will see your ' . $offer['discount'] . '% off price straight away. Only ' . $left . ' of ' . $offer['slots'] . " places are left.\n\n" .
				'Carry on here: ' . banks_core_santa_continue_url( $ref );
			break;
		case 'lead48':
			$subject = 'Last call: Christmas prices end 31 December';
			$body    = 'Hi ' . $first . ",\n\nA quick note before places run out. We hold the Christmas price only until 31 December, or until all " . $offer['slots'] . ' places are taken. ' . $left . " are left.\n\n" .
				"Choose your service in a minute, then pay the deposit to secure your spot:\n" . banks_core_santa_continue_url( $ref );
			break;
		case 'slot24':
			$subject = $first . ', make your payment and secure your spot';
			$body    = 'Hi ' . $first . ",\n\nYour Christmas place is held, but it is not yours until the deposit is paid.\n\n" .
				'Pay ' . banks_core_naira( $offer['deposit'] ) . " to lock it in (card, bank transfer or USSD, through Paystack):\n" . banks_core_santa_pay_url( $ref ) . "\n\n" .
				'Right after payment your client portal opens, so you can upload your logo, photos and text. Reference: ' . $ref . '.';
			break;
		default:
			$subject = 'Final reminder: your Christmas spot is not secured yet';
			$body    = 'Hi ' . $first . ",\n\nThis is our last reminder. Your Christmas place is still held, but unpaid places can go to the waiting list as the offer fills up.\n\n" .
				'Secure it with the ' . banks_core_naira( $offer['deposit'] ) . " deposit:\n" . banks_core_santa_pay_url( $ref ) . "\n\nIf something is in the way, just reply to this email and we will help. Reference: " . $ref . '.';
	}
	wp_mail( $claim['email'], $subject, $body . banks_core_santa_sign( $ref ), array( 'Reply-To: Banks Solutions <' . banks_core_brief_recipient() . '>' ) );
}

/** Hourly: send whichever reminders have come due. */
function banks_core_santa_nudge_run() {
	if ( ! banks_core_santa_open() ) {
		return;
	}
	$plan  = banks_core_santa_nudge_plan();
	$posts = get_posts(
		array(
			'post_type'   => 'banks_brief',
			'post_status' => array( 'private', 'publish', 'draft', 'pending' ),
			'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				'relation' => 'AND',
				array( 'key' => '_banks_santa_kind', 'value' => array( 'lead', 'slot' ), 'compare' => 'IN' ),
				array( 'key' => '_banks_santa_stop', 'compare' => 'NOT EXISTS' ),
			),
			'numberposts' => 200,
			'fields'      => 'ids',
		)
	);
	foreach ( $posts as $id ) {
		$kind = (string) get_post_meta( $id, '_banks_santa_kind', true );
		if ( 'slot' === $kind && 'paid' === banks_core_santa_pay_state( $id )['status'] ) {
			continue;
		}
		$since = (int) get_post_meta( $id, 'lead' === $kind ? '_banks_santa_lead_at' : '_banks_santa_claimed_at', true );
		if ( ! $since ) {
			continue;
		}
		$claim = (array) get_post_meta( $id, '_banks_santa', true );
		if ( empty( $claim['email'] ) || ! is_email( $claim['email'] ) ) {
			continue;
		}
		$sent = (array) get_post_meta( $id, '_banks_santa_nudges', true );
		$ref  = (string) get_post_meta( $id, '_banks_brief_ref', true );
		foreach ( $plan[ $kind ] as $key => $hours ) {
			if ( in_array( $key, $sent, true ) || time() - $since < $hours * HOUR_IN_SECONDS ) {
				continue;
			}
			banks_core_santa_nudge_mail( $key, $id, $ref, $claim );
			$sent[] = $key;
			update_post_meta( $id, '_banks_santa_nudges', $sent );
			break; // One reminder per run per person.
		}
	}
}
add_action( 'banks_santa_nudges', 'banks_core_santa_nudge_run' );
add_action(
	'init',
	function () {
		if ( ! wp_next_scheduled( 'banks_santa_nudges' ) ) {
			wp_schedule_event( time() + 300, 'hourly', 'banks_santa_nudges' );
		}
	}
);

/** The unsubscribe link. */
function banks_core_santa_stop() {
	nocache_headers();
	$ref = isset( $_GET['santa_stop'] ) ? sanitize_text_field( wp_unslash( $_GET['santa_stop'] ) ) : ( isset( $_GET['ref'] ) ? sanitize_text_field( wp_unslash( $_GET['ref'] ) ) : '' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- signed link.
	$key = isset( $_GET['k'] ) ? sanitize_text_field( wp_unslash( $_GET['k'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$id  = banks_core_santa_find( $ref );
	if ( $id && hash_equals( banks_core_santa_pay_token( $ref ), $key ) ) {
		update_post_meta( $id, '_banks_santa_stop', time() );
		wp_die( 'Done. We will not send you any more reminders about the Christmas offer.', 'Unsubscribed', array( 'response' => 200 ) );
	}
	wp_die( 'This link is not valid.', 'Unsubscribe', array( 'response' => 400 ) );
}
add_action(
	'init',
	function () {
		if ( isset( $_GET['santa_stop'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- signed link, checked in the handler.
			banks_core_santa_stop();
		}
	},
	1
);
add_action( 'admin_post_nopriv_banks_santa_stop', 'banks_core_santa_stop' );
add_action( 'admin_post_banks_santa_stop', 'banks_core_santa_stop' );

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'banks/v1',
			'/santa/lead',
			array(
				array(
					'methods'             => 'POST',
					'permission_callback' => '__return_true',
					'callback'            => function ( WP_REST_Request $request ) {
						$result = banks_core_santa_lead( $request->get_params() );
						if ( is_wp_error( $result ) ) {
							$data = $result->get_error_data();
							return new WP_REST_Response(
								array(
									'code'    => $result->get_error_code(),
									'message' => $result->get_error_message(),
									'fields'  => is_array( $data ) && isset( $data['fields'] ) ? $data['fields'] : array(),
								),
								'missing' === $result->get_error_code() ? 400 : 422
							);
						}
						$res = new WP_REST_Response( $result, 201 );
						$res->header( 'Cache-Control', 'no-store' );
						return $res;
					},
				),
				array(
					// Fetch a saved lead from the link in an email, so the form can carry on.
					'methods'             => 'GET',
					'permission_callback' => '__return_true',
					'callback'            => function ( WP_REST_Request $request ) {
						$ref = sanitize_text_field( (string) $request->get_param( 'lead' ) );
						$key = sanitize_text_field( (string) $request->get_param( 'lk' ) );
						$id  = banks_core_santa_find( $ref );
						if ( ! $id || ! hash_equals( banks_core_santa_pay_token( $ref ), $key ) || 'lead' !== get_post_meta( $id, '_banks_santa_kind', true ) ) {
							return new WP_REST_Response( array( 'code' => 'not_found' ), 404 );
						}
						$c   = (array) get_post_meta( $id, '_banks_santa', true );
						$res = new WP_REST_Response( array( 'ref' => $ref, 'k' => $key, 'name' => $c['name'] ?? '', 'email' => $c['email'] ?? '', 'phone' => $c['phone'] ?? '' ) );
						$res->header( 'Cache-Control', 'no-store' );
						return $res;
					},
				),
			)
		);
	}
);

/** Paid: mark the Project Desk lead as converted and tie it to the new client. */
add_action(
	'banks_core_santa_paid',
	function ( $claim_id ) {
		$lead = (int) get_post_meta( $claim_id, '_banks_santa_pd_lead', true );
		$desk = (array) get_post_meta( $claim_id, '_banks_santa_desk', true );
		if ( $lead && function_exists( 'pd_update_lead' ) ) {
			pd_update_lead( $lead, 'converted', (int) ( $desk['clientId'] ?? 0 ) );
		}
	},
	20,
	1
);

/** A finished claim updates the Project Desk lead with the business and what they chose. */
add_action(
	'banks_core_santa_claimed',
	function ( $id, $ref, $claim, $kind ) {
		// Anyone who also left a first-step lead with this email: that lead is now covered by this claim.
		$others = get_posts(
			array(
				'post_type'    => 'banks_brief',
				'post_status'  => array( 'private', 'publish', 'draft', 'pending' ),
				'post__not_in' => array( $id ),
				'meta_query'   => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					'relation' => 'AND',
					array( 'key' => '_banks_santa_kind', 'value' => 'lead' ),
					array( 'key' => '_banks_brief_email', 'value' => $claim['email'] ),
				),
				'numberposts'  => 10,
				'fields'       => 'ids',
			)
		);
		foreach ( $others as $other ) {
			update_post_meta( $other, '_banks_santa_kind', 'merged' );
		}
		banks_core_santa_desk_lead( $id, $claim + array( 'stage' => ( 'slot' === $kind ? 'slot held, deposit unpaid' : 'waiting list' ) . ', ' . ( $claim['package'] ?? '' ) ) );
	},
	10,
	4
);
