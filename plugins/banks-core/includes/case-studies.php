<?php
/**
 * The written case studies behind /work/<project>/: the problem, what was built, how a day runs
 * and the numbers. Kept here, not in the theme, because it is business content. A project is
 * matched by its live domain, so the text follows the project even if its slug changes.
 *
 * Only facts that can be shown go in. A number is something countable in the system itself; a
 * client result is added only once the client has confirmed it.
 *
 * Shape of one study:
 *   lede     One sentence under the name.
 *   numbers  [ [ value, suffix, label ], ... ] (value counts up).
 *   problem  [ heading, intro, [ [ title, text ], ... ] ].
 *   build    [ heading, intro, [ [ title, text, visual, [ rows ] ], ... ] ].
 *            visual: receipt (rows are label/value), tracker or stepper (rows are step names).
 *   day      [ heading, [ [ time, title, text ], ... ] ].
 *   stack    [ label, ... ].
 *   close    [ heading, text ].
 *
 * @package Banks_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The written study for a project, or null when there is none yet.
 *
 * @param string $domain The project's live domain, without www.
 * @return array|null
 */
function banks_core_case_study( $domain ) {
	$all = banks_core_case_studies();
	return isset( $all[ $domain ] ) ? $all[ $domain ] : null;
}

/** Every written study, keyed by domain. */
function banks_core_case_studies() {
	return array(
		'1904solutions.com' => array(
			'lede'    => 'A car wash on Iju Road that became a cafe, a children’s book and a farm on the way, all running on one system we built around how the business really works.',
			'numbers' => array(
				array( 3, '', 'businesses live on one account' ),
				array( 4, '', 'sites in one connected network' ),
				array( 39, '', 'feature modules in the system' ),
				array( 3, '', 'ways to pay: cash, POS, wallet' ),
			),
			'problem' => array(
				'It started with a notebook.',
				'A busy Lagos car wash runs on small moments: a plate number, a price, a washer, a customer who pays in cash and leaves. When those moments live on paper, the owner finds out what happened a week later, if at all.',
				array(
					array( 'Money you can’t trace', 'Cash in, cash out, no trail. Who washed which car, and who was paid for it, lived in memory.' ),
					array( 'Staff you can’t see', 'Attendance was a signature. Anyone could sign for anyone, from anywhere.' ),
					array( 'Spending without a paper trail', 'Needs were raised by word of mouth. Approval, payment and proof of purchase were three separate conversations.' ),
					array( 'A cafe about to open', 'Orders, a kitchen, riders and desks for co-working would have doubled the confusion on day one.' ),
				),
			),
			'build'   => array(
				'One system. Every counter, screen and phone.',
				'We did not install an off-the-shelf tool and bend the business around it. We wrote the system from how the wash, the cafe and the office actually run, then kept extending it as the business grew.',
				array(
					array(
						'The wash, recorded in seconds',
						'The clerk logs the plate, the vehicle type (sedan, SUV, bus or truck) and the services. The price is worked out, the washer’s share is set, and a wash already logged today for the same plate is flagged before it is charged twice.',
						'receipt',
						array( array( 'Plate', 'LND 204 KJ' ), array( 'Vehicle', 'SUV' ), array( 'Normal wash', '₦2,000' ), array( 'Paid with', 'Wallet' ), array( 'Status', 'Recorded' ) ),
					),
					array(
						'A wallet customers actually use',
						'Customers top up once through Paystack and pay for washes and coffee in seconds. If a charge fails, no wash is marked paid, so the books never say something that did not happen.',
						'receipt',
						array( array( 'Top up', '₦25,000' ), array( 'Wash · SUV', '− ₦2,000' ), array( 'Latte', '− ₦1,800' ), array( 'Balance', '₦21,200' ) ),
					),
					array(
						'The cafe, ordered from the phone',
						'1904 Cafe is its own installable app. Customers pick from a live menu, see how long each item takes, pay from the wallet, and watch the order move from received to ready. The kitchen sees the same order on its own screen.',
						'tracker',
						array( 'Received', 'Preparing', 'Ready to collect' ),
					),
					array(
						'Clock-in that cannot be faked',
						'Workers clock in from their own installable app. They go to the spot they are given, take a live selfie showing the spot sign and a gesture, and the server stamps the time. HR reviews every entry.',
						'tracker',
						array( 'Go to the spot', 'Live selfie', 'Time stamped', 'HR review' ),
					),
					array(
						'Spending with a chain of custody',
						'A department asks, HR vets and raises the requisition, the accountant checks it, the CEO approves, the accountant releases the money, HR buys and sends proof, the accountant closes it. Every step is logged with a name and a time.',
						'stepper',
						array( 'Asked', 'Vetted by HR', 'Checked by accountant', 'Approved by CEO', 'Money released', 'Proof sent and closed' ),
					),
					array(
						'The owner’s view, every day',
						'Sales across the wash and the cafe, expenses, payroll, tax rates and daily totals sit in one finance hub, with edits and refunds flagged for review. It also keeps working when the network drops, then catches up.',
						'receipt',
						array( array( 'Wash sales', 'Live' ), array( 'Cafe sales', 'Live' ), array( 'Expenses', 'Approved only' ), array( 'Edits and refunds', 'Flagged' ), array( 'Offline orders', 'Queued, then synced' ) ),
					),
				),
			),
			'day'     => array(
				'A day on the system',
				array(
					array( 'Morning', 'Staff arrive', 'Each person clocks in at their spot with a live selfie. The HR desk sees who is in before the first car arrives.' ),
					array( 'Midday', 'A car pulls in', 'The clerk logs the plate and services. The customer pays by wallet, POS or cash, and the washer’s share is recorded.' ),
					array( 'Next door', 'A coffee is ordered from the car', 'The order lands on the kitchen screen with a time to make it. The customer is told the moment it is ready.' ),
					array( 'Afternoon', 'The shelf runs low', 'A requisition goes through vetting, approval and payment, and the proof comes back before it is closed.' ),
					array( 'Night', 'The owner checks the day', 'One screen shows what came in, what went out and what needs a second look.' ),
				),
			),
			'stack'   => array( 'WordPress network', 'Custom plugin', 'Paystack payments', 'Installable web apps (PWA)', 'Offline queue', 'Role-based access', 'Receipt printers', 'Chowdeck link' ),
			'close'   => array(
				'A business that can finally see itself.',
				'1904 Solutions is not a website with a booking form. It is the working system of a real business, built by us and extended every few weeks as the business asks for more. That is the kind of partner we are: we stay, and we keep building with you.',
			),
		),
	);
}
