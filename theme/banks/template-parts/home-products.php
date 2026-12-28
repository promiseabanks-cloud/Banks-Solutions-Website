<?php
/**
 * Homepage: our own products. The assistant's card can be tried: home.js turns the three questions into
 * buttons and plays the answer. Everything it says is written here, nothing is sent anywhere.
 *
 * @package Banks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// What a customer asks, what the assistant answers, and what lands on the dashboard: label and note.
$b_talk = array(
	array( 'Do you deliver to Abuja, and how much for 50 pieces?', 'Yes, in 3 working days. I can send a quote for 50 now. What name should I put on it?', 'New lead', '50 pieces, Abuja, ready to buy' ),
	array( 'Are you open on Sunday?', 'We’re closed on Sundays, but I can book you in for Monday at 9. Shall I?', 'New booking', 'Monday 9:00, waiting for a yes' ),
	array( 'My order hasn’t come.', 'I’m sorry about that. What’s your order number? I’ll check it and tell the team straight away.', 'Needs a person', 'Late order, passed to the team' ),
);
$b_engine = banks_route( '/banks-business-engine/', '/services/ai-custom-solutions/' );
$b_shop   = banks_route( '/shop/' );
$b_labs   = banks_route( '/labs/' );
?>
<section class="h-products" aria-labelledby="h-products-title">
	<div class="b-wrap">
		<h2 class="p-h2" id="h-products-title" data-split>Things we’ve built for everyone.</h2>
		<div class="h-products__grid">
			<article class="h-product h-product--1">
				<h3>Banks Business Engine</h3>
				<p>An AI assistant and lead dashboard that answers, qualifies and follows up every enquiry.</p>
				<div class="h-talk">
					<div class="h-talk__log">
						<p class="h-talk__in"><span class="b-sr">A customer asks: </span><?php echo esc_html( $b_talk[0][0] ); ?></p>
						<p class="h-talk__out"><span class="b-sr">The assistant answers: </span><?php echo esc_html( $b_talk[0][1] ); ?></p>
						<p class="h-talk__lead"><b><?php echo esc_html( $b_talk[0][2] ); ?></b><?php echo esc_html( $b_talk[0][3] ); ?></p>
					</div>
					<div class="h-talk__asks" hidden>
						<p>Play the customer. Ask it something:</p>
						<?php foreach ( $b_talk as $b_i => $b_t ) : ?>
							<button type="button" data-a="<?php echo esc_attr( $b_t[1] ); ?>" data-t="<?php echo esc_attr( $b_t[2] ); ?>" data-n="<?php echo esc_attr( $b_t[3] ); ?>"<?php echo 0 === $b_i ? ' aria-pressed="true"' : ' aria-pressed="false"'; ?>><?php echo esc_html( $b_t[0] ); ?></button>
						<?php endforeach; ?>
					</div>
				</div>
				<?php if ( $b_engine ) : ?><a class="h-product__go" href="<?php echo esc_url( $b_engine ); ?>">See the product<span class="b-sr">: Banks Business Engine</span></a><?php endif; ?>
			</article>
			<article class="h-product h-product--2">
				<h3>Shop</h3>
				<p>Ready-made software for businesses, starting with Banks Business Engine, with a booking platform coming next.</p>
				<svg class="h-product__art" viewBox="0 0 420 170" aria-hidden="true">
					<g class="x-box"><rect x="20" y="42" width="150" height="122" rx="8" fill="var(--b-black)"/><rect class="x-lid" x="12" y="24" width="166" height="30" rx="8" fill="var(--b-ink)" stroke="var(--b-coral)" stroke-width="4"/><circle class="x-dot" cx="95" cy="108" r="22" fill="var(--b-signal)"/></g>
					<g class="x-box"><rect x="202" y="62" width="126" height="102" rx="8" fill="var(--b-white)"/><path d="M244 62v32l21-12 21 12V62" fill="var(--b-cobalt)"/><rect x="202" y="134" width="126" height="10" fill="var(--b-cobalt)"/></g>
					<g class="x-box"><rect x="352" y="92" width="66" height="72" rx="8" fill="none" stroke="var(--b-ink)" stroke-width="4" stroke-dasharray="9 8"/></g>
				</svg>
				<?php if ( $b_shop ) : ?><a class="h-product__go" href="<?php echo esc_url( $b_shop ); ?>">Browse the shop</a><?php endif; ?>
			</article>
			<article class="h-product h-product--3">
				<h3>Labs</h3>
				<p>Free tools: a website cost calculator in naira, a speed check for Nigerian networks and an AI-search check.</p>
				<svg class="h-product__art" viewBox="0 0 420 170" aria-hidden="true">
					<g fill="none" stroke-width="34"><path d="M75 164a135 135 0 0 1 67.500-116.900" stroke="var(--b-coral)"/><path d="M150.500 42.700a135 135 0 0 1 119 0" stroke="var(--b-signal)"/><path d="M277.500 47.100A135 135 0 0 1 345 164" stroke="var(--b-cobalt)"/></g>
					<g class="x-needle"><path d="M202 164 300 78 218 164Z" fill="var(--b-ink)"/><circle cx="210" cy="162" r="19" fill="var(--b-ink)"/></g>
				</svg>
				<?php if ( $b_labs ) : ?><a class="h-product__go" href="<?php echo esc_url( $b_labs ); ?>">Try a tool</a><?php endif; ?>
			</article>
		</div>
	</div>
</section>
