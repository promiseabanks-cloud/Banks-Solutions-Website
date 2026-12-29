<?php
/**
 * The drawing of one field or city. They share one stage, 480 by 220, standing on its bottom edge.
 * Colours come from banks_field_look(): --fa the main shape, --fb its shade, --fc the light parts, --fd the dot.
 *
 * Args: key (an industry or city slug), on (true for the one the Industries page starts with).
 *
 * @package Banks
 */

$b_art = array();
foreach ( banks_field_look( $args['key'] )['art'] as $b_n => $b_c ) {
	$b_art[] = '--f' . 'abcd'[ $b_n ] . ':var(--b-' . $b_c . ')';
}
?>
<svg class="fd fd--<?php echo esc_attr( $args['key'] ); ?><?php echo empty( $args['on'] ) ? '' : ' is-on'; ?>" style="<?php echo esc_attr( implode( ';', $b_art ) ); ?>" viewBox="0 0 480 220" aria-hidden="true" focusable="false">
	<?php if ( 'finance' === $args['key'] ) : ?>
		<g class="fd-a"><path class="fd-rise" d="M56 202h368v18H56zM78 184h324v18H78z"/></g>
		<g class="fd-b"><path class="fd-grow" d="M104 90h32v94h-32z"/><path class="fd-grow" d="M184 90h32v94h-32z"/><path class="fd-grow" d="M264 90h32v94h-32z"/><path class="fd-grow" d="M344 90h32v94h-32z"/></g>
		<path class="fd-a fd-drop" d="M240 0l172 72v18H68V72z"/>
		<circle class="fd-dot" cx="240" cy="50" r="15"/>
	<?php elseif ( 'legal' === $args['key'] ) : ?>
		<path class="fd-b fd-rise" d="M176 220c0-14 10-22 26-22h76c16 0 26 8 26 22z"/><path class="fd-b fd-grow" d="M233 40h14v164h-14z"/>
		<g class="fd-swing" data-o="240 42" data-r="7">
			<path class="fd-a" d="M88 36h304a6 6 0 0 1 0 12H88a6 6 0 0 1 0-12z"/>
			<path class="fd-line" d="M96 44l-42 84M96 44l42 84M384 44l-42 84M384 44l42 84"/>
			<path class="fd-a" d="M42 126h108a54 44 0 0 1-108 0zM330 126h108a54 44 0 0 1-108 0z"/>
			<circle class="fd-dot" cx="384" cy="109" r="17"/>
		</g>
		<circle class="fd-a" cx="240" cy="42" r="15"/>
	<?php elseif ( 'hospitality' === $args['key'] ) : ?>
		<path class="fd-b fd-grow" d="M36 60a14 14 0 0 1 28 0v160H36zM372 118a12 12 0 0 1 24 0v102h-24z"/>
		<path class="fd-c fd-rise" d="M64 138h308v46H64z"/><rect class="fd-c fd-rise" x="74" y="102" width="92" height="40" rx="18"/>
		<path class="fd-a fd-rise" d="M178 144c0-14 9-22 22-22h150c14 0 22 8 22 22v52H178z"/>
		<path class="fd-b fd-grow" d="M431 96h8v124h-8z"/><circle class="fd-dot" cx="435" cy="94" r="17"/><path class="fd-a fd-drop" d="M416 40h38l20 50h-78z"/>
	<?php elseif ( 'education' === $args['key'] ) : ?>
		<path class="fd-b fd-rise" d="M112 200h256v20H112z"/><path class="fd-c fd-rise" d="M128 180h224v20H128z"/>
		<path class="fd-b fd-drop" d="M150 98v56c0 32 180 32 180 0V98z"/><path class="fd-a fd-drop" d="M240 16l204 74-204 74L36 90z"/>
		<g class="fd-swing" data-o="404 92" data-r="12"><path class="fd-line" d="M404 92v66"/><circle class="fd-dot" cx="404" cy="170" r="16"/></g>
	<?php elseif ( 'health' === $args['key'] ) : ?>
		<path class="fd-b fd-rise" d="M282 20h76a14 14 0 0 1 14 14v36h36a14 14 0 0 1 14 14v72a14 14 0 0 1-14 14h-36v36a14 14 0 0 1-14 14h-76a14 14 0 0 1-14-14v-36h-36a14 14 0 0 1-14-14V84a14 14 0 0 1 14-14h36V34a14 14 0 0 1 14-14z"/>
		<path class="fd-pulse" pathLength="1" d="M4 122h96l22-56 36 122 30-88 16 22h232"/>
		<circle class="fd-dot" cx="440" cy="122" r="17"/>
	<?php elseif ( 'non-profit' === $args['key'] ) : ?>
		<circle class="fd-dot" cx="404" cy="40" r="28"/>
		<path class="fd-stem" pathLength="1" d="M236 196V84"/>
		<path class="fd-a fd-leaf" data-o="236 140" d="M236 140c-76 6-120-32-124-96 74-4 122 30 124 96z"/><path class="fd-c fd-leaf" data-o="236 104" d="M236 104c4-62 44-96 112-94 0 64-42 98-112 94z"/>
		<path class="fd-b fd-rise" d="M40 220c44-46 348-46 392 0z"/>
	<?php elseif ( 'fashion' === $args['key'] ) : ?>
		<g class="fd-swing" data-o="240 10" data-r="5">
			<path class="fd-line" d="M240 44V28c0-6 14-6 14-16a14 14 0 0 0-28 0M240 44l86 34M240 44l-86 34"/>
			<path class="fd-a" d="M192 62c16 24 80 24 96 0l66 20 42 66-46 26-20-30v76H150v-76l-20 30-46-26 42-66z"/>
			<path class="fd-b" d="M150 168h180v20H150z"/>
			<circle class="fd-dot" cx="290" cy="124" r="14"/>
		</g>
	<?php elseif ( 'web-design-lagos' === $args['key'] ) : ?>
		<path class="fd-b fd-grow" d="M54 198h18v22H54zM230 198h18v22h-18zM406 198h18v22h-18z"/><path class="fd-b fd-rise" d="M0 184h480v14H0z"/>
		<g class="fd-drive">
			<path class="fd-a" d="M92 162V66c0-14 10-24 24-24h196c12 0 20 5 26 16l22 42 18 8c8 4 12 10 12 18v26c0 6-4 10-10 10H102c-6 0-10-4-10-10z"/>
			<path class="fd-k" d="M112 62h44v36h-44zM168 62h44v36h-44zM224 62h44v36h-44zM280 62h32l20 36h-52zM92 116h292v8H92zM92 130h297v8H92z"/>
			<circle class="fd-k" cx="152" cy="166" r="22"/><circle class="fd-c" cx="152" cy="166" r="9"/><circle class="fd-k" cx="326" cy="166" r="22"/><circle class="fd-c" cx="326" cy="166" r="9"/>
			<circle class="fd-dot" cx="380" cy="150" r="10"/>
		</g>
	<?php else : ?>
		<circle class="fd-dot" cx="318" cy="62" r="34"/>
		<path class="fd-b fd-rise" d="M140 220c50-112 104-150 158-150s118 60 182 150z"/>
		<path class="fd-a fd-rise" d="M0 220C44 98 96 34 150 34c62 0 100 70 176 186z"/>
		<path class="fd-c fd-rise" d="M54 178h52v42H54zM128 164h64v56h-64z"/><path class="fd-k fd-drop" d="M46 180l34-28 34 28zM118 166l42-34 42 34z"/>
	<?php endif; ?>
</svg>
