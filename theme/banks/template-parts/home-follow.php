<?php
/**
 * Homepage: one enquiry followed through a connected system, from the form on a website to the reply a person
 * approves the next morning. Sample data only, no real customers. The film is in home.js; without it the four
 * stops are plain slabs that read in order.
 *
 * @package Banks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="o-run" aria-labelledby="o-title">
	<div class="o-stage">
		<div class="o-intro">
			<div class="b-wrap">
				<h2 class="o-title" id="o-title">Follow one <b>enquiry<span class="o-stop">.</span></b></h2>
				<p>An example. Daniel needs an office fitted out, it’s almost ten at night, and he has just found your website.</p>
			</div>
		</div>
		<figure class="o-flow">
			<figcaption class="b-sr">An enquiry from your website becomes a lead in your CRM, automation tells your team and the customer, and AI prepares the next step for a person to approve.</figcaption>
			<ol class="o-scenes" aria-hidden="true">
				<li class="o-scene o-scene--web">
					<p class="o-word" data-word="Website"></p>
					<p class="o-time">21:41:00</p>
					<p class="o-say b-sr">The enquiry arrives.</p>
					<div class="o-ui o-web">
						<div class="o-web__bar"><i></i><i></i><i></i><span>yourbusiness.com/quote</span></div>
						<div class="o-web__form">
							<p class="o-field"><small>Name</small><span data-type>Daniel Okafor</span></p>
							<p class="o-field"><small>Location</small><span data-type>Toronto, Canada</span></p>
							<p class="o-field o-field--wide"><small>What do you need?</small><span data-type>Fit-out for a 3-floor office, start in March</span></p>
							<p class="o-press o-web__send"><span class="o-press__a">Send enquiry</span><span class="o-press__b">Sent</span></p>
						</div>
					</div>
				</li>
				<li class="o-scene o-scene--crm">
					<p class="o-word" data-word="CRM"></p>
					<p class="o-time">21:41:01</p>
					<p class="o-say">It becomes a lead <b>with an owner.</b></p>
					<div class="o-ui o-crm">
						<div class="o-crm__head"><span class="o-crm__av">DO</span><p><b>Daniel Okafor</b><small>From your website, Toronto</small></p><em>Owner: Sade</em></div>
						<p class="o-crm__need">Office fit-out, 3 floors, start in March</p>
						<ol class="o-crm__stages"><li>New</li><li class="is-on">Qualified</li><li>Proposal</li><li>Won</li></ol>
					</div>
				</li>
				<li class="o-scene o-scene--auto">
					<p class="o-word" data-word="Automation"></p>
					<p class="o-time">21:41:03</p>
					<p class="o-say">Your team and your customer both hear <b>straight away.</b></p>
					<div class="o-msgs">
						<p class="o-ui o-msg o-msg--wa"><b>WhatsApp to Sade</b>New lead assigned to you: Daniel Okafor</p>
						<p class="o-ui o-msg o-msg--mail"><b>Email to Daniel</b>We have your enquiry. Here is a link to book a call.</p>
						<p class="o-ui o-msg o-msg--time"><b>Follow-up set</b>Sade gets a reminder if there is no reply in 2 days</p>
					</div>
				</li>
				<li class="o-scene o-scene--ai">
					<p class="o-word" data-word="AI"></p>
					<p class="o-time">07:58:00</p>
					<p class="o-say">A reply is drafted overnight. <b>A person approves it.</b></p>
					<div class="o-ui o-ai">
						<p class="o-ai__label">Summary for Sade</p>
						<p class="o-ai__text">Daniel needs a 3-floor office fit-out from March and prefers a call. A reply offering three times this week is ready.</p>
						<div class="o-ai__btns"><p class="o-press"><span class="o-press__a">Approve and send</span><span class="o-press__b">Sent</span></p><p class="o-ai__edit">Edit first</p></div>
					</div>
				</li>
			</ol>
		</figure>
		<span class="o-dot" aria-hidden="true"></span>
	</div>
</section>
