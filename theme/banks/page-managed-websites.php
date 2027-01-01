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
$b_up    = banks_managed_upfront();
$b_words = array( 1 => 'one', 2 => 'two', 3 => 'three' );
$b_two   = isset( $b_words[ $b_up ] ) ? $b_words[ $b_up ] : (string) $b_up;
$b_sites = array_filter( $b_plans, function ( $p ) { return empty( $p['products'] ); } );
$b_shops = array_diff_key( $b_plans, $b_sites );

// Which plan is chosen: what was posted, then the link that led here (?plan=business), then one page.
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
	array( 'Layout', 'Day one: your payment, agreement and brief are in, so we plan the page.' ),
	array( 'Your look', 'Your colours, your name, your words.' ),
	array( 'Your work', 'Day two: photos and services go in.' ),
	array( 'You check', 'You ask for changes on a private link.' ),
	array( 'Live', 'It goes on your domain. Your months start.' ),
);

$b_both = array(
	array( 'Hosting and SSL', 'The site stays online and shows as secure.' ),
	array( 'A .com.ng web address', 'Registered in your name, and renewed while you subscribe.' ),
	array( 'Maintenance and backups', 'Updates and copies are our job, every month.' ),
	array( 'One round of changes', 'You see it on a private link and tell us what to fix before launch.' ),
);

$b_steps = array(
	array( 'You book', 'Choose a website, tell us about the business and pay for your first ' . $b_two . ' months through Paystack. That holds your place.', 'Today' ),
	array( 'You sign and send', 'We email you a login to Project Desk, our client portal. Sign the agreement there and upload your logo, photos and text.', 'As soon as you’re ready' ),
	array( 'We build, you check', 'You get a private link to the finished site and one round of changes.', 'From ' . min( wp_list_pluck( $b_plans, 'days' ) ) . ' working days' ),
	array( 'It goes live', 'You approve it, we put it on your domain, and the ' . $b_two . ' months you paid for start that day.', 'Month one, day one' ),
);

$b_late = array(
	array( 'First ' . $b_grace . ' days', 'Nothing changes. The site stays up and we send you a reminder with the payment link.' ),
	array( 'After ' . $b_grace . ' days', 'The website pauses. Visitors see a short “temporarily unavailable” page. Your domain, email and files are not touched.' ),
	array( 'When you pay', 'It comes back on by itself once Paystack confirms the payment, and your next month runs from that day.' ),
);

$b_in_plan = array( 'New prices or opening hours', 'A fresh photo or banner', 'A holiday notice', 'A new testimonial', 'Corrected or updated text' );
$b_quoted  = array( 'A .com, .org or other web address', 'Extra pages', 'A redesign', 'Business email inboxes', 'Uploading your products for you' );

$b_low  = min( wp_list_pluck( $b_plans, 'price' ) );
$b_high = max( wp_list_pluck( $b_plans, 'price' ) );

$b_versus = array(
	array( 'To start', 'Your first ' . $b_two . ' months, from ' . $b_n( $b_low * $b_up ), 'From ₦380,000, or ₦450,000 for a store' ),
	array( 'After that', 'From ' . $b_n( $b_low ) . ' a month', 'Nothing more for the build' ),
	array( 'Ready in', $b_plans['launch']['days'] . ' working days for one page, ' . $b_plans['business']['days'] . ' for up to five pages, ' . max( wp_list_pluck( $b_plans, 'days' ) ) . ' for a store', 'It depends on the features you need. We agree the date with you before we start' ),
	array( 'Size', 'Up to five pages, or a store of up to 100 products', 'Planned around your business' ),
	array( 'The words', 'Built from your brief and the text you send', 'We write every word' ),
	array( 'Running it', 'We host it, back it up and make your small edits. It’s all in the monthly price', 'Host it yourself, or pay us a monthly fee to host it, update it and fix anything that breaks' ),
	array( 'Commitment', ucfirst( $b_two ) . ' months, then month by month', 'One month of maintenance after launch. After that, it’s up to you' ),
	array( 'Choose it if', 'You need a proper website now and would rather not pay for it all at once', 'You want to own it outright and build on it for years' ),
);

