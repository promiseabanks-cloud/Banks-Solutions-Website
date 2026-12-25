<?php
/**
 * Numbered steps, with the dot hopping from figure to figure as you scroll (scenes.js, B.hop).
 *
 * Args: steps, a list of array( title, text ) or array( title, text, when ).
 *
 * @package Banks
 */

$b_steps = isset( $args['steps'] ) ? $args['steps'] : array();
?>
<div class="p-steps" style="--n:<?php echo esc_attr( count( $b_steps ) ); ?>">
	<span class="p-steps__ball" aria-hidden="true"></span>
	<ol class="p-steps__list">
		<?php foreach ( $b_steps as $b_i => $b_s ) : ?>
			<li class="p-step">
				<span class="p-step__num" aria-hidden="true"><?php echo esc_html( $b_i + 1 ); ?></span>
				<div class="p-step__text">
					<?php if ( ! empty( $b_s[2] ) ) : ?>
						<p class="p-step__when"><?php echo esc_html( $b_s[2] ); ?></p>
					<?php endif; ?>
					<h3><?php echo esc_html( $b_s[0] ); ?></h3>
					<p><?php echo esc_html( $b_s[1] ); ?></p>
				</div>
			</li>
		<?php endforeach; ?>
	</ol>
</div>
