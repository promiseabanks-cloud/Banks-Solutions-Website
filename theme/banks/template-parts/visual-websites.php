<?php
/*
 * Websites hero drawing: a page that builds itself in the browser, wireframe first, then paint, then the phone
 * version and its load time. Then the same bones are painted again for another business, in its own colours.
 * The three businesses are made up. Decorative; solution.js runs it, and without it the first one stands finished.
 */
$b_arts = array(
	// A cake, a law office, a dress. Their background is the block's own fill.
	'<svg viewBox="0 0 320 240" preserveAspectRatio="xMidYMax slice"><rect class="k" x="66" y="200" width="188" height="12" rx="6"/><rect class="w" x="90" y="134" width="140" height="66" rx="12"/><path class="l" d="M90 146a12 12 0 0 1 12-12h116a12 12 0 0 1 12 12v14a10 10 0 0 1-20 0 10 10 0 0 0-20 0v10a10 10 0 0 1-20 0v-8a10 10 0 0 0-20 0v12a10 10 0 0 1-20 0v-14a10 10 0 0 0-20 0v4a10 10 0 0 1-20 0z"/><rect class="b" x="118" y="82" width="84" height="52" rx="11"/><path class="s" d="M118 93a11 11 0 0 1 11-11h62a11 11 0 0 1 11 11v10a8 8 0 0 1-16 0 8 8 0 0 0-16 0v7a8 8 0 0 1-16 0v-7a8 8 0 0 0-16 0v3a10 10 0 0 1-20 0z"/><circle class="y" cx="160" cy="66" r="16"/></svg>',
	'<svg viewBox="0 0 320 240" preserveAspectRatio="xMidYMax slice"><circle class="c" cx="236" cy="70" r="34"/><path class="k" d="M160 58l104 50v14H56v-14z"/><circle class="y" cx="160" cy="98" r="12"/><path class="w" d="M72 128h24v66H72zM117 128h24v66h-24zM179 128h24v66h-24zM224 128h24v66h-24z"/><path class="k" d="M58 194h204v14H58zM42 208h236v14H42z"/></svg>',
	'<svg viewBox="0 0 320 240" preserveAspectRatio="xMidYMax slice"><path d="M160 58V46a11 11 0 1 1 11-11" fill="none" stroke="var(--b-ink)" stroke-width="6" stroke-linecap="round"/><path class="k" d="M160 54l62 32a5 5 0 0 1-3 9H101a5 5 0 0 1-3-9z"/><path class="b" d="M118 92c6 14 20 20 42 20s36-6 42-20l10 6-8 48 40 80H76l40-80-8-48z"/><path class="s" d="M116 146h88l6 13H110z"/><path class="w" d="M88 202h144l7 14H81z"/></svg>',
);
?>
<div class="so-vis vw" data-visual="websites" data-site="0" aria-hidden="true">
	<div class="vw-browser v-panel">
		<div class="v-bar"><i></i><i></i><i></i><span data-vw="url">yourbakery.ng</span><button type="button" tabindex="-1" class="v-try">Next business</button></div>
		<div class="vw-view">
			<div class="vw-page">
				<div class="vw-nav"><span class="vw-b vw-logo" data-vw="name">Your Bakery</span><span class="vw-b vw-link" data-vw="l1">Cakes</span><span class="vw-b vw-link" data-vw="l2">Prices</span><span class="vw-b vw-pill" data-vw="pill">Order</span></div>
				<div class="vw-split">
					<div class="vw-hero">
						<span class="vw-b vw-h" data-vw="h1">Cakes worth</span>
						<span class="vw-b vw-h" data-vw="h2">crossing Lagos for</span>
						<span class="vw-b vw-t" data-vw="t">Order by noon, delivered tomorrow.</span>
						<span class="vw-b vw-btn" data-vw="btn">Get a quote</span>
					</div>
					<span class="vw-b vw-img"><?php echo implode( '', $b_arts ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static drawings. ?></span>
				</div>
				<div class="vw-row"><span class="vw-b vw-card" data-vw="c1">Birthdays</span><span class="vw-b vw-card" data-vw="c2">Weddings</span><span class="vw-b vw-card" data-vw="c3">Cupcakes</span></div>
				<span class="vw-b vw-band" data-vw="band">Baked in Yaba every morning</span>
				<div class="vw-row"><span class="vw-b vw-card" data-vw="c4">Delivery</span><span class="vw-b vw-card" data-vw="c5">Tastings</span><span class="vw-b vw-card" data-vw="c6">Classes</span></div>
			</div>
			<span class="vw-grid"><i></i><i></i><i></i><i></i><i></i></span>
		</div>
	</div>
	<div class="vw-phone">
		<div class="vw-phone__page">
			<span class="vw-b vw-logo" data-vw="name">Your Bakery</span>
			<span class="vw-b vw-h" data-vw="h1">Cakes worth</span>
			<span class="vw-b vw-h" data-vw="h2">crossing Lagos for</span>
			<span class="vw-b vw-btn" data-vw="btn">Get a quote</span>
			<span class="vw-b vw-img"><?php echo implode( '', $b_arts ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static drawings. ?></span>
		</div>
	</div>
	<div class="vw-badge vw-badge--speed v-card"><b><span data-vw-speed>1.2</span>s</b>to load on 4G</div>
	<div class="vw-badge vw-badge--lead v-card"><b data-vw="lead">New enquiry</b><span data-vw="ask">Wedding cake, 3 tiers, 14 March</span></div>
</div>
