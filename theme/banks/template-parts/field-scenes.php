<?php
/**
 * The scenes an industry page and a city page share, after the opening: what gets in the way,
 * and what we build for it.
 *
 * Args: scene ('pains' or 'builds'), key (whose colours), title, text, items.
 *
 * @package Banks
 */

if ( 'pains' === $args['scene'] ) :
	?>
<section class="in-pains">
	<div class="b-wrap">
		<div class="p-head">
			<h2 class="p-h2" data-split><?php echo esc_html( $args['title'] ); ?></h2>
			<p><?php echo esc_html( $args['text'] ); ?></p>
		</div>
		<div class="in-pains__track">
			<span class="in-pains__ball" aria-hidden="true"></span>
			<ol class="in-pains__list">
				<?php foreach ( $args['items'] as $b_p ) : ?>
					<li class="in-pain"><h3><?php echo esc_html( $b_p[0] ); ?></h3><p><?php echo esc_html( $b_p[1] ); ?></p></li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>
	<?php
	return;
endif;

$b_sols = banks_industry_solutions();
$b_look = banks_field_look( $args['key'] );
?>
<section <?php echo banks_field_attr( $b_look['builds'], 'in-builds' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?> id="in-builds">
	<div class="b-wrap">
		<h2 class="p-h2" data-split><?php echo esc_html( $args['title'] ); ?></h2>
		<ul class="p-rows">
			<?php foreach ( $args['items'] as $b_x ) : ?>
				<li class="p-row" style="<?php echo esc_attr( banks_row_style( $b_look['field'] ) ); ?>"><a class="p-row__in" href="<?php echo esc_url( banks_route( '/solutions/' . $b_x[0] . '/', '/solutions/' ) ); ?>"><span class="p-row__name"><?php echo esc_html( $b_x[1] ); ?></span><span class="p-row__text"><?php echo esc_html( $b_x[2] ); ?><b><?php echo esc_html( $b_sols[ $b_x[0] ] ); ?></b></span><span class="p-row__go" aria-hidden="true"></span></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
