<?php
/**
 * 1904 Car Wash opening: a wash booked in the customer's app, the car rolling up for it in need of one,
 * the dot (or the visitor, by rubbing) washing it, and the receipt. Prices are from the 1904 Solutions
 * price list; the customer and the cars are examples. product.js plays it; every state is in the HTML.
 *
 * @package Banks
 */

$b_suds = array( array( 10, 64, 11 ), array( 21, 50, 12 ), array( 33, 26, 11 ), array( 47, 12, 10 ), array( 58, 24, 11 ), array( 70, 50, 12 ), array( 83, 60, 11 ), array( 36, 62, 13 ), array( 50, 48, 12 ), array( 61, 68, 13 ) );
?>
<figure class="lv lv--cw" aria-label="An example: a customer books a wash in the 1904 Car Wash app and the car arrives for it">
	<div class="lv-car" aria-hidden="true">
		<svg viewBox="0 0 410 128" focusable="false">
			<g class="lv-sedan">
				<path fill="var(--body)" d="M14 104c-6 0-10-4-10-10V74c0-9 6-15 15-17l58-10 42-30c9-7 20-10 32-10h64c14 0 27 5 37 14l31 28 86 11c17 2 28 12 29 27v7c0 6-4 10-10 10z"/>
				<path fill="var(--b-ink)" d="M106 47l27-20c6-5 13-7 21-7h29v27zM196 20h20c11 0 20 4 28 11l18 16h-66zM289 62l66 9v4l-66-5z"/>
				<path class="lv-car__hood" fill="var(--body)" d="M277 56l84 11c5 1 8 4 9 9l-93-5z"/>
			</g>
			<g class="lv-suv">
				<path fill="var(--body)" d="M14 104c-6 0-10-4-10-10V46c0-6 1-10 4-15l8-15C20 8 27 4 36 4h182c12 0 20 4 28 12l27 29 90 8c21 2 33 13 34 30v11c0 6-4 10-10 10z"/>
				<path fill="var(--b-ink)" d="M27 43l9-18c2-4 5-6 10-6h41v24zM97 19h54v24H97zM161 19h54v24h-54zM225 19c5 1 9 3 13 7l16 17h-29zM62 0h138v4H62z"/>
			</g>
			<path fill="none" stroke="var(--b-ink)" stroke-width="2.500" d="M189 54v44M210 64h14"/>
			<circle cx="92" cy="102" r="25" fill="var(--b-ink)"/><circle cx="92" cy="102" r="10" fill="var(--b-paper)"/>
			<circle cx="318" cy="102" r="25" fill="var(--b-ink)"/><circle cx="318" cy="102" r="10" fill="var(--b-paper)"/>
			<circle class="lv-car__lamp" cx="385" cy="80" r="9" fill="var(--b-signal)"/>
			<path class="lv-car__spoke" fill="none" stroke="var(--b-ink)" stroke-width="3" d="M92 93v18M83 102h18"/><path class="lv-car__spoke" fill="none" stroke="var(--b-ink)" stroke-width="3" d="M318 93v18M309 102h18"/>
			<g class="lv-shine" fill="var(--b-white)"><path d="M66 8l4 11 11 4-11 4-4 11-4-11-11-4 11-4z"/><path d="M288 10l3 8 8 3-8 3-3 8-3-8-8-3 8-3z"/><path d="M392 30l4 10 10 4-10 4-4 10-4-10-10-4 10-4z"/></g>
		</svg>
		<span class="lv-car__suds"><?php foreach ( $b_suds as $b_s ) : ?><i style="--x:<?php echo esc_attr( $b_s[0] ); ?>%;--y:<?php echo esc_attr( $b_s[1] ); ?>%;--s:<?php echo esc_attr( $b_s[2] ); ?>%"></i><?php endforeach; ?></span>
		<span class="lv-try" hidden>Rub the mud off</span>
	</div>
	<div class="lv-phone">
		<div class="lv-phone__screen">
			<p class="lv-app__brand">1904 Car Wash</p>
			<div class="lv-card">
				<p class="lv-tag">Your wallet</p>
				<p class="lv-wallet">₦12,500</p>
			</div>
			<ul class="lv-menu">
				<li class="is-on"><span>Normal wash, Sedan</span><b>₦1,500</b></li>
				<li><span>Normal wash, SUV</span><b>₦2,000</b></li>
				<li><span>Engine wash, Sedan</span><b>₦2,000</b></li>
			</ul>
			<div class="lv-card lv-card--booked">
				<span class="lv-tick" aria-hidden="true"></span>
				<div><p>Booked, Saturday 10:00</p><span class="lv-plate">Toyota Corolla, LND 482 KJ</span></div>
			</div>
			<div class="lv-tabs" aria-hidden="true"><span class="is-on">Home</span><span>Book</span><span>Cars</span><span>Wallet</span></div>
		</div>
	</div>
	<p class="lv-toast"><b>1904 Car Wash</b>Receipt for your wash is in your email.</p>
	<span class="lv-ball" aria-hidden="true"></span>
</figure>
