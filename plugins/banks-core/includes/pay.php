<?php
/**
 * The Christmas deposit: a Paystack payment link for every claim, and what happens when the money lands.
 *
 * The emailed link (a clean link on the main site) opens a fresh Paystack checkout for the
 * claim every time it is clicked, so it never expires. Payment is confirmed two ways, both
 * through Paystack's verify call: the webhook (banks/v1/paystack) and the visitor coming back
 * to /santa/?paid=<ref>. Whichever arrives first marks the claim paid, once, and fires
 * banks_core_santa_paid, which the Project Desk bridge listens to.
 *
 * The secret key is never in the repository: put it under Briefs > Payments, or define
 * BANKS_PAYSTACK_SECRET in wp-config.php.
 *
 * @package Banks_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The Paystack secret key, or an empty string while payments are not switched on. */
function banks_core_paystack_secret() {
	if ( defined( 'BANKS_PAYSTACK_SECRET' ) && BANKS_PAYSTACK_SECRET ) {
		return (string) BANKS_PAYSTACK_SECRET;
	}
	return (string) get_option( 'banks_paystack_secret', '' );
}

/** Find a claim by the reference the client was given. */
function banks_core_santa_find( $ref ) {
	if ( ! preg_match( '/^XM-\d{6}-\d{4,}$/', (string) $ref ) ) {
		return 0;
	}
	$found = get_posts(
		array(
			'post_type'   => 'banks_brief',
			'post_status' => 'any',
			'meta_key'    => '_banks_brief_ref', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $ref, // phpcs:ignore WordPress.DB.SlowDBQuery
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	return $found ? (int) $found[0] : 0;
}

/** The payment record of a claim: status unpaid or paid, and the receipt once paid. */
function banks_core_santa_pay_state( $id ) {
	$pay = get_post_meta( $id, '_banks_santa_pay', true );
	return is_array( $pay ) && ! empty( $pay['status'] ) ? $pay : array( 'status' => 'unpaid' );
}

function banks_core_santa_pay_token( $ref ) {
	return substr( hash_hmac( 'sha256', 'pay|' . $ref, wp_salt( 'auth' ) ), 0, 24 );
}

/** The link in the client's email and on the confirmation panel. No wp-admin in the address. */
function banks_core_santa_pay_url( $ref ) {
	return add_query_arg(
		array(
			'santa_pay' => $ref,
			'k'         => banks_core_santa_pay_token( $ref ),
		),
		home_url( '/' )
	);
}

/** Where Paystack sends the client after paying: our own thank-you page. */
function banks_core_santa_thanks_url( $ref ) {
	return add_query_arg(
		array(
			'ref' => $ref,
			'k'   => banks_core_santa_pay_token( $ref ),
		),
		home_url( '/order-confirmed/' )
	);
}

/**
 * Call the Paystack API.
 *
 * @param string     $path   e.g. /transaction/verify/abc.
 * @param array|null $body   JSON body for a POST, null for a GET.
 * @return array|null Decoded response when Paystack said status true, else null.
 */
function banks_core_paystack_call( $path, $body = null ) {
	$secret = banks_core_paystack_secret();
	if ( '' === $secret ) {
		return null;
	}
	$args = array(
		'timeout' => 20,
		'headers' => array(
			'Authorization' => 'Bearer ' . $secret,
			'Content-Type'  => 'application/json',
		),
	);
	if ( null === $body ) {
		$res = wp_remote_get( 'https://api.paystack.co' . $path, $args );
	} else {
		$args['body'] = wp_json_encode( $body );
		$res          = wp_remote_post( 'https://api.paystack.co' . $path, $args );
	}
	if ( is_wp_error( $res ) ) {
		return null;
	}
	$data = json_decode( wp_remote_retrieve_body( $res ), true );
	return is_array( $data ) && ! empty( $data['status'] ) ? $data : null;
}

/**
 * The deposit for one claim, in naira. Normally the offer's deposit. For a test, the option
 * banks_santa_test_email makes claims from that one email address pay 500 instead, so the
 * webhook and redirect can be checked with real money. Empty the option when done.
 *
 * @param array $claim The saved claim.
 */
function banks_core_santa_deposit( array $claim ) {
	$offer = banks_core_santa_offer();
	$test  = strtolower( trim( (string) get_option( 'banks_santa_test_email', '' ) ) );
	if ( '' !== $test && strtolower( (string) ( $claim['email'] ?? '' ) ) === $test ) {
		return 500;
	}
	return (int) $offer['deposit'];
}

/** The emailed link: open a fresh Paystack checkout for this claim and send the visitor there. */
function banks_core_santa_pay_go() {
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	nocache_headers();
	$ref = isset( $_GET['santa_pay'] ) ? sanitize_text_field( wp_unslash( $_GET['santa_pay'] ) ) : ( isset( $_GET['ref'] ) ? sanitize_text_field( wp_unslash( $_GET['ref'] ) ) : '' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- signed link, checked below.
	$key = isset( $_GET['k'] ) ? sanitize_text_field( wp_unslash( $_GET['k'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$id  = banks_core_santa_find( $ref );
	if ( ! $id || ! hash_equals( banks_core_santa_pay_token( $ref ), $key ) ) {
		wp_die( 'This payment link is not valid. Please use the link in your email, or reply to it and we will help.', 'Payment link', array( 'response' => 400 ) );
	}
	if ( 'paid' === banks_core_santa_pay_state( $id )['status'] ) {
		wp_safe_redirect( banks_core_santa_thanks_url( $ref ) );
		exit;
	}
	if ( 'slot' !== get_post_meta( $id, '_banks_santa_kind', true ) ) {
		wp_die( 'You are on the waiting list, so there is nothing to pay yet. We will email you the moment a slot opens.', 'Waiting list', array( 'response' => 200 ) );
	}

	$offer = banks_core_santa_offer();
	$claim = (array) get_post_meta( $id, '_banks_santa', true );
	if ( '' === banks_core_paystack_secret() ) {
		wp_mail( banks_core_brief_recipient(), 'Payment link clicked but Paystack is not switched on (' . $ref . ')', 'Add the Paystack secret key under Briefs > Payments. ' . $claim['name'] . ' (' . $claim['email'] . ') tried to pay the deposit.' );
		wp_die( 'Online payment is not switched on just yet. We have been told you are ready, and we will email you the payment link shortly. Sorry for the wait.', 'Payment', array( 'response' => 503 ) );
	}

	$reference = $ref . '-' . strtolower( wp_generate_password( 6, false, false ) );
	$res       = banks_core_paystack_call(
		'/transaction/initialize',
		array(
			'email'        => $claim['email'],
			'amount'       => banks_core_santa_deposit( $claim ) * 100,
			'currency'     => 'NGN',
			'reference'    => $reference,
			'callback_url' => banks_core_santa_thanks_url( $ref ),
			'metadata'     => array(
				'banks_ref'     => $ref,
				'custom_fields' => array(
					array(
						'display_name'  => 'Reference',
						'variable_name' => 'reference',
						'value'         => $ref,
					),
				),
			),
		)
	);
	if ( ! $res || empty( $res['data']['authorization_url'] ) ) {
		wp_die( 'We could not open the payment page just now. Please try the link again in a minute, or reply to our email.', 'Payment', array( 'response' => 502 ) );
	}
	$refs   = (array) get_post_meta( $id, '_banks_santa_pay_refs', true );
	$refs[] = $reference;
	update_post_meta( $id, '_banks_santa_pay_refs', array_slice( array_filter( $refs ), -8 ) );
	wp_redirect( $res['data']['authorization_url'] ); // phpcs:ignore WordPress.Security.SafeRedirect -- Paystack checkout.
	exit;
}
add_action(
	'init',
	function () {
		if ( isset( $_GET['santa_pay'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- signed link, checked in the handler.
			banks_core_santa_pay_go();
		}
	},
	1
);
add_action( 'admin_post_nopriv_banks_pay', 'banks_core_santa_pay_go' );
add_action( 'admin_post_banks_pay', 'banks_core_santa_pay_go' );

/**
 * Ask Paystack about one reference and, if the deposit really was paid, mark the claim paid.
 *
 * @param int    $id        Claim post ID.
 * @param string $reference Paystack reference.
 * @return bool True when the claim is paid (now or already).
 */
function banks_core_santa_confirm( $id, $reference ) {
	if ( 'paid' === banks_core_santa_pay_state( $id )['status'] ) {
		return true;
	}
	$res = banks_core_paystack_call( '/transaction/verify/' . rawurlencode( $reference ) );
	$tx  = $res['data'] ?? array();
	if ( empty( $tx['status'] ) || 'success' !== $tx['status'] ) {
		return false;
	}
	$offer = banks_core_santa_offer();
	if ( (int) ( $tx['amount'] ?? 0 ) < banks_core_santa_deposit( (array) get_post_meta( $id, '_banks_santa', true ) ) * 100 || 'NGN' !== ( $tx['currency'] ?? 'NGN' ) ) {
		return false;
	}
	$meta = isset( $tx['metadata'] ) && is_array( $tx['metadata'] ) ? $tx['metadata'] : array();
	if ( ( $meta['banks_ref'] ?? '' ) !== get_post_meta( $id, '_banks_brief_ref', true ) ) {
		return false;
	}
	return banks_core_santa_mark_paid( $id, $tx ) || 'paid' === banks_core_santa_pay_state( $id )['status'];
}

/**
 * Record the deposit, once, and tell Project Desk.
 *
 * @param int   $id Claim post ID.
 * @param array $tx Paystack transaction data.
 * @return bool True when this call recorded it, false when it was already recorded.
 */
function banks_core_santa_mark_paid( $id, array $tx ) {
	global $wpdb;
	$lock   = 'banks_santa_paid_' . (int) $id;
	$locked = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 5)', $lock ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	wp_cache_delete( $id, 'post_meta' );
	if ( 'paid' === banks_core_santa_pay_state( $id )['status'] ) {
		if ( $locked ) {
			$wpdb->query( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		}
		return false;
	}
	$pay = array(
		'status'    => 'paid',
		'reference' => (string) ( $tx['reference'] ?? '' ),
		'amount'    => (int) ( $tx['amount'] ?? 0 ) / 100,
		'channel'   => (string) ( $tx['channel'] ?? '' ),
		'paid_at'   => time(),
	);
	update_post_meta( $id, '_banks_santa_pay', $pay );
	update_post_meta( $id, '_banks_brief_status', 'won' );
	if ( $locked ) {
		$wpdb->query( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}

	/**
	 * Fires once when a Christmas deposit is confirmed.
	 *
	 * @param int   $id  Claim post ID.
	 * @param array $pay The payment record.
	 */
	do_action( 'banks_core_santa_paid', $id, $pay );
	return true;
}

/** Paystack's webhook: signed with the secret key, so we only trust a body that matches its signature. */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'banks/v1',
			'/paystack',
			array(
				'methods'             => 'POST',
				'permission_callback' => '__return_true',
				'callback'            => function ( WP_REST_Request $request ) {
					$secret = banks_core_paystack_secret();
					$body   = $request->get_body();
					$sig    = (string) $request->get_header( 'x-paystack-signature' );
					if ( '' === $secret || '' === $sig || ! hash_equals( hash_hmac( 'sha512', $body, $secret ), $sig ) ) {
						return new WP_REST_Response( array( 'ok' => false ), 401 );
					}
					$event = json_decode( $body, true );
					if ( is_array( $event ) && 'charge.success' === ( $event['event'] ?? '' ) ) {
						$data = $event['data'] ?? array();
						$ref  = isset( $data['metadata']['banks_ref'] ) && is_scalar( $data['metadata']['banks_ref'] ) ? (string) $data['metadata']['banks_ref'] : '';
						$id   = banks_core_santa_find( $ref );
						if ( $id && ! empty( $data['reference'] ) ) {
							banks_core_santa_confirm( $id, (string) $data['reference'] );
						}
					}
					return new WP_REST_Response( array( 'ok' => true ), 200 );
				},
			)
		);
	}
);

/**
 * The visitor comes back from Paystack to /santa/?paid=<ref>. Check their payment now instead of
 * waiting for the webhook, and keep this page out of any cache.
 *
 * @return string paid, pending or '' (not a payment return).
 */
function banks_core_santa_return_state() {
	static $state = null;
	if ( null !== $state ) {
		return $state;
	}
	$state = '';
	$ref   = isset( $_GET['paid'] ) ? sanitize_text_field( wp_unslash( $_GET['paid'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only; Paystack is asked for the truth.
	$id    = banks_core_santa_find( $ref );
	if ( ! $id ) {
		return $state;
	}
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	nocache_headers();
	$state = 'pending';
	if ( 'paid' === banks_core_santa_pay_state( $id )['status'] ) {
		$state = 'paid';
	} else {
		foreach ( array_reverse( (array) get_post_meta( $id, '_banks_santa_pay_refs', true ) ) as $reference ) {
			if ( banks_core_santa_confirm( $id, (string) $reference ) ) {
				$state = 'paid';
				break;
			}
		}
	}
	return $state;
}

/**
 * What the thank-you page shows, for /order-confirmed/?ref=...&k=... (the key is the signed token).
 *
 * @return array { state: paid|pending|unknown, id, name, email, amount, reference, ref }
 */
function banks_core_santa_order_view() {
	static $view = null;
	if ( null !== $view ) {
		return $view;
	}
	$view = array( 'state' => 'unknown' );
	$ref  = isset( $_GET['ref'] ) ? sanitize_text_field( wp_unslash( $_GET['ref'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- the signed key is checked below.
	$key  = isset( $_GET['k'] ) ? sanitize_text_field( wp_unslash( $_GET['k'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$id   = banks_core_santa_find( $ref );
	if ( ! $id || ! hash_equals( banks_core_santa_pay_token( $ref ), $key ) ) {
		return $view;
	}
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	nocache_headers();
	$state = 'pending';
	if ( 'paid' === banks_core_santa_pay_state( $id )['status'] ) {
		$state = 'paid';
	} else {
		foreach ( array_reverse( (array) get_post_meta( $id, '_banks_santa_pay_refs', true ) ) as $reference ) {
			if ( banks_core_santa_confirm( $id, (string) $reference ) ) {
				$state = 'paid';
				break;
			}
		}
	}
	wp_cache_delete( $id, 'post_meta' );
	$pay   = banks_core_santa_pay_state( $id );
	$claim = (array) get_post_meta( $id, '_banks_santa', true );
	$view  = array(
		'state'     => $state,
		'id'        => $id,
		'ref'       => $ref,
		'name'      => (string) ( $claim['name'] ?? '' ),
		'email'     => (string) ( $claim['email'] ?? '' ),
		'amount'    => (int) ( $pay['amount'] ?? 0 ),
		'reference' => (string) ( $pay['reference'] ?? '' ),
	);
	return $view;
}

/** Briefs > Payments: where the Paystack secret key goes, and the webhook address to give Paystack. */
add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			'edit.php?post_type=banks_brief',
			'Payments',
			'Payments',
			'manage_options',
			'banks-payments',
			function () {
				$msg = '';
				if ( isset( $_POST['banks_paystack_save'] ) && check_admin_referer( 'banks_payments' ) ) {
					$key = isset( $_POST['banks_paystack_secret'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['banks_paystack_secret'] ) ) ) : '';
					if ( '' === $key && ! empty( $_POST['banks_paystack_clear'] ) ) {
						delete_option( 'banks_paystack_secret' );
						$msg = 'Paystack key removed. Payment links will show a "not switched on" message.';
					} elseif ( preg_match( '/^sk_(test|live)_[A-Za-z0-9]{10,}$/', $key ) ) {
						update_option( 'banks_paystack_secret', $key, false );
						$msg = 'Saved. Now add the webhook address below in your Paystack dashboard.';
					} elseif ( '' !== $key ) {
						$msg = 'That does not look like a Paystack secret key. It starts with sk_test_ or sk_live_.';
					}
				}
				$secret = banks_core_paystack_secret();
				$mode   = 0 === strpos( $secret, 'sk_live_' ) ? 'LIVE (real money)' : ( 0 === strpos( $secret, 'sk_test_' ) ? 'TEST (no real money)' : 'not set' );
				$offer  = banks_core_santa_offer();
				echo '<div class="wrap"><h1>Payments</h1>';
				if ( $msg ) {
					echo '<div class="notice notice-info"><p>' . esc_html( $msg ) . '</p></div>';
				}
				echo '<p>The Christmas deposit (' . esc_html( banks_core_naira( $offer['deposit'] ) ) . ') is paid through Paystack. Status: <strong>' . esc_html( $mode ) . '</strong>' . ( $secret ? ' (key ending ' . esc_html( substr( $secret, -4 ) ) . ')' : '' ) . '.</p>';
				echo '<form method="post">';
				wp_nonce_field( 'banks_payments' );
				echo '<table class="form-table"><tr><th><label for="bps">Paystack secret key</label></th><td><input id="bps" name="banks_paystack_secret" type="password" class="regular-text" autocomplete="off" placeholder="sk_test_... or sk_live_...">';
				echo '<p class="description">Paste it here yourself. It is stored on this site only and never shown again. A key in wp-config.php (BANKS_PAYSTACK_SECRET) overrides this one.</p>';
				echo '<p><label><input type="checkbox" name="banks_paystack_clear" value="1"> Remove the saved key</label></p></td></tr>';
				echo '<tr><th>Webhook URL</th><td><code>' . esc_html( rest_url( 'banks/v1/paystack' ) ) . '</code><p class="description">In Paystack: Settings, API Keys &amp; Webhooks, paste this as the Webhook URL (use the test or live tab that matches your key).</p></td></tr></table>';
				echo '<p><button class="button button-primary" name="banks_paystack_save" value="1">Save</button></p></form></div>';
			}
		);
	}
);
