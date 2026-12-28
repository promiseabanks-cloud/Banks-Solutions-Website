<?php
/**
 * Managed websites (/managed-websites/): what the page needs from Project Desk, which owns the
 * plans, prices and payments. The words that sell each plan live here.
 *
 * @package Banks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Plans on sale, keyed as Project Desk keys them. Prices and launch targets come from Project Desk;
 * the figures here only stand in when it is off.
 *
 * @return array[]
 */
function banks_managed_plans() {
	$plans = array(
		'launch'   => array(
			'name'  => 'Launch Website',
			'short' => 'Launch',
			'price' => 19900,
			'days'  => 5,
			'pages' => 1,
			'line'  => 'One page that says what you do and gets people to contact you.',
			'has'   => array( 'One page, made for phones first', 'An enquiry form that comes to you', 'A WhatsApp link', 'Up to 30 minutes of small edits a month', 'Target: live in 5 working days' ),
		),
		'business' => array(
			'name'  => 'Business Website',
			'short' => 'Business',
			'price' => 29900,
			'days'  => 10,
			'pages' => 5,
			'line'  => 'Up to five pages, so each service gets explained properly.',
			'has'   => array( 'Up to five pages, made for phones first', 'An enquiry form that comes to you', 'Visitor numbers and a basic Google search setup', 'Up to 60 minutes of small edits a month', 'Target: live in 10 working days' ),
		),
		'store'    => array(
			'name'  => 'Managed Online Store',
			'short' => 'Store',
			'price' => 54900,
			'days'  => 15,
			'pages' => 5,
			'line'  => 'A shop that takes payments, set up and looked after for you.',
			'has'   => array( 'Up to 20 products to start', 'One payment gateway, paid into your account', 'Delivery or pickup rules, and training', 'Up to 90 minutes of small edits a month', 'Target: live in 15 working days' ),
		),
	);
	$desk  = function_exists( 'pd_managed_plans' ) ? pd_managed_plans() : null;
	if ( ! $desk ) {
		unset( $plans['store'] ); // Not open during the pilot.
		return $plans;
	}
	$plans = array_intersect_key( $plans, $desk );
	foreach ( $plans as $key => $plan ) {
		$plans[ $key ]['name']  = $desk[ $key ][0];
		$plans[ $key ]['price'] = (int) round( $desk[ $key ][1] / 100 );
		$plans[ $key ]['days']  = (int) $desk[ $key ][2];
		$plans[ $key ]['has'][4] = sprintf( 'Target: live in %d working days', $desk[ $key ][2] );
	}
	return $plans;
}

/**
 * Whether this visitor gets the Paystack checkout. Customers do once Project Desk holds a live key;
 * with a test key only signed-in editors do, so a trial run never reaches the public.
 */
function banks_managed_checkout_open() {
	if ( ! function_exists( 'pd_managed_live' ) || ! pd_managed_enabled() ) {
		return false;
	}
	return pd_managed_live() || current_user_can( 'edit_pages' );
}

/**
 * Example dates for someone who books and signs today: the launch target, then the same day of each
 * month, held to the last day of shorter months as Project Desk bills it.
 *
 * @param int $days Working days to launch.
 * @return array { book: string, months: string[] } Six months, ready to print.
 */
function banks_managed_calendar( $days ) {
	$today = new DateTimeImmutable( 'today', new DateTimeZone( 'Africa/Lagos' ) );
	$live  = $today->modify( '+' . (int) $days . ' weekdays' );
	$out   = array();
	for ( $i = 0; $i < 6; $i++ ) {
		$month = $live->modify( 'first day of this month' )->modify( '+' . $i . ' months' );
		$date  = $month->setDate( (int) $month->format( 'Y' ), (int) $month->format( 'n' ), min( (int) $live->format( 'j' ), (int) $month->format( 't' ) ) );
		$out[] = $date->format( 'j M' );
	}
	return array(
		'book'   => $today->format( 'j M' ) . ', today',
		'months' => $out,
	);
}
