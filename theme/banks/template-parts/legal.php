<?php
/**
 * A legal page: the small print under a magnifying glass (a visitor can move it), the same thing in plain
 * words, a contents list that follows the reader on wide screens, then the numbered sections, each number on
 * a colour of its own. Used by page-privacy-policy.php and page-terms.php; motion and the contents highlight
 * live in legal.js, and without it the glass rests on the first lines.
 *
 * Args: h1, lede, updated (Y-m-d), field (the opening's colour), plain (the plain words' colour), summary
 * (strings), sections (arrays of id, title, body). A body item is a paragraph string, or
 * array( 'list', array( strings ) ). Strings may carry <a href> and <strong>, nothing else.
 *
 * @package Banks
 */

$b       = $args;
$b_field = isset( $b['field'] ) ? $b['field'] : 'lilac';
$b_plain = isset( $b['plain'] ) ? $b['plain'] : 'black';
$b_tones = array( 'coral', 'sky', 'signal', 'lilac', 'clay', 'cobalt' );
$b_allow = array(
	'a'      => array( 'href' => true ),
	'strong' => array(),
);

// The page's own first paragraphs, as the small print.
$b_print = array();
foreach ( $b['sections'] as $b_s ) {
	foreach ( $b_s['body'] as $b_item ) {
		$b_print[] = wp_strip_all_tags( is_array( $b_item ) ? implode( ' ', $b_item[1] ) : $b_item );
	}
}
$b_print = array_slice( $b_print, 0, 12 );
?>
<section <?php echo banks_field_attr( $b_field, 'lg-hero p-hero p-show' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?> data-hero>
	<div class="b-wrap lg-top">
		<div class="lg-say p-un">
			<h1 class="p-title lg-title"><?php echo esc_html( $b['h1'] ); ?><span class="s-dot">.</span></h1>
			<div class="p-lede">
				<p><?php echo wp_kses( $b['lede'], $b_allow ); ?></p>
				<p class="lg-meta">Last updated <time datetime="<?php echo esc_attr( $b['updated'] ); ?>"><?php echo esc_html( date_i18n( 'j F Y', strtotime( $b['updated'] ) ) ); ?></time>. <?php echo esc_html( banks_detail( 'legal' ) ); ?>, RC <?php echo esc_html( banks_detail( 'rc' ) ); ?>.</p>
			</div>
		</div>
		<div class="lg-sheet" aria-hidden="true">
			<?php foreach ( array( 'lg-small', 'lg-lens' ) as $b_part ) : ?>
				<div class="<?php echo esc_attr( $b_part ); ?>"><div class="lg-print">
					<?php foreach ( $b_print as $b_line ) : ?>
						<p><?php echo esc_html( $b_line ); ?></p>
					<?php endforeach; ?>
				</div></div>
			<?php endforeach; ?>
			<i class="lg-grip"></i>
		</div>
	</div>
</section>

<div class="rd-progress" style="<?php echo esc_attr( banks_mark_style( $b_field ) ); ?>" aria-hidden="true" hidden><span></span><i></i></div>

<section <?php echo banks_field_attr( $b_plain, 'lg-plain' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
	<div class="b-wrap">
		<h2 class="p-h2" data-split>In plain words.</h2>
		<ul class="lg-plain__list">
			<?php foreach ( $b['summary'] as $b_i => $b_line ) : ?>
				<li style="<?php echo esc_attr( banks_mark_style( $b_tones[ $b_i % count( $b_tones ) ] ) ); ?>"><span><?php echo wp_kses( $b_line, $b_allow ); ?></span></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="lg-body">
	<div class="b-wrap lg-grid">
		<nav class="lg-toc" aria-label="On this page">
			<p class="lg-toc__label">On this page</p>
			<ol>
				<?php foreach ( $b['sections'] as $b_i => $b_s ) : ?>
					<li style="<?php echo esc_attr( banks_mark_style( $b_tones[ $b_i % count( $b_tones ) ] ) ); ?>"><a href="#<?php echo esc_attr( $b_s['id'] ); ?>"><span><?php echo esc_html( $b_i + 1 ); ?></span><?php echo esc_html( $b_s['title'] ); ?></a></li>
				<?php endforeach; ?>
			</ol>
		</nav>

		<div class="lg-doc">
			<?php foreach ( $b['sections'] as $b_i => $b_s ) : ?>
				<section class="lg-sec" id="<?php echo esc_attr( $b_s['id'] ); ?>" aria-labelledby="<?php echo esc_attr( $b_s['id'] ); ?>-h" style="<?php echo esc_attr( banks_mark_style( $b_tones[ $b_i % count( $b_tones ) ] ) ); ?>">
					<h2 id="<?php echo esc_attr( $b_s['id'] ); ?>-h"><span class="lg-sec__n"><?php echo esc_html( $b_i + 1 ); ?></span><?php echo esc_html( $b_s['title'] ); ?></h2>
					<?php foreach ( $b_s['body'] as $b_item ) : ?>
						<?php if ( is_array( $b_item ) && 'list' === $b_item[0] ) : ?>
							<ul>
								<?php foreach ( $b_item[1] as $b_li ) : ?>
									<li><?php echo wp_kses( $b_li, $b_allow ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php else : ?>
							<p><?php echo wp_kses( $b_item, $b_allow ); ?></p>
						<?php endif; ?>
					<?php endforeach; ?>
				</section>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<script type="application/ld+json">
<?php
echo wp_json_encode(
	array(
		'@context'     => 'https://schema.org',
		'@type'        => 'WebPage',
		'name'         => $b['h1'],
		'url'          => banks_main_url( $b['path'] ),
		'dateModified' => $b['updated'],
		'description'  => wp_strip_all_tags( $b['lede'] ),
		'publisher'    => array(
			'@type' => 'Organization',
			'@id'   => banks_main_url( '/' ) . '#organization',
			'name'  => 'Banks Solutions',
			'url'   => banks_main_url( '/' ),
		),
	),
	JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
?>
</script>
