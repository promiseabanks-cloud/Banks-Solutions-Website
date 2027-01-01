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
 * the figures here only stand in when it is off. Stores share one card and differ by product count.
 *
 * @return array[]
 */
function banks_managed_plans() {
	$plans = array(
		'launch'   => array(
			'name'   => 'One-page website',
			'short'  => 'One page',
			'choose' => 'Choose one page',
			'price'  => 19900,
			'days'   => 5,
			'pages'  => 1,
			'line'   => 'Everything about your business on one page that people scroll through: what you do, where you are and how to reach you.',
			'has'    => array( 'One page, made for phones first', 'An enquiry form that comes to you', 'A WhatsApp link', 'Up to 30 minutes of small edits a month' ),
		),
		'business' => array(
			'name'   => 'Website with up to 5 pages',
			'short'  => 'Up to 5 pages',
			'choose' => 'Choose up to 5 pages',
			'price'  => 29900,
			'days'   => 10,
			'pages'  => 5,
			'line'   => 'A menu with separate pages, such as Home, About, Services, Gallery and Contact.',
			'has'    => array( 'Up to five pages, made for phones first', 'An enquiry form that comes to you', 'Visitor numbers and a basic Google search setup', 'Up to 60 minutes of small edits a month' ),
		),
	);
	foreach ( array( array( 20, 'Up to 20 products', 25000 ), array( 50, '21 to 50 products', 40000 ), array( 100, '51 to 100 products', 65000 ) ) as $size ) {
		$plans[ 'store' . $size[0] ] = array(
			'name'     => 'Online store, ' . lcfirst( $size[1] ),
			'short'    => 'Store, ' . lcfirst( $size[1] ),
			'price'    => $size[2],
			'days'     => 15,
			'products' => $size[0],
			'range'    => $size[1],
		);
	}
	$desk = function_exists( 'pd_managed_plans' ) ? pd_managed_plans() : null;
	if ( $desk ) {
		$plans = array_intersect_key( $plans, $desk );
		foreach ( $plans as $key => $plan ) {
			$plans[ $key ]['price'] = (int) round( $desk[ $key ][1] / 100 );
			$plans[ $key ]['days']  = (int) $desk[ $key ][2];
		}
	}
	return $plans;
}

/** Months paid together before the build. Project Desk sets it. */
function banks_managed_upfront() {
	return function_exists( 'pd_managed_upfront_months' ) ? pd_managed_upfront_months() : 2;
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
