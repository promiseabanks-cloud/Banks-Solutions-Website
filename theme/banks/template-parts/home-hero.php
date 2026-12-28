<?php
/**
 * The homepage opening: "Hello, I'm your next customer."
 *
 * One man in black and white is every customer, and the sticker on his back says so. He stands in the middle of
 * the headline with a question; each time one lands on the full stop the wall behind him takes a new colour.
 * Then he walks up to three businesses we built for, asks each one something, and it answers. The last one is
 * the visitor's own: they type its name and it lights up.
 * With the film on (home.js) each world is a card behind him that opens to fill the screen with the scroll.
 * Without it (no JavaScript, reduced motion, weak phones, data saver) the worlds are plain panels under the
 * headline, with the same words. The chats are examples of what each system does, not real messages.
 *
 * @package Banks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$b_links = array();
foreach ( banks_work_items() as $b_item ) {
	$b_links[ $b_item['domain'] ] = $b_item['link'];
}

// tag: what his sticker says there. Colours are each client's own. f: field, k: text on it, a: the answer's
// bubble, ak: text in it.
$b_worlds = array(
	array(
		'key'    => 'kuupsy',
		'domain' => 'kuupsy.com',
		'name'   => 'Kuupsy',
		'field'  => 'Fashion house',
		'tag'    => 'buying a gift',
		'line'   => array( 'A fashion house that’s', 'always open.' ),
		'ask'    => "It’s a gift for my wife.\nWhich size do I pick?",
		'answer' => "What does she usually wear?\nI’ll match it, and book a fitting if you’d like.",
		'by'     => 'with the AI stylist',
		'style'  => '--f:#D29873;--k:#0A0A0A;--a:#0A0A0A;--ak:#FFFFFF',
	),
	array(
		'key'    => '1904',
		'domain' => '1904solutions.com',
		'name'   => '1904 Solutions',
		'field'  => 'Car wash, cafe, books, farm',
		'tag'    => 'in the queue',
		'line'   => array( 'Four businesses.', 'One system.' ),
		'ask'    => "I’m in the queue for a wash.\nCan I order a coffee?",
		'answer' => "Yes. Pay from the same wallet,\nand we’ll tell you when it’s ready.",
		'by'     => 'with the 1904 app',
		'style'  => '--f:#1C48C6;--k:#FFFFFF;--a:#FEC430;--ak:#0A0A0A;--c2:#FEC430;--c3:#244D3F;--c4:#66772F;--c5:#3A4619',
	),
	array(
		'key'    => 'bimbo',
		'domain' => 'bimbomesele.com',
		'name'   => 'Dr. Bimbo Mesele',
		'field'  => 'Leadership and coaching',
		'tag'    => 'a new team lead',
		'line'   => array( 'Every visitor greeted,', 'even at midnight.' ),
		'ask'    => "I’ve just been made team lead.\nWhere do I start?",
		'answer' => "Start with Leadership Development.\nShall I book you a consultation?",
		'by'     => 'with The Journey Guide',
		'style'  => '--f:#0F2347;--k:#FFFFFF;--a:#C9A55B;--ak:#0A0A0A',
	),
);
?>
<section class="h-hero" data-hero>
	<div class="h-stage">
		<i class="h-flood" aria-hidden="true"></i>
		<div class="h-intro">
			<h1 class="h-title"><span>Make every customer</span> <span>enquiry <b>count<i class="h-stop">.</i></b></span></h1>
			<p class="h-lead">We build websites and connected business systems.</p>
			<p class="h-lede">They help your business attract the right customers, respond faster, keep follow-ups moving, and manage work without relying on scattered tools or someone’s memory.</p>
			<div class="h-actions">
				<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( banks_route( '/start/', '/contact/' ) ); ?>" data-magnetic>Start with a Digital Systems Audit</a>
				<a class="b-more" href="<?php echo esc_url( banks_route( '/solutions/', '/services/' ) ); ?>">See what we build</a>
			</div>
			<p class="h-assure">A clear diagnosis first. The right solution next. No pressure to buy everything.</p>
		</div>

		<div class="h-man">
			<?php
			banks_picture(
				array(
					'name'   => 'hero/man',
					'widths' => array( 320, 505, 711 ),
					'ratio'  => array( 711, 1691 ),
					'sizes'  => '(max-width:899px) 58vw, 30vw',
					'eager'  => true,
					'first'  => true,
				)
			);
			?>
			<p class="h-tag"><span>Hello, I’m</span> <b><i>your next customer</i><?php foreach ( $b_worlds as $b_w ) : ?><i aria-hidden="true"><?php echo esc_html( $b_w['tag'] ); ?></i><?php endforeach; ?><i aria-hidden="true">your next customer</i></b></p>
		</div>
		<p class="h-ask" aria-hidden="true"><span>Hello, are you open today?</span></p>
		<p class="h-cap"><span>He’s about to ask </span>three businesses we built for</p>
		<span class="h-dot" aria-hidden="true"></span>

		<div class="h-worlds">
			<?php foreach ( $b_worlds as $b_i => $b_w ) : ?>
				<?php $b_link = isset( $b_links[ $b_w['domain'] ] ) ? $b_links[ $b_w['domain'] ] : banks_route( '/work/', '/solutions/' ); ?>
				<article class="h-world h-world--<?php echo esc_attr( $b_w['key'] ); ?>" id="story-<?php echo esc_attr( $b_w['key'] ); ?>" style="--i:<?php echo esc_attr( $b_i ); ?>;<?php echo esc_attr( $b_w['style'] ); ?>">
					<div class="h-pic" aria-hidden="true">
						<div class="h-scene"><?php get_template_part( 'template-parts/home-world', null, array( 'key' => $b_w['key'] ) ); ?></div>
					</div>
					<a class="h-card" href="#story-<?php echo esc_attr( $b_w['key'] ); ?>" tabindex="-1" aria-hidden="true"><b><?php echo esc_html( $b_w['name'] ); ?></b><span><?php echo esc_html( $b_w['field'] ); ?></span></a>
					<div class="h-say">
						<p class="h-say__who">Built for <b><?php echo esc_html( $b_w['name'] ); ?></b> <span><?php echo esc_html( $b_w['field'] ); ?></span></p>
						<h2 class="h-say__line"><?php echo esc_html( $b_w['line'][0] ); ?> <b><?php echo esc_html( $b_w['line'][1] ); ?></b></h2>
						<div class="h-chat">
							<p class="h-chat__q"><span class="b-sr">A customer asks: </span><?php echo esc_html( $b_w['ask'] ); ?></p>
							<p class="h-chat__a"><span class="b-sr">The answer: </span><?php echo esc_html( $b_w['answer'] ); ?></p>
						</div>
						<div class="h-say__foot">
							<p class="h-say__by">Example chat<span> <?php echo esc_html( $b_w['by'] ); ?></span></p>
							<a class="b-more" href="<?php echo esc_url( $b_link ); ?>">Read the story<span class="b-sr"> of <?php echo esc_html( $b_w['name'] ); ?></span></a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>

			<?php // The visitor's own world. The name they type stays in the browser and fills in the brief at /start/. ?>
			<article class="h-world h-world--you" id="story-you" style="--i:<?php echo esc_attr( count( $b_worlds ) ); ?>;--f:var(--b-white);--k:var(--b-ink);--a:var(--b-ink);--ak:var(--b-white)">
				<div class="h-pic" aria-hidden="true"><div class="h-scene"><i class="h-paint"></i><p class="h-you"><span>Your name here</span></p></div></div>
				<a class="h-card" href="#story-you" tabindex="-1" aria-hidden="true"><b>You</b><span>The next one</span></a>
				<div class="h-say">
					<h2 class="h-say__line">The next one <b>is yours.</b></h2>
					<form class="h-name" action="<?php echo esc_url( banks_route( '/start/', '/contact/' ) ); ?>" method="get">
						<label for="h-name">Type your business name</label>
						<input id="h-name" type="text" maxlength="26" autocomplete="organization" spellcheck="false" placeholder="Your business name">
						<button class="b-btn b-btn--signal" type="submit">Start mine</button>
					</form>
					<div class="h-chat" aria-hidden="true">
						<p class="h-chat__q">Hi, are you open on Saturday?</p>
						<p class="h-chat__a">Yes, from nine. Shall I book you in?</p>
					</div>
				</div>
			</article>
		</div>

		<nav class="h-index" aria-label="Stories in this opening">
			<?php foreach ( $b_worlds as $b_w ) : ?>
				<a href="#story-<?php echo esc_attr( $b_w['key'] ); ?>"><i></i><?php echo esc_html( '1904' === $b_w['key'] ? '1904' : preg_replace( '/^Dr\. /', '', $b_w['name'] ) ); ?></a>
			<?php endforeach; ?>
			<a href="#story-you"><i></i>You</a>
		</nav>
	</div>
</section>
