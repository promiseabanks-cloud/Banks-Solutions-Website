<?php
/**
 * Client work on the homepage: a wheel of names that turns with the scroll, and two screens that
 * change with it. Everything around them is black and white, so the only colour is the clients'.
 *
 * The list below is the whole section on its own: a picture, a name and a field for each project, each
 * linked to its story. With the film on (home.js) the pictures step aside, the names become the wheel
 * and the recordings play on the computer and the phone.
 *
 * @package Banks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Which projects are shown here, in order. All of them are on /work/.
$b_order = array( 'peakstonelaw.ca', 'kuupsy.com', '1904solutions.com', 'bimbomesele.com', '67bc.org', 'cedrusmfb.com', 'umihairbraids.com', 'ejshairworld.com', 'thestanleyjegedefoundation.org' );
$b_shown = array();
foreach ( banks_work_items() as $b_item ) {
	$b_at = array_search( $b_item['domain'], $b_order, true );
	if ( false !== $b_at && $b_item['poster'] ) {
		$b_shown[ $b_at ] = $b_item;
	}
}
ksort( $b_shown );
if ( ! $b_shown ) {
	return;
}
?>
<section class="h-work" aria-labelledby="h-work-title">
	<div class="b-wrap h-work__head">
		<h2 id="h-work-title" data-split>Built for real <b>businesses.</b></h2>
		<a class="b-more" href="<?php echo esc_url( banks_route( '/work/', '/solutions/' ) ); ?>">See all our work</a>
	</div>
	<div class="h-wheel" style="--n:<?php echo esc_attr( count( $b_shown ) ); ?>">
		<div class="h-wheel__stage">
			<ol class="b-wrap h-cls">
				<?php foreach ( $b_shown as $b_item ) : ?>
					<li class="h-cl" data-domain="<?php echo esc_attr( $b_item['domain'] ); ?>" data-desk="<?php echo esc_url( $b_item['poster'] ); ?>" data-desk-film="<?php echo esc_url( $b_item['video'] ); ?>" data-phone="<?php echo esc_url( $b_item['poster_phone'] ); ?>" data-phone-film="<?php echo esc_url( $b_item['video_phone'] ); ?>">
						<a class="h-cl__a" href="<?php echo esc_url( $b_item['link'] ); ?>">
							<img class="h-cl__pic" src="<?php echo esc_url( $b_item['poster'] ); ?>" width="1280" height="800" loading="lazy" decoding="async" alt="">
							<h3 class="h-cl__name"><?php echo esc_html( preg_replace( '/^The /', '', $b_item['title'] ) ); ?></h3>
						</a>
						<p class="h-cl__field"><?php echo esc_html( $b_item['industry'] . ( $b_item['place'] ? ', ' . $b_item['place'] : '' ) ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
			<?php // Filled and turned by home.js. The names above already say everything these show. ?>
			<div class="h-wheel__screens" aria-hidden="true">
				<div class="h-desk"><p class="h-desk__bar"><i></i><i></i><i></i><span></span></p><div class="h-desk__view"></div></div>
				<div class="h-phone"><p class="h-phone__top"><span></span><i></i></p><div class="h-phone__view"></div><p class="h-phone__bar"><span></span></p></div>
			</div>
			<div class="h-wheel__foot" aria-hidden="true"><p><span></span></p><a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( reset( $b_shown )['link'] ); ?>" tabindex="-1">Read the story</a></div>
		</div>
	</div>
</section>
