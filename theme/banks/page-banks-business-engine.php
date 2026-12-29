<?php
/*
 * Banks Business Engine (/banks-business-engine/), the product page, built as scenes: a console
 * where an enquiry becomes a qualified lead and a booking (visitors pick the business), the 9pm
 * problem on a wall that turns to night, the three things it does (one colour each, pinned on wide
 * screens), everything inside, data protection, how to get it, questions, closing call. Every capability uses the shared map (template-parts/lab-capabilities.php). Copy: "Banks Solutions website: sitemap and copy" doc, the old homepage copy and
 * the plugin's own changelog. Motion lives in engine.js; every state is in the HTML.
 */
get_header();

$b_setup = add_query_arg( 'need', 'ai', banks_route( '/start/', '/contact/' ) );

// The conversations in the console, one for each business a visitor can pick, and the lead each turns into.
// The first one is in the HTML; engine.js plays the others. All of them are examples.
$b_scenes = array(
	array(
		'pick'   => 'Hotel',
		'wall'   => 'cobalt',
		'chat'   => array( 'Hi, do you have a room for two this Friday? And can I pay online?', 'Yes, a deluxe double is free on Friday at ₦85,000 a night. I can hold it and send a payment link. What name should I book it under?', 'Adaeze Okafor. Two nights please.' ),
		'lead'   => array( 'Adaeze Okafor', 'Deluxe double, 2 nights', '₦170,000', 'This Friday' ),
		'score'  => 86,
		'booked' => 'Booked for Friday, payment link sent',
		'toast'  => 'New lead: Adaeze Okafor, deluxe double, ₦170,000, this Friday',
	),
	array(
		'pick'   => 'Salon',
		'wall'   => 'coral',
		'chat'   => array( 'How much is knotless braids, waist length? I need it before Saturday.', 'Waist-length knotless braids are ₦45,000 and take about five hours. Friday at 10am is open. Shall I hold it with a ₦10,000 deposit?', 'Yes please. It’s Tomi Bello.' ),
		'lead'   => array( 'Tomi Bello', 'Knotless braids, waist', '₦45,000', 'Friday, 10am' ),
		'score'  => 92,
		'booked' => 'Friday 10am held, deposit link sent',
		'toast'  => 'New lead: Tomi Bello, knotless braids, ₦45,000, Friday 10am',
	),
	array(
		'pick'   => 'Shop',
		'wall'   => 'lilac',
		'chat'   => array( 'Do you deliver to Abuja? I want two of the leather bags.', 'Yes, in two to three working days for ₦6,500. Two bags come to ₦96,500 with delivery. What name is the order for?', 'Musa Ibrahim. Send me the link.' ),
		'lead'   => array( 'Musa Ibrahim', 'Leather bags, two', '₦96,500', 'This week' ),
		'score'  => 88,
		'booked' => 'Order started, payment link sent',
		'toast'  => 'New lead: Musa Ibrahim, two leather bags, ₦96,500, this week',
	),
);
$b_ex   = $b_scenes[0];
$b_lead = array_combine( array( 'Name', 'Service', 'Budget', 'Timeline' ), $b_ex['lead'] );

$b_does = array(
	array(
		'key'   => 'answer',
		'title' => 'Answers in real time',
		'text'  => 'No “we’ll get back to you.” Every question gets answered the moment it’s asked, from what you’ve told it about your services, prices and hours, in your voice.',
	),
	array(
		'key'   => 'qualify',
		'title' => 'Qualifies while it talks',
		'text'  => 'It picks up what the visitor wants, their budget and their timeline as the conversation goes, books a slot from your real hours, and hands you a lead that’s ready.',
	),
	array(
		'key'   => 'pattern',
		'title' => 'Shows you the pattern',
		'text'  => 'A dashboard of every enquiry, your most-asked questions, every lead’s status, win rates, which sources bring paying customers and what has been collected.',
	),
);

