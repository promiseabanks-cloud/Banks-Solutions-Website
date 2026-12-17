<?php
/**
 * Christmas offer at /santa/: half price on every build until 31 December 2026, with a real
 * slot counter. The theme draws the page; this file owns the prices, the slots and the claims.
 *
 * A claim is saved as a brief (so it shows under Briefs with everything else), marked with
 * _banks_santa. Slots left = total slots minus saved claims, so trashing a claim frees its slot
 * and the counter is never a number someone typed in. When the slots are gone, new claims are
 * kept as a waiting list. Prices are worked out again here, never trusted from the browser.
 *
 * @package Banks_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Everything the offer page and the calculator need. Prices are the normal (base) prices in naira;
 * the page and the emails halve them.
 *
 * @return array
 */
function banks_core_santa_offer() {
	$offer = array(
		'slots'    => (int) get_option( 'banks_santa_slots', 20 ),
		'ends'     => '2026-12-31 23:59:59',
		'discount' => 50,
		'deposit'  => 50000,
		'packages' => array(
			'site'  => array(
				'label' => '5-page website',
				'price' => 320000,
				'note'  => 'Home, about, services, gallery and contact. Right for most businesses.',
			),
			'big'   => array(
				'label' => 'Bigger website',
				'price' => 500000,
				'note'  => 'More than five pages: more services, branches, a blog or a portfolio.',
			),
			'store' => array(
				'label' => 'Online store',
				'price' => 550000,
				'note'  => 'Products, cart and Paystack checkout. Orders land in your inbox.',
			),
			'app'   => array(
				'label' => 'Web app or custom system',
				'price' => 0,
				'note'  => 'No website needed, just the tool. Pick what it should do below.',
			),
		),
		// Common needs we build, as a normal price range [ low, high ]; the page shows half. Promise set
		// the Christmas prices on 2026-12-17 (normal = double). "other" has no range: we price it from
		// the description.
		'addons'   => array(
			'booking'   => array( 'Online booking and appointments', 100000, 200000 ),
			'payments'  => array( 'Online payments, invoices and receipts', 100000, 200000 ),
			'alerts'    => array( 'Order alerts by WhatsApp and email', 40000, 40000 ),
			'crm'       => array( 'Customer records and follow-ups (CRM)', 200000, 450000 ),
			'stock'     => array( 'Stock and inventory tracking', 150000, 300000 ),
			'portal'    => array( 'Customer or member login area', 200000, 300000 ),
			'staff'     => array( 'Staff dashboard with roles and reports', 360000, 800000 ),
			'delivery'  => array( 'Delivery and order tracking', 150000, 200000 ),
			'ai'        => array( 'AI assistant that takes orders or bookings', 250000, 600000 ),
			'campaigns' => array( 'Email and SMS campaigns', 120000, 250000 ),
			'courses'   => array( 'Online courses or a learning portal', 300000, 700000 ),
			'members'   => array( 'Memberships and recurring payments', 250000, 500000 ),
			'events'    => array( 'Event tickets and registration', 150000, 350000 ),
			'quotes'    => array( 'Instant quote or price calculator', 120000, 250000 ),
			'listings'  => array( 'Listings or a directory (property, cars, vendors)', 400000, 800000 ),
			'journal'   => array( 'Publishing or journal system', 150000, 200000 ),
			'market'    => array( 'Multi-vendor marketplace', 700000, 1500000 ),
			'other'     => array( 'Something else (tell us below)', 0, 0 ),
		),
	);
	/**
	 * Filters the Christmas offer: slots, end date, prices and add-ons.
	 *
	 * @param array $offer The offer.
	 */
	return apply_filters( 'banks_core_santa_offer', $offer );
}

/** Whether the offer is still open (Lagos time). */
function banks_core_santa_open() {
	$offer = banks_core_santa_offer();
	$ends  = date_create( $offer['ends'], new DateTimeZone( 'Africa/Lagos' ) );
	return $ends && time() <= $ends->getTimestamp();
}

/**
 * Claims saved so far (trashed ones don't count), plus places given to real clients who were
 * onboarded directly and so have no claim here. That second number is the option banks_santa_reserved.
 */
