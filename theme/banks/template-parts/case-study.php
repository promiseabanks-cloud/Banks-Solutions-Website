<?php
/**
 * A written case study, told like a short film: the opening (the name, then the live site playing
 * in a wide frame that opens to the full screen), the moment before, the weight the client carried,
 * the turn, what we built, the site scene by scene, the numbers, the phone, a day in use and what
 * changed. The words come from banks_core_case_study(); case.js adds the motion, and every scene
 * reads in full with JavaScript off and with reduced motion on.
 *
 * Args: item (banks_core_work_item()), study, at (0-based position), count, start (brief URL).
 *
 * @package Banks
 */

$b_item   = $args['item'];
$b_s      = $args['study'];
$b_at     = (int) $args['at'];
$b_count  = max( 1, (int) $args['count'] );
$b_start  = $args['start'];
$b_folder = $b_s['folder'];
$b_still  = $b_item['poster'] ? $b_item['poster'] : banks_core_case_media( $b_folder, 'd1.webp' );
$b_pstill = $b_item['poster_phone'] ? $b_item['poster_phone'] : banks_core_case_media( $b_folder, 'p1.webp' );
$b_meta   = array_filter( array( $b_item['industry'], $b_item['place'], $b_item['year'] ) );
?>
<section class="cx-open" data-dark data-hero>
	<div class="b-wrap cx-open__top">
		<p class="cx-kicker"><a href="<?php echo esc_url( banks_main_url( '/work/' ) ); ?>">Work</a><span aria-hidden="true"> / </span><?php echo esc_html( sprintf( 'Case study %02d of %02d', $b_at + 1, $b_count ) ); ?></p>
		<?php if ( $b_meta ) : ?>
			<p class="cx-kicker cx-kicker--meta"><?php echo esc_html( implode( ' · ', $b_meta ) ); ?></p>
		<?php endif; ?>
	</div>
	<div class="b-wrap cx-open__body">
		<h1 class="cx-name"><?php echo esc_html( $b_item['title'] ); ?></h1>
		<div class="cx-open__row">
			<p class="cx-lede"><?php echo esc_html( $b_s['lede'] ); ?></p>
			<div class="cx-open__act">
				<?php if ( $b_item['url'] ) : ?>
					<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b_item['url'] ); ?>" target="_blank" rel="noopener" data-magnetic>Visit <?php echo esc_html( $b_item['domain'] ); ?><span aria-hidden="true"> ↗</span><span class="b-sr"> (opens in a new tab)</span></a>
				<?php endif; ?>
				<?php if ( ! empty( $b_s['role'] ) ) : ?>
					<ul class="cx-role" aria-label="What we did">
						<?php foreach ( $b_s['role'] as $b_r ) : ?>
							<li><?php echo esc_html( $b_r ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<div class="cx-film" data-film>
		<div class="cx-film__frame">
			<img class="cx-film__still" src="<?php echo esc_url( $b_still ); ?>" alt="<?php echo esc_attr( sprintf( 'The %s website', $b_item['title'] ) ); ?>" width="1280" height="800" fetchpriority="high" decoding="async">
			<?php if ( $b_item['video'] ) : ?>
				<video class="cx-film__vid" muted playsinline loop preload="none" data-src="<?php echo esc_url( $b_item['video'] ); ?>" aria-hidden="true"></video>
			<?php endif; ?>
		</div>
		<div class="cx-film__phone" aria-hidden="true">
			<div class="cx-phone">
				<div class="cx-phone__screen">
					<span class="cx-phone__island"></span>
					<img src="<?php echo esc_url( $b_pstill ); ?>" alt="" width="390" height="844" loading="lazy" decoding="async">
					<?php if ( $b_item['video_phone'] ) : ?>
						<video class="cx-film__vid" muted playsinline loop preload="none" data-src="<?php echo esc_url( $b_item['video_phone'] ); ?>"></video>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php if ( ! empty( $b_s['marquee'] ) ) : ?>
	<div class="cs-marquee" aria-hidden="true">
		<div class="cs-marquee__track">
			<?php for ( $b_rep = 0; $b_rep < 2; $b_rep++ ) : ?>
				<span class="cs-marquee__set"><?php foreach ( $b_s['marquee'] as $b_w ) : ?><span><?php echo esc_html( $b_w ); ?></span><i></i><?php endforeach; ?></span>
			<?php endfor; ?>
		</div>
	</div>
<?php endif; ?>

<?php if ( ! empty( $b_s['scene'] ) ) : ?>
	<section class="cx-scene">
		<div class="b-wrap">
			<p class="b-eyebrow">Before</p>
			<p class="cx-scene__text" data-words><?php echo esc_html( $b_s['scene'] ); ?></p>
		</div>
	</section>
<?php endif; ?>

<section class="cx-weight">
	<div class="b-wrap">
		<div class="cx-weight__head">
			<p class="b-eyebrow">The problem</p>
			<h2 class="cx-h2" data-split><?php echo esc_html( $b_s['problem'][0] ); ?></h2>
			<p class="cx-intro" data-reveal><?php echo esc_html( $b_s['problem'][1] ); ?></p>
		</div>
		<ol class="cx-cards">
			<?php foreach ( $b_s['problem'][2] as $b_i => $b_p ) : ?>
				<li class="cx-card" style="--i:<?php echo esc_attr( $b_i ); ?>">
					<span class="cx-card__n"><i aria-hidden="true"><?php echo esc_html( sprintf( 'Problem %d of %d', $b_i + 1, count( $b_s['problem'][2] ) ) ); ?></i><?php echo esc_html( sprintf( '%02d', $b_i + 1 ) ); ?></span>
					<div class="cx-card__copy"><h3><?php echo esc_html( $b_p[0] ); ?></h3>
					<p><?php echo esc_html( $b_p[1] ); ?></p></div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<?php if ( ! empty( $b_s['turn'] ) ) : ?>
	<section class="cx-turn">
		<div class="b-wrap">
			<p class="cx-turn__text" data-turn><?php echo esc_html( $b_s['turn'] ); ?></p>
		</div>
	</section>
<?php endif; ?>

<section class="cx-build" data-dark>
	<div class="b-wrap">
		<header class="cx-build__head">
			<p class="b-eyebrow">What we built</p>
			<h2 class="cx-h2" data-split><?php echo esc_html( $b_s['build'][0] ); ?></h2>
			<p class="cx-intro" data-reveal><?php echo esc_html( $b_s['build'][1] ); ?></p>
		</header>
		<div class="cx-mods">
			<?php foreach ( $b_s['build'][2] as $b_i => $b_m ) : ?>
				<article class="cx-mod">
					<span class="cx-mod__n" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $b_i + 1 ) ); ?></span>
					<div class="cx-mod__copy">
						<h3><?php echo esc_html( $b_m[0] ); ?></h3>
						<p><?php echo esc_html( $b_m[1] ); ?></p>
					</div>
					<div class="cx-mod__ui" aria-hidden="true">
						<?php if ( 'receipt' === $b_m[2] ) : ?>
							<div class="cs-ui cs-ui--receipt"><b><?php echo esc_html( $b_item['title'] ); ?></b>
								<?php foreach ( $b_m[3] as $b_r ) : ?>
									<p><span><?php echo esc_html( $b_r[0] ); ?></span><span><?php echo esc_html( $b_r[1] ); ?></span></p>
								<?php endforeach; ?>
							</div>
						<?php else : ?>
							<div class="cs-ui cs-ui--<?php echo 'tracker' === $b_m[2] ? 'tracker' : 'stepper'; ?>" data-steps><b><?php echo esc_html( isset( $b_m[4] ) ? $b_m[4] : 'Live' ); ?></b>
								<ol>
									<?php foreach ( $b_m[3] as $b_k => $b_st ) : ?>
										<li<?php echo 0 === $b_k ? ' class="is-done"' : ( 1 === $b_k ? ' class="is-now"' : '' ); ?>><i></i><?php echo esc_html( $b_st ); ?></li>
									<?php endforeach; ?>
								</ol>
							</div>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php if ( ! empty( $b_s['gallery'] ) ) : ?>
	<section class="cs-gallery" data-dark>
		<div class="b-wrap cs-gallery__head">
			<div>
				<p class="b-eyebrow">The site, scene by scene</p>
				<h2 class="cx-h2" data-split>Walk through it.</h2>
			</div>
			<p class="cs-gallery__count" aria-hidden="true"><b data-gallery-now>01</b> / <?php echo esc_html( sprintf( '%02d', count( $b_s['gallery'] ) ) ); ?></p>
		</div>
		<div class="cs-gallery__rail" tabindex="0" aria-label="Screens from the site, scroll sideways">
			<ol class="cs-gallery__track">
				<?php foreach ( $b_s['gallery'] as $b_i => $b_g ) : ?>
					<li class="cs-shot">
						<div class="cs-shot__frame">
							<div class="cs-shot__bar" aria-hidden="true"><span></span><span></span><span></span><em><?php echo esc_html( $b_item['domain'] ); ?></em></div>
							<img src="<?php echo esc_url( banks_core_case_media( $b_folder, $b_g[0] ) ); ?>" alt="<?php echo esc_attr( sprintf( '%s: %s', $b_item['title'], $b_g[1] ) ); ?>" width="1200" height="750" loading="lazy" decoding="async">
						</div>
						<p class="cs-shot__cap"><span><?php echo esc_html( sprintf( '%02d', $b_i + 1 ) ); ?></span><b><?php echo esc_html( $b_g[1] ); ?></b><?php echo esc_html( $b_g[2] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>
<?php endif; ?>

<section class="cx-nums" aria-label="The project in numbers">
	<div class="b-wrap">
		<p class="b-eyebrow">In numbers</p>
		<div class="cx-nums__row">
			<?php foreach ( $b_s['numbers'] as $b_n ) : ?>
				<div class="cx-num" data-reveal>
					<strong><span data-count="<?php echo esc_attr( $b_n[0] ); ?>"><?php echo esc_html( $b_n[0] ); ?></span><?php echo esc_html( $b_n[1] ); ?></strong>
					<span class="cx-num__l"><?php echo esc_html( $b_n[2] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php if ( ! empty( $b_s['phones'] ) ) : ?>
	<section class="cs-phones">
		<div class="b-wrap cs-phones__grid">
			<div class="cs-phones__copy">
				<p class="b-eyebrow">In your pocket</p>
				<h2 class="cx-h2" data-split>Built for the phone in your hand.</h2>
				<p class="cx-intro">Most visitors arrive on a phone, often on a mobile network. Every screen is designed small first, then opened out for bigger ones.</p>
			</div>
			<div class="cs-phones__stage" aria-hidden="true">
				<?php foreach ( $b_s['phones'] as $b_i => $b_f ) : ?>
					<div class="cs-ph cs-ph--<?php echo esc_attr( $b_i + 1 ); ?>" data-speed="<?php echo esc_attr( array( 0.9, 1.15, 1.0 )[ $b_i % 3 ] ); ?>"><div class="cx-phone"><div class="cx-phone__screen"><span class="cx-phone__island"></span><img src="<?php echo esc_url( banks_core_case_media( $b_folder, $b_f ) ); ?>" alt="" width="390" height="664" loading="lazy" decoding="async"></div></div></div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<section class="cx-day">
	<div class="b-wrap cx-day__grid">
		<div class="cx-day__head">
			<p class="b-eyebrow">In use</p>
			<h2 class="cx-h2" data-split><?php echo esc_html( $b_s['day'][0] ); ?></h2>
		</div>
		<ol class="cx-timeline">
			<li class="cx-timeline__line" aria-hidden="true"><i></i></li>
			<?php foreach ( $b_s['day'][1] as $b_d ) : ?>
				<li class="cx-step" data-reveal><span class="cx-step__t"><?php echo esc_html( $b_d[0] ); ?></span><h3><?php echo esc_html( $b_d[1] ); ?></h3><p><?php echo esc_html( $b_d[2] ); ?></p></li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="cx-after" data-dark>
	<div class="b-wrap">
		<p class="b-eyebrow">After</p>
		<h2 class="cx-after__title" data-split><?php echo esc_html( $b_s['close'][0] ); ?></h2>
		<?php if ( ! empty( $b_s['after'] ) ) : ?>
			<ul class="cx-after__list">
				<?php foreach ( $b_s['after'] as $b_a ) : ?>
					<li data-reveal><i aria-hidden="true"></i><?php echo esc_html( $b_a ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<div class="cx-after__foot">
			<p class="cx-intro" data-reveal><?php echo esc_html( $b_s['close'][1] ); ?></p>
			<ul class="cs-stack" aria-label="Built with">
				<?php foreach ( $b_s['stack'] as $b_t ) : ?>
					<li><?php echo esc_html( $b_t ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>
