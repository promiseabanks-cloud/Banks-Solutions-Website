<?php
/*
 * Year-end website offer (/offer/). One goal: a qualified lead (name, WhatsApp, email, what the
 * business does). Built to the landing page framework in docs: headline, sub-headline, hero
 * visual, one button, a short form, three objections answered, plans and proof underneath, and
 * the fine print last. Leads are saved and followed up by Banks Core (includes/offers.php).
 * With JavaScript off the page reads in full and the form posts normally.
 */
get_header();

$b_active = function_exists( 'banks_core_offer_active' ) ? banks_core_offer_active() : true;
$b_ends   = function_exists( 'banks_core_offer_ends' ) ? banks_core_offer_ends() : strtotime( '2026-12-31 23:59:00' );
$b_end_tx = wp_date( 'j F Y', $b_ends );
$b_state  = isset( $_GET['offer_state'] ) ? sanitize_key( wp_unslash( $_GET['offer_state'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
$b_ready  = function_exists( 'banks_core_submit_offer' );
$b_start  = banks_route( '/start/', '/contact/' );

$b_plans = array(
	array( 'starter', 'Starter', '₦200,000', '₦380,000', '47% off', 'Ready in 5 to 7 days', 'The one most businesses need: a fast, clear website that answers customers and gets you found.' ),
	array( 'growth', 'Growth', 'from ₦320,000', 'about ₦550,000', '42% off', 'Ready in about 14 days', 'More pages and features, scoped with you.' ),
	array( 'max', 'Max', 'from ₦550,000', 'from ₦950,000', '42% off', 'Ready in 2 to 3 weeks', 'The full build: larger sites, stores and custom features.' ),
);
$b_incl = array(
	'A fast, mobile-first business website, designed and written for you',
	'A .com.ng domain and hosting for your first year',
	'Your Google Business Profile set up, so people find you on Google and Maps',
	'Entry-level AI search optimisation, so ChatGPT and Gemini can find and cite you',
	'Full access to the Banks Business Engine for 30 days after launch, then its core features stay with your site',
	'30 days of care after launch: updates, backups and fixes',
);
$b_objs = array(
	array( 'Will it work for my business?', 'We have built for 7+ brands in 6 countries, from hotels and law firms to salons, a bank and a foundation, and our Google reviews are from real clients. Tell us what you do on the form, and we will say honestly if a website is not what you need.' ),
	array( 'This sounds too good to be true.', 'The price is lower because this is a year-end offer with limited builds, not because the work is cut down. You see exactly what is included above. You pay a ₦50,000 deposit to start and the rest only when you are happy with the website.' ),
	array( 'How long will it take?', 'The Starter website is ready in 5 to 7 days from when we have your business details, logo and photos. Growth takes about 14 days and Max 2 to 3 weeks. We confirm the date in writing before you pay anything.' ),
);
?>
<section class="of-hero p-hero f-black" data-dark data-hero id="start">
	<div class="b-wrap of-inner">
		<div class="of-copy">
			<p class="of-when"><?php echo $b_active ? esc_html( 'Year-end offer, until ' . $b_end_tx ) : 'Year-end offer, now ended'; ?></p>
			<h1 class="p-title of-title">A website that answers your customers for you<span class="s-dot">.</span></h1>
			<p class="p-lede">Live in 5 to 7 days, with your domain, hosting and Google listing included. Pay a ₦50,000 deposit to start, and the rest only when you love it.</p>
			<p class="of-price">
				<?php if ( $b_active ) : ?>
					<span class="b-sr">Normal price ₦380,000. Offer price ₦200,000.</span>
					<span class="of-price__was" aria-hidden="true">₦380,000</span>
					<span class="of-price__now" aria-hidden="true">₦<span data-from="380000">200,000</span></span>
				<?php else : ?>
					From <span class="of-price__now">₦380,000</span>
				<?php endif; ?>
			</p>
			<?php if ( $b_active ) : ?>
				<p class="of-count" data-ends="<?php echo esc_attr( gmdate( 'c', $b_ends ) ); ?>" aria-live="off">Offer ends <?php echo esc_html( $b_end_tx ); ?></p>
				<p class="of-slots">Limited slots. We only take on as many websites as we can build in 5 to 7 days.</p>
			<?php endif; ?>
			<div class="of-chat" aria-hidden="true">
				<p class="of-msg of-msg--in">Hi, how much for 20 braids and can I book Saturday?</p>
				<p class="of-msg of-msg--out">Hi Ada! 20 braids is ₦25,000. Saturday 2pm is free. Shall I hold it for you?</p>
				<p class="of-msg of-msg--in">Yes please</p>
				<p class="of-msg of-msg--out">Done. You will get a payment link now.</p>
				<p class="of-chat__foot">Example: replied in 4 seconds, at 11:42 pm</p>
			</div>
		</div>
		<div class="of-card">
			<?php if ( 'confirmed' === $b_state ) : ?>
				<div class="of-done">
					<h2>You are in.</h2>
					<p>We have reserved your place and emailed your deposit details. Check your inbox, and spam folder if you do not see it within a few minutes.</p>
				</div>
			<?php elseif ( 'stopped' === $b_state ) : ?>
				<div class="of-done">
					<h2>Done, we will not email you again.</h2>
					<p>If you change your mind, the form is still here.</p>
				</div>
			<?php elseif ( 'sent' === $b_state ) : ?>
				<div class="of-done">
					<h2>Got it.</h2>
					<p>We have emailed you a link. Click it to confirm that you are ready to start, and we will send your deposit details.</p>
				</div>
			<?php elseif ( ! $b_active ) : ?>
				<div class="of-done">
					<h2>This offer has ended.</h2>
					<p>Business websites now start from ₦380,000. Send us a short brief and we will reply within two working days.</p>
					<a class="b-btn b-btn--signal" href="<?php echo esc_url( $b_start ); ?>">Start a project</a>
				</div>
			<?php elseif ( $b_ready ) : ?>
				<h2 class="of-card__title">Start my website</h2>
				<p class="of-card__sub">Four quick details. You pay nothing on this form.</p>
				<p class="of-alert" role="alert" hidden></p>
				<?php if ( 0 === strpos( $b_state, 'error-' ) ) : ?>
					<p class="of-alert" role="alert">Something went wrong. Please check your details and try again, or email <?php echo esc_html( banks_detail( 'email' ) ); ?>.</p>
				<?php endif; ?>
				<form class="of-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-rest="<?php echo esc_url( rest_url( 'banks/v1/offer' ) ); ?>"<?php echo is_user_logged_in() ? ' data-nonce="' . esc_attr( wp_create_nonce( 'wp_rest' ) ) . '"' : ''; ?> novalidate>
					<input type="hidden" name="action" value="banks_offer">
					<input type="hidden" name="banks_t" value="">
					<input type="hidden" name="plan" value="starter">
					<div class="of-hp" aria-hidden="true"><label>Leave this empty <input type="text" name="banks_hp" tabindex="-1" autocomplete="off"></label></div>
					<label class="of-field"><span>Your name</span><input type="text" name="name" autocomplete="name" required></label>
					<label class="of-field"><span>WhatsApp number</span><input type="tel" name="phone" autocomplete="tel" inputmode="tel" placeholder="+234 ..." required></label>
					<label class="of-field"><span>Email</span><input type="email" name="email" autocomplete="email" required></label>
					<label class="of-field"><span>What does your business do?</span><input type="text" name="business" placeholder="e.g. Hair salon in Lekki" required></label>
					<label class="of-check"><input type="checkbox" name="consent" value="1" required><span>I agree that Banks Solutions may contact me about this offer by email and WhatsApp.</span></label>
					<button class="b-btn b-btn--signal b-btn--lg of-send" type="submit" data-magnetic>Start my website</button>
					<p class="of-note">Next you will get an email to confirm. Then a ₦50,000 deposit starts your build.</p>
				</form>
			<?php else : ?>
				<h2 class="of-card__title">Start my website</h2>
				<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b_start ); ?>">Send us a brief</a>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="of-objs">
	<div class="b-wrap">
		<h2 class="p-h2" data-split>The three questions we hear most.</h2>
		<div class="p-cols">
			<?php foreach ( $b_objs as $b_o ) : ?>
				<div class="p-col">
					<h3><?php echo esc_html( $b_o[0] ); ?></h3>
					<p><?php echo esc_html( $b_o[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="of-incl f-silver">
	<div class="b-wrap">
		<div class="p-head">
			<h2 class="p-h2" data-split>Everything to get found and get replies.</h2>
			<p>What the Starter includes. <?php echo $b_active ? 'Normally ₦380,000. For the offer, ₦200,000.' : 'From ₦380,000.'; ?></p>
		</div>
		<ul class="of-incl__list">
			<?php foreach ( $b_incl as $b_i ) : ?>
				<li><span class="of-tick" aria-hidden="true"></span><?php echo esc_html( $b_i ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="of-plans">
	<div class="b-wrap">
		<h2 class="p-h2" data-split>Bigger builds are on offer too.</h2>
		<ul class="of-plans__grid">
			<?php foreach ( $b_plans as $b_k => $b_p ) : ?>
				<?php $b_ground = array( 'black', 'graphite', 'cloud' ); ?>
				<li class="of-plan f-<?php echo esc_attr( $b_ground[ $b_k ] ); ?>"<?php echo 'cloud' === $b_ground[ $b_k ] ? '' : ' data-dark'; ?>>
					<h3><?php echo esc_html( $b_p[1] ); ?></h3>
					<?php $b_show = $b_active ? $b_p[2] : $b_p[3]; ?>
					<p class="of-plan__price"><?php echo 0 === strpos( $b_show, '₦' ) ? '<small>Fixed at</small>' : '<small>' . esc_html( ucfirst( trim( strtok( $b_show, '₦' ) ) ) ) . '</small>'; ?><?php echo esc_html( mb_substr( $b_show, mb_strpos( $b_show, '₦' ) ) ); ?></p>
					<?php if ( $b_active ) : ?>
						<p class="of-plan__was">Normally <s><?php echo esc_html( $b_p[3] ); ?></s>, <?php echo esc_html( $b_p[4] ); ?></p>
					<?php endif; ?>
					<p class="of-plan__when"><?php echo esc_html( $b_p[5] ); ?></p>
					<p><?php echo esc_html( $b_p[6] ); ?></p>
					<?php if ( $b_active ) : ?>
						<a class="b-btn <?php echo 'starter' === $b_p[0] ? 'b-btn--signal' : 'b-btn--on'; ?>" href="#start" data-plan="<?php echo esc_attr( $b_p[0] ); ?>">Choose <?php echo esc_html( $b_p[1] ); ?></a>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php get_template_part( 'template-parts/testimonials' ); ?>

<section class="of-fine">
	<div class="b-wrap of-fine__grid">
		<h2>The small print</h2>
		<ul>
			<li>A ₦50,000 deposit starts your build. You pay the balance when you are happy with the website, before it goes live.</li>
			<li>The domain and hosting are included for your first year. We tell you the renewal cost before you pay the deposit.</li>
			<li>Build time runs from the day we have your business details, logo and photos.</li>
			<li>Business Engine full access runs for 30 days from launch. After that, its core features stay with your website and the rest is optional.</li>
			<li>Slots are limited and offer prices apply to builds confirmed by <?php echo esc_html( $b_end_tx ); ?>, or until the slots are full. Growth and Max are priced from the figures shown and confirmed in writing after a short call.</li>
		</ul>
	</div>
</section>
<?php
get_footer();
