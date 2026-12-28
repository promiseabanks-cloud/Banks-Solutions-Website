<?php
/*
 * One city page (/web-design-lagos/, /web-developer-ilorin/). Same layout and motion as an
 * industry page (industry.{css,js}) without the project list; copy is in inc/cities.php.
 */
get_header();

$b_slug = get_post_field( 'post_name', get_queried_object_id() );
$b_all  = banks_cities();
$b      = $b_all[ $b_slug ];
$b_look = banks_field_look( $b_slug );
$b_hub  = banks_main_url( '/industries/' );
$b_url  = banks_main_url( '/' . $b_slug . '/' );
$b_go   = banks_route( '/start/', '/contact/' );
?>
<?php
get_template_part(
	'template-parts/field-hero',
	null,
	array(
		'key'        => $b_slug,
		'crumbs'     => array( 'Home', banks_main_url( '/' ), $b['name'] ),
		'title'      => $b['h1'],
		'answer'     => $b['answer'],
		'go'         => $b_go,
		'feed'       => $b['feed'],
		'feed_label' => 'Examples of what a system for a ' . $b['name'] . ' business handles',
	)
);
get_template_part(
	'template-parts/field-scenes',
	null,
	array(
		'scene' => 'pains',
		'title' => 'What gets in the way for ' . $b['name'] . ' businesses.',
		'text'  => 'We hear these from ' . $b['name'] . ' business owners more than anything else. Each one has a fix that doesn’t mean changing how you work.',
		'items' => $b['pains'],
	)
);
get_template_part(
	'template-parts/field-scenes',
	null,
	array(
		'scene' => 'builds',
		'key'   => $b_slug,
		'title' => 'What we build in ' . $b['name'] . '.',
		'items' => $b['builds'],
	)
);
?>

<section <?php echo banks_field_attr( $b_look['care'], 'in-care' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
	<div class="b-wrap">
		<h2 class="p-h2" data-split>How we work with <?php echo esc_html( $b['name'] ); ?> businesses.</h2>
		<ul class="p-cols">
			<?php foreach ( $b['care'] as $b_c ) : ?>
				<li class="p-col"><h3><?php echo esc_html( $b_c[0] ); ?></h3><p><?php echo esc_html( $b_c[1] ); ?></p></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="s-faq">
	<div class="b-wrap s-faq__grid">
		<div>
			<h2 data-split>What <?php echo esc_html( $b['name'] ); ?> businesses ask us.</h2>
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

<nav class="in-others" aria-label="Related pages">
	<div class="b-wrap">
		<p class="in-others__h">Also see</p>
		<ul>
			<?php foreach ( $b_all as $b_k => $b_o ) : ?>
				<?php
				if ( $b_k === $b_slug ) {
					continue;
				}
				?>
				<li><a href="<?php echo esc_url( banks_main_url( '/' . $b_k . '/' ) ); ?>"><?php echo esc_html( 'Web work in ' . $b_o['name'] ); ?></a></li>
			<?php endforeach; ?>
			<li><a href="<?php echo esc_url( banks_route( '/solutions/', '/' ) ); ?>">Solutions</a></li>
			<li><a href="<?php echo esc_url( $b_hub ); ?>">Industries</a></li>
			<li><a href="<?php echo esc_url( banks_route( '/work/', '/' ) ); ?>">Our work</a></li>
		</ul>
	</div>
</nav>

<?php
get_template_part(
	'template-parts/closing',
	null,
	array(
		'title'  => 'Tell us how your business runs.',
		'text'   => 'Within two working days you’ll have what we’d build, how long it takes and a fixed price, or an honest answer that you don’t need us.',
		'button' => 'Start a brief',
		'url'    => $b_go,
		'field'  => $b_look['closing'],
		'tag'    => $b_look['tag'],
	)
);
?>

<script type="application/ld+json">
<?php
echo wp_json_encode(
	array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'       => 'Service',
				'name'        => 'Website design and web apps in ' . $b['name'],
				'description' => $b['answer'],
				'url'         => $b_url,
				'serviceType' => 'Web design, web app development and automation',
				'areaServed'  => array(
					'@type' => 'City',
					'name'  => $b['name'],
				),
				'provider'    => array(
					'@type' => 'Organization',
					'@id'   => banks_main_url( '/' ) . '#organization',
					'name'  => 'Banks Solutions',
					'url'   => banks_main_url( '/' ),
				),
				'hasOfferCatalog' => array(
					'@type'           => 'OfferCatalog',
					'name'            => 'What we build in ' . $b['name'],
					'itemListElement' => array_map(
						function ( $x ) {
							return array(
								'@type'       => 'Offer',
								'itemOffered' => array(
									'@type'       => 'Service',
									'name'        => $x[1],
									'description' => $x[2],
								),
							);
						},
						$b['builds']
					),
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
			array(
				'@type'           => 'BreadcrumbList',
				'itemListElement' => array(
					array(
						'@type'    => 'ListItem',
						'position' => 1,
						'name'     => 'Home',
						'item'     => banks_main_url( '/' ),
					),
					array(
						'@type'    => 'ListItem',
						'position' => 2,
						'name'     => $b['name'],
						'item'     => $b_url,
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