function banks_core_santa_claimed() {
	$q = new WP_Query(
		array(
			'post_type'      => 'banks_brief',
			'post_status'    => array( 'private', 'publish', 'draft', 'pending' ),
			'meta_key'       => '_banks_santa_kind', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => 'slot', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => '_banks_santa_test',
					'compare' => 'NOT EXISTS',
				),
			),
			'fields'         => 'ids',
			'posts_per_page' => 1,
			'no_found_rows'  => false,
		)
	);
	return (int) $q->found_posts + max( 0, (int) get_option( 'banks_santa_reserved', 0 ) );
}

/** Slots still free, never below zero. */
function banks_core_santa_left() {
	$offer = banks_core_santa_offer();
	return max( 0, $offer['slots'] - banks_core_santa_claimed() );
}

/**
 * Work out the price for a choice of package and add-ons.
 *
 * @param string $package Package key.
 * @param array  $addons  Add-on keys.
 * @return array { low, high, offer_low, offer_high, saving_low, saving_high, custom }
 */
function banks_core_santa_quote( $package, array $addons ) {
	$offer = banks_core_santa_offer();
	$base  = isset( $offer['packages'][ $package ] ) ? (int) $offer['packages'][ $package ]['price'] : 0;
	$low   = $base;
	$high  = $base;
	foreach ( $addons as $key ) {
		if ( isset( $offer['addons'][ $key ] ) ) {
			$low  += (int) $offer['addons'][ $key ][1];
			$high += (int) $offer['addons'][ $key ][2];
		}
	}
	$keep = ( 100 - (int) $offer['discount'] ) / 100;
	return array(
		'low'        => $low,
		'high'       => $high,
		'offer_low'  => (int) round( $low * $keep ),
		'offer_high' => (int) round( $high * $keep ),
		'custom'     => in_array( 'other', $addons, true ) || ( 'app' === $package && ! $addons ),
	);
}

/** Naira, as people write it: ₦160,000. */
function banks_core_naira( $n ) {
	return '₦' . number_format( (float) $n );
}

/**
 * A price or a range, in words for emails.
 *
 * @param int $low  Low end.
 * @param int $high High end.
 */
function banks_core_santa_range( $low, $high ) {
	return $low === $high ? banks_core_naira( $low ) : banks_core_naira( $low ) . ' to ' . banks_core_naira( $high );
}

/**
 * Validate and save one claim.
 *
 * @param array $raw Unslashed request fields.
 * @return array|WP_Error { ref, name, kind, slot, left }
 */
