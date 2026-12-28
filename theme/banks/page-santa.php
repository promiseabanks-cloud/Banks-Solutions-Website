<?php
/*
 * Christmas offer (/santa/): half price on every build until 31 December, a real slot counter,
 * a price calculator and a short claim form. Banks Core (includes/santa.php) owns the prices,
 * slots and claims; this template only draws them. The page loads its own CSS/JS pair here, so
 * nothing else in the theme has to know about a seasonal page. With JavaScript off, every card
 * shows its own normal and Christmas price and the form posts normally.
 */

$b_ready = function_exists( 'banks_core_santa_offer' );
$b_offer = $b_ready ? banks_core_santa_offer() : array();
$b_left  = $b_ready ? banks_core_santa_left() : 0;
$b_open  = $b_ready && banks_core_santa_open();
$b_total = $b_ready ? (int) $b_offer['slots'] : 0;
$b_keep  = $b_ready ? ( 100 - (int) $b_offer['discount'] ) / 100 : 1;
$b_mail  = banks_detail( 'email' );
$b_img   = get_template_directory_uri() . '/assets/img/santa/';

// After a no-JavaScript claim, Banks Core sends the visitor back with ?claim=<ref>&slot=<n> or ?claim_error=<code>.
$b_ref   = isset( $_GET['claim'] ) ? sanitize_text_field( wp_unslash( $_GET['claim'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
$b_ref   = preg_match( '/^XM-\d{6}-\d{4,}$/', $b_ref ) ? $b_ref : '';
$b_slot  = isset( $_GET['slot'] ) ? absint( $_GET['slot'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
$b_paid  = $b_ready && function_exists( 'banks_core_santa_return_state' ) ? banks_core_santa_return_state() : '';
$b_error = isset( $_GET['claim_error'] ) ? sanitize_key( wp_unslash( $_GET['claim_error'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.

add_action(
	'wp_enqueue_scripts',
	function () use ( $b_offer, $b_ready ) {
		$uri = get_template_directory_uri() . '/assets/';
		wp_dequeue_style( 'banks-article' );
		wp_enqueue_style( 'banks-scenes', $uri . 'scenes.css', array( 'banks-motion' ), BANKS_VERSION );
		// File times as versions, so a change shows straight away instead of waiting on the theme version.
		$dir = get_template_directory() . '/assets/';
		wp_enqueue_style( 'banks-santa', $uri . 'santa.css', array( 'banks-scenes' ), (string) filemtime( $dir . 'santa.css' ) );
		wp_enqueue_script( 'banks-santa', $uri . 'santa.js', array( 'banks-motion' ), (string) filemtime( $dir . 'santa.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		if ( $b_ready ) {
			wp_add_inline_script(
				'banks-santa',
				'window.BanksSanta=' . wp_json_encode(
					array(
						'packages' => $b_offer['packages'],
						'addons'   => $b_offer['addons'],
						'discount' => (int) $b_offer['discount'],
						'deposit'  => (int) $b_offer['deposit'],
						'slots'    => (int) $b_offer['slots'],
						'rest'     => rest_url( 'banks/v1/santa' ),
						'lead'     => rest_url( 'banks/v1/santa/lead' ),
						// Logged-in visitors (staging, editors) need a REST nonce, or WordPress treats them as logged out.
						'nonce'    => is_user_logged_in() ? wp_create_nonce( 'wp_rest' ) : '',
					)
				) . ';',
				'before'
			);
		}
	},
	20
);
add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'sx-page';
		return $classes;
	}
);

get_header();

$b_naira = function ( $n ) {
	return '₦' . number_format( (float) $n );
};
$b_range = function ( $lo, $hi ) use ( $b_naira ) {
	return $lo === $hi ? $b_naira( $lo ) : $b_naira( $lo ) . '–' . $b_naira( $hi );
};

$b_included = array(
	array( 'Built for phones first', 'Most of your customers will see it on a phone, so that is where we start.' ),
	array( 'An intelligent contact form', 'It asks the right questions and sends every enquiry to your email, so none get lost.' ),
	array( 'An AI assistant', 'It answers common questions about your business, day and night, while you sleep or serve customers.' ),
	array( 'Found on Google and AI search', 'We set up the search basics, so people looking for what you sell can find you.' ),
	array( 'Free hosting for one year', 'We host it for the first 12 months. After that you pay for hosting yearly, and we tell you the cost before you start.' ),
	array( 'Your own back-end, if you want it', 'An easy dashboard made for your business, so you can change prices, photos and text yourself.' ),
);

$b_built = array(
	array( '1904 Solutions', 'A full car wash system with customer wallets, staff accounts and Paystack payments.' ),
	array( 'VVA', 'A journal system built into their website.' ),
	array( 'Kuupsy', 'An AI stylist that helps shoppers pick what to wear. We are building it right now.' ),
	array( 'Banks Business Engine', 'Our own product: customer records, bookings, invoices and AI in one dashboard.' ),
);

$b_faqs = array(
	array( 'Is it really half price?', 'Yes. Every price on this page shows our normal price next to the Christmas price, and you see both before you claim. You pay a ₦50,000 deposit to start and the balance only when you are happy with the work.' ),
	array( 'I don’t have my content ready. Can I still claim?', 'Yes. Claim your slot now so you keep the price. We start building when your text, logo and photos are ready. If you would like us to write or gather the content for you, we tell you the fee first, or you can log in and add it yourself for free.' ),
	array( 'What if I need something that isn’t on the list?', 'Pick “Something else” and tell us in plain words what you want to happen. Custom work is what we do every week. We reply within 24 hours with a price, and the Christmas half price applies to it too.' ),
	array( 'How long will it take?', 'It depends on what you pick, so we confirm a delivery date in writing with your price. Build time starts once we have your content.' ),
);

$b_terms = array(
	'Half price applies to builds claimed on this page by 31 December 2026, 11:59pm Lagos time, or until all ' . $b_total . ' slots are taken, whichever comes first. One slot per business.',
	'Your slot is held when you send the form. To start, you pay a ₦50,000 deposit, which counts towards your total. You pay the balance when you are happy with the work, before it goes live.',
	'Prices for custom solutions are estimates. We confirm a fixed price in writing within 24 hours, and the half price applies to that confirmed price.',
	'Hosting is free for the first 12 months after launch. After that you pay for hosting yearly, at a price we tell you before you start.',
	'The domain name is not included. You buy and own your domain (for example yourbusiness.com.ng), and we connect it for you.',
	'You provide your content: text, logo and photos. If you would like us to write or source it, a fee may apply and we tell you first. You can also log in and add it yourself for free.',
	'Anything new you ask for after we confirm your price is quoted separately.',
);
?>
<section class="sx-hero">
	<span class="sx-bubble sx-bubble--1" aria-hidden="true"></span>
	<span class="sx-bubble sx-bubble--2" aria-hidden="true"></span>
	<span class="sx-bubble sx-bubble--3" aria-hidden="true"></span>
	<div class="b-wrap sx-hero__grid">
		<div class="sx-hero__copy">
			<p class="sx-kicker"><span>Christmas offer</span> ends 31 December</p>
			<h1 class="sx-title">This Christmas, your website is <mark class="sx-pill">half price</mark></h1>
			<p class="sx-lede">A 5-page website for <strong>₦160,000</strong> <s>₦320,000</s>. Stores, bigger sites, web apps and custom solutions are all 50% off too. Hosting’s free for a year, and ₦50,000 gets you started.</p>
			<div class="sx-hero__cta">
				<?php if ( $b_open ) : ?>
					<a class="b-btn b-btn--signal b-btn--lg sx-btn" href="#build" data-magnetic>Work out my price</a>
				<?php else : ?>
					<a class="b-btn b-btn--signal b-btn--lg sx-btn" href="<?php echo esc_url( banks_route( '/start/', '/contact/' ) ); ?>" data-magnetic>Start a project</a>
				<?php endif; ?>
				<a class="sx-link" href="#work">See our work</a>
			</div>
		</div>
		<div class="sx-hero__art">
			<div class="sx-hero__sun" aria-hidden="true"></div>
			<img class="sx-hero__img" src="<?php echo esc_url( $b_img . 'owner-call.webp' ); ?>" width="900" height="1187" alt="A business owner laughing on the phone at her laptop" fetchpriority="high">
			<p class="sx-sticker" aria-hidden="true"><small>now</small><strong>₦160k</strong><s>₦320k</s></p>
			<p class="sx-ping" aria-hidden="true"><span class="sx-ping__icon">₦</span><span><strong>New order from your website</strong><small>Paid online · just now</small></span></p>
		</div>
	</div>
</section>

<div class="sx-ticker" aria-hidden="true">
	<div class="sx-ticker__track">
		<?php for ( $b_i = 0; $b_i < 2; $b_i++ ) : ?>
			<span>50% off every build</span><i>✺</i><span>Free hosting for a year</span><i>✺</i><span>Only <?php echo esc_html( $b_total ); ?> builds</span><i>✺</i><span>Ends 31 December</span><i>✺</i><span>₦50,000 to start</span><i>✺</i>
		<?php endfor; ?>
	</div>
</div>

<?php if ( $b_ready ) : ?>
<section class="sx-slots" data-slots aria-labelledby="sx-slots-title">
	<div class="b-wrap sx-slots__inner">
		<div class="sx-slots__head">
			<h2 class="sx-slots__title" id="sx-slots-title">
				<?php if ( ! $b_open ) : ?>
					That’s a wrap for Christmas.
				<?php elseif ( $b_left > 0 ) : ?>
					<span class="sx-slots__big" data-slots-left><?php echo esc_html( $b_left ); ?></span> of <?php echo esc_html( $b_total ); ?> tickets left. Grab yours.
				<?php else : ?>
					All <?php echo esc_html( $b_total ); ?> tickets are gone.
				<?php endif; ?>
			</h2>
			<p class="sx-slots__note">We only take <?php echo esc_html( $b_total ); ?> builds at this price, so every one gets our full attention. A ticket is stamped the moment someone claims it.</p>
		</div>
		<div class="sx-slots__board">
		<ol class="sx-tickets">
			<?php
			for ( $b_i = 0; $b_i < $b_total; $b_i++ ) :
				$b_taken = $b_i < $b_total - $b_left;
				$b_no    = sprintf( '%02d', $b_i + 1 );
				?>
				<li><a class="sx-ticket<?php echo esc_attr( $b_taken ? ' is-taken' : ( $b_i === $b_total - $b_left ? ' is-next' : '' ) ); ?>" href="#build" data-ticket="<?php echo esc_attr( $b_i + 1 ); ?>"<?php echo $b_taken ? ' aria-disabled="true" tabindex="-1"' : ''; ?> aria-label="<?php echo esc_attr( 'Ticket ' . $b_no . ( $b_taken ? ', taken' : ', open. Claim it' ) ); ?>"><span class="sx-ticket__no"><?php echo esc_html( $b_no ); ?></span><span class="sx-ticket__state"><?php echo $b_taken ? 'Taken' : ( $b_i === $b_total - $b_left ? 'Next' : 'Open' ); ?></span></a></li>
			<?php endfor; ?>
		</ol>
		<p class="sx-slots__hint">Tap an open ticket to claim it. Tickets go out in order, so you get the next free one.</p>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="sx-work" id="work">
	<div class="b-wrap">
		<header class="sx-head sx-head--center" data-reveal>
			<p class="sx-kicker sx-kicker--light"><span>Half price, full finish</span></p>
			<h2 class="sx-h2" data-split>Same team. Same care. Just half the price.</h2>
			<p class="sx-sub">Real sites we’ve built for real clients. Tap a name to look around.</p>
		</header>
		<?php
		$b_sites = array(
			array( 'kuupsy', 'Kuupsy', 'Fashion house', 'kuupsy.com', 'Bridal and couture collections, with consultations booked online.' ),
			array( 'bimbomesele', 'Dr. Bimbo Mesele', 'Coaching', 'bimbomesele.com', 'A personal brand with coaching, speaking and books in one place.' ),
			array( '1904solutions', '1904 Solutions', 'Car wash, cafe and farm', '1904solutions.com', 'Four businesses under one roof, each with its own way in.' ),
			array( 'peakstonelaw', 'Peakstone Law', 'Law firm, Canada', 'peakstonelaw.ca', 'A Calgary law firm, with its services and a consultation one click away.' ),
			array( '67bc', 'Studio67 Academy', 'Film school', '67bc.org', 'A film and TV academy, taking applications online.' ),
		);
		?>
		<div class="sx-show" data-show>
			<ol class="sx-show__tabs" role="list">
				<?php foreach ( $b_sites as $b_k => $b_s ) : ?>
					<li><button class="sx-show__tab<?php echo 0 === $b_k ? ' is-on' : ''; ?>" type="button" data-show-tab="<?php echo esc_attr( $b_k ); ?>"><strong><?php echo esc_html( $b_s[1] ); ?></strong><span><?php echo esc_html( $b_s[2] ); ?></span><i class="sx-show__bar" aria-hidden="true"></i></button></li>
				<?php endforeach; ?>
			</ol>
			<div class="sx-show__stage">
				<?php foreach ( $b_sites as $b_k => $b_s ) : ?>
					<figure class="sx-show__pane<?php echo 0 === $b_k ? ' is-on' : ''; ?>" data-show-pane="<?php echo esc_attr( $b_k ); ?>">
						<div class="sx-browser">
							<p class="sx-browser__bar"><span class="sx-browser__dots" aria-hidden="true"><i></i><i></i><i></i></span><a class="sx-browser__url" href="<?php echo esc_url( 'https://' . $b_s[3] . '/' ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $b_s[3] ); ?> <span aria-hidden="true">↗</span></a></p>
							<img src="<?php echo esc_url( $b_img . 'desk-' . $b_s[0] . '.webp' ); ?>" width="1200" height="750" alt="<?php echo esc_attr( 'The ' . $b_s[1] . ' website on a laptop' ); ?>" loading="lazy" decoding="async">
						</div>
						<div class="sx-show__phone"><img src="<?php echo esc_url( $b_img . 'site-' . $b_s[0] . '.webp' ); ?>" width="360" height="612" alt="<?php echo esc_attr( 'The ' . $b_s[1] . ' website on a phone' ); ?>" loading="lazy" decoding="async"></div>
						<figcaption class="sx-show__cap"><strong><?php echo esc_html( $b_s[1] ); ?></strong> <?php echo esc_html( $b_s[4] ); ?></figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
		<p class="sx-work__more"><a class="b-btn b-btn--lg sx-btn sx-btn--ink" href="<?php echo esc_url( banks_route( '/work/', '/' ) ); ?>">See some of our selected builds <span aria-hidden="true">→</span></a></p>
	</div>
</section>

<?php if ( $b_ready ) : ?>
<section class="sx-build" id="build">
	<div class="b-wrap">
		<header class="sx-head" data-reveal>
			<p class="b-eyebrow">Your Christmas price</p>
			<h2 class="sx-h2" data-split>Pick what you need. See what you save<span class="s-dot">.</span></h2>
			<p class="sx-sub">Every price shows our normal price and the Christmas price side by side. Nothing to pay on this form.</p>
		</header>

		<?php if ( 'paid' === $b_paid ) : ?>
			<div class="sx-done sx-done--static" id="claim" role="status">
				<p class="sx-done__big">Payment received. Thank you!</p>
				<p>Your slot is locked in. We have emailed you the way into your Banks Solutions client portal, where you follow your project and upload your logo, photos and text. Check your inbox (and spam) in the next minute or two.</p>
				<p><a class="b-btn b-btn--lagoon b-btn--lg" href="<?php echo esc_url( function_exists( 'banks_core_portal_url' ) ? banks_core_portal_url() : home_url( '/client/' ) ); ?>">Go to my portal</a></p>
			</div>
		<?php elseif ( 'pending' === $b_paid ) : ?>
			<div class="sx-done sx-done--static" id="claim" role="status">
				<p class="sx-done__big">We are confirming your payment.</p>
				<p>This can take a minute. Once Paystack confirms it, we email you the way into your client portal. If nothing arrives in 10 minutes, reply to your slot email and we will sort it out.</p>
			</div>
		<?php endif; ?>

		<?php if ( $b_ref ) : ?>
			<div class="sx-done sx-done--static" id="claim" role="status">
				<p class="sx-done__big"><?php echo $b_slot ? esc_html( 'Ticket ' . $b_slot . ' is yours!' ) : esc_html( 'You’re on the waiting list.' ); ?></p>
				<p>Your reference is <strong><?php echo esc_html( $b_ref ); ?></strong>. We’ve emailed you a copy<?php echo $b_slot ? ', and your deposit payment link is in that email. Pay it to lock your slot in. Someone from Banks Solutions will also reply within 24 hours with your confirmed price.' : '. Someone from Banks Solutions will reply within 24 hours.'; ?></p>
			</div>
		<?php endif; ?>

		<?php if ( $b_open ) : ?>
		<form class="sx-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-santa novalidate>
			<input type="hidden" name="action" value="banks_santa">
			<input type="hidden" name="banks_t" value="">
			<div class="sx-hp" aria-hidden="true"><label>Leave this empty <input type="text" name="banks_hp" tabindex="-1" autocomplete="off"></label></div>

			<fieldset class="sx-step sx-gate" id="start" data-gate>
				<legend class="sx-step__head"><span class="sx-step__n">1</span> First, who are you?</legend>
				<p class="sx-gate__hi" data-gate-hi></p>
				<p class="sx-gate__note">We save your details straight away, so your Christmas place is kept even if you pause.</p>
				<div class="sx-fields sx-fields--gate">
					<label class="sx-field" data-field="name"><span>Your name</span><input type="text" name="name" autocomplete="name" required></label>
					<label class="sx-field" data-field="email"><span>Email</span><input type="email" name="email" autocomplete="email" required></label>
					<label class="sx-field" data-field="phone"><span>Phone or WhatsApp number</span><input type="tel" name="phone" autocomplete="tel" inputmode="tel" placeholder="+234 ..." required></label>
				</div>
				<p class="sx-error" data-gate-error role="alert" hidden></p>
				<div class="sx-submit"><button class="b-btn b-btn--signal b-btn--lg" type="button" data-gate-next hidden>Next: choose what you need</button></div>
			</fieldset>

			<input type="hidden" name="lead" value="">
			<input type="hidden" name="lk" value="">
			<div class="sx-calc" data-after-gate>
				<div class="sx-calc__pick">
					<fieldset class="sx-step">
						<legend class="sx-step__head"><span class="sx-step__n">2</span> What are we building?</legend>
						<div class="sx-packs">
							<?php
							$b_first = true;
							foreach ( $b_offer['packages'] as $b_key => $b_p ) :
								?>
								<label class="sx-pack sx-pack--<?php echo esc_attr( $b_key ); ?>" data-reveal>
									<input type="radio" name="package" value="<?php echo esc_attr( $b_key ); ?>" <?php checked( $b_first ); ?> required>
									<span class="sx-pack__name"><?php echo esc_html( $b_p['label'] ); ?></span>
									<span class="sx-pack__note"><?php echo esc_html( $b_p['note'] ); ?></span>
									<?php if ( $b_p['price'] ) : ?>
										<span class="sx-pack__price"><s><?php echo esc_html( $b_naira( $b_p['price'] ) ); ?></s> <strong><?php echo esc_html( $b_naira( $b_p['price'] * $b_keep ) ); ?></strong></span>
									<?php else : ?>
										<span class="sx-pack__price"><strong>Priced from what you pick</strong></span>
									<?php endif; ?>
								</label>
								<?php
								$b_first = false;
							endforeach;
							?>
						</div>
					</fieldset>

					<fieldset class="sx-step">
						<legend class="sx-step__head"><span class="sx-step__n">3</span> Need it to do more? <span class="sx-step__hint">Optional. Tap any that fit.</span></legend>
						<div class="sx-chips">
							<?php foreach ( $b_offer['addons'] as $b_key => $b_a ) : ?>
								<label class="sx-chip">
									<input type="checkbox" name="addons[]" value="<?php echo esc_attr( $b_key ); ?>">
									<span class="sx-chip__name"><?php echo esc_html( $b_a[0] ); ?></span>
									<?php if ( $b_a[1] ) : ?>
										<span class="sx-chip__price"><s><?php echo esc_html( $b_range( $b_a[1], $b_a[2] ) ); ?></s> <?php echo esc_html( $b_range( $b_a[1] * $b_keep, $b_a[2] * $b_keep ) ); ?></span>
									<?php else : ?>
										<span class="sx-chip__price">We price it for you</span>
									<?php endif; ?>
								</label>
							<?php endforeach; ?>
						</div>
						<label class="sx-field sx-field--wide" data-field="problem">
							<span>Tell us what you want, in your own words <em class="sx-opt" data-problem-opt>optional</em></span>
							<textarea name="problem" rows="3" maxlength="3000" placeholder="e.g. Customers book appointments on WhatsApp and we keep missing some. I want them to book and pay online."></textarea>
						</label>
						<label class="sx-check sx-check--backend">
							<input type="checkbox" name="backend" value="1">
							<span>I’d like my own easy back-end to update the site myself. <em>Free with the offer.</em></span>
						</label>
					</fieldset>
				</div>

				<aside class="sx-total" aria-live="polite" data-total>
					<p class="sx-total__label">Your Christmas price</p>
					<p class="sx-total__was">Normally <s data-was>—</s></p>
					<p class="sx-total__now" data-now>Pick a package</p>
					<p class="sx-total__save" data-save hidden></p>
					<p class="sx-total__custom" data-custom hidden>Plus what we price from your description. We confirm the final price within 24 hours.</p>
					<ul class="sx-total__list">
						<li><span>Deposit to start</span><strong><?php echo esc_html( $b_naira( $b_offer['deposit'] ) ); ?></strong></li>
						<li><span>Balance</span><strong>When you’re happy</strong></li>
						<li><span>Hosting, first year</span><strong>Free</strong></li>
					</ul>
					<p class="sx-total__nojs">Each card shows its normal price crossed out and the Christmas price beside it.</p>
				</aside>
			</div>

			<fieldset class="sx-step sx-claim" id="claim" data-after-gate>
				<legend class="sx-step__head"><span class="sx-step__n">4</span> <span<?php echo $b_left > 0 ? ' data-claim-title' : ''; ?>><?php echo $b_left > 0 ? esc_html( 'Claim ticket ' . sprintf( '%02d', $b_total - $b_left + 1 ) ) : esc_html( 'Join the waiting list' ); ?></span></legend>
				<div class="sx-fields">
					<label class="sx-field sx-field--wide" data-field="business"><span>Your business, and what it does</span><input type="text" name="business" placeholder="e.g. Adunni Bakes, cakes in Ilorin" required></label>
				</div>
				<label class="sx-check" data-field="consent">
					<input type="checkbox" name="consent" value="1" required>
					<span>I’ve read the <a href="#terms">offer terms</a>, and Banks Solutions may contact me about my build.</span>
				</label>
				<p class="sx-error" data-error role="alert" hidden></p>
				<?php if ( $b_error ) : ?>
					<p class="sx-error" role="alert"><?php echo esc_html( 'missing' === $b_error ? 'A few details were missing. Please fill in every field and try again.' : 'We could not save that. Please try again, or email ' . $b_mail . '.' ); ?></p>
				<?php endif; ?>
				<div class="sx-submit">
					<button class="b-btn b-btn--signal b-btn--lg" type="submit" data-magnetic><?php echo $b_left > 0 ? esc_html( 'Claim my Christmas ticket' ) : esc_html( 'Put me on the waiting list' ); ?></button>
					<p class="sx-submit__note">You pay nothing now. We reply within 24 hours.</p>
				</div>
			</fieldset>
		</form>
		<div class="sx-done" data-done hidden tabindex="-1">
			<p class="sx-done__big" data-done-title></p>
			<p data-done-text></p>
			<p class="sx-done__pay" data-done-pay-wrap hidden><a class="b-btn b-btn--signal b-btn--lg sx-btn" data-done-pay href="#">Pay the <?php echo esc_html( $b_naira( $b_offer['deposit'] ?? 50000 ) ); ?> deposit now</a></p>
		</div>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<section class="sx-incl" id="included">
	<div class="b-wrap">
		<header class="sx-head" data-reveal>
			<p class="b-eyebrow">In every Christmas build</p>
			<h2 class="sx-h2" data-split>The basics are already in the box<span class="s-dot">.</span></h2>
		</header>
		<ul class="sx-gifts">
			<?php foreach ( $b_included as $b_g ) : ?>
				<li class="sx-gift" data-reveal>
					<h3><?php echo esc_html( $b_g[0] ); ?></h3>
					<p><?php echo esc_html( $b_g[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="sx-made" data-dark>
	<div class="b-wrap sx-made__inner">
		<header class="sx-head" data-reveal>
			<p class="b-eyebrow">Custom is our everyday</p>
			<h2 class="sx-h2" data-split>If your business needs it, we’ve probably built something like it<span class="s-dot">.</span></h2>
			<p class="sx-sub">A few things we’ve made recently. None of them came off a shelf.</p>
		</header>
		<ol class="sx-made__list">
			<?php foreach ( $b_built as $b_b ) : ?>
				<li data-reveal><strong><?php echo esc_html( $b_b[0] ); ?></strong><span><?php echo esc_html( $b_b[1] ); ?></span></li>
			<?php endforeach; ?>
		</ol>
		<p class="sx-made__stats" data-reveal><span><strong data-count="9.0" data-decimals="1">9.0</strong> rating from clients</span><span><strong data-count="7">7</strong>+ brands built</span><span><strong data-count="6">6</strong> countries</span></p>
	</div>
</section>

<section class="s-faq sx-faq">
	<div class="b-wrap s-faq__grid">
		<h2 data-split>Fair questions<span class="s-dot">.</span></h2>
		<div>
			<?php foreach ( $b_faqs as $b_q ) : ?>
				<details class="s-qa">
					<summary><?php echo esc_html( $b_q[0] ); ?><span class="s-qa__icon" aria-hidden="true"></span></summary>
					<div class="s-qa__a"><p><?php echo esc_html( $b_q[1] ); ?></p></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="sx-reviews">
	<div class="b-wrap">
		<p class="b-eyebrow">From our Google reviews</p>
		<div class="sx-reviews__grid">
			<figure class="sx-review" data-reveal>
				<blockquote><p>The website they did for me boosted my sales and I got a lot of orders and phone calls as a result of their work.</p></blockquote>
				<figcaption>Helen Osumah</figcaption>
			</figure>
			<figure class="sx-review" data-reveal>
				<blockquote><p>They consistently deliver beyond our expectations and have helped us build not one, but three successful websites, and are currently building the fourth.</p></blockquote>
				<figcaption>Dr. Bimbo Mesele</figcaption>
			</figure>
			<figure class="sx-review" data-reveal>
				<blockquote><p>I love my new website and would easily and gladly recommend its service to anyone wishing to build a website.</p></blockquote>
				<figcaption>Aituaje Aizenobie</figcaption>
			</figure>
		</div>
	</div>
</section>

<section class="sx-terms" id="terms">
	<div class="b-wrap">
		<div class="sx-terms__card">
			<h2>Before you claim: the offer terms</h2>
			<ol>
				<?php foreach ( $b_terms as $b_t ) : ?>
					<li><?php echo esc_html( $b_t ); ?></li>
				<?php endforeach; ?>
			</ol>
			<p class="sx-terms__more">Questions? Email <a href="mailto:<?php echo esc_attr( $b_mail ); ?>"><?php echo esc_html( $b_mail ); ?></a>. Our full <a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>">terms</a> also apply.</p>
		</div>
	</div>
</section>

<section class="s-cta sx-cta" data-dark>
	<div class="b-wrap s-cta__inner">
		<h2 class="s-cta__title" data-split>Start the new year already open for business<span class="s-dot">.</span></h2>
		<p>Half price ends on 31 December, or sooner if the slots run out.</p>
		<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b_open ? '#build' : banks_route( '/start/', '/contact/' ) ); ?>" data-magnetic><?php echo $b_open ? esc_html( 'Work out my price' ) : esc_html( 'Start a project' ); ?></a>
	</div>
</section>
<?php
get_footer();
