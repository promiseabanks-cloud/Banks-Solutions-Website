<?php
/*
 * One case study (/work/<project>/). It opens on the same wall the project has on the Work page
 * (banks_work_wall()). A project with a written study in Banks Core is told in full by
 * template-parts/case-study.php; one without gets the short version: the project in a laptop and
 * a phone, the facts and the story. Both end on the next project, on its wall, and the brief.
 * Motion lives in case.js, and everything reads with JavaScript off.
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
	$b_summary .= sprintf( ', in %s', ctype_upper( substr( $b_item['industry'], 0, 2 ) ) ? $b_item['industry'] : strtolower( $b_item['industry'] ) );
}
$b_summary .= $b_item['place'] ? sprintf( ', based in %s.', $b_item['place'] ) : '.';
if ( $b_item['domain'] ) {
	$b_summary .= sprintf( ' It is live at %s.', $b_item['domain'] );
}
$b_story = trim( get_the_content() );
$b_study = function_exists( 'banks_core_case_study' ) && $b_item['domain'] ? banks_core_case_study( $b_item['domain'] ) : null;
$b_wall  = banks_work_wall( $b_item );

// The closing call takes a colour that neither this project nor the next one has.
$b_turn  = array( 'coral', 'lilac', 'sky', 'signal' );
$b_turn  = array_merge( array_slice( $b_turn, $b_at % 4 ), array_slice( $b_turn, 0, $b_at % 4 ) );
$b_close = current( array_diff( $b_turn, array( $b_wall, $b_next ? banks_work_wall( $b_next ) : '' ) ) );
$b_tags  = array(
	'1904solutions.com' => 'car number 12',
	'bimbomesele.com'   => 'listening',
	'peakstonelaw.ca'   => 'deciding now',
	'kuupsy.com'        => 'still browsing',
);
?>
<div class="cs-scope"<?php echo ( $b_study && ! empty( $b_study['theme'] ) ) ? ' style="--cs-bg:' . esc_attr( $b_study['theme'][0] ) . ';--cs-ac:' . esc_attr( $b_study['theme'][1] ) . ';--cs-on:' . esc_attr( banks_ink_on( $b_study['theme'][1], $b_study['theme'][0] ) ) . '"' : ''; ?>>
<?php if ( $b_study ) : ?>
	<?php
	get_template_part(
		'template-parts/case-study',
		null,
		array(
			'item'  => $b_item,
			'study' => $b_study,
			'at'    => $b_at,
			'count' => count( $b_all ),
			'start' => $b_start,
			'wall'  => $b_wall,
		)
	);
	?>
<?php else : ?>
<section <?php echo banks_field_attr( $b_wall, 'cx-open p-hero' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?> data-hero>
		<div class="b-wrap">
			<p class="p-crumbs"><span><a href="<?php echo esc_url( banks_main_url( '/work/' ) ); ?>">Work</a>, project <?php echo esc_html( sprintf( '%d of %d', $b_at + 1, max( 1, count( $b_all ) ) ) ); ?></span></p>
			<h1 class="cx-name" style="--n:<?php echo esc_attr( banks_work_fit( $b_item['title'] ) ); ?>"><?php echo esc_html( $b_item['title'] ); ?><span class="s-dot">.</span></h1>
			<div class="cx-open__row">
			<p class="cx-lede"><?php echo esc_html( $b_item['excerpt'] ? $b_item['excerpt'] : $b_summary ); ?></p>
			<div class="cx-open__act">
				<?php if ( $b_item['url'] ) : ?>
					<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b_item['url'] ); ?>" target="_blank" rel="noopener" data-magnetic>Visit <?php echo esc_html( $b_item['domain'] ); ?><span aria-hidden="true"> ↗</span><span class="b-sr"> (opens in a new tab)</span></a>
				<?php endif; ?>
				<a class="b-btn b-btn--on b-btn--lg" href="<?php echo esc_url( $b_start ); ?>">Start a project like this</a>
			</div>
			</div>
		</div>
		<div class="cs-rig" aria-hidden="true">
			<div class="cs-rig__laptop"><?php get_template_part( 'template-parts/work-device', null, array( 'item' => $b_item, 'form' => 'laptop', 'tone' => $b_tone, 'eager' => true ) ); ?></div>
			<div class="cs-rig__phone"><?php get_template_part( 'template-parts/work-device', null, array( 'item' => $b_item, 'form' => 'phone', 'tone' => $b_tone % 4 + 1 ) ); ?></div>
		</div>
</section>

<section class="cs-body">
	<div class="b-wrap">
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
		<?php if ( $b_story || $b_item['result'] ) : // Without a story the opening already says it all. ?>
		<div class="cs-story">
			<h2 data-split><?php echo esc_html( $b_item['result'] ? $b_item['result'] : sprintf( 'What we built for %s.', $b_item['title'] ) ); ?></h2>
			<div class="cs-prose">
				<?php if ( $b_story ) : ?>
					<?php the_content(); ?>
				<?php else : ?>
					<p><?php echo esc_html( $b_summary ); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<?php if ( $b_next ) : ?>
	<section <?php echo banks_field_attr( banks_work_wall( $b_next ), 'cs-next' . ( mb_strlen( $b_next['title'] ) > 16 ? ' is-long' : '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?> style="--n:<?php echo esc_attr( banks_work_fit( $b_next['title'] ) ); ?>">
		<a class="cs-next__link" href="<?php echo esc_url( $b_next['link'] ); ?>">
			<span class="b-wrap cs-next__inner">
				<span class="cs-next__copy">
					<span class="cs-next__label">Next project</span>
					<span class="cs-next__name"><?php echo esc_html( $b_next['title'] ); ?></span>
					<span class="cs-next__field"><?php echo esc_html( $b_next['industry'] ); ?><span aria-hidden="true"> →</span></span>
				</span>
				<span class="cs-next__rig" aria-hidden="true"><?php get_template_part( 'template-parts/work-device', null, array( 'item' => $b_next, 'form' => 'laptop', 'tone' => ( $b_at + 1 ) % 4 + 1 ) ); ?></span>
			</span>
		</a>
	</section>
<?php endif; ?>

<?php
get_template_part(
	'template-parts/closing',
	null,
	array(
		'title' => $b_study && ! empty( $b_study['ask'] ) ? $b_study['ask'] : 'Want one like this?',
		'text'  => 'Tell us about your business. Within two working days you’ll have what we’d build, how long it takes and a fixed price.',
		'url'   => $b_start,
		'field' => $b_close,
		'tag'   => isset( $b_tags[ $b_item['domain'] ] ) ? $b_tags[ $b_item['domain'] ] : 'next in line',
	)
);
?>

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
					'abstract' => $b_study ? $b_study['lede'] : ( $b_item['excerpt'] ? $b_item['excerpt'] : $b_summary ),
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
