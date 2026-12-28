<?php
/*
 * Managed websites (/managed-websites/): a business website paid for by the month.
 *
 * Project Desk owns the plans, prices, terms and payments; this template only presents them. When
 * its checkout is on, Project Desk handles the request and loads this file with $args (what the
 * visitor typed, and any error). Until real payments are on, the form sends a brief through Banks
 * Core instead, so nobody meets a checkout that cannot take their money.
 *
 * Source: "Banks Solutions managed website subscriptions" handoff brief, December 2026.
 */
get_header();

$b_in    = isset( $args['input'] ) && is_array( $args['input'] ) ? $args['input'] : array();
$b_error = isset( $args['error'] ) ? (string) $args['error'] : '';
$b_plans = banks_managed_plans();
$b_pay   = banks_managed_checkout_open();
$b_test  = $b_pay && ! pd_managed_live();
$b_brief = function_exists( 'banks_core_brief_plan' ) && function_exists( 'pd_managed_plans' );
$b_grace = function_exists( 'pd_managed_grace_days' ) ? pd_managed_grace_days() : 5;
$b_mail  = banks_detail( 'email' );
$b_start = banks_route( '/start/', '/contact/' );

// Which plan is chosen: what was posted, then the link that led here (?plan=business), then Launch.
$b_pick = isset( $b_in['plan'] ) ? $b_in['plan'] : ( isset( $_GET['plan'] ) ? sanitize_key( wp_unslash( $_GET['plan'] ) ) : 'launch' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
$b_pick = isset( $b_plans[ $b_pick ] ) ? $b_pick : 'launch';
$b_now  = $b_plans[ $b_pick ];

// After a request without JavaScript, Banks Core sends the visitor back with ?brief=<ref> or ?brief_error=<code>.
$b_ref = isset( $_GET['brief'] ) ? sanitize_text_field( wp_unslash( $_GET['brief'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
$b_ref = preg_match( '/^BS-\d{6}-\d{4,}$/', $b_ref ) ? $b_ref : '';
if ( ! $b_pay && isset( $_GET['brief_error'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
	$b_error = 'Something was missing or went wrong. Please check your answers and send again, or email ' . $b_mail . '.';
}

$b_n = function ( $amount ) {
	return '₦' . number_format( $amount );
};

$b_days = array(
	array( 'Layout', 'Your payment, agreement and brief are in, so we plan the page.' ),
	array( 'Your look', 'Your colours, your name, your words.' ),
	array( 'Your work', 'Photos and services go in.' ),
	array( 'You check', 'You ask for changes on a private link.' ),
	array( 'Live', 'It goes on your domain. Month one starts.' ),
);

$b_both = array(
	array( 'Hosting and SSL', 'The site stays online and shows as secure.', '<path d="M3 4h34v14H3zM3 22h34v14H3z"/><path class="w" d="M9 9h14v4H9zM9 27h14v4H9z"/><circle class="d" cx="30" cy="11" r="3.500"/><circle class="w" cx="30" cy="29" r="3"/>' ),
	array( 'A .com.ng domain', 'Registered in your name, and renewed while you subscribe.', '<circle cx="20" cy="20" r="18"/><path class="w" d="M3 18h34v4H3zM18 3h4v34h-4z"/><path class="l" d="M20 4c-9 9-9 23 0 32 9-9 9-23 0-32z"/><circle class="d" cx="20" cy="20" r="6"/>' ),
	array( 'Maintenance and backups', 'Updates and copies are our job, every month.', '<path d="M20 4a16 16 0 1 1-15 10l5 2a11 11 0 1 0 10-7v6L9 7l11-7z"/><circle class="d" cx="20" cy="20" r="5"/>' ),
	array( 'One round of changes', 'You see it on a private link and tell us what to fix before launch.', '<path d="M27 3l10 10-21 21-12 3 3-12z"/><path class="w" d="M24 9l7 7-2 2-7-7z"/><circle class="d" cx="8" cy="32" r="4"/>' ),
);
// The wall behind a plan where it is booked, and its card.
$b_walls = array(
	'launch'   => 'sky',
	'business' => 'cobalt',
	'store'    => 'coral',
);

$b_steps = array(
	array( 'You book', 'Choose a plan, tell us about the business and pay the first month through Paystack. That holds your place.', 'Today' ),
	array( 'You sign and send', 'We email you a login to Project Desk, our client portal. Sign the agreement there and upload your logo, photos and text.', 'As soon as you’re ready' ),
	array( 'We build, you check', 'You get a private link to the finished site and one round of changes.', 'From 5 working days' ),
	array( 'It goes live', 'You approve it, we put it on your domain, and your first month starts that day.', 'Month one, day one' ),
);

$b_late = array(
	array( 'First ' . $b_grace . ' days', 'Nothing changes. The site stays up and we send you a reminder with the payment link.' ),
	array( 'After ' . $b_grace . ' days', 'The website pauses. Visitors see a short “temporarily unavailable” page. Your domain, email and files are not touched.' ),
	array( 'When you pay', 'It comes back on by itself once Paystack confirms the payment, and your next month runs from that day.' ),
);

$b_in_plan = array( 'New prices or opening hours', 'A fresh photo or banner', 'A holiday notice', 'A new testimonial', 'Corrected or updated text' );
$b_quoted  = array( 'Extra pages', 'A redesign', 'Business email inboxes', 'Premium domain names', 'Connecting other software' );

$b_versus = array(
	array( 'To start', $b_n( $b_plans['launch']['price'] ) . ' or ' . $b_n( $b_plans['business']['price'] ), 'From ₦380,000' ),
	array( 'Ready in', $b_plans['launch']['days'] . ' to ' . $b_plans['business']['days'] . ' working days', 'About 5 weeks' ),
	array( 'Size', 'One to five pages', 'Planned around your business' ),
	array( 'The words', 'Built from your brief and the text you send', 'We write every word' ),
	array( 'Running it', 'Hosting, domain, backups and small edits are in the price', 'Yours to host, with a care plan if you want one' ),
	array( 'Commitment', 'Six months, billed monthly, then month by month', 'None once it’s handed over' ),
	array( 'Choose it if', 'You need a proper website now and would rather not pay for it all at once', 'You want to own it outright and build on it for years' ),
);

$b_faqs = array(
	array( 'How much does a monthly website cost in Nigeria?', 'At Banks Solutions a one-page Launch Website is ' . $b_n( $b_plans['launch']['price'] ) . ' a month and a Business Website of up to five pages is ' . $b_n( $b_plans['business']['price'] ) . ' a month. There is no setup fee. Both include hosting, SSL, a .com.ng domain, maintenance, backups and small edits every month.' ),
	array( 'Do I pay while you’re still building?', 'You pay one month upfront to book the build. That month doesn’t start until your site goes live, so you never spend a paid month waiting. Your second payment is due one month after launch day.' ),
	array( 'How soon will my website be live?', 'Our target is ' . $b_plans['launch']['days'] . ' working days for a Launch Website and ' . $b_plans['business']['days'] . ' for a Business Website. The count begins when we have your payment, your signed agreement and a complete brief. Missing photos, late approvals or a domain we can’t get into will move the date.' ),
	array( 'Will you charge my card every month?', 'No. Three days before each payment is due we email you an invoice with a Paystack link, and you pay it yourself. We never see or keep your card details.' ),
	array( 'Can I stop after six months?', 'Yes. The six months are a minimum, billed monthly. After that you carry on month by month, and if you want to stop, tell us in Project Desk and we’ll agree the handover with you. The domain is registered in your name.' ),
	array( 'I already have a website. Can you look after it?', 'Yes, but not on these plans, which are for sites we build. Tell us about the one you have and we’ll quote for looking after it.' ),
);

// A worked example with real dates: what each payment would be if you booked and signed today.
$b_cal = array();
foreach ( $b_plans as $b_k => $b_p ) {
	$b_cal[ $b_k ] = banks_managed_calendar( $b_p['days'] );
}
$b_dates = $b_cal[ $b_pick ];

$b_js = array();
foreach ( $b_plans as $b_k => $b_p ) {
	$b_js[ $b_k ] = array(
		'name'  => $b_p['name'],
		'price' => $b_n( $b_p['price'] ),
		'six'   => $b_n( $b_p['price'] * 6 ),
		'days'  => $b_p['days'],
		'short' => $b_p['short'],
		'pages' => $b_p['pages'],
		'wall'  => $b_walls[ $b_k ],
		'dates' => $b_cal[ $b_k ],
	);
}
$b_choose = function ( $key ) {
	return add_query_arg( 'plan', $key, banks_main_url( '/managed-websites/' ) ) . '#book';
};
?>
<div class="mw" data-mw="<?php echo esc_attr( wp_json_encode( $b_js ) ); ?>">
<section class="mw-hero p-hero p-show f-silver" data-hero>
	<div class="b-wrap">
		<nav class="p-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( banks_main_url( '/solutions/' ) ); ?>">Solutions</a><span aria-hidden="true">/</span><span aria-current="page">Managed websites</span></nav>
		<h1 class="p-title mw-hero__title">A business website you pay for by the month<span class="s-dot">.</span></h1>
		<div class="mw-hero__row p-un">
			<div class="mw-hero__copy p-un">
				<p class="p-lede">We design it, build it, host it and keep it up to date, from <?php echo esc_html( $b_n( $b_plans['launch']['price'] ) ); ?> a month with no setup fee. You pay one month to book your build, and that month only starts counting the day your site goes live.</p>
				<div class="p-actions">
					<a class="b-btn b-btn--signal b-btn--lg" href="#plans" data-magnetic>Choose a plan</a>
					<a class="b-btn b-btn--on b-btn--lg" href="#payments">See when you pay</a>
				</div>
				<div class="mw-try" hidden>
					<label for="mw-name">See it with your name on it</label>
					<input id="mw-name" type="text" maxlength="36" autocomplete="off" spellcheck="false" placeholder="Business name">
					<div class="mw-try__paint" role="group" aria-label="Colour of the example">
						<?php foreach ( array( 'cobalt', 'coral', 'pine', 'lilac', 'signal' ) as $b_i => $b_c ) : ?>
							<button type="button" class="f-<?php echo esc_attr( $b_c ); ?>" data-paint="<?php echo esc_attr( $b_c ); ?>" aria-pressed="<?php echo $b_i ? 'false' : 'true'; ?>"><span class="b-sr"><?php echo esc_html( ucfirst( 'signal' === $b_c ? 'yellow' : ( 'pine' === $b_c ? 'green' : ( 'cobalt' === $b_c ? 'blue' : $b_c ) ) ) ); ?></span></button>
						<?php endforeach; ?>
					</div>
					<p class="mw-try__note" hidden>An example. We check that the address is free before we register it.</p>
				</div>
			</div>
			<div class="mw-vis" data-day="5">
				<div class="mw-week">
					<span class="mw-week__dot" aria-hidden="true"></span>
					<ol class="mw-week__list" aria-label="A Launch Website, day by day">
						<?php foreach ( $b_days as $b_i => $b_d ) : ?>
							<li class="mw-day is-on"><span class="mw-day__in"><b>Day <?php echo esc_html( $b_i + 1 ); ?></b> <?php echo esc_html( $b_d[0] ); ?></span></li>
						<?php endforeach; ?>
					</ol>
					<p class="mw-week__say" data-say="<?php echo esc_attr( wp_json_encode( wp_list_pluck( $b_days, 1 ) ) ); ?>"><?php echo esc_html( $b_days[4][1] ); ?></p>
				</div>
				<?php get_template_part( 'template-parts/visual', 'managed' ); ?>
			</div>
		</div>
	</div>
</section>

<section class="mw-plans" id="plans">
	<div class="b-wrap">
		<div class="p-head">
			<h2 class="p-h2" data-split>How many pages do you need?</h2>
			<p>Start there. One page is enough to say what you do and get a message. Go for more when each service needs room of its own.</p>
		</div>
		<div class="mw-count" hidden>
			<div class="mw-count__row" role="group" aria-label="How many pages do you need?">
				<?php for ( $b_i = 1; $b_i <= 6; $b_i++ ) : ?>
					<button type="button" data-pages="<?php echo esc_attr( $b_i ); ?>" aria-pressed="false"><?php echo esc_html( 6 === $b_i ? '6+' : $b_i ); ?></button>
				<?php endfor; ?>
			</div>
			<p class="mw-count__say" aria-live="polite">Tap how many you need.</p>
		</div>
		<div class="mw-plans__grid">
			<?php
			foreach ( $b_plans as $b_k => $b_p ) :
				?>
				<article <?php echo banks_field_attr( $b_walls[ $b_k ], 'mw-plan' . ( $b_k === $b_pick ? ' is-picked' : '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?> data-plan-card="<?php echo esc_attr( $b_k ); ?>">
					<div class="mw-plan__top">
						<h3><?php echo esc_html( $b_p['name'] ); ?></h3>
						<p><?php echo esc_html( $b_p['line'] ); ?></p>
					</div>
					<div class="mw-pages mw-pages--<?php echo esc_attr( $b_p['pages'] ); ?>" aria-hidden="true">
						<?php for ( $b_i = 0; $b_i < $b_p['pages']; $b_i++ ) : ?>
							<span class="mw-page"><i></i><i></i><i></i><i></i></span>
						<?php endfor; ?>
					</div>
					<p class="mw-plan__price"><strong><?php echo esc_html( $b_n( $b_p['price'] ) ); ?></strong> a month</p>
					<ul class="mw-plan__list">
						<?php foreach ( $b_p['has'] as $b_h ) : ?>
							<li><?php echo esc_html( $b_h ); ?></li>
						<?php endforeach; ?>
					</ul>
					<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b_choose( $b_k ) ); ?>" data-choose="<?php echo esc_attr( $b_k ); ?>" data-magnetic>Choose <?php echo esc_html( $b_p['short'] ); ?></a>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="mw-both">
			<h3 class="mw-both__title">Every plan includes</h3>
			<ul class="mw-both__list">
				<?php foreach ( $b_both as $b_b ) : ?>
					<li><svg viewBox="0 0 40 40" aria-hidden="true" focusable="false"><?php echo $b_b[2]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup from the list above. ?></svg><strong><?php echo esc_html( $b_b[0] ); ?></strong> <?php echo esc_html( $b_b[1] ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<ul class="p-rows mw-else">
			<?php if ( ! isset( $b_plans['store'] ) ) : ?>
				<li class="p-row" style="<?php echo esc_attr( banks_row_style( 'coral' ) ); ?>"><a class="p-row__in" href="<?php echo esc_url( add_query_arg( 'need', 'store', $b_start ) ); ?>"><span class="p-row__name">Selling online?</span><span class="p-row__text">A Managed Online Store will be ₦54,900 a month, with up to 20 products to start. It isn’t open yet. Tell us what you sell and we’ll let you know when it is.</span><span class="p-row__go" aria-hidden="true"></span></a></li>
			<?php endif; ?>
			<li class="p-row" data-bigger style="<?php echo esc_attr( banks_row_style( 'lilac' ) ); ?>"><a class="p-row__in" href="<?php echo esc_url( $b_start ); ?>"><span class="p-row__name">Need more than five pages?</span><span class="p-row__text">Bookings, customer logins or a bigger site are a project of their own. Send a short brief and we’ll price it.</span><span class="p-row__go" aria-hidden="true"></span></a></li>
		</ul>
	</div>
</section>

<section class="mw-steps f-coral">
	<div class="b-wrap">
		<div class="p-head">
			<h2 class="p-h2" data-split>What happens after you book.</h2>
			<p>You do the first two steps. We do the rest, and you can follow all of it in Project Desk.</p>
		</div>
		<?php get_template_part( 'template-parts/steps', null, array( 'steps' => $b_steps ) ); ?>
	</div>
</section>

<section class="mw-money f-black" id="payments" data-dark>
	<div class="b-wrap">
		<div class="p-head">
			<h2 class="p-h2" data-split>What you pay, and when.</h2>
			<p>Say you book and sign today, and we go live on target. These would be your dates, counting Monday to Friday as working days.</p>
		</div>

		<div class="mw-switch" role="group" aria-label="Show payments for" hidden>
			<?php foreach ( $b_plans as $b_k => $b_p ) : ?>
				<button type="button" data-choose-quiet="<?php echo esc_attr( $b_k ); ?>" aria-pressed="<?php echo $b_k === $b_pick ? 'true' : 'false'; ?>"><?php echo esc_html( $b_p['short'] ); ?></button>
			<?php endforeach; ?>
		</div>

		<div class="mw-rail">
			<ol class="mw-rail__list">
				<li class="mw-pay mw-pay--now">
					<span class="mw-pay__block"><b>Book</b></span>
					<span class="mw-pay__date"><?php echo esc_html( $b_dates['book'] ); ?></span>
					<strong class="mw-pay__sum" data-mw-price><?php echo esc_html( $b_n( $b_now['price'] ) ); ?></strong>
					<span class="mw-pay__why">Pays for month one</span>
				</li>
				<li class="mw-pay mw-pay--build">
					<span class="mw-pay__block"><b>Build</b></span>
					<span class="mw-pay__date"><span data-mw-days><?php echo esc_html( $b_now['days'] ); ?></span> working days</span>
					<strong class="mw-pay__sum">₦0</strong>
					<span class="mw-pay__why">Your month hasn’t started</span>
				</li>
				<?php foreach ( $b_dates['months'] as $b_i => $b_d ) : ?>
					<li class="mw-pay mw-pay--month">
						<span class="mw-pay__block"><b><?php echo $b_i ? '' : 'Live '; ?><span class="b-sr">Month </span><i><?php echo esc_html( $b_i + 1 ); ?></i></b></span>
						<span class="mw-pay__date" data-mw-month="<?php echo esc_attr( $b_i ); ?>"><?php echo esc_html( $b_d ); ?></span>
						<?php if ( $b_i ) : ?>
							<strong class="mw-pay__sum" data-mw-price><?php echo esc_html( $b_n( $b_now['price'] ) ); ?></strong>
						<?php else : ?>
							<strong class="mw-pay__sum">Paid</strong>
							<span class="mw-pay__why">Month one starts here</span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
		<p class="mw-money__sum">Your first six months come to <strong data-mw-six><?php echo esc_html( $b_n( $b_now['price'] * 6 ) ); ?></strong>, in six equal payments. That is the minimum term. After that you carry on month by month, on the same date.</p>

		<div class="mw-late">
			<h3 class="mw-late__title">And if a payment is late?</h3>
			<ul class="p-cols">
				<?php foreach ( $b_late as $b_l ) : ?>
					<li class="p-col"><h4><?php echo esc_html( $b_l[0] ); ?></h4><p><?php echo esc_html( $b_l[1] ); ?></p></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

<section class="mw-edits">
	<div class="b-wrap">
		<div class="p-head">
			<h2 class="p-h2" data-split>Small edits are in.<br>Big jobs get a quote.</h2>
			<p>Send a change through Project Desk whenever you need one. Launch covers up to 30 minutes of edits a month and Business up to 60.</p>
		</div>
		<div class="mw-edits__grid">
			<div class="mw-edits__col f-lilac">
				<h3>In your plan</h3>
				<ul class="mw-tick"><?php foreach ( $b_in_plan as $b_l ) : ?><li><?php echo esc_html( $b_l ); ?></li><?php endforeach; ?></ul>
			</div>
			<div class="mw-edits__col f-black" data-dark>
				<h3>Priced separately</h3>
				<ul class="mw-tag"><?php foreach ( $b_quoted as $b_l ) : ?><li><?php echo esc_html( $b_l ); ?></li><?php endforeach; ?></ul>
			</div>
		</div>
	</div>
</section>

<section class="mw-versus f-silver">
	<div class="b-wrap">
		<div class="p-head">
			<h2 class="p-h2" data-split>Pay monthly, or buy it outright?</h2>
			<p>We do both. Neither is the better deal for everyone, so here they are side by side.</p>
		</div>
		<table class="mw-table">
			<thead><tr><td></td><th scope="col">Monthly plan</th><th scope="col">One-off build</th></tr></thead>
			<tbody>
				<?php foreach ( $b_versus as $b_v ) : ?>
					<tr><th scope="row"><?php echo esc_html( $b_v[0] ); ?></th><td data-col="Monthly plan"><?php echo esc_html( $b_v[1] ); ?></td><td data-col="One-off build"><?php echo esc_html( $b_v[2] ); ?></td></tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<p class="mw-versus__go"><a class="b-more" href="<?php echo esc_url( banks_route( '/solutions/websites/', '/services/' ) ); ?>">See one-off website builds</a></p>
	</div>
</section>

<section class="s-faq">
	<div class="b-wrap s-faq__grid">
		<div>
			<h2 data-split>Before you book.</h2>
		</div>
		<div class="s-faq__list">
			<?php foreach ( $b_faqs as $b_f ) : ?>
				<details class="s-qa">
					<summary><?php echo esc_html( $b_f[0] ); ?><span class="s-qa__icon" aria-hidden="true"></span></summary>
					<div class="s-qa__a"><p><?php echo esc_html( $b_f[1] ); ?></p></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section <?php echo banks_field_attr( $b_walls[ $b_pick ], 'mw-book' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?> id="book">
	<div class="b-wrap mw-book__grid">
		<div class="mw-book__say">
			<h2 class="mw-book__title">Book your build<span class="s-dot">.</span></h2>
			<dl class="mw-sum">
				<div><dt>Your plan</dt><dd data-mw-name><?php echo esc_html( $b_now['name'] ); ?></dd></div>
				<div><dt><?php echo $b_pay ? 'You pay now' : 'First payment, before we build'; ?></dt><dd data-mw-price><?php echo esc_html( $b_n( $b_now['price'] ) ); ?></dd></div>
				<div><dt>Next payment</dt><dd>One month after you go live</dd></div>
				<div><dt>Live in</dt><dd><span data-mw-days><?php echo esc_html( $b_now['days'] ); ?></span> working days, once your payment, agreement and brief are in</dd></div>
			</dl>
		</div>

		<div class="mw-card">
			<?php if ( $b_ref ) : ?>
				<div class="mw-done" role="status">
					<h3>Request received.</h3>
					<p>Your reference is <strong><?php echo esc_html( $b_ref ); ?></strong>, and we’ve emailed you a copy. Within two working days we’ll reply with your agreement and how to pay the first month.</p>
				</div>
			<?php elseif ( ! $b_pay && ! $b_brief ) : ?>
				<div class="mw-done">
					<h3>Booking is offline for a moment.</h3>
					<p>Email <a href="<?php echo esc_url( 'mailto:' . $b_mail ); ?>"><?php echo esc_html( $b_mail ); ?></a> with your business name and the plan you want, and we’ll reply within two working days.</p>
				</div>
			<?php else : ?>
				<?php
				// Same form either way; only the field names and where it goes differ.
				$b_name = $b_pay
					? array( 'company' => 'company', 'contact' => 'contact', 'brief' => 'brief', 'agree' => 'terms' )
					: array( 'company' => 'business', 'contact' => 'name', 'brief' => 'problem', 'agree' => 'consent' );
				?>
				<form class="mw-form" method="post" action="<?php echo esc_url( $b_pay ? banks_main_url( '/managed-websites/#book' ) : banks_core_brief_action_url() ); ?>"<?php if ( ! $b_pay ) : ?> data-rest="<?php echo esc_url( banks_core_brief_rest_url() ); ?>"<?php echo is_user_logged_in() ? ' data-nonce="' . esc_attr( wp_create_nonce( 'wp_rest' ) ) . '"' : ''; ?><?php endif; ?>>
					<?php if ( $b_pay ) : ?>
						<?php wp_nonce_field( 'pd_managed:signup', 'pd_nonce', false ); ?>
						<input type="hidden" name="order" value="<?php echo esc_attr( ! empty( $b_in['order'] ) ? $b_in['order'] : pd_managed_ref() ); ?>">
						<div class="mw-hp" aria-hidden="true"><label>Leave this empty <input type="text" name="company_website_check" tabindex="-1" autocomplete="off"></label></div>
					<?php else : ?>
						<input type="hidden" name="action" value="banks_brief">
						<input type="hidden" name="banks_return" value="<?php echo esc_url( banks_main_url( '/managed-websites/' ) ); ?>">
						<input type="hidden" name="banks_t" value="">
						<input type="hidden" name="needs[]" value="website">
						<div class="mw-hp" aria-hidden="true"><label>Leave this empty <input type="text" name="banks_hp" tabindex="-1" autocomplete="off"></label></div>
					<?php endif; ?>

					<?php if ( $b_test ) : ?>
						<p class="mw-note">Test checkout. Only signed-in staff see this version, and no real money moves.</p>
					<?php endif; ?>
					<p class="mw-alert" role="alert"<?php echo $b_error ? '' : ' hidden'; ?>><?php echo esc_html( $b_error ); ?></p>

					<fieldset class="mw-pick">
						<legend>Your plan</legend>
						<?php foreach ( $b_plans as $b_k => $b_p ) : ?>
							<label class="mw-opt"><input type="radio" name="plan" value="<?php echo esc_attr( $b_k ); ?>"<?php checked( $b_k, $b_pick ); ?> required><span><b><?php echo esc_html( $b_p['short'] ); ?></b> <?php echo esc_html( $b_n( $b_p['price'] ) . ' a month' ); ?></span></label>
						<?php endforeach; ?>
					</fieldset>

					<label class="mw-field"><span>Business name</span><input type="text" name="<?php echo esc_attr( $b_name['company'] ); ?>" required maxlength="120" autocomplete="organization" value="<?php echo esc_attr( $b_in['company'] ?? '' ); ?>"></label>
					<div class="mw-two">
						<label class="mw-field"><span>Your name</span><input type="text" name="<?php echo esc_attr( $b_name['contact'] ); ?>" required maxlength="100" autocomplete="name" value="<?php echo esc_attr( $b_in['contact'] ?? '' ); ?>"></label>
						<label class="mw-field"><span>Email</span><input type="email" name="email" required maxlength="190" autocomplete="email" value="<?php echo esc_attr( $b_in['email'] ?? '' ); ?>"></label>
					</div>

					<label class="mw-field" data-brief><span>About the business</span><textarea name="<?php echo esc_attr( $b_name['brief'] ); ?>" rows="5" required minlength="20" maxlength="2000" placeholder="What you do, where you are, how customers should reach you, and the web address you’d like."><?php echo esc_textarea( $b_in['brief'] ?? '' ); ?></textarea></label>
					<template data-brief-parts>
						<label class="mw-field"><span>What do you do, and who for?</span><textarea rows="3" maxlength="1200" minlength="10" required data-part="What we do" placeholder="We sew bridal and native wear for women in Surulere."></textarea></label>
						<div class="mw-two">
							<label class="mw-field"><span>Where are you?</span><input type="text" maxlength="160" required data-part="Where we are" placeholder="12 Adelabu Street, Surulere"></label>
							<label class="mw-field"><span>How should customers reach you?</span><input type="text" maxlength="200" required data-part="How customers reach us" placeholder="WhatsApp, 0803 000 0000"></label>
						</div>
						<label class="mw-field"><span>Web address you’d like <em>optional</em></span><input type="text" maxlength="120" autocapitalize="off" spellcheck="false" data-part="Web address we would like" placeholder="yourbusiness.com.ng"></label>
					</template>

					<?php if ( $b_pay ) : ?>
						<label class="mw-check"><input type="checkbox" name="terms" value="yes" required<?php checked( $b_in['terms'] ?? '', 'yes' ); ?>><span>I agree to a six-month minimum, billed monthly, and I understand the website pauses if a payment is more than <?php echo esc_html( $b_grace ); ?> days late.</span></label>
						<details class="mw-terms">
							<summary>Read the full terms</summary>
							<?php foreach ( pd_managed_plans() as $b_k => $b_p ) : ?>
								<div data-terms="<?php echo esc_attr( $b_k ); ?>"><?php echo wp_kses_post( wpautop( esc_html( pd_managed_terms( $b_p ) ) ) ); ?></div>
							<?php endforeach; ?>
						</details>
						<button class="b-btn b-btn--signal b-btn--lg mw-send" type="submit">Pay <span data-mw-price><?php echo esc_html( $b_n( $b_now['price'] ) ); ?></span> with Paystack</button>
						<p class="mw-form__after">Next you’ll go to Paystack to pay securely. Then check your email for your Project Desk login.</p>
					<?php else : ?>
						<label class="mw-check"><input type="checkbox" name="consent" value="1" required><span>Banks Solutions may use these details to reply to me. We never sell them.</span></label>
						<button class="b-btn b-btn--signal b-btn--lg mw-send" type="submit">Request this plan</button>
						<p class="mw-form__after">You pay nothing today. Within two working days we’ll send your agreement and how to pay the first month.</p>
					<?php endif; ?>
				</form>
			<?php endif; ?>
		</div>
	</div>
</section>
</div>

<script type="application/ld+json">
<?php
$b_url = banks_main_url( '/managed-websites/' );
echo wp_json_encode(
	array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'       => 'Service',
				'name'        => 'Managed websites',
				'serviceType' => 'Monthly website subscription',
				'description' => 'Banks Solutions designs, builds, hosts and maintains business websites for a monthly fee, with no setup fee. The first paid month starts when the site goes live.',
				'url'         => $b_url,
				'areaServed'  => 'Nigeria',
				'provider'    => array(
					'@type' => 'Organization',
					'name'  => 'Banks Solutions',
					'url'   => banks_main_url( '/' ),
				),
				'offers'      => array_values(
					array_map(
						function ( $p ) use ( $b_url ) {
							return array(
								'@type'              => 'Offer',
								'name'               => $p['name'],
								'url'                => $b_url,
								'priceCurrency'      => 'NGN',
								'price'              => $p['price'],
								'priceSpecification' => array(
									'@type'         => 'UnitPriceSpecification',
									'price'         => $p['price'],
									'priceCurrency' => 'NGN',
									'unitCode'      => 'MON',
								),
							);
						},
						$b_plans
					)
				),
			),
			array(
				'@type'           => 'BreadcrumbList',
				'itemListElement' => array(
					array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => banks_main_url( '/' ) ),
					array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Solutions', 'item' => banks_main_url( '/solutions/' ) ),
					array( '@type' => 'ListItem', 'position' => 3, 'name' => 'Managed websites', 'item' => $b_url ),
				),
			),
			array(
				'@type'      => 'FAQPage',
				'mainEntity' => array_map(
					function ( $f ) {
						return array(
							'@type'          => 'Question',
							'name'           => $f[0],
							'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ),
						);
					},
					$b_faqs
				),
			),
		),
	),
	JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG
);
?>
</script>
<?php
get_footer();
