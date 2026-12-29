<?php
/*
 * Page not found, built as a scene: a piece has fallen out of the road and the dot keeps rolling into the
 * hole. A visitor puts the piece back (drag it, or press the button) and the dots roll home. Below it, the
 * pages they were probably after. Motion lives in lost.js; without it the broken road is a still drawing.
 */
get_header();

$b_guides = (int) wp_count_posts( 'post' )->publish;
$b_ways   = array(
	array( '/solutions/', 'Solutions', 'Websites, web apps, automation and AI, and what each one is for.', 'cobalt' ),
	array( '/work/', 'Work', 'What we have built, and for whom.', 'coral' ),
	array( '/managed-websites/', 'Managed websites', 'A website on a monthly plan, looked after for you.', 'lilac' ),
	array( '/knowledge/', 'Knowledge', $b_guides . ' free guides in plain English.', 'sky' ),
	array( '/contact/', 'Contact', 'Tell us what you were looking for and we will point you to it.', 'signal' ),
);
?>
<section class="lo-hero p-hero p-show f-coral" data-hero>
	<div class="b-wrap">
		<h1 class="p-title lo-title">This page went off course<span class="s-dot">.</span></h1>
		<p class="p-lede" data-mended="Road mended. The page is still gone, but everything else is where it should be.">The link may be old, or the page moved when we rebuilt the site.</p>
		<div class="p-actions">
			<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( banks_main_url( '/' ) ); ?>" data-magnetic>Back to the homepage</a>
			<a class="b-btn b-btn--on b-btn--lg" href="<?php echo esc_url( banks_main_url( '/work/' ) ); ?>">See the work</a>
		</div>
	</div>
	<div class="lo-scene">
		<svg class="lo-road" viewBox="0 0 1440 430" aria-hidden="true" focusable="false">
			<g class="lo-home">
				<path d="M1262 112V34l66-46 66 46v78z"/>
				<path class="lo-door" d="M1306 112V62a22 22 0 0 1 44 0v50z"/>
			</g>
			<path class="lo-way lo-in" d="M-60 122C150 122 240 252 440 252S600 204 690 204"/>
			<path class="lo-lane" d="M-60 122C150 122 240 252 440 252S600 204 690 204"/>
			<path class="lo-way lo-out" d="M950 204C1060 204 1110 132 1240 132H1520"/>
			<path class="lo-lane" d="M950 204C1060 204 1110 132 1240 132H1520"/>
			<g class="lo-piece" transform="translate(700 372) rotate(-7)">
				<path class="lo-way" d="M0 0H260"/>
				<path class="lo-lane" d="M8 0H260"/>
				<rect class="lo-grab" x="-30" y="-50" width="320" height="100"/>
			</g>
			<circle class="lo-dot" cx="560" cy="170" r="30"/>
		</svg>
		<p class="lo-fix" hidden><button class="b-btn" type="button">Put the road back</button></p>
	</div>
</section>

<section class="lo-ways">
	<div class="b-wrap">
		<h2 class="p-h2" data-split>Probably one of these.</h2>
		<ul class="p-rows">
			<?php foreach ( $b_ways as $b_w ) : ?>
				<?php
				$b_url = banks_route( $b_w[0] );
				if ( ! $b_url ) {
					continue;
				}
				?>
				<li class="p-row" style="<?php echo esc_attr( banks_row_style( $b_w[3] ) ); ?>">
					<a class="p-row__in" href="<?php echo esc_url( $b_url ); ?>">
						<span class="p-row__name"><?php echo esc_html( $b_w[1] ); ?></span>
						<span class="p-row__text"><?php echo esc_html( $b_w[2] ); ?></span>
						<span class="p-row__go" aria-hidden="true"></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php
get_footer();