function banks_core_santa_claim( array $raw ) {
	if ( ! banks_core_santa_open() ) {
		return new WP_Error( 'closed', 'The Christmas offer has ended. You can still start a project from our brief form.' );
	}
	if ( ! empty( $raw['banks_hp'] ) ) {
		return new WP_Error( 'spam', 'Something went wrong. Please try again.' );
	}
	$started = isset( $raw['banks_t'] ) ? (int) $raw['banks_t'] : 0;
	if ( $started && time() - $started < 4 ) {
		return new WP_Error( 'too_fast', 'That was quick. Please check your details and send again.' );
	}
	$limit_key = 'banks_santa_' . md5( banks_core_visitor() . wp_salt( 'nonce' ) );
	$count     = (int) get_transient( $limit_key );
	if ( $count >= 3 ) {
		return new WP_Error( 'rate_limited', 'We already have your claim. Reply to our email if you need to change it.' );
	}

	$offer = banks_core_santa_offer();
	$text  = function ( $key, $max ) use ( $raw ) {
		$v = isset( $raw[ $key ] ) && is_scalar( $raw[ $key ] ) ? sanitize_text_field( (string) $raw[ $key ] ) : '';
		return mb_substr( $v, 0, $max );
	};
	$package = sanitize_key( $text( 'package', 20 ) );
	$addons  = isset( $raw['addons'] ) ? array_map( 'sanitize_key', (array) $raw['addons'] ) : array();
	$addons  = array_values( array_intersect( array_keys( $offer['addons'] ), $addons ) );
	$claim   = array(
		'package'  => isset( $offer['packages'][ $package ] ) ? $package : '',
		'addons'   => $addons,
		'backend'  => empty( $raw['backend'] ) ? 0 : 1,
		'name'     => $text( 'name', 100 ),
		'email'    => sanitize_email( $text( 'email', 200 ) ),
		'phone'    => preg_replace( '/[^0-9+ ()-]/', '', $text( 'phone', 30 ) ),
		'business' => $text( 'business', 160 ),
		'problem'  => isset( $raw['problem'] ) && is_scalar( $raw['problem'] ) ? mb_substr( sanitize_textarea_field( (string) $raw['problem'] ), 0, 3000 ) : '',
	);

	$missing = array();
	foreach ( array( 'package', 'name', 'business' ) as $k ) {
		if ( '' === $claim[ $k ] ) {
			$missing[] = $k;
		}
	}
	if ( ! is_email( $claim['email'] ) ) {
		$missing[] = 'email';
	}
	if ( strlen( preg_replace( '/\D/', '', $claim['phone'] ) ) < 7 ) {
		$missing[] = 'phone';
	}
	if ( 'app' === $claim['package'] && ! $claim['addons'] && '' === $claim['problem'] ) {
		$missing[] = 'problem';
	}
	if ( in_array( 'other', $claim['addons'], true ) && '' === $claim['problem'] ) {
		$missing[] = 'problem';
	}
	if ( empty( $raw['consent'] ) ) {
		$missing[] = 'consent';
	}
	if ( $missing ) {
		return new WP_Error( 'missing', 'A few details are missing. Please check the highlighted fields.', array( 'fields' => array_values( array_unique( $missing ) ) ) );
	}

	// One claim at a time, so two people can't take the last slot together.
	global $wpdb;
	$locked = (int) $wpdb->get_var( "SELECT GET_LOCK('banks_santa_claim', 5)" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$left   = banks_core_santa_left();
	$kind   = $left > 0 ? 'slot' : 'waitlist';
	$quote  = banks_core_santa_quote( $claim['package'], $claim['addons'] );
	$title  = ( 'slot' === $kind ? 'Christmas slot: ' : 'Christmas waiting list: ' ) . $claim['business'] . ' (' . $claim['name'] . ')';
	// A visitor who already gave their name and email (the first step) completes that same record.
	$lead_ref = isset( $raw['lead'] ) && is_scalar( $raw['lead'] ) ? sanitize_text_field( (string) $raw['lead'] ) : '';
	$lead_key = isset( $raw['lk'] ) && is_scalar( $raw['lk'] ) ? sanitize_text_field( (string) $raw['lk'] ) : '';
	$lead_id  = $lead_ref ? banks_core_santa_find( $lead_ref ) : 0;
	if ( $lead_id && ( ! hash_equals( banks_core_santa_pay_token( $lead_ref ), $lead_key ) || 'lead' !== get_post_meta( $lead_id, '_banks_santa_kind', true ) ) ) {
		$lead_id = 0;
	}
	if ( $lead_id ) {
		$id = $lead_id;
		wp_update_post( array( 'ID' => $id, 'post_title' => $title ) );
	} else {
		$id = wp_insert_post(
			array(
				'post_type'   => 'banks_brief',
				'post_status' => 'private',
				'post_title'  => $title,
			),
			true
		);
	}
	if ( ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_banks_santa_kind', $kind );
		update_post_meta( $id, '_banks_santa_claimed_at', time() );
		$test = strtolower( trim( (string) get_option( 'banks_santa_test_email', '' ) ) );
		if ( '' !== $test && strtolower( $claim['email'] ) === $test ) {
			update_post_meta( $id, '_banks_santa_test', 1 );
		}
	}
	if ( $locked ) {
		$wpdb->query( "SELECT RELEASE_LOCK('banks_santa_claim')" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}
	if ( is_wp_error( $id ) ) {
		return new WP_Error( 'save_failed', 'We could not save your claim. Please email us instead.' );
	}

	$slot = 'slot' === $kind ? $offer['slots'] - $left + 1 : 0;
	$ref  = $lead_id ? (string) get_post_meta( $id, '_banks_brief_ref', true ) : '';
	if ( '' === $ref ) {
		$ref = 'XM-' . wp_date( 'ymd' ) . '-' . str_pad( (string) $id, 4, '0', STR_PAD_LEFT );
	}
	update_post_meta( $id, '_banks_santa', $claim + array( 'quote' => $quote, 'slot' => $slot ) );
	update_post_meta( $id, '_banks_brief_ref', $ref );
	update_post_meta( $id, '_banks_brief_email', $claim['email'] );
	update_post_meta( $id, '_banks_brief_status', 'new' );
	// The Briefs screen reads _banks_brief, so give it the answers in its own shape.
	update_post_meta(
		$id,
		'_banks_brief',
		array(
			'needs'    => array( 'store' === $claim['package'] ? 'store' : ( 'app' === $claim['package'] ? 'web-app' : 'website' ) ),
			'business' => $claim['business'],
			'industry' => '',
			'website'  => '',
			'problem'  => banks_core_santa_text( $claim, $quote, $kind, $slot ),
			'success'  => '',
			'budget'   => '',
			'timeline' => 'asap',
			'name'     => $claim['name'],
			'email'    => $claim['email'],
			'phone'    => $claim['phone'],
		)
	);
	set_transient( $limit_key, $count + 1, DAY_IN_SECONDS );

	banks_core_santa_emails( $id, $ref, $claim, $quote, $kind, $slot );

	/**
	 * Fires after a Christmas claim is saved.
	 *
	 * @param int    $id    Brief post ID.
	 * @param string $ref   Reference shown to the client.
	 * @param array  $claim Clean answers.
	 * @param string $kind  slot or waitlist.
	 */
	do_action( 'banks_core_santa_claimed', $id, $ref, $claim, $kind );

	return array(
		'ref'  => $ref,
		'name' => $claim['name'],
		'kind' => $kind,
		'slot' => $slot,
		'left' => banks_core_santa_left(),
		'pay'  => 'slot' === $kind ? banks_core_santa_pay_url( $ref ) : '',
	);
}

/**
 * The claim as plain text, for the emails and the Briefs screen.
 *
 * @param array  $claim Clean answers.
 * @param array  $quote From banks_core_santa_quote().
 * @param string $kind  slot or waitlist.
 * @param int    $slot  Slot number, 0 on the waiting list.
 */
function banks_core_santa_text( array $claim, array $quote, $kind, $slot ) {
	$offer  = banks_core_santa_offer();
	$addons = array();
	foreach ( $claim['addons'] as $k ) {
		$a        = $offer['addons'][ $k ];
		$addons[] = '- ' . $a[0] . ( $a[1] ? ' (normally ' . banks_core_santa_range( $a[1], $a[2] ) . ')' : '' );
	}
	$lines = array(
		'Christmas offer: ' . ( 'slot' === $kind ? 'slot ' . $slot . ' of ' . $offer['slots'] : 'waiting list (slots were full)' ),
		'Package: ' . $offer['packages'][ $claim['package'] ]['label'],
		'Custom solutions: ' . ( $addons ? "\n" . implode( "\n", $addons ) : 'None' ),
		'Custom back-end access: ' . ( $claim['backend'] ? 'Yes, please' : 'No' ),
		'',
		'Normal price: ' . banks_core_santa_range( $quote['low'], $quote['high'] ),
		'Christmas price (' . $offer['discount'] . '% off): ' . banks_core_santa_range( $quote['offer_low'], $quote['offer_high'] ) . ( $quote['custom'] ? ', plus anything we price from the description' : '' ),
		'',
		"What they told us:\n" . ( $claim['problem'] ? $claim['problem'] : 'Nothing extra' ),
		'',
		'Business: ' . $claim['business'],
		'Name: ' . $claim['name'],
		'Email: ' . $claim['email'],
		'Phone or WhatsApp: ' . $claim['phone'],
	);
	return implode( "\n", $lines );
}

/**
 * Tell the studio, and tell the client their slot is held.
 *
 * @param int    $id    Brief post ID.
 * @param string $ref   Reference.
 * @param array  $claim Clean answers.
 * @param array  $quote Price.
 * @param string $kind  slot or waitlist.
 * @param int    $slot  Slot number.
 */
function banks_core_santa_emails( $id, $ref, array $claim, array $quote, $kind, $slot ) {
	$offer  = banks_core_santa_offer();
	$studio = banks_core_brief_recipient();
	$text   = banks_core_santa_text( $claim, $quote, $kind, $slot );
	wp_mail(
		$studio,
		( 'slot' === $kind ? 'Christmas slot ' . $slot . ' claimed ' : 'Christmas waiting list ' ) . $ref . ': ' . $claim['business'],
		$text . "\n\nOpen it in the dashboard: " . admin_url( 'post.php?post=' . $id . '&action=edit' ),
		array( 'Reply-To: ' . $claim['name'] . ' <' . $claim['email'] . '>' )
	);
	if ( 'slot' === $kind ) {
		$intro = 'Merry Christmas! Slot ' . $slot . ' of ' . $offer['slots'] . ' is held for you. Your reference is ' . $ref . ".\n\n" .
			"What is next: make your payment and secure your spot. Until the deposit is paid, your place is only held, not yours.\n\n" .
			'Pay the ' . banks_core_naira( $offer['deposit'] ) . " deposit here (card, bank transfer or USSD, through Paystack):\n" . banks_core_santa_pay_url( $ref ) . "\n\n" .
			"The moment your payment is confirmed we'll email you again with your Banks Solutions client portal, where you follow your project and upload your logo, photos and text. " .
			"The rest of the price is paid when you're happy with the work.\n\n" .
			"Within 24 hours we'll also email you to confirm the final price, what we'll build and when.\n\n";
	} else {
		$intro = "Thank you. All the Christmas slots were taken just before you, so you're on the waiting list (reference " . $ref . ").\n\n" .
			"If a slot opens up, you're next and we'll email you straight away. Either way, someone from Banks Solutions will reply within 24 hours.\n\n";
	}
	wp_mail(
		$claim['email'],
		'slot' === $kind ? 'Your Christmas slot is held. Pay your deposit to start (' . $ref . ')' : 'You\'re on the Christmas waiting list (' . $ref . ')',
		'Hi ' . $claim['name'] . ",\n\n" . $intro . "Here is what you picked:\n\n" . $text . "\n\n" .
		'The terms are at ' . home_url( '/santa/#terms' ) . "\n\nBanks Solutions\n" . home_url( '/' ),
		array( 'Reply-To: Banks Solutions <' . $studio . '>' )
	);
}

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'banks/v1',
			'/santa',
			array(
				array(
					'methods'             => 'GET',
					'permission_callback' => '__return_true',
					'callback'            => function () {
						$offer = banks_core_santa_offer();
						$res   = new WP_REST_Response(
							array(
								'slots' => $offer['slots'],
								'left'  => banks_core_santa_left(),
								'open'  => banks_core_santa_open(),
							)
						);
						$res->header( 'Cache-Control', 'no-store' );
						return $res;
					},
				),
				array(
					'methods'             => 'POST',
					'permission_callback' => '__return_true',
					'callback'            => function ( WP_REST_Request $request ) {
						$result = banks_core_santa_claim( $request->get_params() );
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
						return new WP_REST_Response( $result, 201 );
					},
				),
			)
		);
	}
);

/** Without JavaScript the form posts here, then the visitor lands back on /santa/. */
function banks_core_santa_post() {
	$raw    = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- public form, like the brief.
	$back   = home_url( '/santa/' );
	$result = banks_core_santa_claim( $raw );
	$back   = is_wp_error( $result )
		? add_query_arg( 'claim_error', $result->get_error_code(), $back )
		: add_query_arg(
			array(
				'claim' => rawurlencode( $result['ref'] ),
				'slot'  => (int) $result['slot'],
			),
			$back
		);
	wp_safe_redirect( $back . '#claim', 303 );
	exit;
}
add_action( 'admin_post_nopriv_banks_santa', 'banks_core_santa_post' );
add_action( 'admin_post_banks_santa', 'banks_core_santa_post' );
