<?php
/**
 * Every capability of a product, by area: an index that follows you down the page (a sticky
 * side list on wide screens, a row of chips on phones) with the dot beside the area you are
 * reading, and each area's capabilities as open rows under a panel in its own colour. Used by the
 * Labs product pages and the Banks Business Engine page. Styles in product.css, the index and the
 * motion in product.js.
 *
 * Args: name, groups, and fields: the colours the areas take in turn.
 *
 * @package Banks
 */

$b_name   = isset( $args['name'] ) ? $args['name'] : '';
$b_groups = isset( $args['groups'] ) ? $args['groups'] : array();
if ( empty( $b_groups['items'] ) ) {
	return;
}
$b_fields = isset( $args['fields'] ) ? $args['fields'] : array( 'sky', 'coral', 'lilac', 'signal', 'cobalt', 'silver' );
$b_total  = 0;
foreach ( $b_groups['items'] as $b_g ) {
	$b_total += count( $b_g['feats'] );
}
?>
<section class="lp-caps" id="capabilities">
	<div class="b-wrap">
		<div class="p-head">
			<h2 class="p-h2" data-split><?php echo esc_html( $b_groups['title'] ); ?></h2>
			<p><?php echo esc_html( $b_groups['lede'] ); ?></p>
		</div>
		<div class="lp-caps__grid">
			<nav class="lp-index" aria-label="<?php echo esc_attr( $b_name . ' capabilities' ); ?>">
				<p class="lp-index__sum"><?php echo esc_html( sprintf( '%1$d capabilities in %2$d areas', $b_total, count( $b_groups['items'] ) ) ); ?></p>
				<ol>
					<?php foreach ( $b_groups['items'] as $b_i => $b_g ) : ?>
						<li style="--c:var(--b-<?php echo esc_attr( $b_fields[ $b_i % count( $b_fields ) ] ); ?>)"><a href="#cap-<?php echo esc_attr( $b_g['key'] ); ?>"<?php echo 0 === $b_i ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $b_g['title'] ); ?></a></li>
					<?php endforeach; ?>
				</ol>
			</nav>
			<div class="lp-groups">
				<?php foreach ( $b_groups['items'] as $b_i => $b_g ) : ?>
					<section class="lp-group" id="cap-<?php echo esc_attr( $b_g['key'] ); ?>" aria-labelledby="cap-<?php echo esc_attr( $b_g['key'] ); ?>-t">
						<header <?php echo banks_field_attr( $b_fields[ $b_i % count( $b_fields ) ], 'lp-group__head' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
							<h3 id="cap-<?php echo esc_attr( $b_g['key'] ); ?>-t"><?php echo esc_html( $b_g['title'] ); ?></h3>
							<p><?php echo esc_html( $b_g['blurb'] ); ?></p>
						</header>
						<ul class="lp-feats">
							<?php foreach ( $b_g['feats'] as $b_f ) : ?>
								<li class="lp-feat"><h4><?php echo esc_html( $b_f[0] ); ?></h4><p><?php echo esc_html( $b_f[1] ); ?></p></li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
