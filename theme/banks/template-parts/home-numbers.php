<?php
/**
 * Homepage: the numbers, and one clock for each country we have built for. home.js sets the clocks to the
 * time there now, so without JavaScript only the names show.
 *
 * @package Banks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$b_places = array(
	'Africa/Lagos'     => 'Nigeria',
	'America/New_York' => 'US',
	'Europe/London'    => 'UK',
	'America/Toronto'  => 'Canada',
	'Africa/Nairobi'   => 'Kenya',
	'Australia/Sydney' => 'Australia',
);
?>
<section class="h-numbers" aria-label="Banks Solutions in numbers">
	<div class="b-wrap h-numbers__grid">
		<p class="h-stat h-stat--big"><span class="h-stat__num" data-roll>9.0</span><span class="h-stat__label">client rating out of 10</span></p>
		<div class="h-numbers__rest">
			<p class="h-stat"><span class="h-stat__num" data-roll>7+</span><span class="h-stat__label">brands built</span></p>
			<p class="h-stat"><span class="h-stat__num" data-roll>5</span><span class="h-stat__label">weeks to a live website</span></p>
		</div>
		<div class="h-clocks">
			<p class="h-stat"><span class="h-stat__num" data-roll>6</span><span class="h-stat__label">countries, so somewhere it’s always office hours</span></p>
			<ul class="h-clocks__list">
				<?php foreach ( $b_places as $b_zone => $b_name ) : ?>
					<li class="h-clock" data-zone="<?php echo esc_attr( $b_zone ); ?>"><span class="h-clock__face" aria-hidden="true"><i class="is-h"></i><i class="is-m"></i><i class="is-s"></i></span><b><?php echo esc_html( $b_name ); ?></b><span class="h-clock__time"></span></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>
