<?php
/**
 * The drawings on the homepage's "Six ways" run, one per service. Flat shapes in the living
 * colours; home.js plays each one as its panel scrolls into view. Decorative only.
 *
 * @package Banks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$b_n = isset( $args['n'] ) ? (int) $args['n'] : 1;

if ( 1 === $b_n ) : // A shop page building itself. ?>
<svg class="a a--web" viewBox="0 0 400 400">
	<rect class="a-pop" x="30" y="50" width="340" height="300" rx="18" fill="var(--b-white)"/>
	<path class="a-pop" d="M30 68a18 18 0 0 1 18-18h304a18 18 0 0 1 18 18v22H30Z" fill="var(--b-black)"/>
	<circle cx="54" cy="70" r="5" fill="var(--b-white)"/><circle cx="72" cy="70" r="5" fill="var(--b-white)"/>
	<rect class="a-pop" x="54" y="114" width="180" height="22" rx="6" fill="var(--b-ink)"/>
	<rect class="a-pop" x="54" y="146" width="120" height="12" rx="6" fill="var(--b-rule)"/>
	<rect class="a-pop" x="282" y="116" width="64" height="30" rx="15" fill="var(--b-signal)"/>
	<g class="a-pop"><rect x="54" y="184" width="88" height="96" rx="12" fill="var(--b-coral)"/><path d="M80 236c0-22 8-30 18-30s18 8 18 30v22H80Z" fill="var(--b-black)"/><rect x="54" y="292" width="60" height="10" rx="5" fill="var(--b-ink)"/><rect x="54" y="310" width="40" height="10" rx="5" fill="var(--b-graphite)"/></g>
	<g class="a-pop"><rect x="156" y="184" width="88" height="96" rx="12" fill="var(--b-cobalt)"/><path d="M176 222h48l8 40h-64Z" fill="var(--b-paper)"/><path d="M188 224v-8a12 12 0 0 1 24 0v8" fill="none" stroke="var(--b-paper)" stroke-width="5"/><rect x="156" y="292" width="66" height="10" rx="5" fill="var(--b-ink)"/><rect x="156" y="310" width="36" height="10" rx="5" fill="var(--b-graphite)"/></g>
	<g class="a-pop"><rect x="258" y="184" width="88" height="96" rx="12" fill="var(--b-lilac)"/><circle cx="302" cy="232" r="26" fill="none" stroke="var(--b-black)" stroke-width="10"/><rect x="258" y="292" width="54" height="10" rx="5" fill="var(--b-ink)"/><rect x="258" y="310" width="44" height="10" rx="5" fill="var(--b-graphite)"/></g>
</svg>
<?php elseif ( 2 === $b_n ) : // A week filling with bookings. ?>
<svg class="a a--app" viewBox="0 0 400 400">
	<rect class="a-pop" x="30" y="46" width="340" height="308" rx="18" fill="var(--b-white)"/>
	<?php foreach ( array( 'Mon', 'Tue', 'Wed', 'Thu' ) as $b_k => $b_d ) : ?>
		<text x="<?php echo esc_attr( 50 + $b_k * 78 ); ?>" y="84" font-size="17"><?php echo esc_html( $b_d ); ?></text>
	<?php endforeach; ?>
	<path d="M30 102h340M124 102v252M202 102v252M280 102v252" stroke="var(--b-rule)" stroke-width="2"/>
	<rect class="a-drop" x="44" y="118" width="70" height="62" rx="10" fill="var(--b-cobalt)"/>
	<rect class="a-drop" x="44" y="246" width="70" height="40" rx="10" fill="var(--b-sky)"/>
	<rect class="a-drop" x="132" y="154" width="62" height="98" rx="10" fill="var(--b-black)"/>
	<rect class="a-drop" x="210" y="118" width="62" height="44" rx="10" fill="var(--b-lilac)"/>
	<rect class="a-drop" x="210" y="206" width="62" height="74" rx="10" fill="var(--b-coral)"/>
	<rect class="a-drop" x="288" y="138" width="68" height="54" rx="10" fill="var(--b-black)"/>
	<g class="a-drop"><rect x="288" y="232" width="68" height="70" rx="10" fill="var(--b-signal)"/><path d="m308 267 10 10 18-20" fill="none" stroke="var(--b-ink)" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/></g>
</svg>
<?php elseif ( 3 === $b_n ) : // One enquiry moving down the line to paid. ?>
<svg class="a a--auto" viewBox="0 0 400 400">
	<path class="a-track" d="M70 74h170a62 62 0 0 1 0 124H150a62 62 0 0 0 0 124h180" fill="none" stroke="color-mix(in srgb,var(--b-white) 24%,var(--b-cobalt))" stroke-width="16" stroke-linecap="round"/>
	<path class="a-draw" d="M70 74h170a62 62 0 0 1 0 124H150a62 62 0 0 0 0 124h180" fill="none" stroke="var(--b-white)" stroke-width="16" stroke-linecap="round"/>
	<g class="a-pop"><circle cx="70" cy="74" r="30" fill="var(--b-sky)"/><path d="M57 66h26v16H69l-7 7v-7h-5Z" fill="var(--b-black)"/></g>
	<g class="a-pop"><circle cx="302" cy="136" r="30" fill="var(--b-lilac)"/><circle cx="302" cy="129" r="8" fill="var(--b-black)"/><path d="M286 152a16 16 0 0 1 32 0Z" fill="var(--b-black)"/></g>
	<g class="a-pop"><circle cx="88" cy="260" r="30" fill="var(--b-coral)"/><path d="M76 246h24v28H76Z" fill="var(--b-black)"/><path d="M81 255h14M81 263h9" stroke="var(--b-coral)" stroke-width="3"/></g>
	<g class="a-pop"><circle cx="330" cy="322" r="38" fill="var(--b-signal)"/><text x="330" y="335" text-anchor="middle" font-size="36">₦</text></g>
</svg>
<?php elseif ( 4 === $b_n ) : // A question read, sorted and answered. ?>
<svg class="a a--ai" viewBox="0 0 400 400">
	<g class="a-pop"><path d="M40 62a18 18 0 0 1 18-18h226a18 18 0 0 1 18 18v62a18 18 0 0 1-18 18H84l-30 26v-26a14 14 0 0 1-14-14Z" fill="var(--b-white)"/><text x="64" y="88" font-size="20">Can I get a quote</text><text x="64" y="116" font-size="20">for 200 shirts?</text></g>
	<g class="a-pop"><rect x="40" y="186" width="92" height="38" rx="19" fill="var(--b-signal)"/><text x="86" y="211" font-size="17" text-anchor="middle">Quote</text></g>
	<g class="a-pop"><rect x="142" y="186" width="98" height="38" rx="19" fill="var(--b-coral)"/><text x="191" y="211" font-size="17" text-anchor="middle">Bulk</text></g>
	<g class="a-pop"><path d="M102 262a18 18 0 0 1 18-18h222a18 18 0 0 1 18 18v80a14 14 0 0 1-14 14v24l-30-24H120a18 18 0 0 1-18-18Z" fill="var(--b-black)"/><text x="126" y="288" font-size="20" fill="var(--b-paper)">Draft ready. Approve</text><text x="126" y="316" font-size="20" fill="var(--b-paper)">it and it goes out.</text></g>
</svg>
<?php elseif ( 5 === $b_n ) : // A month of quiet, healthy days. ?>
<svg class="a a--care" viewBox="0 0 400 400">
	<?php
	$b_h = array( 150, 168, 160, 176, 170, 182, 164, 178, 172, 186, 180, 190 );
	foreach ( $b_h as $b_k => $b_v ) :
		?>
		<rect class="a-grow" x="<?php echo esc_attr( 40 + $b_k * 27 ); ?>" y="<?php echo esc_attr( 270 - $b_v ); ?>" width="18" height="<?php echo esc_attr( $b_v ); ?>" rx="9" fill="<?php echo 11 === $b_k ? 'var(--b-coral)' : 'var(--b-sky)'; ?>"/>
	<?php endforeach; ?>
	<g class="a-pop"><rect x="40" y="298" width="320" height="58" rx="16" fill="var(--b-black)"/><path d="m64 327 9 9 17-19" fill="none" stroke="var(--b-signal)" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/><text x="106" y="334" font-size="20" fill="var(--b-white)">Backed up at 02:00</text></g>
</svg>
<?php else : // Your name climbing to the first result. ?>
<svg class="a a--seo" viewBox="0 0 400 400">
	<g class="a-pop"><rect x="30" y="44" width="340" height="56" rx="28" fill="var(--b-white)"/><circle cx="62" cy="70" r="9" fill="none" stroke="var(--b-black)" stroke-width="5"/><path d="m69 77 9 9" stroke="var(--b-black)" stroke-width="5" stroke-linecap="round"/><text x="94" y="78" font-size="20">best caterer near me</text></g>
	<g class="a-res"><rect x="30" y="204" width="340" height="60" rx="14" fill="var(--b-on-field)"/><rect x="52" y="222" width="150" height="10" rx="5" fill="var(--b-grey)"/><rect x="52" y="240" width="210" height="8" rx="4" fill="var(--b-rule)"/></g>
	<g class="a-res"><rect x="30" y="276" width="340" height="60" rx="14" fill="var(--b-on-field)"/><rect x="52" y="294" width="120" height="10" rx="5" fill="var(--b-grey)"/><rect x="52" y="312" width="190" height="8" rx="4" fill="var(--b-rule)"/></g>
	<g class="a-you"><rect x="30" y="116" width="340" height="76" rx="16" fill="var(--b-black)"/><text x="52" y="149" font-size="21" fill="var(--b-paper)">Your business</text><text x="52" y="174" font-size="16" fill="var(--b-cloud)">Open today. Call or book online</text><circle cx="338" cy="154" r="13" fill="var(--b-signal)"/></g>
</svg>
<?php endif; ?>
