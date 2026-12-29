<?php
/*
 * Free guide (/free-guide/): "7 leaks quietly costing your business sales". A pipe with seven holes runs across
 * the opening: the dots are customers, one is lost at every hole, and a visitor can plug the holes one by one.
 * The form opens the guide itself, seven full screens of colour with a box to tick on each, and what was ticked
 * goes along into the brief. The lead is saved, and the guide sent, by the guide's own endpoint
 * (banks-freeguide/v1/lead); where that is missing the guide is simply open. Without JavaScript it is open too.
 * Motion lives in guide.js.
 */
get_header();

$b_gate  = function_exists( 'banks_guide_rest_lead' );
$b_leaks = array(
	array(
		'tone'  => 'coral',
		'kind'  => 'Speed to lead',
		'title' => 'No instant answer, so customers leave in 60 seconds',
		'hole'  => 'Nobody answers in time',
		'plug'  => 'Every visitor answered in seconds, day and night',
		'text'  => 'The average online visitor decides whether to stay or go in under a minute. If they have a question and there is no one, and nothing, to answer it, they don’t wait. They leave. The business that responds first wins the sale far more often than the business with the better price.',
		'cost'  => 'Every unanswered visitor is a paying customer handed to whoever replies faster. At even 5 lost enquiries a week, that can be hundreds of thousands of naira a month walking out the door.',
		'fix'   => 'Put an AI assistant on your site that answers instantly, 24/7, in your business’s voice, using your real prices, services and hours. No visitor ever hits silence again.',
		'if'    => 'My site has no live chat, or enquiries only reach me by a form I check when I can.',
		'say'   => 'Customers get no instant answer on our website.',
	),
	array(
		'tone'  => 'sky',
		'kind'  => 'Lead capture',
		'title' => 'Leads trapped in WhatsApp with no follow-up',
		'hole'  => 'Enquiries scroll away in WhatsApp',
		'plug'  => 'Every enquiry saved in one list',
		'text'  => 'WhatsApp is where most Nigerian business happens, and where most leads quietly die. A message comes in, you’re busy, it scrolls up, and three days later it’s gone. There’s no list, no reminder, no system. Just a hope that you’ll remember.',
		'cost'  => 'Interested buyers who were ready to pay, lost not because they said no, but because nobody followed up. This is the most common and most expensive leak of all.',
		'fix'   => 'Capture every enquiry into one dashboard the moment it arrives, with automatic WhatsApp follow-ups and reminders, so no lead is ever forgotten again.',
		'if'    => 'My “customer list” is really just my WhatsApp chat history.',
		'say'   => 'Our customer list is just our WhatsApp chat history.',
	),
	array(
		'tone'  => 'signal',
		'kind'  => 'Qualification',
		'title' => 'No qualification, so you waste hours on tyre-kickers',
		'hole'  => 'Hours go to people who never buy',
		'plug'  => 'The serious buyers come first',
		'text'  => 'When every enquiry looks the same, you treat them the same, pouring hours into people who were never going to buy while the ready-to-pay buyer waits. Your time is your most expensive resource, and an unqualified inbox burns it fast.',
		'cost'  => 'Hours every week spent on the wrong conversations, and serious buyers going cold because you were busy with someone who just wanted to “ask small.”',
		'fix'   => 'Let the system ask the right questions up front, what they want, their budget and their timeline, and score each lead’s intent, so you spend your time only on real buyers.',
		'if'    => 'I can’t tell a serious buyer from a browser until I’m deep in a chat.',
		'say'   => 'We can’t tell serious buyers from browsers.',
	),
	array(
		'tone'  => 'cobalt',
		'kind'  => 'Booking friction',
		'title' => 'No easy booking, so the sale dies in the back-and-forth',
		'hole'  => 'Booking takes ten messages',
		'plug'  => 'Booked in one tap',
		'text'  => '“What time are you free?” “Does Thursday work?” “Actually, can we move it?” Every extra message is another chance for a ready customer to lose momentum and drift away. Friction is the silent killer of sales that were already won.',
		'cost'  => 'Booked revenue lost to scheduling chaos: appointments that never got confirmed because the back-and-forth wore the customer out.',
		'fix'   => 'Let customers book a real slot themselves, based on your actual availability and synced to your calendar, with automatic confirmations and reminders.',
		'if'    => 'Booking a customer takes more than one message.',
		'say'   => 'Booking a customer takes too many messages.',
	),
	array(
		'tone'  => 'white',
		'kind'  => 'Trust and speed',
		'title' => 'A slow, clunky site that makes you look untrustworthy',
		'hole'  => 'The site is too slow to trust',
		'plug'  => 'Fast on every phone',
		'text'  => 'Most of your customers are on their phones, on Nigerian networks. If your site loads slowly, looks broken on mobile or feels dated, visitors assume your business is the same, and leave before they read a word. On the web, slow equals untrustworthy.',
		'cost'  => 'Customers who judged your business by a loading bar and never gave you a chance to win them over.',
		'fix'   => 'A fast, mobile-first site built and tested for Nigerian networks and phones, structured around how customers actually decide to buy.',
		'if'    => 'My site feels slow on my own phone, or I avoid sharing it.',
		'say'   => 'Our website is slow on phones.',
	),
	array(
		'tone'  => 'clay',
		'kind'  => 'Visibility',
		'title' => 'Invisible on Google, and now on AI search too',
		'hole'  => 'Nobody can find you',
		'plug'  => 'Found on Google, recommended by AI',
		'text'  => 'A website nobody can find might as well not exist. And it’s no longer just Google: customers now ask ChatGPT, Gemini and Perplexity for recommendations. If your business isn’t structured to be found and cited by both, you’re invisible to a fast-growing share of buyers.',
		'cost'  => 'A steady stream of ready-to-buy customers who are searching for exactly what you offer, and finding your competitors instead.',
		'fix'   => 'Build the right foundations, structured data, answer-first content and clean setup, so you show up on Google and get cited by AI search tools.',
		'if'    => 'I can’t find my own business when I search for my service and my city.',
		'say'   => 'We can’t be found on Google or AI search.',
	),
	array(
		'tone'  => 'pine',
		'kind'  => 'Follow-through',
		'title' => 'No reminders, so you forget to follow up on the money',
		'hole'  => 'Follow-ups get forgotten',
		'plug'  => 'A reminder for every warm lead',
		'text'  => 'Most sales aren’t won on the first message. They’re won on the second, third or fourth follow-up. But when you’re running the whole business yourself, follow-ups are the first thing to fall through the cracks. The lead was warm; you just got busy.',
		'cost'  => 'Deals that were almost closed, lost to silence. The customer didn’t choose someone else. They simply never heard from you again.',
		'fix'   => 'Automate the follow-up sequence and get reminded of every lead that needs a nudge, so the money never slips through the cracks.',
		'if'    => 'I’ve thought “I forgot to get back to that person” about a real customer.',
		'say'   => 'Follow-ups get forgotten.',
	),
);
$b_sells = array(
	'Answers every customer the moment they arrive, day or night',
	'Captures and qualifies every lead into one simple dashboard',
	'Lets people book you in a single tap, straight to your calendar',
	'Follows up automatically, and reminds you when a lead needs you',
	'Takes payments on the spot, into your own account',
	'Gets found on Google and recommended by AI tools',
	'Shows you exactly where your customers and revenue come from',
);
$b_offer = banks_page_live( 'offer' ) && function_exists( 'banks_core_offer_active' ) && banks_core_offer_active();
?>
<section class="fg-hero p-hero f-lilac" data-hero id="get">
	<div class="b-wrap fg-inner">
		<div class="fg-copy">
			<h1 class="p-title fg-title">7 leaks quietly costing you sales<span class="s-dot">.</span></h1>
			<p class="p-lede">Your website might look fine and still be losing you customers every single day. This free guide for Nigerian business owners shows where they leak out, what each leak costs you, and exactly how to plug it.</p>
		</div>
		<div class="fg-card">
			<div class="fg-form"<?php echo $b_gate ? '' : ' hidden'; ?>>
				<h2 class="fg-card__title">Get the free guide</h2>
				<p class="fg-card__sub">It opens right here, and we WhatsApp you a copy.</p>
				<p class="fg-alert" role="alert" hidden></p>
				<form data-rest="<?php echo esc_url( rest_url( 'banks-freeguide/v1/lead' ) ); ?>" novalidate>
					<div class="fg-hp" aria-hidden="true"><label>Leave this empty <input type="text" name="hp" tabindex="-1" autocomplete="off"></label></div>
					<label class="fg-field"><span>Your name</span><input type="text" name="name" autocomplete="name" required></label>
					<label class="fg-field"><span>WhatsApp number</span><input type="tel" name="phone" autocomplete="tel" inputmode="tel" placeholder="+234 ..." required></label>
					<label class="fg-field"><span>Email, if you want a copy there too</span><input type="email" name="email" autocomplete="email"></label>
					<button class="b-btn b-btn--signal b-btn--lg fg-send" type="submit" data-magnetic>Open the guide</button>
				</form>
			</div>
			<div class="fg-in"<?php echo $b_gate ? ' hidden' : ''; ?>>
				<h2 class="fg-card__title">Your guide is open.</h2>
				<p class="fg-in__say">Read it with your own website open in another tab, and tick the leaks you recognise.</p>
				<p class="fg-in__go"><a class="b-btn b-btn--signal b-btn--lg" href="#guide">Start reading</a><button class="b-btn b-btn--on b-btn--lg fg-print" type="button" hidden>Save as PDF</button></p>
			</div>
		</div>
	</div>
	<div class="fg-pipe" style="--n:<?php echo count( $b_leaks ); ?>">
		<p class="fg-say" aria-live="polite"><span class="fg-say__t">Eight customers come in. Seven leak out.</span></p>
		<div class="fg-run">
			<span class="fg-tube" aria-hidden="true"></span>
			<?php foreach ( $b_leaks as $b_i => $b_l ) : ?>
				<button class="fg-hole" type="button" style="--i:<?php echo (int) $b_i; ?>;<?php echo esc_attr( banks_mark_style( $b_l['tone'] ) ); ?>" aria-pressed="false" aria-label="<?php echo esc_attr( 'Plug leak ' . ( $b_i + 1 ) . ': ' . $b_l['hole'] ); ?>" data-hole="<?php echo esc_attr( $b_l['hole'] ); ?>" data-plug="<?php echo esc_attr( $b_l['plug'] ); ?>" disabled><i></i><b><?php echo (int) $b_i + 1; ?></b></button>
			<?php endforeach; ?>
			<p class="fg-till"><span class="b-sr">Customers who reach you: </span><b>1</b><span>of 8 reach you</span></p>
		</div>
	</div>
