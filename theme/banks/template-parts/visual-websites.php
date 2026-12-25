<?php
/*
 * Websites hero drawing: a page that builds itself in the browser, wireframe first, then paint,
 * then the phone version and its load time. The business is made up. Decorative; solution.js runs it.
 */
$b_cake = '<svg viewBox="0 0 320 240" preserveAspectRatio="xMidYMax slice"><rect width="320" height="240" fill="#CFE0DB"/><rect x="78" y="196" width="164" height="12" rx="6" fill="#0B3B40"/><rect x="96" y="132" width="128" height="64" rx="12" fill="#16756C"/><path d="M96 144a12 12 0 0 1 12-12h104a12 12 0 0 1 12 12v14a10 10 0 0 1-20 0 10 10 0 0 0-20 0v8a10 10 0 0 1-20 0v-6a10 10 0 0 0-20 0v10a10 10 0 0 1-20 0v-12a10 10 0 0 0-20 0v4a4 4 0 0 1-8 0z" fill="#fff"/><rect x="122" y="84" width="76" height="48" rx="11" fill="#0B3B40"/><path d="M122 95a11 11 0 0 1 11-11h54a11 11 0 0 1 11 11v10a8 8 0 0 1-16 0 8 8 0 0 0-16 0v5a8 8 0 0 1-16 0v-5a6 6 0 0 0-12 0v2a8 8 0 0 1-16 0z" fill="#7FD6C6"/><circle cx="160" cy="70" r="14" fill="#F5B72E"/></svg>';
?>
<div class="so-vis vw" data-visual="websites" aria-hidden="true">
	<div class="vw-browser v-panel">
		<div class="v-bar"><i></i><i></i><i></i><span>yourbusiness.ng</span></div>
		<div class="vw-view">
			<div class="vw-page">
				<div class="vw-nav"><span class="vw-b vw-logo">Your Bakery</span><span class="vw-b vw-link">Cakes</span><span class="vw-b vw-link">Prices</span><span class="vw-b vw-pill">Order</span></div>
				<div class="vw-split">
					<div class="vw-hero">
						<span class="vw-b vw-h">Cakes worth</span>
						<span class="vw-b vw-h">crossing Lagos for</span>
						<span class="vw-b vw-t">Order by noon, delivered tomorrow.</span>
						<span class="vw-b vw-btn">Get a quote</span>
					</div>
					<span class="vw-b vw-img"><?php echo $b_cake; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static drawing. ?></span>
				</div>
				<div class="vw-row"><span class="vw-b vw-card">Birthdays</span><span class="vw-b vw-card">Weddings</span><span class="vw-b vw-card">Cupcakes</span></div>
				<span class="vw-b vw-band">Baked in Yaba every morning</span>
				<div class="vw-row"><span class="vw-b vw-card">Delivery</span><span class="vw-b vw-card">Tastings</span><span class="vw-b vw-card">Classes</span></div>
			</div>
			<span class="vw-grid"><i></i><i></i><i></i><i></i><i></i></span>
		</div>
	</div>
	<div class="vw-phone">
		<div class="vw-phone__page">
			<span class="vw-b vw-logo">Your Bakery</span>
			<span class="vw-b vw-h">Cakes worth</span>
			<span class="vw-b vw-h">crossing Lagos for</span>
			<span class="vw-b vw-btn">Get a quote</span>
			<span class="vw-b vw-img"><?php echo $b_cake; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static drawing. ?></span>
		</div>
	</div>
	<div class="vw-badge vw-badge--speed v-card"><b><span data-vw-speed>1.2</span>s</b>to load on 4G</div>
	<div class="vw-badge vw-badge--lead v-card"><b>New enquiry</b>Wedding cake, 3 tiers, 14 March</div>
</div>
