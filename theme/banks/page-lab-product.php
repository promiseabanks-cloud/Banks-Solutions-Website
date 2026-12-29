<?php
/*
 * A Banks Labs product page (/labs/<slug>/), built as scenes from inc/lab-products.php: a hero
 * with a live product mock, the facts, the problem, how it works (a line that draws as you
 * scroll), every capability by area (an index that follows you down the page), how it is
 * built, questions and the closing call. Motion lives in product.js; every state is in the HTML.
 */
get_header();

$b_slug = get_post_field( 'post_name', get_queried_object_id() );
$b_p    = banks_lab_product( $b_slug );
if ( ! $b_p ) {
	get_footer();
	return;
}
$b_labs = banks_route( '/labs/' );
$b_mix  = $b_p['mix'];
?>
<section <?php echo banks_field_attr( $b_p['field'], 'lp-hero p-hero p-show' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?> data-hero>
	<div class="b-wrap">
		<?php if ( $b_labs ) : ?><p class="p-crumbs"><a href="<?php echo esc_url( $b_labs ); ?>">Banks Labs</a><span aria-hidden="true">/</span><span><?php echo esc_html( $b_p['name'] ); ?></span></p><?php endif; ?>
		<h1 class="p-title"><?php echo esc_html( $b_p['title'] ); ?><span class="s-dot">.</span></h1>
		<div class="lp-hero__row p-un">
			<div class="lp-copy p-un">
				<p class="p-lede"><?php echo esc_html( $b_p['lede'] ); ?></p>
				<div class="p-actions">
					<?php foreach ( $b_p['actions'] as $b_i => $b_a ) : ?>
						<a class="b-btn b-btn--<?php echo esc_attr( 'line' === $b_a[2] ? 'on' : $b_a[2] ); ?> b-btn--lg" href="<?php echo esc_url( $b_a[1] ); ?>"<?php echo 0 === $b_i ? ' data-magnetic' : ''; ?><?php echo 0 === strpos( $b_a[1], 'http' ) && false === strpos( $b_a[1], wp_parse_url( home_url(), PHP_URL_HOST ) ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $b_a[0] ); ?></a>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="lp-visual">
				<?php get_template_part( 'template-parts/lab-visual', $b_p['visual'] ); ?>
			</div>
		</div>
	</div>
</section>

<section class="lp-facts" aria-label="<?php echo esc_attr( $b_p['name'] . ' at a glance' ); ?>">
	<dl class="lp-facts__row">
		<?php foreach ( $b_p['facts'] as $b_i => $b_f ) : ?>
			<div <?php echo banks_field_attr( $b_mix['facts'][ $b_i ], 'lp-fact' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>><dt><?php echo esc_html( $b_f[0] ); ?></dt><dd><?php echo esc_html( $b_f[1] ); ?></dd></div>
		<?php endforeach; ?>
	</dl>
</section>

<section class="p-say">
	<div class="b-wrap">
		<p class="p-say__text" data-scrub-words><?php echo esc_html( $b_p['problem']['big'] ); ?></p>
		<p class="p-say__note"><?php echo esc_html( $b_p['problem']['note'] ); ?></p>
	</div>
</section>

<section <?php echo banks_field_attr( $b_mix['flow'], 'lp-flow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
	<div class="b-wrap">
		<h2 class="p-h2" data-split><?php echo esc_html( $b_p['flow']['title'] ); ?></h2>
		<?php get_template_part( 'template-parts/steps', null, array( 'steps' => $b_p['flow']['steps'] ) ); ?>
	</div>
</section>

<?php get_template_part( 'template-parts/lab-capabilities', null, array( 'name' => $b_p['name'], 'groups' => $b_p['groups'], 'fields' => $b_mix['groups'] ) ); ?>

<section <?php echo banks_field_attr( $b_mix['trust'], 'lp-trust' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
	<div class="b-wrap lp-trust__grid">
		<div class="p-orbit" aria-hidden="true">
			<span class="p-orbit__ring"></span><span class="p-orbit__ring"></span><span class="p-orbit__ring"></span>
			<span class="p-orbit__core">Your data</span>
		</div>
		<div>
			<h2 class="p-h2" data-split><?php echo esc_html( $b_p['trust']['title'] ); ?></h2>
			<p class="lp-trust__lede"><?php echo esc_html( $b_p['trust']['lede'] ); ?></p>
			<ul class="lp-points">
				<?php foreach ( $b_p['trust']['points'] as $b_t ) : ?>
					<li class="lp-point"><h3><?php echo esc_html( $b_t[0] ); ?></h3><p><?php echo esc_html( $b_t[1] ); ?></p></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

<section class="s-faq">
	<div class="b-wrap s-faq__grid">
		<div>
			<h2 data-split>About <?php echo esc_html( $b_p['name'] ); ?>.</h2>
		</div>
		<div class="s-faq__list">
			<?php foreach ( $b_p['faqs'] as $b_f ) : ?>
				<details class="s-qa">
					<summary><?php echo esc_html( $b_f[0] ); ?><span class="s-qa__icon" aria-hidden="true"></span></summary>
					<div class="s-qa__a"><p><?php echo esc_html( $b_f[1] ); ?></p></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
$b_others = array();
foreach ( banks_products() as $b_o ) {
	if ( ! empty( $b_o['url'] ) && trim( $b_o['url'], '/' ) !== 'labs/' . $b_slug && 'soon' !== $b_o['status'] ) {
		$b_url = banks_route( $b_o['url'] );
		if ( $b_url ) {
			$b_others[] = array( $b_o['name'], $b_o['kind'], $b_url, $b_o['slug'] );
		}
	}
}
if ( $b_others ) :
	?>
<section class="lp-more">
	<div class="b-wrap">
		<h2 class="p-h2" data-split>More from Banks Labs.</h2>
		<ul class="p-rows">
			<?php foreach ( $b_others as $b_o ) : ?>
				<li class="p-row" style="<?php echo esc_attr( banks_row_style( banks_product_look( $b_o[3] )['field'] ) ); ?>"><a class="p-row__in p-row__in--app" href="<?php echo esc_url( $b_o[2] ); ?>"><?php banks_product_tile( $b_o[3] ); ?><span class="p-row__name"><?php echo esc_html( $b_o[0] ); ?></span><span class="p-row__text"><?php echo esc_html( $b_o[1] ); ?></span><span class="p-row__go" aria-hidden="true"></span></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php endif; ?>

<?php
get_template_part(
	'template-parts/closing',
	null,
	array(
		'title'  => rtrim( $b_p['cta'][0], '.' ) . ( false === strpos( $b_p['cta'][0], '?' ) ? '.' : '' ),
		'text'   => $b_p['cta'][1],
		'button' => $b_p['cta'][2],
		'url'    => $b_p['cta'][3],
		'field'  => $b_mix['closing'],
		'tag'    => $b_mix['tag'],
		'label'  => empty( $b_mix['hints'] ) ? '' : 'What’s slowing you down?',
		'hints'  => empty( $b_mix['hints'] ) ? array() : $b_mix['hints'],
	)
);
?>

<script type="application/ld+json">
<?php
$b_features = array();
foreach ( $b_p['groups']['items'] as $b_g ) {
	foreach ( $b_g['feats'] as $b_f ) {
		$b_features[] = $b_f[0];
	}
}
$b_app = array(
	'@type'                  => 'SoftwareApplication',
	'name'                   => $b_p['name'],
	'url'                    => get_permalink(),
	'applicationCategory'    => $b_p['schema'][0],
	'applicationSubCategory' => $b_p['schema'][1],
	'operatingSystem'        => 'Web',
	'description'            => $b_p['lede'],
	'featureList'            => $b_features,
	'publisher'              => array(
		'@type' => 'Organization',
		'@id'   => banks_main_url( '/' ) . '#organization',
		'name'  => 'Banks Solutions',
		'url'   => banks_main_url( '/' ),
	),
);
if ( isset( $b_p['schema'][2] ) && 'free' === $b_p['schema'][2] ) {
	$b_app['offers'] = array(
		'@type'         => 'Offer',
		'price'         => '0',
		'priceCurrency' => 'NGN',
	);
}
echo wp_json_encode(
	array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			$b_app,
			array(
				'@type'           => 'BreadcrumbList',
				'itemListElement' => array(
					array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Banks Labs', 'item' => banks_main_url( '/labs/' ) ),
					array( '@type' => 'ListItem', 'position' => 2, 'name' => $b_p['name'], 'item' => get_permalink() ),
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
					$b_p['faqs']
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
