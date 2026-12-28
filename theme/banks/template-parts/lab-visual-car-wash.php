<?php
/**
 * 1904 Car Wash opening: a wash booked in the customer's app, the car rolling up for it, a coat
 * of foam, and the receipt. Prices are from the 1904 Solutions price list; the customer and car
 * are examples. product.js plays it; every state is in the HTML.
 *
 * @package Banks
 */

$b_suds = array( array( 12, 56, 17 ), array( 24, 40, 19 ), array( 35, 22, 20 ), array( 48, 10, 19 ), array( 60, 16, 20 ), array( 71, 34, 19 ), array( 84, 50, 18 ), array( 30, 64, 20 ), array( 46, 46, 23 ), array( 62, 56, 21 ), array( 76, 66, 17 ) );
?>
<figure class="lv lv--cw" aria-label="An example: a customer books a wash in the 1904 Car Wash app and the car arrives for it">
	<div class="lv-car" aria-hidden="true">
		<svg viewBox="0 0 410 128" focusable="false">
			<path fill="var(--b-cloud)" d="M14 104c-6 0-10-4-10-10V74c0-9 6-15 15-17l58-10 42-30c9-7 20-10 32-10h64c14 0 27 5 37 14l31 28 86 11c17 2 28 12 29 27v7c0 6-4 10-10 10z"/>
			<path fill="var(--b-ink)" d="M106 47l27-20c6-5 13-7 21-7h29v27zM196 20h20c11 0 20 4 28 11l18 16h-66z"/>
			<path fill="none" stroke="var(--b-ink)" stroke-width="2.5" d="M189 52v46M210 62h14"/>
			<circle cx="92" cy="102" r="25" fill="var(--b-ink)"/><circle cx="92" cy="102" r="10" fill="var(--b-paper)"/>
			<circle cx="318" cy="102" r="25" fill="var(--b-ink)"/><circle cx="318" cy="102" r="10" fill="var(--b-paper)"/>
			<circle class="lv-car__lamp" cx="385" cy="77" r="9" fill="var(--b-signal)"/>
			<path class="lv-car__spoke" fill="none" stroke="var(--b-ink)" stroke-width="3" d="M92 93v18M83 102h18"/><path class="lv-car__spoke" fill="none" stroke="var(--b-ink)" stroke-width="3" d="M318 93v18M309 102h18"/>
		</svg>
		<span class="lv-car__suds"><?php foreach ( $b_suds as $b_s ) : ?><i style="--x:<?php echo esc_attr( $b_s[0] ); ?>%;--y:<?php echo esc_attr( $b_s[1] ); ?>%;--s:<?php echo esc_attr( $b_s[2] ); ?>%"></i><?php endforeach; ?></span>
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
				<div><p>Booked, Saturday 10:00</p>Toyota Corolla, LND 482 KJ</div>
			</div>
			<div class="lv-tabs" aria-hidden="true"><span class="is-on">Home</span><span>Book</span><span>Cars</span><span>Wallet</span></div>
		</div>
	</div>
	<p class="lv-toast"><b>1904 Car Wash</b>Receipt for your wash is in your email.</p>
	<span class="lv-ball" aria-hidden="true"></span>
</figure>
