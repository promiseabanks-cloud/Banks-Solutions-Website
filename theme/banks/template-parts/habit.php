<?php
/**
 * A flat drawing for each of the four habits on About. Finished as drawn here; about.js plays it.
 *
 * Args: i, 0 to 3 (diagnose, scope, open, review).
 *
 * @package Banks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$b_i = isset( $args['i'] ) ? (int) $args['i'] : 0;
?>
<svg class="ab-draw ab-draw--<?php echo esc_attr( $b_i ); ?>" viewBox="0 0 520 480" aria-hidden="true" focusable="false">
	<?php if ( 0 === $b_i ) : // A list, a magnifier, and the one thing that is stuck. ?>
		<?php foreach ( array( 360, 440, 300, 400, 340 ) as $b_n => $b_w ) : ?>
			<rect class="d-mid ab-draw__row" x="20" y="<?php echo esc_attr( 30 + $b_n * 88 ); ?>" width="<?php echo esc_attr( $b_w ); ?>" height="52" rx="26"/>
		<?php endforeach; ?>
		<circle class="d-dot ab-draw__dot" cx="278" cy="232" r="30"/>
		<g class="ab-draw__lens"><path class="d-line" d="M372 326L472 426" stroke-width="44"/><circle class="d-line" cx="278" cy="232" r="128" stroke-width="30"/></g>
	<?php elseif ( 1 === $b_i ) : // The written scope: what is in, what is not worth it, one fixed price. ?>
		<rect class="d-paper" x="60" y="10" width="400" height="460" rx="36"/>
		<?php foreach ( array( 190, 230, 160 ) as $b_n => $b_w ) : ?>
			<rect class="d-soft" x="170" y="<?php echo esc_attr( 66 + $b_n * 76 ); ?>" width="<?php echo esc_attr( $b_w ); ?>" height="26" rx="13"/>
			<?php if ( 2 === $b_n ) : ?>
				<path class="d-ink ab-draw__cut" pathLength="1" d="M104 231H352" stroke-width="10"/>
			<?php else : ?>
				<path class="d-ink ab-draw__tick" pathLength="1" d="M102 <?php echo esc_attr( 80 + $b_n * 76 ); ?>l14 14 26-30" stroke-width="11"/>
			<?php endif; ?>
		<?php endforeach; ?>
		<path class="d-softline" d="M100 306H420" stroke-width="6"/>
		<rect class="d-deep ab-draw__price" x="100" y="348" width="236" height="74" rx="37"/>
		<circle class="d-dot ab-draw__dot" cx="383" cy="385" r="37"/>
	<?php elseif ( 2 === $b_i ) : // A page going up in stages, in full view. ?>
		<rect class="d-paper" x="10" y="20" width="500" height="380" rx="36"/>
		<circle class="d-softfill" cx="50" cy="56" r="9"/><circle class="d-softfill" cx="78" cy="56" r="9"/><circle class="d-softfill" cx="106" cy="56" r="9"/>
		<rect class="d-deep ab-draw__block" x="40" y="92" width="440" height="126" rx="22"/>
		<rect class="d-foam ab-draw__block" x="40" y="236" width="136" height="134" rx="22"/>
		<rect class="d-soft ab-draw__block" x="192" y="236" width="136" height="134" rx="22"/>
		<rect class="d-foam ab-draw__block" x="344" y="236" width="136" height="134" rx="22"/>
		<path class="d-track" d="M30 446H490" stroke-width="10"/>
		<path class="d-foamline ab-draw__done" pathLength="1" d="M30 446H490" stroke-width="10"/>
		<circle class="d-dot ab-draw__dot" cx="490" cy="446" r="22"/>
	<?php else : // Every piece gets a person's tick. ?>
		<?php for ( $b_n = 0; $b_n < 9; $b_n++ ) : ?>
			<?php
			$b_x = 40 + ( $b_n % 3 ) * 152;
			$b_y = 40 + intdiv( $b_n, 3 ) * 148;
			?>
			<rect class="d-foam ab-draw__tile" x="<?php echo esc_attr( $b_x ); ?>" y="<?php echo esc_attr( $b_y ); ?>" width="136" height="132" rx="30"/>
			<?php if ( 8 !== $b_n ) : ?>
				<path class="d-ink ab-draw__tick" pathLength="1" d="M<?php echo esc_attr( $b_x + 42 ); ?> <?php echo esc_attr( $b_y + 68 ); ?>l19 19 34-40" stroke-width="13"/>
			<?php endif; ?>
		<?php endfor; ?>
		<circle class="d-dot ab-draw__dot" cx="412" cy="402" r="38"/>
	<?php endif; ?>
</svg>