// Every capability, by area, from the plugin itself (v0.12). Shown with the shared capability map.
$b_caps = array(
	'eyebrow' => 'Every capability',
	'title'   => 'Everything after the first hello.',
	'lede'    => 'One tool on your website, doing the work that usually needs a receptionist, a CRM, a booking app, a payment link and a few automations stitched together.',
	'items'   => array(
		array(
			'key'   => 'assistant',
			'title' => 'The AI assistant',
			'blurb' => 'A chat on your website that answers in your voice, from what you have told it.',
			'feats' => array(
				array( 'Answers in real time', 'Every question answered the moment it is asked, at 9pm and at 3am.' ),
				array( 'Only from approved knowledge', 'It answers from the business information you approve, never invented, and offers only real, available times.' ),
				array( 'Its own name and playbook', 'Name the assistant and tell it in plain words who to send where, what to ask and what the next step is.' ),
				array( 'Your choice of AI', 'Runs on OpenAI or Groq with your own key, so you see and pay the real model cost. Demo mode works with no setup.' ),
				array( 'Knowledge that keeps itself current', 'Your blog posts and glossary sync into its knowledge on their own, with a link back to the full article.' ),
				array( 'Voice typing', 'Visitors can speak their message instead of typing it, tuned for Nigerian English. They still check it before sending.' ),
				array( 'Welcome and suggested questions', 'A welcome message and up to four suggested questions, so visitors know what to ask.' ),
				array( 'Enquiry form inside the chat', 'One tap and the chat asks for name, service, contact and message, one question at a time, and files a proper enquiry.' ),
				array( 'Your look and sound', 'Brand colours, launcher position and three message tones. Visitors can mute them.' ),
				array( 'Test before you go live', 'Try real customer conversations, qualification and booking in the dashboard before switching the public assistant on.' ),
			),
		),
		array(
			'key'   => 'inbox',
			'title' => 'Inbox',
			'blurb' => 'Every conversation and enquiry, in one place you can step into.',
			'feats' => array(
				array( 'Every chat, live', 'Read along with every conversation your assistant has had.' ),
				array( 'Reply or take over', 'Answer a visitor yourself, or take the conversation over from the assistant.' ),
				array( 'Form enquiries', 'Enquiries from the chat form arrive as their own entries, with unread ones marked.' ),
			),
		),
		array(
			'key'   => 'crm',
			'title' => 'Leads and CRM',
			'blurb' => 'Every visitor who asks becomes a lead you can act on.',
			'feats' => array(
				array( 'Qualifies while it talks', 'Picks up the service, budget and timeline as the conversation goes, and hands you a lead that is ready.' ),
				array( 'Intent score', 'Each lead is scored out of 100 and labelled high, medium or low, with the next step suggested.' ),
				array( 'Pipeline, as a list or a board', 'Move leads through your stages and see each lead’s full journey and next action.' ),
				array( 'Customers', 'Customer history, connected leads and recent activity in one place.' ),
				array( 'Your services', 'The services you sell power the qualification and what the assistant recommends.' ),
			),
		),
		array(
			'key'   => 'bookings',
			'title' => 'Bookings',
			'blurb' => 'Appointments booked inside the conversation, from your real hours.',
			'feats' => array(
				array( 'Booked in the chat', 'The assistant offers slots from your own working hours and books the visitor in.' ),
				array( 'Google Calendar sync', 'Confirmed bookings appear in your calendar, and cancelled ones are removed again.' ),
				array( 'Reminder emails', 'Customers get a reminder before their booking, with a private link to reschedule or cancel. You are told when they do.' ),
				array( 'Reschedule from the dashboard', 'Move a booking yourself, or send the customer their manage-my-booking link.' ),
				array( 'Availability controls', 'Set your hours and check any slot before you promise it.' ),
			),
		),
		array(
			'key'   => 'payments',
			'title' => 'Payments',
			'blurb' => 'Get paid from the same place the lead came in.',
			'feats' => array(
				array( 'Payment links', 'Send a payment link from any lead. Money goes straight to your own payment account.' ),
				array( 'Payments that trigger the next step', 'A payment received can start an automation, such as a thank-you or a task for the team.' ),
			),
		),
		array(
			'key'   => 'automations',
			'title' => 'Automations',
			'blurb' => 'Turn business events into notifications and follow-ups, without another manual step.',
			'feats' => array(
				array( 'Eight ready recipes', 'New lead alert, qualified lead follow-up, booking confirmation, post-booking and completed consultation follow-ups, inactive lead reminder and two WhatsApp confirmations.' ),
				array( 'A builder for your own', 'Start from a lead created, qualified, gone quiet, a booking made or completed, or a payment received. Add conditions, then actions.' ),
				array( 'Actions', 'Email you or the customer, WhatsApp the customer, post to Slack, move the lead’s status, call a webhook or create a task.' ),
				array( 'Tasks', 'Follow-ups land as tasks for the team, so nothing depends on memory.' ),
				array( 'A record of every run', 'Email activity and every automation run are logged, so you can see what went out and when.' ),
			),
		),
		array(
			'key'   => 'alerts',
			'title' => 'WhatsApp, SMS and Slack',
			'blurb' => 'You hear about every lead where you already are.',
			'feats' => array(
				array( 'WhatsApp through Meta', 'Notifications through Meta’s own WhatsApp Cloud API, free for up to five verified numbers.' ),
				array( 'SMS and WhatsApp through Twilio', 'A second route for alerts and customer confirmations.' ),
				array( 'Slack', 'New leads posted to a Slack channel for the team.' ),
				array( 'Test every channel', 'Send a test message from the dashboard before you rely on it.' ),
			),
		),
		array(
			'key'   => 'insights',
			'title' => 'Command center and insights',
			'blurb' => 'What is happening today, and what is working over time.',
			'feats' => array(
				array( 'Today at a glance', 'What needs attention, the lead journey and the latest movement, the moment you open the dashboard.' ),
				array( 'Conversion funnel', 'How many leads reached each stage and how long they stayed, over 30 days, 90 days or 12 months.' ),
				array( 'Sources that pay', 'Which sources bring leads, and which bring paying customers.' ),
				array( 'Pipeline and bookings trends', 'Where your pipeline stands, and leads and bookings over the last 30 days.' ),
				array( 'Automation reliability', 'How each automation is performing, so a broken follow-up never goes unnoticed.' ),
				array( 'Website analytics', 'Visitors, page views and Google searches from Google Analytics and Search Console, in the same dashboard.' ),
			),
		),
		array(
			'key'   => 'setup',
			'title' => 'Setup, updates and safety',
			'blurb' => 'Quick to start, kept current, and your data stays yours.',
			'feats' => array(
				array( 'Five-minute setup', 'A guided wizard: your business, one service, what the assistant should know, your booking hours and going live.' ),
				array( 'Updates built in', 'New versions arrive on your website’s own Plugins page, ready to install like any other update.' ),
				array( 'Encrypted keys', 'Every API key and credential is encrypted with AES-256-GCM before it is stored.' ),
				array( 'Your data stays on your site', 'Leads and customers live with your own website. Setups follow Nigeria’s Data Protection Act 2023.' ),
				array( 'Nothing is lost if you stop', 'If the licence lapses, the public assistant pauses but your dashboard, leads and bookings stay.' ),
			),
		),
	),
);

