<?php
/**
 * Homepage: how a project runs, with what the client sees at each step beside it. The screens are drawings with
 * sample content. On large screens home.js holds them in one stage and opens the next out of the dot; without
 * it every step carries its own.
 *
 * @package Banks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="h-process" aria-labelledby="h-process-title">
	<div class="b-wrap">
		<div class="p-head h-process__head">
			<h2 class="p-h2" id="h-process-title" data-split>How a project runs.</h2>
			<div>
				<p>From the first brief to launch day, everything lives in your client portal: progress, files, approvals and payments.</p>
				<a class="b-btn b-btn--black b-btn--lg" href="<?php echo esc_url( banks_route( '/start/', '/contact/' ) ); ?>" data-magnetic>Start the brief</a>
			</div>
		</div>
		<div class="h-steps">
			<ol class="h-steps__list">
				<li class="h-step">
					<div class="h-shot h-shot--1" aria-hidden="true">
						<div class="o-ui q-card q-brief">
							<p class="q-bar"><i></i></p>
							<p class="q-small">Question 1 of 6</p>
							<p class="q-title">What do you need?</p>
							<ul class="q-tiles"><li class="is-on">A website</li><li>An online store</li><li class="is-on">Automation</li><li>Something custom</li></ul>
							<p class="q-next">Next</p>
						</div>
					</div>
					<div class="h-step__text">
						<span class="h-step__num" aria-hidden="true">1</span>
						<h3>Brief</h3>
						<p>You answer a short guided brief. It takes about 10 minutes.</p>
					</div>
				</li>
				<li class="h-step">
					<div class="h-shot h-shot--2" aria-hidden="true">
						<div class="o-ui q-card q-find">
							<p class="q-small">What we’d build for you</p>
							<ul>
								<li class="is-yes"><b>A faster website</b><span>Visitors leave before this one loads</span></li>
								<li class="is-yes"><b>One inbox for enquiries</b><span>They arrive on three phones today</span></li>
								<li class="is-no"><b>A mobile app</b><span>Not yet. You don’t need it to grow</span></li>
							</ul>
						</div>
					</div>
					<div class="h-step__text">
						<span class="h-step__num" aria-hidden="true">2</span>
						<h3>Diagnose</h3>
						<p>We look at your market, your customers and what you already have, then recommend what the problem calls for.</p>
					</div>
				</li>
				<li class="h-step">
					<div class="h-shot h-shot--3" aria-hidden="true">
						<div class="o-ui q-card q-portal">
							<p class="q-small"><b>Your project</b> Week 3 of 5</p>
							<p class="q-pct"><span data-pct>62</span>%</p>
							<p class="q-track"><i></i></p>
							<ul>
								<li><b>Homepage</b><span>Ready for you to look at</span><em class="o-press"><span class="o-press__a">Approve</span><span class="o-press__b">Approved</span></em></li>
								<li><b>logo.svg</b><span>You uploaded this today</span></li>
								<li><b>First half</b><span>Paid, and your receipt is here</span></li>
							</ul>
						</div>
					</div>
					<div class="h-step__text">
						<span class="h-step__num" aria-hidden="true">3</span>
						<h3>Build</h3>
						<p>You watch progress live in your client portal, upload files there and pay in stages: in full, or half now and half on delivery.</p>
					</div>
				</li>
				<li class="h-step">
					<div class="h-shot h-shot--4" aria-hidden="true">
						<div class="q-party"><?php echo str_repeat( '<i></i>', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup. ?></div>
						<div class="o-ui q-live">
							<div class="o-web__bar"><i></i><i></i><i></i><span>yourbusiness.com</span><em>Live</em></div>
							<p class="q-live__line">You’re open<span>.</span></p>
							<ul><li>Backed up at 02:00</li><li>Updated this morning</li><li>One named person to call</li></ul>
						</div>
					</div>
					<div class="h-step__text">
						<span class="h-step__num" aria-hidden="true">4</span>
						<h3>Launch and stay</h3>
						<p>We launch, test, and keep it running on a care plan if you want one.</p>
					</div>
				</li>
			</ol>
			<span class="h-steps__ball" aria-hidden="true"></span>
		</div>
	</div>
</section>
