<?php
/*
 * Start a project (/start/): the guided brief every "Start a project" button points to.
 * The theme only draws the form; Banks Core (plugins/banks-core) supplies the questions,
 * validates the answers, saves the brief and sends the emails. With JavaScript the brief runs
 * one step at a time, the wall takes a new colour for each question, and the answers write themselves
 * on a sheet beside it (start.js); without it, every step shows at once and posts normally.
 * Copy: "Banks Solutions website: sitemap and copy" doc.
 */
get_header();

$b_ready = function_exists( 'banks_core_brief_options' );
$b_opts  = $b_ready ? banks_core_brief_options() : array();
// An industry page links here with ?industry=<slug>, so the field is already chosen.
$b_field = isset( $_GET['industry'] ) ? sanitize_key( wp_unslash( $_GET['industry'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
// After a no-JavaScript submit, Banks Core sends the visitor back with ?brief=<ref> or ?brief_error=<code>.
$b_ref   = isset( $_GET['brief'] ) ? sanitize_text_field( wp_unslash( $_GET['brief'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
$b_ref   = preg_match( '/^BS-\d{6}-\d{4,}$/', $b_ref ) ? $b_ref : '';
$b_error = isset( $_GET['brief_error'] ) ? sanitize_key( wp_unslash( $_GET['brief_error'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
// Links from product and solution pages can tick a need in advance: /start/?need=ai.
$b_need  = isset( $_GET['need'] ) ? array_map( 'sanitize_key', explode( ',', sanitize_text_field( wp_unslash( $_GET['need'] ) ) ) ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
$b_mail  = banks_detail( 'email' );

$b_next = array(
	array( 'About 10 minutes', 'You answer six short questions', 'What you need, your business, what is not working, budget, timeline and how to reach you.' ),
	array( 'Within two working days', 'We reply with a proposal', 'What we would build, how long it takes and what it costs. If a smaller fix would do, we say so.' ),
	array( 'When you accept', 'It becomes your project', 'Your brief opens as a project in your client portal, with files, progress and payments in one place.' ),
);

$b_faqs = array(
	array( 'What happens after I send the brief?', 'You get an email with your reference straight away. Within two working days a person at Banks Solutions replies with what we would build, how long it would take and a fixed price, or tells you plainly if a smaller fix would do.' ),
	array( 'Do I need to know exactly what I want?', 'No. Pick "Not sure yet" and describe what is not working. Working out the right fix is our job, and the answer is sometimes smaller than people expect.' ),
	array( 'Why do you ask about budget?', 'So we can suggest something that fits. A budget range lets us tell you what is realistic, and what to leave for later, instead of sending a quote you have to reject.' ),
	array( 'What do you do with my details?', 'We use them only to reply to your brief and prepare a proposal. We do not sell or share them, and you can ask us to delete them at any time by emailing ' . $b_mail . '.' ),
);

// A small flat drawing on each answer: ink, and somewhere in it the dot.
$b_icons = array(
	'website'    => '<path d="M5 5h30a3 3 0 0 1 3 3v24a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3V8a3 3 0 0 1 3-3z"/><path class="w" d="M6 14h28v17H6z"/><path d="M10 18h13v4H10zM10 25h8v3h-8z"/><circle class="d" cx="8" cy="9.500" r="2.500"/>',
	'store'      => '<path d="M6 13h28l2 24H4z"/><path class="l" d="M13 15v-4a7 7 0 0 1 14 0v4"/><circle class="d" cx="20" cy="26" r="5"/>',
	'web-app'    => '<path d="M3 3h15v15H3zM22 22h15v15H22zM3 22h15v15H3z"/><circle class="d" cx="29.500" cy="10.500" r="7.500"/>',
	'automation' => '<path d="M10 17.500h16V9l12 11-12 11v-8.500H10z"/><circle class="d" cx="9" cy="20" r="7"/>',
	'ai'         => '<path d="M5 4h30a3 3 0 0 1 3 3v19a3 3 0 0 1-3 3H20l-9 8v-8H5a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3z"/><path class="w" d="M9 14h5v5H9zM17.500 14h5v5h-5z"/><circle class="d" cx="28.500" cy="16.500" r="3.500"/>',
	'care'       => '<path d="M20 37C6 27 2 20 2 13.500A9.500 9.500 0 0 1 20 9a9.500 9.500 0 0 1 18 4.500C38 20 34 27 20 37z"/><circle class="d" cx="28" cy="14" r="4"/>',
	'seo'        => '<path d="M27 32l5-5 7 7-5 5z"/><circle cx="17" cy="17" r="15"/><circle class="w" cx="17" cy="17" r="10"/><circle class="d" cx="17" cy="17" r="4.500"/>',
	'not-sure'   => '<path class="l" d="M10 13a10 10 0 1 1 14 9c-3 1.500-4 3-4 6"/><circle class="d" cx="20" cy="35.500" r="3.500"/>',
);
// A taller pile for a larger budget.
foreach ( array( 'under-500k', '500k-1m', '1m-3m', '3m-10m', 'over-10m' ) as $b_n => $b_k ) {
	$b_pile = '';
	for ( $b_i = 0; $b_i <= $b_n; $b_i++ ) {
		$b_pile .= '<rect' . ( $b_i === $b_n ? ' class="d"' : '' ) . ' x="5" y="' . ( 32 - 7 * $b_i ) . '" width="30" height="5.500" rx="2.750"/>';
	}
	$b_icons[ $b_k ] = $b_pile;
}
$b_icons['asap']      = '<path d="M23 1L6 23h11l-3 16 18-23H20z"/><circle class="d" cx="34" cy="34" r="5"/>';
$b_icons['month']     = '<path d="M6 6h28a3 3 0 0 1 3 3v26a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V9a3 3 0 0 1 3-3z"/><path d="M10 1h5v9h-5zM25 1h5v9h-5z"/><path class="w" d="M7 16h26v18H7z"/><circle class="d" cx="20" cy="25" r="6"/>';
$b_icons['quarter']   = '<path d="M1 13h11v14H1zM15 13h11v14H15z"/><circle class="d" cx="34" cy="20" r="6"/>';
$b_icons['exploring'] = '<path d="M1 20C9 7 31 7 39 20 31 33 9 33 1 20z"/><circle class="w" cx="20" cy="20" r="8"/><circle class="d" cx="20" cy="20" r="4.500"/>';

/** One answer to pick: its drawing, its words. */
$b_tile = function ( $type, $name, $key, $label, $on = false ) use ( $b_icons ) {
	?>
	<label class="st-tile"><input type="<?php echo esc_attr( $type ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $key ); ?>"<?php checked( $on ); ?><?php echo 'radio' === $type ? ' required' : ''; ?>><span>
	<?php if ( isset( $b_icons[ $key ] ) ) : ?>
		<svg viewBox="0 0 40 40" aria-hidden="true" focusable="false"><?php echo $b_icons[ $key ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup from the list above. ?></svg>
	<?php endif; ?>
	<b><?php echo esc_html( $label ); ?></b></span></label>
	<?php
};

$b_step = function ( $n, $title, $hint ) {
	echo '<legend class="st-step__head"><span class="st-step__n">' . esc_html( 'Question ' . $n . ' of 6' ) . '</span><span class="st-step__title">' . esc_html( $title ) . '</span>';
	if ( $hint ) {
		echo '<span class="st-step__hint">' . esc_html( $hint ) . '</span>';
	}
	echo '</legend>';
};
?>
<section class="st-hero p-hero f-sky" data-hero id="brief">
	<div class="b-wrap st-inner">
		<div class="st-copy">
			<h1 class="p-title st-title">Tell us what you’re building<span class="s-dot">.</span></h1>
			<p class="p-lede">Answer a few questions about your business and what’s not working. It takes about 10 minutes. We reply within two working days with what we’d build, how long it takes and what it costs.</p>
			<div class="st-under">
			<ol class="st-next">
				<?php foreach ( $b_next as $b_i => $b_n ) : ?>
					<li class="st-next__item">
						<span class="st-next__dot" aria-hidden="true"><?php echo esc_html( $b_i + 1 ); ?></span>
						<span class="st-next__when"><?php echo esc_html( $b_n[0] ); ?></span>
						<strong><?php echo esc_html( $b_n[1] ); ?></strong>
						<span class="st-next__text"><?php echo esc_html( $b_n[2] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ol>
			<div class="st-sheet" aria-hidden="true" hidden>
				<p class="st-sheet__head"><b>Your brief</b><span><?php echo esc_html( wp_date( 'j F Y' ) ); ?></span></p>
				<dl>
					<?php
					foreach ( array(
						'needs'    => 'You need',
						'business' => 'For',
						'problem'  => 'The problem',
						'budget'   => 'Budget',
						'timeline' => 'Start',
						'name'     => 'From',
					) as $b_k => $b_l ) :
						?>
						<div data-line="<?php echo esc_attr( $b_k ); ?>" hidden><dt><?php echo esc_html( $b_l ); ?></dt><dd></dd></div>
					<?php endforeach; ?>
				</dl>
			</div>
			</div>
			<p class="st-direct">Rather talk first? Email <a href="<?php echo esc_url( 'mailto:' . $b_mail ); ?>"><?php echo esc_html( $b_mail ); ?></a>.</p>
		</div>

		<div class="st-card">
			<?php if ( $b_ref ) : ?>
				<div class="st-done" role="status">
					<span class="st-done__tick" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7"/></svg></span>
					<h2 class="st-done__title">Brief received.</h2>
					<p>Your reference is <strong class="st-done__ref"><?php echo esc_html( $b_ref ); ?></strong>. We have emailed you a copy.</p>
					<p>Within two working days we’ll reply with what we’d build, how long it takes and what it costs.</p>
				</div>
			<?php elseif ( ! $b_ready ) : ?>
				<div class="st-done">
					<h2 class="st-done__title">The brief is offline for a moment.</h2>
					<p>Tell us what you’re building at <a href="<?php echo esc_url( 'mailto:' . $b_mail ); ?>"><?php echo esc_html( $b_mail ); ?></a>, and we’ll reply within two working days.</p>
				</div>
			<?php else : ?>
				<form class="st-form" method="post" action="<?php echo esc_url( banks_core_brief_action_url() ); ?>" data-rest="<?php echo esc_url( banks_core_brief_rest_url() ); ?>"<?php echo is_user_logged_in() ? ' data-nonce="' . esc_attr( wp_create_nonce( 'wp_rest' ) ) . '"' : ''; ?>>
					<input type="hidden" name="action" value="banks_brief">
					<input type="hidden" name="banks_return" value="<?php echo esc_url( get_permalink() ); ?>">
					<input type="hidden" name="banks_t" value="">
					<div class="st-hp" aria-hidden="true"><label>Leave this empty <input type="text" name="banks_hp" tabindex="-1" autocomplete="off"></label></div>

					<div class="st-bar" aria-hidden="true"><span></span><i></i></div>
					<p class="st-alert" role="alert"<?php echo $b_error ? '' : ' hidden'; ?>><?php echo esc_html( $b_error ? 'Something was missing or went wrong. Please check your answers and send again, or email ' . $b_mail . '.' : '' ); ?></p>

					<div class="st-steps">
						<fieldset class="st-step" data-step="1">
							<?php $b_step( 1, 'What do you need?', 'Pick as many as you like.' ); ?>
							<div class="st-tiles st-tiles--two" data-need="needs">
								<?php foreach ( $b_opts['needs'] as $b_k => $b_l ) : ?>
									<?php $b_tile( 'checkbox', 'needs[]', $b_k, $b_l, in_array( $b_k, $b_need, true ) ); ?>
								<?php endforeach; ?>
							</div>
						</fieldset>

						<fieldset class="st-step" data-step="2">
							<?php $b_step( 2, 'Your business', '' ); ?>
							<label class="st-field"><span>Business name</span><input type="text" name="business" required maxlength="120" autocomplete="organization"></label>
							<label class="st-field st-field--select"><span>Industry</span>
								<select name="industry" required>
									<option value="">Choose one</option>
									<?php foreach ( $b_opts['industry'] as $b_k => $b_l ) : ?>
										<option value="<?php echo esc_attr( $b_k ); ?>"<?php selected( $b_k, $b_field ); ?>><?php echo esc_html( $b_l ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
							<label class="st-field"><span>Current website <em>if you have one</em></span><input type="text" name="website" maxlength="200" placeholder="yourbusiness.com" inputmode="url" autocapitalize="off" spellcheck="false"></label>
						</fieldset>

						<fieldset class="st-step" data-step="3">
							<?php $b_step( 3, 'What’s not working?', 'In your own words. What is slow, broken or missing today?' ); ?>
							<label class="st-field"><span>The problem</span><textarea name="problem" rows="5" required maxlength="4000" placeholder="For example: enquiries come in on WhatsApp and we lose track of who has been quoted."></textarea></label>
							<label class="st-field"><span>What would success look like? <em>optional</em></span><textarea name="success" rows="3" maxlength="2000"></textarea></label>
						</fieldset>

						<fieldset class="st-step" data-step="4">
							<?php $b_step( 4, 'Budget', 'A rough range helps us suggest something that fits.' ); ?>
							<div class="st-tiles st-tiles--two">
								<?php foreach ( $b_opts['budget'] as $b_k => $b_l ) : ?>
									<?php $b_tile( 'radio', 'budget', $b_k, $b_l ); ?>
								<?php endforeach; ?>
							</div>
						</fieldset>

						<fieldset class="st-step" data-step="5">
							<?php $b_step( 5, 'Timeline', 'When would you like to start?' ); ?>
							<div class="st-tiles st-tiles--two">
								<?php foreach ( $b_opts['timeline'] as $b_k => $b_l ) : ?>
									<?php $b_tile( 'radio', 'timeline', $b_k, $b_l ); ?>
								<?php endforeach; ?>
							</div>
						</fieldset>

						<fieldset class="st-step" data-step="6">
							<?php $b_step( 6, 'How do we reach you?', '' ); ?>
							<label class="st-field"><span>Your name</span><input type="text" name="name" required maxlength="100" autocomplete="name"></label>
							<label class="st-field"><span>Email</span><input type="email" name="email" required maxlength="200" autocomplete="email"></label>
							<label class="st-field"><span>Phone or WhatsApp <em>optional</em></span><input type="tel" name="phone" maxlength="30" autocomplete="tel"></label>
							<label class="st-check"><input type="checkbox" name="consent" value="1" required><span>Banks Solutions may use these details to reply to this brief. We never sell them.<?php $b_pp = banks_route( '/privacy-policy/' ); ?><?php if ( $b_pp ) : ?> See our <a href="<?php echo esc_url( $b_pp ); ?>" target="_blank" rel="noopener">privacy policy</a>.<?php endif; ?></span></label>
							<button class="b-btn b-btn--signal b-btn--lg st-send" type="submit" data-magnetic>Send the brief</button>
						</fieldset>
					</div>

					<div class="st-nav" hidden>
						<button class="st-back" type="button">Back</button>
						<button class="b-btn b-btn--signal b-btn--lg st-go" type="button">Next</button>
					</div>
				</form>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="s-faq">
	<div class="b-wrap s-faq__grid">
		<div>
			<h2 data-split>Before you send it.</h2>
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

<script type="application/ld+json">
<?php
echo wp_json_encode(
	array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'       => 'ContactPage',
				'name'        => 'Start a project',
				'url'         => banks_main_url( '/start/' ),
				'description' => 'Answer a few questions about your business and what is not working. Banks Solutions replies within two working days with what it would build, how long it takes and what it costs.',
			),
			array(
				'@type'      => 'FAQPage',
				'mainEntity' => array_map(
					function ( $f ) {
						return array(
							'@type'          => 'Question',
							'name'           => $f[0],
							'acceptedAnswer' => array(
								'@type' => 'Answer',
								'text'  => $f[1],
							),
						);
					},
					$b_faqs
				),
			),
		),
	),
	JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
?>
</script>
<?php
get_footer();
