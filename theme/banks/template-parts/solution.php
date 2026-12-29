<?php
/*
 * One solution page, built as scenes: hero with the solution's own drawing, a "sound familiar?" list to tick,
 * the statement, what's included, how a build runs, who it's for, prices, questions, closing call. Each
 * page-<slug>.php passes its copy in $args; the hero drawing comes from template-parts/visual-<slug>.php.
 * The colours of the page come from banks_solution_look(). Motion lives in solution.js; everything reads
 * without JS, and the ticks work without it.
 */
$b       = $args;
$b_slug  = $b['slug'];
$b_look  = banks_solution_look( $b_slug );
$b_field = $b_look['field'];
$b_tick  = '--tf:var(--b-' . $b_look['tick'] . ');--tk:var(--b-' . ( banks_field_dark( $b_look['tick'] ) ? 'white' : 'ink' ) . ')';
?>
<section <?php echo banks_field_attr( $b_field, 'so-hero p-hero p-show so--' . $b_slug ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?> data-hero>
	<div class="b-wrap">
		<nav class="p-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( banks_main_url( '/solutions/' ) ); ?>">Solutions</a><span aria-hidden="true">/</span><span aria-current="page"><?php echo esc_html( $b['name'] ); ?></span></nav>
		<h1 class="p-title so-hero__title"><?php echo esc_html( $b['h1'] ); ?><span class="s-dot">.</span></h1>
		<div class="so-hero__row p-un">
			<div class="so-hero__copy p-un">
				<p class="p-lede"><?php echo esc_html( $b['answer'] ); ?></p>
				<div class="p-actions">
					<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b['start'] ); ?>" data-magnetic>Start a project</a>
					<a class="b-btn b-btn--on b-btn--lg" href="#so-plans"><?php echo esc_html( array_filter( array_column( $b['plans'], 'naira' ) ) ? 'See prices' : 'What it costs' ); ?></a>
				</div>
				<ul class="so-hero__facts">
					<?php foreach ( $b['facts'] as $b_f ) : ?>
						<li><strong><?php echo esc_html( $b_f[0] ); ?></strong><?php echo esc_html( $b_f[1] ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php get_template_part( 'template-parts/visual', $b_slug ); ?>
		</div>
	</div>
</section>

<section class="so-check" style="<?php echo esc_attr( $b_tick ); ?>;--of:<?php echo count( $b['symptoms'] ); ?>">
	<div class="b-wrap so-check__grid">
		<div class="so-check__head">
			<p class="b-eyebrow">Sound familiar?</p>
			<h2 class="p-h2" data-split><?php echo esc_html( $b['check_title'] ); ?></h2>
			<p class="so-check__text"><?php echo esc_html( $b['check_text'] ); ?></p>
			<div class="so-score" hidden>
				<p class="so-score__disc" aria-hidden="true"><b>0</b></p>
				<div class="so-score__say">
					<p role="status">Tick the ones you recognise.</p>
					<a class="b-btn b-btn--signal" href="<?php echo esc_url( $b['start'] ); ?>" hidden>Put these in my brief</a>
				</div>
			</div>
		</div>
		<div class="so-check__track">
			<span class="so-check__ball" aria-hidden="true"></span>
			<ul class="so-check__list">
				<?php foreach ( $b['symptoms'] as $b_s ) : ?>
					<li class="so-sym">
						<label>
							<input type="checkbox" class="so-sym__tick" value="<?php echo esc_attr( $b_s[0] ); ?>" autocomplete="off">
							<span class="so-sym__fill"></span>
							<span class="so-sym__box" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
							<span class="so-sym__text"><strong><?php echo esc_html( $b_s[0] ); ?></strong> <?php echo esc_html( $b_s[1] ); ?></span>
						</label>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

<section <?php echo banks_field_attr( $b_look['say'], 'so-say' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
	<div class="b-wrap">
		<p class="so-say__label"><?php echo esc_html( $b['say_label'] ); ?></p>
		<p class="so-say__big" data-scrub-words><?php echo esc_html( $b['say'] ); ?></p>
		<div class="so-say__text">
			<?php foreach ( $b['say_text'] as $b_p ) : ?>
				<p><?php echo esc_html( $b_p ); ?></p>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="so-inc">
	<div class="b-wrap">
		<div class="so-inc__head">
			<h2 class="p-h2" data-split><?php echo esc_html( $b['inc_title'] ); ?></h2>
			<p><?php echo esc_html( $b['inc_text'] ); ?></p>
		</div>
		<div class="so-inc__groups">
			<?php foreach ( $b['included'] as $b_i => $b_g ) : ?>
				<div <?php echo banks_field_attr( $b_look['groups'][ $b_i % 3 ], 'so-group' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
					<div class="so-group__in">
						<p class="so-group__head"><?php echo esc_html( $b_g['title'] ); ?></p>
						<div class="so-group__items">
							<?php foreach ( $b_g['items'] as $b_item ) : ?>
								<div class="so-item">
									<h3><?php echo esc_html( $b_item[0] ); ?></h3>
									<p><?php echo esc_html( $b_item[1] ); ?></p>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="so-run f-cloud">
	<div class="b-wrap">
		<div class="so-run__head">
			<h2 class="p-h2" data-split><?php echo esc_html( $b['run_title'] ); ?></h2>
			<p><?php echo esc_html( $b['run_text'] ); ?></p>
		</div>
		<div class="so-run__track">
			<span class="so-run__ball" aria-hidden="true"></span>
			<ol class="so-run__list">
				<?php foreach ( $b['steps'] as $b_i => $b_s ) : ?>
					<li class="so-stage">
						<span class="so-stage__num" aria-hidden="true"><?php echo esc_html( $b_i + 1 ); ?></span>
						<div class="so-stage__text">
							<p class="so-stage__when"><?php echo esc_html( $b_s[0] ); ?></p>
							<h3><?php echo esc_html( $b_s[1] ); ?></h3>
							<p><?php echo esc_html( $b_s[2] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>

<section class="so-fit">
	<div class="b-wrap so-fit__head">
		<h2 class="p-h2" data-split>Who this is for, and who it isn’t.</h2>
		<p>We would rather turn work down than take on a job that was never going to succeed.</p>
	</div>
	<div class="so-fit__grid">
		<div <?php echo banks_field_attr( $b_look['tick'], 'so-fit__col so-fit__col--yes' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
			<h3>This is for you if</h3>
			<ul><?php foreach ( $b['fit_yes'] as $b_l ) : ?><li><?php echo esc_html( $b_l ); ?></li><?php endforeach; ?></ul>
		</div>
		<div class="so-fit__col so-fit__col--no f-ink" data-dark>
			<h3>This is not for you if</h3>
			<ul><?php foreach ( $b['fit_no'] as $b_l ) : ?><li><?php echo esc_html( $b_l ); ?></li><?php endforeach; ?></ul>
		</div>
	</div>
</section>

<section class="so-plans" id="so-plans">
	<div class="b-wrap">
		<div class="so-plans__head">
			<h2 class="p-h2" data-split><?php echo esc_html( $b['plans_title'] ); ?></h2>
			<p><?php echo esc_html( $b['plans_text'] ); ?></p>
		</div>
		<div class="so-plans__grid">
			<?php foreach ( $b['plans'] as $b_p ) : ?>
				<div <?php echo banks_field_attr( empty( $b_p['featured'] ) ? 'white' : $b_field, empty( $b_p['featured'] ) ? 'so-plan' : 'so-plan so-plan--featured' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
					<h3><?php echo esc_html( $b_p['name'] ); ?></h3>
					<p class="so-plan__price">
						<?php if ( ! empty( $b_p['from'] ) ) : ?><small>From</small><?php endif; ?>
						<?php if ( ! empty( $b_p['naira'] ) ) : ?>
							<strong>₦<span data-naira="<?php echo esc_attr( $b_p['naira'] ); ?>"><?php echo esc_html( number_format( $b_p['naira'] ) ); ?></span></strong>
						<?php else : ?>
							<strong><?php echo esc_html( $b_p['label'] ); ?></strong>
						<?php endif; ?>
					</p>
					<p class="so-plan__when"><?php echo esc_html( $b_p['when'] ); ?></p>
					<p><?php echo esc_html( $b_p['text'] ); ?></p>
					<a class="b-btn <?php echo ! empty( $b_p['featured'] ) ? 'b-btn--signal' : 'b-btn--on'; ?>" href="<?php echo esc_url( $b['start'] ); ?>" data-magnetic><?php echo esc_html( $b_p['cta'] ); ?></a>
				</div>
			<?php endforeach; ?>
		</div>
		<p class="so-plans__note"><?php echo esc_html( $b['plans_note'] ); ?></p>
		<?php if ( ! empty( $b['plans_more'] ) && $b['plans_more'][1] ) : ?>
			<p class="so-plans__note"><?php echo esc_html( $b['plans_more'][0] ); ?> <a class="b-more" href="<?php echo esc_url( $b['plans_more'][1] ); ?>"><?php echo esc_html( $b['plans_more'][2] ); ?></a></p>
		<?php endif; ?>
	</div>
</section>

<section class="s-faq">
	<div class="b-wrap s-faq__grid">
		<div>
			<h2 data-split>Straight answers.</h2>
		</div>
		<div class="s-faq__list">
			<?php foreach ( $b['faqs'] as $b_f ) : ?>
				<details class="s-qa">
					<summary><?php echo esc_html( $b_f[0] ); ?><span class="s-qa__icon" aria-hidden="true"></span></summary>
					<div class="s-qa__a"><p><?php echo esc_html( $b_f[1] ); ?></p></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_template_part(
	'template-parts/closing',
	null,
	array(
		'title' => $b['cta_title'] . '.',
		'text'  => $b['cta_text'],
		'url'   => $b['start'],
		'field' => $b_look['closing'],
		'tag'   => $b_look['tag'],
	)
);
?>

<script type="application/ld+json">
<?php
$b_url    = banks_main_url( '/solutions/' . $b_slug . '/' );
$b_offers = array();
foreach ( $b['plans'] as $b_p ) {
	if ( ! empty( $b_p['naira'] ) ) {
		$b_offers[] = array(
			'@type'              => 'Offer',
			'name'               => $b_p['name'],
			'priceCurrency'      => 'NGN',
			'priceSpecification' => array(
				'@type'         => 'PriceSpecification',
				'priceCurrency' => 'NGN',
				( empty( $b_p['from'] ) ? 'price' : 'minPrice' ) => $b_p['naira'],
			),
		);
	}
}
echo wp_json_encode(
	array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'       => 'Service',
				'name'        => $b['name'],
				'serviceType' => $b['service_type'],
				'description' => $b['answer'],
				'url'         => $b_url,
				'areaServed'  => 'Worldwide',
				'provider'    => array(
					'@type' => 'Organization',
					'name'  => 'Banks Solutions',
					'url'   => banks_main_url( '/' ),
				),
				'offers'      => $b_offers,
			),
			array(
				'@type'           => 'BreadcrumbList',
				'itemListElement' => array(
					array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => banks_main_url( '/' ) ),
					array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Solutions', 'item' => banks_main_url( '/solutions/' ) ),
					array( '@type' => 'ListItem', 'position' => 3, 'name' => $b['name'], 'item' => $b_url ),
				),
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
					$b['faqs']
				),
			),
		),
	),
	JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG
);
?>
</script>
