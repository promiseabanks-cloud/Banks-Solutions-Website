<?php
/*
 * Page not found, built as a scene: the dot has rolled off the road. Motion lives in lost.js.
 */
get_header();
?>
<section class="lo-hero p-hero f-lagoon" data-dark data-hero>
	<div class="b-wrap">
		<h1 class="p-title lo-title">This page went off course<span class="s-dot">.</span></h1>
		<p class="p-lede">The link may be old, or the page moved when we rebuilt the site.</p>
		<div class="p-actions">
			<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( banks_main_url( '/' ) ); ?>" data-magnetic>Back to the homepage</a>
			<a class="b-btn b-btn--on b-btn--lg" href="<?php echo esc_url( banks_main_url( '/work/' ) ); ?>">See the work</a>
		</div>
	</div>
	<svg class="lo-road" viewBox="0 0 1440 380" aria-hidden="true" focusable="false">
		<path class="lo-way" d="M-60 130C180 130 260 250 480 250S700 180 860 180"/>
		<path class="lo-gap" d="M930 184C1090 200 1180 330 1500 330"/>
		<circle class="lo-dot" cx="1130" cy="330" r="34"/>
	</svg>
</section>
<?php
get_footer();