$b_faqs = array(
	array( 'What is Banks Business Engine?', 'Banks Business Engine is an AI assistant and lead CRM from Banks Solutions. It adds an assistant to your website that answers visitors in real time, qualifies them, books appointments and sends ready leads to a dashboard with a CRM, automations, WhatsApp alerts, payment links and insights.' ),
	array( 'Does it work on WhatsApp?', 'Yes, for notifications. You get each new lead on WhatsApp with the service, budget and timeline, and customers get their confirmation on WhatsApp too, through Meta’s WhatsApp Cloud API or Twilio. The conversation itself happens on your website.' ),
	array( 'Which AI does it use?', 'It runs on OpenAI or Groq, using your own API key, which is encrypted before it is stored. The assistant answers from what you tell it about your business, and it only offers appointment times from your real booking hours.' ),
	array( 'What does it cost a month?', 'It’s priced on scope: what the assistant needs to do on your website, from answering questions to taking bookings, payments and WhatsApp follow-ups. It runs on a monthly licence per website, and we quote both with the setup. AI model usage is billed by the provider on your own key, never marked up. Start the brief and the quote comes back within two working days.' ),
	array( 'Does it work with my website?', 'Yes. We set it up on your website, whatever it was built with, and connect it to WhatsApp, your online payments and your calendar. If you don’t have a website yet, we can build one with it included.' ),
	array( 'Where is my data kept?', 'With your own website and business, not on a shared platform you don’t control. API keys and credentials are encrypted with AES-256-GCM, and the setup follows Nigeria’s Data Protection Act 2023.' ),
	array( 'What happens if I stop paying?', 'The public assistant pauses, but you keep full access to your dashboard, leads, customers and bookings. Nothing is deleted.' ),
);
?>
<section class="en-hero p-hero p-show f-cobalt" data-dark data-hero>
	<div class="b-wrap">
		<?php if ( banks_route( '/labs/' ) ) : ?><p class="p-crumbs"><span>A <a href="<?php echo esc_url( banks_route( '/labs/' ) ); ?>">Banks Labs</a> product</span></p><?php endif; ?>
		<h1 class="p-title en-title">Every enquiry answered, qualified and followed up<span class="s-dot">.</span></h1>
		<div class="en-hero__row p-un">
			<p class="p-lede">Banks Business Engine is an AI assistant from Banks Solutions that answers your website visitors in real time, qualifies them and sends ready leads to a built-in dashboard with bookings and automations. It works on your website, in your voice.</p>
			<div class="p-actions">
				<button type="button" class="b-btn b-btn--signal b-btn--lg en-try" data-magnetic hidden>Try it live</button>
				<a class="b-btn b-btn--signal b-btn--lg en-setup" href="<?php echo esc_url( $b_setup ); ?>" data-magnetic>Book a setup</a>
				<a class="b-btn b-btn--on b-btn--lg" href="#capabilities">See every capability</a>
			</div>
		</div>
	</div>

	<?php // Two halves of the screen: the chat on the website, the dashboard behind it. When the visitor is done, the dot carries the enquiry across and fills in the lead. Example data. ?>
	<figure class="en-console" data-scenes="<?php echo esc_attr( wp_json_encode( $b_scenes ) ); ?>" aria-label="An example: a website enquiry becomes a lead and a booking">
		<div class="en-console__chat f-black">
			<div class="en-console__top">
				<p class="en-console__label">On your website</p>
				<div class="en-pick" role="group" aria-label="Pick a business to try it on" hidden>
					<?php foreach ( $b_scenes as $b_i => $b_s ) : ?>
						<button type="button" style="--c:var(--b-<?php echo esc_attr( $b_s['wall'] ); ?>)" aria-pressed="<?php echo $b_i ? 'false' : 'true'; ?>"><?php echo esc_html( $b_s['pick'] ); ?></button>
					<?php endforeach; ?>
				</div>
			</div>
			<ol class="en-chat">
				<?php foreach ( $b_ex['chat'] as $b_i => $b_m ) : ?>
					<li class="en-msg en-msg--<?php echo 1 === $b_i ? 'out' : 'in'; ?>"><span class="b-sr"><?php echo 1 === $b_i ? 'Assistant:' : 'Visitor:'; ?> </span><span class="en-msg__t"><?php echo esc_html( $b_m ); ?></span></li>
				<?php endforeach; ?>
			</ol>
		</div>
		<div class="en-console__lead f-sky">
			<p class="en-console__label">In your dashboard</p>
			<div class="en-lead">
				<dl class="en-lead__fields">
					<?php foreach ( $b_lead as $b_k => $b_v ) : ?>
						<div class="en-field"><dt><?php echo esc_html( $b_k ); ?></dt><dd><?php echo esc_html( $b_v ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
				<p class="en-score"><span class="en-score__n"><?php echo esc_html( $b_ex['score'] ); ?></span><span class="en-score__t">out of 100, ready to buy</span></p>
				<p class="en-booked"><span class="en-booked__tick" aria-hidden="true"></span><span class="en-booked__t"><?php echo esc_html( $b_ex['booked'] ); ?></span></p>
			</div>
			<p class="en-toast"><b>WhatsApp</b><span class="en-toast__t"><?php echo esc_html( $b_ex['toast'] ); ?></span></p>
		</div>
		<span class="en-console__ball" aria-hidden="true"></span>
	</figure>
</section>

<section class="p-say en-night f-lilac">
	<div class="b-wrap">
		<?php // The clock runs from 9pm to 3am as you read, the moon goes over, and the messages nobody answers come in. ?>
		<div class="en-sky" aria-hidden="true">
			<p class="en-clock"><span class="en-clock__t">9:00</span><span class="en-clock__m">pm</span></p>
			<svg class="en-moon" viewBox="0 0 100 100" focusable="false"><circle cx="50" cy="50" r="50"/><circle class="en-moon__c" cx="33" cy="36" r="11"/><circle class="en-moon__c" cx="66" cy="60" r="15"/><circle class="en-moon__c" cx="60" cy="22" r="6"/></svg>
			<ul class="en-missed">
				<li data-min="2"><b>Hi, are you open?</b>9:02 pm</li>
				<li data-min="40"><b>Hello?</b>9:40 pm</li>
				<li data-min="150"><b>Never mind, I found someone.</b>11:30 pm</li>
			</ul>
		</div>
		<p class="p-say__text" data-scrub-words>A customer messages at 9pm. They ask three questions before they’ll trust you enough to call. By the time someone on your team sees it, they’ve already messaged your competitor.</p>
		<p class="p-say__note">It isn’t a traffic problem. It’s a response problem, and no amount of extra marketing spend fixes it. Banks Business Engine replies at 9pm, and at 3am, in your voice.</p>
	</div>
</section>

<section class="en-does f-black" data-dark>
	<div class="en-does__pin">
		<div class="b-wrap en-does__in">
			<h2 class="en-does__h">Three jobs, done the moment a visitor asks.</h2>
			<ol class="en-steps">
				<li class="en-step f-sky" data-step="<?php echo esc_attr( $b_does[0]['key'] ); ?>">
					<div class="en-step__copy"><h3><?php echo esc_html( $b_does[0]['title'] ); ?></h3><div class="en-step__more"><p><?php echo esc_html( $b_does[0]['text'] ); ?></p></div></div>
					<div class="en-screen en-screen--answer" aria-hidden="true">
						<p class="en-q">Do you deliver to Abuja?</p>
						<p class="en-a">Yes. Delivery to Abuja takes two to three working days and costs ₦6,500. Would you like me to start an order?</p>
						<p class="en-screen__meta">Answered on the spot</p>
					</div>
				</li>
				<li class="en-step f-coral" data-step="<?php echo esc_attr( $b_does[1]['key'] ); ?>">
					<div class="en-step__copy"><h3><?php echo esc_html( $b_does[1]['title'] ); ?></h3><div class="en-step__more"><p><?php echo esc_html( $b_does[1]['text'] ); ?></p></div></div>
					<div class="en-screen en-screen--qualify" aria-hidden="true">
						<ul class="en-checks">
							<li><span>Service</span><strong>Website for a clinic</strong></li>
							<li><span>Budget</span><strong>₦500k to ₦1m</strong></li>
							<li><span>Timeline</span><strong>Within a month</strong></li>
							<li><span>Booked</span><strong>Tue 10:00, call</strong></li>
						</ul>
						<p class="en-screen__meta">Ready for you</p>
					</div>
				</li>
				<li class="en-step f-signal" data-step="<?php echo esc_attr( $b_does[2]['key'] ); ?>">
					<div class="en-step__copy"><h3><?php echo esc_html( $b_does[2]['title'] ); ?></h3><div class="en-step__more"><p><?php echo esc_html( $b_does[2]['text'] ); ?></p></div></div>
					<div class="en-screen en-screen--pattern" aria-hidden="true">
						<div class="en-bars">
							<?php foreach ( array( 38, 52, 46, 64, 58, 72, 80, 69, 86, 92 ) as $b_h ) : ?>
								<span style="--h:<?php echo esc_attr( $b_h ); ?>%"></span>
							<?php endforeach; ?>
						</div>
						<ul class="en-checks">
							<li><span>Most asked</span><strong>Prices and delivery</strong></li>
							<li><span>Top source</span><strong>Google search</strong></li>
						</ul>
						<p class="en-screen__meta">Last 30 days, example data</p>
					</div>
				</li>
			</ol>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/lab-capabilities', null, array( 'name' => 'Banks Business Engine', 'groups' => $b_caps, 'fields' => array( 'cobalt', 'sky', 'coral', 'lilac', 'signal', 'silver' ) ) ); ?>

<section class="lp-trust f-lilac">
	<div class="b-wrap lp-trust__grid">
		<div class="p-orbit" aria-hidden="true">
			<span class="p-orbit__ring"></span><span class="p-orbit__ring"></span><span class="p-orbit__ring"></span>
			<span class="p-orbit__core">Your data</span>
		</div>
		<div>
			<h2 class="p-h2" data-split>Your data stays on your site.</h2>
			<p class="lp-trust__lede">Banks Business Engine keeps your leads and customers with your own business, not on a shared platform you don’t control. Every API key and credential is encrypted with AES-256-GCM before it touches the database, and every setup follows Nigeria’s Data Protection Act 2023.</p>
		</div>
	</div>
</section>

<section class="en-get f-black" data-dark>
	<div class="b-wrap">
		<div class="p-head">
			<h2 class="p-h2" data-split>Set up for you, then yours to run.</h2>
			<p>Coming to the Banks Solutions shop soon, with a licence key, updates and documentation.</p>
		</div>
		<?php
		get_template_part(
			'template-parts/steps',
			null,
			array(
				'steps' => array(
					array( 'Tell us about your business', 'Your services, prices, hours and the questions customers ask most. The brief takes about 10 minutes.' ),
					array( 'We set it up', 'Installed on your site, trained on your business, connected to WhatsApp, online payments and your calendar, and tested with real questions.' ),
					array( 'It goes to work', 'A monthly licence keeps the assistant live and the updates coming. Your leads, customers and data are always yours.' ),
				),
			)
		);
		?>
		<p class="en-get__cta"><a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b_setup ); ?>" data-magnetic>Book a setup</a></p>
	</div>
