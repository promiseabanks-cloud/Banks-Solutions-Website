<?php
/*
 * One industry page (/industries/<slug>/), built as scenes: hero with a live feed of the work
 * that field runs on, "sound familiar?", what we build for it, projects from that field, what
 * we handle carefully, questions, the other fields, closing call. The copy for every field is in
 * inc/industries.php; projects come from Banks Core by slug. Motion lives in industry.js.
 */
get_header();

$b_slug = get_post_field( 'post_name', get_queried_object_id() );
$b_all  = banks_industries();
$b      = $b_all[ $b_slug ];
$b_look = banks_field_look( $b_slug );
$b_hub  = banks_main_url( '/industries/' );
$b_url  = banks_main_url( '/industries/' . $b_slug . '/' );
$b_go   = add_query_arg( 'industry', $b_slug, banks_route( '/start/', '/contact/' ) );

// Projects from this field, in the order the work list keeps them.
$b_work = array();
foreach ( banks_work_items() as $b_i ) {
	if ( in_array( $b_i['slug'], $b['work'], true ) ) {
		$b_work[] = $b_i;
	}
}
?>
<?php
get_template_part(
	'template-parts/field-hero',
	null,
	array(
		'key'        => $b_slug,
		'crumbs'     => array( 'Industries', $b_hub, $b['name'] ),
		'title'      => $b['h1'],
		'answer'     => $b['answer'],
		'go'         => $b_go,
		'feed'       => $b['feed'],
		'feed_label' => 'Examples of what a system for ' . strtolower( $b['label'] ) . ' handles',
	)
);
get_template_part(
	'template-parts/field-scenes',
	null,
	array(
		'scene' => 'pains',
		'title' => 'What gets in the way in ' . strtolower( $b['name'] ) . '.',
		'text'  => 'We hear these from ' . strtolower( $b['label'] ) . ' more than anything else. Each one has a fix that doesn’t mean changing how you work.',
		'items' => $b['pains'],
	)
);
get_template_part(
	'template-parts/field-scenes',
	null,
	array(
		'scene' => 'builds',
		'key'   => $b_slug,
		'title' => 'What we build for ' . strtolower( $b['label'] ) . '.',
		'items' => $b['builds'],
	)
);
?>

<section class="in-work">
	<div class="b-wrap">
		<div class="p-head">
			<h2 class="p-h2" data-split><?php echo $b_work ? esc_html( 'Built for ' . strtolower( $b['label'] ) . '.' ) : 'Yours could be the first project here.'; ?></h2>
			<?php if ( $b_work ) : ?>
				<?php if ( banks_route( '/work/' ) ) : ?><div><a class="b-btn b-btn--on b-btn--lg" href="<?php echo esc_url( banks_route( '/work/' ) ); ?>">See all our work</a></div><?php endif; ?>
			<?php else : ?>
				<div>
					<p>We haven’t published a project in <?php echo esc_html( strtolower( $b['name'] ) ); ?> yet, so we won’t pretend otherwise. What we bring is the same: a written spec, a fixed price and a build that works on a phone on mobile data. Tell us what you need and we’ll show you how we’d approach it.</p>
					<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b_go ); ?>" data-magnetic>Tell us what you need</a>
				</div>
			<?php endif; ?>
		</div>
		<?php if ( $b_work ) : ?>
			<ul class="in-work__list">
				<?php foreach ( $b_work as $b_n => $b_i ) : ?>
					<li>
						<a <?php echo banks_field_attr( banks_work_wall( $b_i ), 'in-proj' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?> href="<?php echo esc_url( $b_i['link'] ); ?>">
							<span class="in-proj__info">
								<span class="in-proj__field"><?php echo esc_html( $b_i['industry'] . ( $b_i['place'] ? ', ' . $b_i['place'] : '' ) ); ?></span>
								<span class="in-proj__name"><?php echo esc_html( $b_i['title'] ); ?></span>
								<?php if ( $b_i['result'] || $b_i['built'] ) : ?><span class="in-proj__text"><?php echo esc_html( $b_i['result'] ? $b_i['result'] : $b_i['built'] ); ?></span><?php endif; ?>
								<span class="in-proj__go">See the project<span class="p-row__go" aria-hidden="true"></span></span>
							</span>
							<span class="in-proj__rig" aria-hidden="true">
								<span class="in-proj__laptop"><?php get_template_part( 'template-parts/work-device', null, array( 'item' => $b_i, 'form' => 'laptop', 'tone' => $b_n % 4 + 1 ) ); ?></span>
								<span class="in-proj__phone"><?php get_template_part( 'template-parts/work-device', null, array( 'item' => $b_i, 'form' => 'phone', 'tone' => ( $b_n + 1 ) % 4 + 1 ) ); ?></span>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>

<section <?php echo banks_field_attr( $b_look['care'], 'in-care' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
	<div class="b-wrap">
		<h2 class="p-h2" data-split>The parts that matter more in <?php echo esc_html( strtolower( $b['name'] ) ); ?>.</h2>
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
			<h2 data-split>What <?php echo esc_html( strtolower( $b['label'] ) ); ?> ask us.</h2>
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

<nav class="in-others" aria-label="Other industries">
	<div class="b-wrap">
		<p class="in-others__h">Other fields we work in</p>
		<ul>
			<?php foreach ( $b_all as $b_k => $b_o ) : ?>
				<?php
				if ( $b_k === $b_slug ) {
					continue;
				}
				?>
				<li><a href="<?php echo esc_url( banks_route( '/industries/' . $b_k . '/', '/industries/' ) ); ?>"><?php echo esc_html( $b_o['name'] ); ?></a></li>
			<?php endforeach; ?>
			<li><a href="<?php echo esc_url( $b_hub ); ?>">All industries</a></li>
		</ul>
	</div>
</nav>

<?php
get_template_part(
	'template-parts/closing',
	null,
	array(
		'title'  => 'Tell us how your ' . ( 'non-profit' === $b_slug ? 'organisation' : 'business' ) . ' runs.',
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
				'name'        => 'Websites, web apps and custom solutions for ' . strtolower( $b['label'] ),
				'description' => $b['answer'],
				'url'         => $b_url,
				'serviceType' => 'Web design, web app development and automation',
				'audience'    => array(
					'@type'        => 'BusinessAudience',
					'audienceType' => $b['label'],
				),
				'areaServed'  => array( 'Nigeria', 'United States', 'United Kingdom', 'Canada', 'Kenya', 'Australia' ),
				'provider'    => array(
					'@type' => 'Organization',
					'@id'   => banks_main_url( '/' ) . '#organization',
					'name'  => 'Banks Solutions',
					'url'   => banks_main_url( '/' ),
				),
				'hasOfferCatalog' => array(
					'@type'           => 'OfferCatalog',
					'name'            => 'What we build for ' . strtolower( $b['label'] ),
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
						'name'     => 'Industries',
						'item'     => $b_hub,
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