$b_store_say = implode( ', ', array_map( function ( $p ) use ( $b_n ) { return $b_n( $p['price'] ) . ' a month for ' . lcfirst( $p['range'] ); }, $b_shops ) );
$b_faqs = array(
	array( 'How much does a monthly website cost in Nigeria?', 'At Banks Solutions a one-page website is ' . $b_n( $b_plans['launch']['price'] ) . ' a month and a website with up to five pages is ' . $b_n( $b_plans['business']['price'] ) . ' a month. An online store is ' . $b_store_say . '. You pay for the first ' . $b_two . ' months together to start, then month by month.' ),
	array( 'Why do I pay for ' . $b_two . ' months first?', 'It books your build and is the only entry fee. There is no separate charge for design or setup. The ' . $b_two . ' months don’t start until your site goes live, so you never spend a paid month waiting.' ),
	array( 'Can I have a .com or .org address?', 'Yes, but it isn’t part of the monthly fee. Every plan includes a .com.ng address. If you want a .com, .org or any other ending, you pay for that separately, and we tell you the price before we buy it.' ),
	array( 'How soon will my website be live?', 'Our target is ' . $b_plans['launch']['days'] . ' working days for one page, ' . $b_plans['business']['days'] . ' for up to five pages and 15 for an online store. The count begins when we have your payment, your signed agreement and a complete brief. Missing photos, late approvals or a domain we can’t get into will move the date.' ),
	array( 'Will you charge my card every month?', 'No. Three days before each payment is due we email you an invoice with a Paystack link, and you pay it yourself. We never see or keep your card details.' ),
	array( 'Can I stop?', 'Yes. After your first ' . $b_two . ' months you carry on month by month. If you want to stop, tell us in Project Desk before your next payment and we’ll agree the handover with you. Your .com.ng address is registered in your name.' ),
	array( 'Can I add products to my store myself?', 'Yes. You get your own login to a dashboard where you upload products, change prices and see your orders and sales. We show you how to use it, and we handle the technical part: hosting, updates, backups and payments setup.' ),
	array( 'What if my store grows past its product limit?', 'You move up to the next size and its monthly price. Tell us in Project Desk when you need the room. Above 100 products, we price the store for you.' ),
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
		'start' => $b_n( $b_p['price'] * $b_up ),
		'days'  => $b_p['days'],
		'dates' => $b_cal[ $b_k ],
	);
}
$b_choose = function ( $key ) {
	return add_query_arg( 'plan', $key, banks_main_url( '/managed-websites/' ) ) . '#book';
};
?>
<div class="mw" data-mw="<?php echo esc_attr( wp_json_encode( $b_js ) ); ?>">
<section class="mw-hero p-hero p-show f-current" data-dark data-hero>
	<div class="b-wrap">
		<nav class="p-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( banks_main_url( '/solutions/' ) ); ?>">Solutions</a><span aria-hidden="true">/</span><span aria-current="page">Managed websites</span></nav>
		<h1 class="p-title mw-hero__title">A business website you pay for by the month<span class="s-dot">.</span></h1>
		<div class="mw-hero__row p-un">
			<div class="mw-hero__copy p-un">
				<p class="p-lede">We design it, build it, host it and keep it up to date, from <?php echo esc_html( $b_n( $b_low ) ); ?> a month. Pay for your first <?php echo esc_html( $b_two ); ?> months to start, then carry on month by month. Your months only start counting the day your site goes live.</p>
				<div class="p-actions">
					<a class="b-btn b-btn--signal b-btn--lg" href="#plans" data-magnetic>See prices</a>
					<a class="b-btn b-btn--on b-btn--lg" href="#payments">See when you pay</a>
				</div>
			</div>
			<div class="mw-vis" data-day="5">
				<div class="mw-week">
					<span class="mw-week__dot" aria-hidden="true"></span>
					<ol class="mw-week__list" aria-label="A one-page website, built in two working days">
						<?php foreach ( $b_days as $b_i => $b_d ) : ?>
							<li class="mw-day is-on"><span class="mw-day__in"><b><?php echo 0 === $b_i ? 'Day 1' : ( 2 === $b_i ? 'Day 2' : '&nbsp;' ); ?></b> <?php echo esc_html( $b_d[0] ); ?></span></li>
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
			<h2 class="p-h2" data-split>What do you need?</h2>
			<p>Pick one page, a few pages or an online store. The price you see is what you pay each month, and you pay for the first <?php echo esc_html( $b_two ); ?> months together to start.</p>
		</div>
		<div class="mw-plans__grid">
			<?php
			foreach ( $b_sites as $b_k => $b_p ) :
				$b_dark = 'business' === $b_k;
				?>
				<article class="mw-plan f-<?php echo $b_dark ? 'lagoon' : 'foam'; ?><?php echo $b_k === $b_pick ? ' is-picked' : ''; ?>"<?php echo $b_dark ? ' data-dark' : ''; ?> data-plan-card="<?php echo esc_attr( $b_k ); ?>">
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
					<p class="mw-plan__start">To start: <b><?php echo esc_html( $b_n( $b_p['price'] * $b_up ) ); ?></b> for your first <?php echo esc_html( $b_two ); ?> months</p>
					<ul class="mw-plan__list">
						<?php foreach ( $b_p['has'] as $b_h ) : ?>
							<li><?php echo esc_html( $b_h ); ?></li>
						<?php endforeach; ?>
						<li>Target: live in <?php echo esc_html( $b_p['days'] ); ?> working days</li>
					</ul>
					<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b_choose( $b_k ) ); ?>" data-choose="<?php echo esc_attr( $b_k ); ?>" data-magnetic><?php echo esc_html( $b_p['choose'] ); ?></a>
				</article>
			<?php endforeach; ?>

			<?php if ( $b_shops ) : ?>
				<article class="mw-plan mw-shop f-soft" id="stores">
					<div class="mw-plan__top">
						<h3>Online store</h3>
						<p>Customers choose a product and pay you online. You manage it from your own dashboard. The price depends on how many products you sell.</p>
					</div>
					<ul class="mw-shop__sizes">
						<?php foreach ( $b_shops as $b_k => $b_p ) : ?>
							<li class="mw-size">
								<span class="mw-shelf" aria-hidden="true"><?php echo str_repeat( '<i></i>', (int) $b_p['products'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup. ?></span>
								<h4><?php echo esc_html( $b_p['range'] ); ?></h4>
								<p class="mw-plan__price"><strong><?php echo esc_html( $b_n( $b_p['price'] ) ); ?></strong> a month</p>
								<p class="mw-plan__start">To start: <b><?php echo esc_html( $b_n( $b_p['price'] * $b_up ) ); ?></b> for your first <?php echo esc_html( $b_two ); ?> months</p>
								<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b_choose( $b_k ) ); ?>" data-choose="<?php echo esc_attr( $b_k ); ?>" aria-label="<?php echo esc_attr( 'Choose the store for ' . lcfirst( $b_p['range'] ) ); ?>" data-magnetic>Choose this store</a>
							</li>
						<?php endforeach; ?>
					</ul>
					<div class="mw-shop__who">
						<div>
							<h4>You run the shop</h4>
							<p>You get your own login and dashboard. We show you how to use it.</p>
							<ul class="mw-tick">
								<li>Upload new products and photos</li>
								<li>Change prices and stock</li>
								<li>See each order as it comes in</li>
								<li>Check your sales and how the store is doing</li>
							</ul>
						</div>
						<div>
							<h4>We handle the technical part</h4>
							<p>You never have to touch it. Live in about <?php echo esc_html( reset( $b_shops )['days'] ); ?> working days.</p>
							<ul class="mw-tick">
								<li>Building and setting up the store</li>
								<li>Online payments, paid into your account</li>
								<li>Delivery or pickup rules</li>
								<li>Hosting, updates, backups and up to 90 minutes of small edits a month</li>
							</ul>
						</div>
					</div>
				</article>
			<?php endif; ?>
		</div>

		<div class="mw-web">
			<h3 class="mw-both__title">Your web address</h3>
			<div class="mw-web__row">
				<p class="mw-web__one f-foam"><b>yourbusiness<em>.com.ng</em></b><strong>In your monthly fee</strong>Registered in your name, and we renew it while you subscribe.</p>
				<p class="mw-web__one mw-web__one--own"><b>yourbusiness<em>.com</em></b><strong>You pay for this separately</strong>The same goes for .org and every other ending. We tell you the price before we buy it.</p>
			</div>
		</div>

		<div class="mw-both">
			<h3 class="mw-both__title">Every plan includes</h3>
			<ul class="mw-both__list">
				<?php foreach ( $b_both as $b_b ) : ?>
					<li><strong><?php echo esc_html( $b_b[0] ); ?></strong> <?php echo esc_html( $b_b[1] ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<ul class="p-rows mw-else">
			<li class="p-row"><a class="p-row__in" href="<?php echo esc_url( $b_start ); ?>"><span class="p-row__name">Need something bigger?</span><span class="p-row__text">More than five pages, more than 100 products, bookings or customer logins are a project of their own. Send a short brief and we’ll price it.</span><span class="p-row__go" aria-hidden="true"></span></a></li>
		</ul>
	</div>
</section>

<section class="mw-steps f-soft">
	<div class="b-wrap">
		<div class="p-head">
			<h2 class="p-h2" data-split>What happens after you book.</h2>
			<p>You do the first two steps. We do the rest, and you can follow all of it in Project Desk.</p>
		</div>
		<?php get_template_part( 'template-parts/steps', null, array( 'steps' => $b_steps ) ); ?>
	</div>
</section>

<section class="mw-money f-lagoon" id="payments" data-dark>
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
					<strong class="mw-pay__sum" data-mw-start><?php echo esc_html( $b_n( $b_now['price'] * $b_up ) ); ?></strong>
					<span class="mw-pay__why">Pays for your first <?php echo esc_html( $b_two ); ?> months</span>
				</li>
				<li class="mw-pay mw-pay--build">
					<span class="mw-pay__block"><b>Build</b></span>
					<span class="mw-pay__date"><span data-mw-days><?php echo esc_html( $b_now['days'] ); ?></span> working days</span>
					<strong class="mw-pay__sum">₦0</strong>
					<span class="mw-pay__why">Your months haven’t started</span>
				</li>
				<?php foreach ( $b_dates['months'] as $b_i => $b_d ) : ?>
					<li class="mw-pay mw-pay--month<?php echo $b_i < $b_up ? ' mw-pay--paid' : ''; ?>">
						<span class="mw-pay__block"><b><?php echo $b_i ? '' : 'Live '; ?><span class="b-sr">Month </span><i><?php echo esc_html( $b_i + 1 ); ?></i></b></span>
						<span class="mw-pay__date" data-mw-month="<?php echo esc_attr( $b_i ); ?>"><?php echo esc_html( $b_d ); ?></span>
						<?php if ( $b_i >= $b_up ) : ?>
							<strong class="mw-pay__sum" data-mw-price><?php echo esc_html( $b_n( $b_now['price'] ) ); ?></strong>
						<?php else : ?>
							<strong class="mw-pay__sum">Paid</strong>
							<?php if ( ! $b_i ) : ?><span class="mw-pay__why">Month one starts here</span><?php endif; ?>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
		<p class="mw-money__sum">You pay <strong data-mw-start><?php echo esc_html( $b_n( $b_now['price'] * $b_up ) ); ?></strong> to start. From <span data-mw-month="<?php echo esc_attr( $b_up ); ?>"><?php echo esc_html( $b_dates['months'][ $b_up ] ); ?></span> it’s <strong data-mw-price><?php echo esc_html( $b_n( $b_now['price'] ) ); ?></strong> on the same date each month, for as long as you want the website.</p>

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
			<p>Send a change through Project Desk whenever you need one. One-page websites get up to 30 minutes of edits a month, five-page websites 60 and online stores 90.</p>
		</div>
		<div class="mw-edits__grid">
			<div class="mw-edits__col f-foam">
				<h3>In your plan</h3>
				<ul class="mw-tick"><?php foreach ( $b_in_plan as $b_l ) : ?><li><?php echo esc_html( $b_l ); ?></li><?php endforeach; ?></ul>
			</div>
			<div class="mw-edits__col f-ink" data-dark>
				<h3>Priced separately</h3>
				<ul class="mw-tag"><?php foreach ( $b_quoted as $b_l ) : ?><li><?php echo esc_html( $b_l ); ?></li><?php endforeach; ?></ul>
			</div>
		</div>
	</div>
</section>

<section class="mw-versus">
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

<section class="s-cta mw-book" id="book">
	<div class="b-wrap s-cta__inner mw-book__grid">
		<div class="mw-book__say">
			<h2 class="s-cta__title">Book your build<span class="s-dot">.</span></h2>
			<dl class="mw-sum">
				<div><dt>Your website</dt><dd data-mw-name><?php echo esc_html( $b_now['name'] ); ?></dd></div>
				<div><dt><?php echo $b_pay ? 'You pay now' : 'To start, before we build'; ?></dt><dd><span data-mw-start><?php echo esc_html( $b_n( $b_now['price'] * $b_up ) ); ?></span> for your first <?php echo esc_html( $b_two ); ?> months</dd></div>
				<div><dt>After that</dt><dd><span data-mw-price><?php echo esc_html( $b_n( $b_now['price'] ) ); ?></span> a month, starting <?php echo esc_html( $b_two ); ?> months after you go live</dd></div>
				<div><dt>Live in</dt><dd><span data-mw-days><?php echo esc_html( $b_now['days'] ); ?></span> working days, once your payment, agreement and brief are in</dd></div>
			</dl>
		</div>

		<div class="mw-card">
			<?php if ( $b_ref ) : ?>
				<div class="mw-done" role="status">
					<h3>Request received.</h3>
					<p>Your reference is <strong><?php echo esc_html( $b_ref ); ?></strong>, and we’ve emailed you a copy. Within two working days we’ll reply with your agreement and how to pay for your first <?php echo esc_html( $b_two ); ?> months.</p>
				</div>
			<?php elseif ( ! $b_pay && ! $b_brief ) : ?>
				<div class="mw-done">
					<h3>Booking is offline for a moment.</h3>
					<p>Email <a href="<?php echo esc_url( 'mailto:' . $b_mail ); ?>"><?php echo esc_html( $b_mail ); ?></a> with your business name and the website you want, and we’ll reply within two working days.</p>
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
						<legend>Which website?</legend>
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
						<label class="mw-field"><span>Web address you’d like <em>a .com.ng is included, others cost extra</em></span><input type="text" maxlength="120" autocapitalize="off" spellcheck="false" data-part="Web address we would like" placeholder="yourbusiness.com.ng"></label>
					</template>

					<?php if ( $b_pay ) : ?>
						<label class="mw-check"><input type="checkbox" name="terms" value="yes" required<?php checked( $b_in['terms'] ?? '', 'yes' ); ?>><span>I agree to pay for my first <?php echo esc_html( $b_two ); ?> months now and then month by month, and I understand the website pauses if a payment is more than <?php echo esc_html( $b_grace ); ?> days late.</span></label>
						<details class="mw-terms">
							<summary>Read the full terms</summary>
							<?php foreach ( pd_managed_plans() as $b_k => $b_p ) : ?>
								<div data-terms="<?php echo esc_attr( $b_k ); ?>"><?php echo wp_kses_post( wpautop( esc_html( pd_managed_terms( $b_p ) ) ) ); ?></div>
							<?php endforeach; ?>
						</details>
						<button class="b-btn b-btn--signal b-btn--lg mw-send" type="submit">Pay <span data-mw-start><?php echo esc_html( $b_n( $b_now['price'] * $b_up ) ); ?></span> with Paystack</button>
						<p class="mw-form__after">Next you’ll go to Paystack to pay securely. Then check your email for your Project Desk login.</p>
					<?php else : ?>
						<label class="mw-check"><input type="checkbox" name="consent" value="1" required><span>Banks Solutions may use these details to reply to me. We never sell them.</span></label>
						<button class="b-btn b-btn--signal b-btn--lg mw-send" type="submit">Request this website</button>
						<p class="mw-form__after">You pay nothing today. Within two working days we’ll send your agreement and how to pay for your first <?php echo esc_html( $b_two ); ?> months.</p>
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
				'description' => 'Banks Solutions designs, builds, hosts and maintains business websites and online stores for a monthly fee. Customers pay for the first ' . $b_two . ' months to start, then month by month. The paid months start when the site goes live.',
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
