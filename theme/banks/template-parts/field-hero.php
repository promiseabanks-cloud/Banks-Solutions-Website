<?php
/**
 * Opening of an industry or city page: a drawing of that field standing on the bottom edge, and
 * the day's small jobs being handled beside it, one after the other. Example data. industry.js
 * plays it; every state is in the HTML.
 *
 * Args: key (names the drawing and its colours), crumbs (label, url, current), title, answer, go, feed, feed_label.
 *
 * @package Banks
 */

?>
<section <?php echo banks_field_attr( banks_field_look( $args['key'] )['field'], 'in-hero p-hero p-show' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?> data-hero>
	<div class="b-wrap">
		<nav class="p-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( $args['crumbs'][1] ); ?>"><?php echo esc_html( $args['crumbs'][0] ); ?></a><span aria-hidden="true">/</span><span aria-current="page"><?php echo esc_html( $args['crumbs'][2] ); ?></span></nav>
		<h1 class="p-title"><?php echo esc_html( $args['title'] ); ?><span class="s-dot">.</span></h1>
		<div class="in-hero__row p-un">
			<div class="in-copy p-un">
				<p class="p-lede"><?php echo esc_html( $args['answer'] ); ?></p>
				<div class="p-actions">
					<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $args['go'] ); ?>" data-magnetic>Start a project</a>
					<a class="b-btn b-btn--on b-btn--lg" href="#in-builds">What we build</a>
				</div>
			</div>
			<div class="in-feed" aria-label="<?php echo esc_attr( $args['feed_label'] ); ?>">
				<p class="in-feed__head">Today, handled for you</p>
				<ol class="in-feed__list">
					<?php foreach ( $args['feed'] as $b_f ) : ?>
						<li class="in-note"><span class="in-note__tick" aria-hidden="true"></span><span class="in-note__body"><strong><?php echo esc_html( $b_f[0] ); ?></strong><?php echo esc_html( $b_f[1] ); ?></span></li>
					<?php endforeach; ?>
				</ol>
				<p class="in-feed__foot">No one had to type, chase or forward any of it.</p>
				<span class="in-feed__ball" aria-hidden="true"></span>
			</div>
		</div>
	</div>
	<?php get_template_part( 'template-parts/field-drawing', null, array( 'key' => $args['key'] ) ); ?>
</section>
