<?php
/*
 * One case study (/work/<project>/), built as scenes: the project in a laptop and a phone that
 * settle flat as you scroll, the facts, the story, and the next project. Projects come from
 * Banks Core; motion lives in case.js, and everything reads with JavaScript off.
 */
get_header();

the_post();
$b_item  = banks_core_work_item( get_post() );
$b_all   = banks_work_items();
$b_ids   = wp_list_pluck( $b_all, 'id' );
$b_at    = array_search( $b_item['id'], $b_ids, true );
$b_at    = false === $b_at ? 0 : $b_at;
$b_next  = count( $b_all ) > 1 ? $b_all[ ( $b_at + 1 ) % count( $b_all ) ] : null;
$b_start = banks_route( '/start/', '/contact/' );
$b_tone  = $b_at % 4 + 1;

$b_facts = array_filter(
	array(
		'Field'         => $b_item['industry'],
		'What we built' => $b_item['built'],
		'Platform'      => $b_item['platform'],
		'Year'          => $b_item['year'],
		'Based in'      => $b_item['place'],
	)
);

// A plain account from the facts, so the page says what it is even before the story is written.
$b_built   = $b_item['built'] ? lcfirst( $b_item['built'] ) : 'the website';
$b_summary = sprintf( 'Banks Solutions built %s for %s', $b_built, $b_item['title'] );
if ( $b_item['industry'] ) {
	$b_summary .= sprintf( ', in %s', strtolower( $b_item['industry'] ) );
}
$b_summary .= $b_item['place'] ? sprintf( ', based in %s.', $b_item['place'] ) : '.';
if ( $b_item['domain'] ) {
	$b_summary .= sprintf( ' It is live at %s.', $b_item['domain'] );
}
$b_story = trim( get_the_content() );
$b_study = function_exists( 'banks_core_case_study' ) && $b_item['domain'] ? banks_core_case_study( $b_item['domain'] ) : null;
?>
<div class="cs-scope"<?php echo ( $b_study && ! empty( $b_study['theme'] ) ) ? ' style="--cs-bg:' . esc_attr( $b_study['theme'][0] ) . ';--cs-ac:' . esc_attr( $b_study['theme'][1] ) . '"' : ''; ?>>
<section class="cs-hero<?php echo $b_study ? ' cs-hero--own' : ''; ?>" data-dark data-hero>
	<div class="cs-stage">
		<div class="b-wrap cs-inner">
			<p class="b-eyebrow cs-eyebrow"><a href="<?php echo esc_url( banks_main_url( '/work/' ) ); ?>">Work</a><span aria-hidden="true"> / </span><?php echo esc_html( sprintf( 'Project %02d of %02d', $b_at + 1, max( 1, count( $b_all ) ) ) ); ?></p>
			<h1 class="cs-title"><?php echo esc_html( $b_item['title'] ); ?><span class="s-dot">.</span></h1>
			<p class="cs-lede"><?php echo esc_html( $b_study ? $b_study['lede'] : ( $b_item['excerpt'] ? $b_item['excerpt'] : $b_summary ) ); ?></p>
			<div class="cs-actions">
				<?php if ( $b_item['url'] ) : ?>
					<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b_item['url'] ); ?>" target="_blank" rel="noopener" data-magnetic>Visit <?php echo esc_html( $b_item['domain'] ); ?><span aria-hidden="true"> ↗</span><span class="b-sr"> (opens in a new tab)</span></a>
				<?php endif; ?>
				<a class="b-btn b-btn--line b-btn--lg" href="<?php echo esc_url( $b_start ); ?>">Start a project like this</a>
			</div>
			<?php if ( $b_study && ! empty( $b_study['role'] ) ) : ?>
				<ul class="cs-role" aria-label="What we did">
					<?php foreach ( $b_study['role'] as $b_r ) : ?>
						<li><?php echo esc_html( $b_r ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
		<div class="cs-rig" aria-hidden="true">
			<div class="cs-rig__laptop"><?php get_template_part( 'template-parts/work-device', null, array( 'item' => $b_item, 'form' => 'laptop', 'tone' => $b_tone, 'eager' => true ) ); ?></div>
			<div class="cs-rig__phone"><?php get_template_part( 'template-parts/work-device', null, array( 'item' => $b_item, 'form' => 'phone', 'tone' => $b_tone % 4 + 1 ) ); ?></div>
		</div>
	</div>
</section>

<?php if ( $b_study ) : ?>
<section class="cs-nums" aria-label="The project in numbers">
	<div class="b-wrap cs-nums__row">
		<?php foreach ( $b_study['numbers'] as $b_n ) : ?>
			<div class="cs-num" data-reveal>
				<strong><span data-count="<?php echo esc_attr( $b_n[0] ); ?>"><?php echo esc_html( $b_n[0] ); ?></span><?php echo esc_html( $b_n[1] ); ?></strong>
				<span><?php echo esc_html( $b_n[2] ); ?></span>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<?php if ( ! empty( $b_study['marquee'] ) ) : ?>
<div class="cs-marquee" aria-hidden="true">
	<div class="cs-marquee__track">
		<?php for ( $b_rep = 0; $b_rep < 2; $b_rep++ ) : ?>
			<span class="cs-marquee__set"><?php foreach ( $b_study['marquee'] as $b_w ) : ?><span><?php echo esc_html( $b_w ); ?></span><i></i><?php endforeach; ?></span>
		<?php endfor; ?>
	</div>
</div>
<?php endif; ?>

<section class="cs-problem">
	<div class="b-wrap">
		<p class="b-eyebrow">The problem</p>
		<h2 class="cs-big" data-split><?php echo esc_html( $b_study['problem'][0] ); ?></h2>
		<p class="cs-intro" data-reveal><?php echo esc_html( $b_study['problem'][1] ); ?></p>
		<ol class="cs-pains">
			<?php foreach ( $b_study['problem'][2] as $b_i => $b_p ) : ?>
				<li class="cs-pain" data-reveal><span class="cs-pain__n"><?php echo esc_html( sprintf( '%02d', $b_i + 1 ) ); ?></span><h3><?php echo esc_html( $b_p[0] ); ?></h3><p><?php echo esc_html( $b_p[1] ); ?></p></li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<?php if ( ! empty( $b_study['gallery'] ) && ! empty( $b_study['folder'] ) ) : ?>
<section class="cs-gallery" data-dark>
	<div class="b-wrap cs-gallery__head">
		<p class="b-eyebrow">The site, scene by scene</p>
		<h2 class="cs-big" data-split>Walk through it.</h2>
	</div>
	<div class="cs-gallery__rail" tabindex="0" aria-label="Screens from the site, scroll sideways">
		<ol class="cs-gallery__track">
			<?php foreach ( $b_study['gallery'] as $b_i => $b_g ) : ?>
				<li class="cs-shot">
					<div class="cs-shot__frame">
						<div class="cs-shot__bar" aria-hidden="true"><span></span><span></span><span></span><em><?php echo esc_html( $b_item['domain'] ); ?></em></div>
						<img src="<?php echo esc_url( banks_core_case_media( $b_study['folder'], $b_g[0] ) ); ?>" alt="<?php echo esc_attr( sprintf( '%s: %s', $b_item['title'], $b_g[1] ) ); ?>" width="1200" height="750" loading="lazy" decoding="async">
					</div>
					<p class="cs-shot__cap"><span><?php echo esc_html( sprintf( '%02d', $b_i + 1 ) ); ?></span><b><?php echo esc_html( $b_g[1] ); ?></b><?php echo esc_html( $b_g[2] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
<?php endif; ?>

<section class="cs-build" data-dark>
	<div class="b-wrap">
		<p class="b-eyebrow">What we built</p>
		<h2 class="cs-big" data-split><?php echo esc_html( $b_study['build'][0] ); ?></h2>
		<p class="cs-intro" data-reveal><?php echo esc_html( $b_study['build'][1] ); ?></p>
		<div class="cs-mods">
			<?php foreach ( $b_study['build'][2] as $b_i => $b_m ) : ?>
				<article class="cs-mod" data-reveal>
					<div class="cs-mod__copy">
						<span class="cs-mod__n"><?php echo esc_html( sprintf( '%02d', $b_i + 1 ) ); ?></span>
						<h3><?php echo esc_html( $b_m[0] ); ?></h3>
						<p><?php echo esc_html( $b_m[1] ); ?></p>
					</div>
					<div class="cs-mod__vis" aria-hidden="true" data-tilt>
						<?php if ( 'receipt' === $b_m[2] ) : ?>
							<div class="cs-ui cs-ui--receipt"><b><?php echo esc_html( $b_item['title'] ); ?></b>
								<?php foreach ( $b_m[3] as $b_r ) : ?>
									<p><span><?php echo esc_html( $b_r[0] ); ?></span><span><?php echo esc_html( $b_r[1] ); ?></span></p>
								<?php endforeach; ?>
							</div>
						<?php elseif ( 'tracker' === $b_m[2] ) : ?>
							<div class="cs-ui cs-ui--tracker"><b><?php echo esc_html( isset( $b_m[4] ) ? $b_m[4] : 'Live' ); ?></b>
								<ul>
									<?php foreach ( $b_m[3] as $b_k => $b_s ) : ?>
										<li<?php echo 1 === $b_k ? ' class="is-now"' : ''; ?>><i></i><?php echo esc_html( $b_s ); ?></li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php else : ?>
							<div class="cs-ui cs-ui--stepper"><b><?php echo esc_html( isset( $b_m[4] ) ? $b_m[4] : 'Steps' ); ?></b>
								<ol>
									<?php foreach ( $b_m[3] as $b_s ) : ?>
										<li><i></i><?php echo esc_html( $b_s ); ?></li>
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

<?php if ( ! empty( $b_study['phones'] ) && ! empty( $b_study['folder'] ) ) : ?>
<section class="cs-phones">
	<div class="b-wrap cs-phones__grid">
		<div class="cs-phones__copy">
			<p class="b-eyebrow">In your pocket</p>
			<h2 class="cs-big" data-split>Built for the phone in your hand.</h2>
			<p class="cs-intro">Most visitors arrive on a phone, often on a mobile network. Every screen here is designed small first, then opened out for bigger ones.</p>
		</div>
		<div class="cs-phones__stage" aria-hidden="true">
			<?php foreach ( $b_study['phones'] as $b_i => $b_f ) : ?>
				<div class="cs-ph cs-ph--<?php echo esc_attr( $b_i + 1 ); ?>" data-speed="<?php echo esc_attr( array( 0.9, 1.15, 1.0 )[ $b_i % 3 ] ); ?>"><img src="<?php echo esc_url( banks_core_case_media( $b_study['folder'], $b_f ) ); ?>" alt="" width="390" height="844" loading="lazy" decoding="async"></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="cs-day">
	<div class="b-wrap">
		<p class="b-eyebrow">In use</p>
		<h2 class="cs-big" data-split><?php echo esc_html( $b_study['day'][0] ); ?></h2>
		<ol class="cs-timeline">
			<?php foreach ( $b_study['day'][1] as $b_d ) : ?>
				<li class="cs-step" data-reveal><span class="cs-step__t"><?php echo esc_html( $b_d[0] ); ?></span><div><h3><?php echo esc_html( $b_d[1] ); ?></h3><p><?php echo esc_html( $b_d[2] ); ?></p></div></li>
			<?php endforeach; ?>
		</ol>
		<ul class="cs-stack" aria-label="Built with">
			<?php foreach ( $b_study['stack'] as $b_t ) : ?>
				<li><?php echo esc_html( $b_t ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="cs-close">
	<div class="b-wrap">
		<h2 class="cs-big" data-split><?php echo esc_html( $b_study['close'][0] ); ?></h2>
		<p class="cs-intro" data-reveal><?php echo esc_html( $b_study['close'][1] ); ?></p>
	</div>
</section>
<?php else : ?>
<section class="cs-body">
	<div class="b-wrap cs-body__grid">
		<?php if ( $b_facts ) : ?>
			<dl class="cs-facts">
				<?php foreach ( $b_facts as $b_k => $b_v ) : ?>
					<div class="cs-fact" data-reveal><dt><?php echo esc_html( $b_k ); ?></dt><dd><?php echo esc_html( $b_v ); ?></dd></div>
				<?php endforeach; ?>
				<?php if ( $b_item['url'] ) : ?>
					<div class="cs-fact" data-reveal><dt>Live at</dt><dd><a href="<?php echo esc_url( $b_item['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $b_item['domain'] ); ?><span class="b-sr"> (opens in a new tab)</span></a></dd></div>
				<?php endif; ?>
			</dl>
		<?php endif; ?>
		<div class="cs-story">
			<p class="b-eyebrow">The project</p>
			<h2 data-split><?php echo esc_html( $b_item['result'] ? $b_item['result'] : sprintf( 'What we built for %s.', $b_item['title'] ) ); ?></h2>
			<div class="cs-prose">
				<?php if ( $b_story ) : ?>
					<?php the_content(); ?>
				<?php else : ?>
					<p><?php echo esc_html( $b_summary ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $b_next ) : ?>
	<section class="cs-next" data-dark>
		<a class="cs-next__link" href="<?php echo esc_url( $b_next['link'] ); ?>">
			<span class="b-wrap cs-next__inner">
				<span class="cs-next__copy">
					<span class="b-eyebrow">Next project</span>
					<span class="cs-next__name"><?php echo esc_html( $b_next['title'] ); ?></span>
					<span class="cs-next__field"><?php echo esc_html( $b_next['industry'] ); ?><span aria-hidden="true"> →</span></span>
				</span>
				<span class="cs-next__rig" aria-hidden="true"><?php get_template_part( 'template-parts/work-device', null, array( 'item' => $b_next, 'form' => 'laptop', 'tone' => ( $b_at + 1 ) % 4 + 1 ) ); ?></span>
			</span>
		</a>
	</section>
<?php endif; ?>

<section class="s-cta" data-dark>
	<div class="b-wrap s-cta__inner">
		<h2 class="s-cta__title" data-split>Want one like this<span class="s-dot">?</span></h2>
		<p>Tell us about your business. Within two working days you’ll have what we’d build, how long it takes and a fixed price.</p>
		<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b_start ); ?>" data-magnetic>Start the brief</a>
	</div>
</section>

</div>

<script type="application/ld+json">
<?php
echo wp_json_encode(
	array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array_filter(
				array(
					'@type'    => 'CreativeWork',
					'name'     => $b_item['title'] . ' website',
					'url'      => $b_item['link'],
					'sameAs'   => $b_item['url'],
					'genre'    => $b_item['industry'],
					'abstract' => $b_item['excerpt'] ? $b_item['excerpt'] : $b_summary,
					'image'    => $b_item['poster'],
					'creator'  => array(
						'@type' => 'Organization',
						'name'  => 'Banks Solutions',
						'url'   => banks_main_url( '/' ),
					),
				)
			),
			array(
				'@type'           => 'BreadcrumbList',
				'itemListElement' => array(
					array(
						'@type'    => 'ListItem',
						'position' => 1,
						'name'     => 'Work',
						'item'     => banks_main_url( '/work/' ),
					),
					array(
						'@type'    => 'ListItem',
						'position' => 2,
						'name'     => $b_item['title'],
						'item'     => $b_item['link'],
					),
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