</section>

<section class="s-faq">
	<div class="b-wrap s-faq__grid">
		<div>
			<h2 data-split>About Banks Business Engine.</h2>
		</div>
		<div class="s-faq__list">
			<?php foreach ( $b_faqs as $b_f ) : ?>
				<details class="s-qa">
					<summary><?php echo esc_html( $b_f[0] ); ?><span class="s-qa__icon" aria-hidden="true"></span></summary>
					<div class="s-qa__a"><p><?php echo esc_html( $b_f[1] ); ?></p></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_template_part(
	'template-parts/closing',
	null,
	array(
		'title'  => 'Stop losing the 9pm enquiry.',
		'text'   => 'Tell us about your business and we’ll come back within two working days with the setup, the timeline and the price.',
		'button' => 'Book a setup',
		'url'    => $b_setup,
		'field'  => 'coral',
		'tag'    => 'typing at 9pm',
		'hints'  => array( 'Enquiries come in after we close', 'We reply the next morning', 'The same five questions all day', 'Nobody follows up twice' ),
	)
);
?>

<script type="application/ld+json">
<?php
$b_feature_list = array();
foreach ( $b_caps['items'] as $b_g ) {
	foreach ( $b_g['feats'] as $b_f ) {
		$b_feature_list[] = $b_f[0];
	}
}
echo wp_json_encode(
	array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'               => 'SoftwareApplication',
				'name'                => 'Banks Business Engine',
				'url'                 => banks_main_url( '/banks-business-engine/' ),
				'applicationCategory' => 'BusinessApplication',
				'applicationSubCategory' => 'AI assistant and lead CRM',
				'operatingSystem'     => 'Web',
				'description'         => 'An AI assistant and lead CRM that answers website visitors in real time, qualifies them, books appointments and sends ready leads to a dashboard with a CRM, automations, WhatsApp alerts, payment links and insights.',
				'featureList'         => $b_feature_list,
				'publisher'           => array(
					'@type' => 'Organization',
					'@id'   => banks_main_url( '/' ) . '#organization',
					'name'  => 'Banks Solutions',
					'url'   => banks_main_url( '/' ),
				),
			),
			array(
				'@type'      => 'FAQPage',
				'mainEntity' => array_map(
					function ( $f ) {
						return array(
							'@type'          => 'Question',
							'name'           => $f[0],
							'acceptedAnswer' => array(
								'@type' => 'Answer',
								'text'  => $f[1],
							),
						);
					},
					$b_faqs
				),
			),
		),
	),
	JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
?>
</script>
<?php
get_footer();
