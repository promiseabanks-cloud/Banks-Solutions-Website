<?php
/**
 * Project Desk opening: the client's portal on a phone, and the studio's desk behind it. The
 * client approves the design, the project moves on, and the desk hears about it. Visitors can press
 * Approve themselves. Example data. product.js plays it; without it, the design is simply waiting.
 *
 * @package Banks
 */

$b_phases = array(
	array( 'Kick-off', 'done' ),
	array( 'Agreement and deposit', 'done' ),
	array( 'Design', 'now' ),
	array( 'Build', 'next' ),
	array( 'Launch sign-off', 'next' ),
);
?>
<figure class="lv lv--pd" aria-label="An example: a client's project in the Project Desk portal, with the studio's own view behind it">
	<div class="lv-phone">
		<div class="lv-phone__screen">
			<p class="lv-app__hi">Good morning, Adaeze</p>
			<div class="lv-card lv-card--hero">
				<p class="lv-card__title">Oak &amp; Ember website</p>
				<div class="lv-progress" style="--p:.55"><span></span></div>
				<p class="lv-card__meta"><span class="lv-phase__of">Phase 3 of 5</span><span class="lv-pct">55%</span></p>
			</div>
			<ol class="lv-phases">
				<?php foreach ( $b_phases as $b_ph ) : ?>
					<li class="lv-phase lv-phase--<?php echo esc_attr( $b_ph[1] ); ?>"><i aria-hidden="true"></i><?php echo esc_html( $b_ph[0] ); ?></li>
				<?php endforeach; ?>
			</ol>
			<div class="lv-card lv-card--wait">
				<span class="lv-ask">Approve the homepage design</span>
				<span class="lv-btn"><span>Approve</span><span class="lv-tick" aria-hidden="true"></span></span>
				<span class="lv-try" aria-hidden="true" hidden>You try it</span>
			</div>
			<div class="lv-tabs" aria-hidden="true"><span class="is-on">Home</span><span>Projects</span><span>Files</span><span>Pay</span></div>
		</div>
	</div>
	<div class="lv-desk">
		<p class="lv-desk__label">Collected this month</p>
		<p class="lv-desk__big">₦2,450,000</p>
		<div class="lv-mini" aria-hidden="true">
			<?php foreach ( array( 42, 55, 48, 66, 74, 100 ) as $b_h ) : ?>
				<span style="--h:<?php echo esc_attr( $b_h ); ?>%"></span>
			<?php endforeach; ?>
		</div>
		<p class="lv-desk__row"><span>Awaiting your confirmation</span><b class="lv-due">₦350,000</b></p>
		<p class="lv-desk__row"><span class="lv-job">Homepage design</span><b class="lv-news">With the client</b></p>
	</div>
	<span class="lv-ball" aria-hidden="true"></span>
</figure>