</section>

<section class="fg-inside"<?php echo $b_gate ? '' : ' hidden'; ?>>
	<div class="b-wrap">
		<h2 class="p-h2" data-split>What’s inside.</h2>
		<ol class="fg-list">
			<?php foreach ( $b_leaks as $b_i => $b_l ) : ?>
				<li style="<?php echo esc_attr( banks_mark_style( 'white' === $b_l['tone'] ? 'black' : $b_l['tone'] ) ); ?>"><span class="fg-list__n"><?php echo (int) $b_i + 1; ?></span><strong><?php echo esc_html( $b_l['title'] ); ?></strong><span><?php echo esc_html( $b_l['kind'] ); ?></span></li>
			<?php endforeach; ?>
		</ol>
		<p class="fg-inside__go"><a class="b-btn b-btn--signal b-btn--lg" href="#get">Open the guide</a></p>
	</div>
</section>

<div class="fg-guide" id="guide">
	<section class="p-say fg-start">
		<div class="b-wrap">
			<h2 class="p-say__text" data-scrub-words>A pretty website is not the same as a profitable one.</h2>
			<div class="p-say__note">
				<p>Right now, somewhere in Nigeria, a business owner is paying for a website that does nothing but exist. A customer visits it at 9pm with money in hand and a question on their mind. They get no answer. By morning, they have bought from a competitor who simply replied faster.</p>
				<p>This isn’t a design problem. It’s a system problem. A normal website was never built to answer, qualify, follow up or sell. So it doesn’t. The good news: every one of these leaks is fixable. For each one, see if it applies to you, and tick it.</p>
			</div>
		</div>
	</section>

	<?php foreach ( $b_leaks as $b_i => $b_l ) : ?>
		<section <?php echo banks_field_attr( $b_l['tone'], 'fg-leak' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?> id="leak-<?php echo (int) $b_i + 1; ?>">
			<div class="b-wrap fg-leak__in">
				<p class="fg-leak__n" aria-hidden="true"><?php echo (int) $b_i + 1; ?></p>
				<div class="fg-leak__top">
					<p class="fg-leak__kind">Leak <?php echo (int) $b_i + 1; ?>. <?php echo esc_html( $b_l['kind'] ); ?></p>
					<h2><?php echo esc_html( $b_l['title'] ); ?><span class="s-dot">.</span></h2>
					<p class="fg-leak__text"><?php echo esc_html( $b_l['text'] ); ?></p>
				</div>
				<div class="fg-two">
					<div class="fg-cost"><h3>What it’s costing you</h3><p><?php echo esc_html( $b_l['cost'] ); ?></p></div>
					<div class="fg-fix"><h3>The fix</h3><p><?php echo esc_html( $b_l['fix'] ); ?></p></div>
				</div>
				<label class="fg-tick"><input type="checkbox" value="<?php echo esc_attr( $b_l['say'] ); ?>"><i aria-hidden="true"></i><span><?php echo esc_html( $b_l['if'] ); ?></span></label>
			</div>
		</section>
	<?php endforeach; ?>

	<section class="fg-sells f-black" data-dark>
		<div class="b-wrap">
			<h2 class="p-h2"><span class="fg-count" hidden aria-live="polite"></span>What a website that sells looks like.</h2>
			<ul class="fg-sells__list">
				<?php foreach ( $b_sells as $b_i => $b_s ) : ?>
					<li style="<?php echo esc_attr( banks_mark_style( 'pine' === $b_leaks[ $b_i ]['tone'] ? 'lilac' : $b_leaks[ $b_i ]['tone'] ) ); ?>"><i aria-hidden="true"></i><?php echo esc_html( $b_s ); ?></li>
				<?php endforeach; ?>
			</ul>
			<p class="fg-sells__end">Plug one leak and you’ll do better. Plug all seven and your website stops being a cost and becomes your hardest-working salesperson.</p>
		</div>
	</section>

	<?php
	get_template_part(
		'template-parts/closing',
		null,
		array(
			'title'  => 'We can plug all seven.',
			'text'   => $b_offer ? 'The year-end offer starts at ₦50,000 down, with the balance only when your site is live and you love it. A .com.ng domain and hosting are free for your first year, and we write the words.' : 'Your ticks go along with your brief. We come back within two working days with what we’d build, how long it takes and what it costs.',
			'button' => $b_offer ? 'See the year-end offer' : 'Start a project',
			'url'    => $b_offer ? banks_main_url( '/offer/' ) : banks_route( '/start/', '/contact/' ),
			'field'  => 'signal',
			'tag'    => 'about to leave',
			'label'  => $b_offer ? '' : 'Which leak costs you most?',
			'hints'  => array( 'Nobody answers after 6pm', 'Leads get lost in WhatsApp', 'We forget to follow up', 'The site is slow on phones' ),
		)
	);
	?>
</div>
<?php
get_footer();
