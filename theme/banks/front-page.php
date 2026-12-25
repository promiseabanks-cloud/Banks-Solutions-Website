<?php
/*
 * Homepage, built as scenes: hero (a yellow dot carries one enquiry through a connected system), clients,
 * four projects that stack, the problem, what we build (pinned horizontal run), numbers, how a project runs,
 * products, reviews, questions, closing call.
 * Copy: "Banks Solutions website: sitemap and copy" doc. Motion lives in home.js;
 * everything here reads in full with JavaScript off.
 */
get_header();

$b_start = banks_route( '/start/', '/contact/' );

$b_clients = array( 'Cedrus Microfinance Bank', 'Peakstone Law', 'AUA Legal', 'Legacy Legal', 'Amor Hotels', '67BC Academy', 'Stanley Jegede Foundation', 'Dr. Bimbo Mesele' );

$b_build = array(
	array(
		'title' => 'Websites & e-commerce',
		'text'  => 'Fast sites built around how your customers decide, including online stores with secure online payments.',
		'meta'  => 'From ₦380,000 · about 5 weeks',
		'url'   => banks_route( '/solutions/websites/', '/services/digital-foundation/' ),
	),
	array(
		'title' => 'Web apps & custom solutions',
		'text'  => 'Client portals, booking systems, dashboards, internal tools and custom features for your website, built for how your team works.',
		'meta'  => 'Priced from a written spec',
		'url'   => banks_route( '/solutions/web-apps/', '/services/' ),
	),
	array(
		'title' => 'Automation & CRM',
		'text'  => 'Every enquiry captured and followed up, from WhatsApp to invoice, without spreadsheets.',
		'meta'  => 'Quoted from your brief',
		'url'   => banks_route( '/solutions/automation-crm/', '/services/automation-crm/' ),
	),
	array(
		'title' => 'AI solutions',
		'text'  => 'Practical AI for named jobs: answering routine questions, sorting enquiries, drafting documents.',
		'meta'  => 'Scoped to one job at a time',
		'url'   => banks_route( '/solutions/ai/', '/services/ai-custom-solutions/' ),
	),
	array(
		'title' => 'Care plans',
		'text'  => 'Updates, backups, security and changes, handled by a named person who knows your setup.',
		'meta'  => 'Sized to what you run',
		'url'   => banks_route( '/solutions/care-plans/', '/services/managed-technology/' ),
	),
	array(
		'title' => 'SEO & AI search',
		'text'  => 'Found on Google and cited by ChatGPT, Gemini and Perplexity when people ask about your field.',
		'meta'  => 'SEO and AEO, built together',
		'url'   => banks_route( '/solutions/seo-aeo/', '/aeo/' ),
	),
);

$b_steps = array(
	array( 'Brief', 'You answer a short guided brief. It takes about 10 minutes.' ),
	array( 'Diagnose', 'We look at your market, your customers and what you already have, then recommend what the problem calls for.' ),
	array( 'Build', 'You watch progress live in your client portal, upload files there and pay in stages: in full, or half now and half on delivery.' ),
	array( 'Launch and stay', 'We launch, test, and keep it running on a care plan if you want one.' ),
);

$b_products = array(
	array( 'Banks Business Engine', 'An AI assistant and lead dashboard that answers, qualifies and follows up every enquiry.', 'See the product', banks_route( '/banks-business-engine/', '/services/ai-custom-solutions/' ) ),
	array( 'Shop', 'Ready-made software for businesses, starting with Banks Business Engine, with a booking platform coming next.', 'Browse the shop', banks_route( '/shop/' ) ),
	array( 'Labs', 'Free tools: a website cost calculator in naira, a speed check for Nigerian networks and an AI-search check.', 'Try a tool', banks_route( '/labs/' ) ),
);


$b_faqs = array(
	array( 'What does Banks Solutions do?', 'Banks Solutions is a Nigerian technology company based in Lagos and Ilorin that designs and builds websites, web apps and custom solutions, automation and AI systems. We work with businesses in any industry, in Nigeria and abroad, and also sell our own software, starting with the Banks Business Engine AI assistant.' ),
	array( 'How much does a website cost in Nigeria?', 'A business website from Banks Solutions starts at ₦380,000 and an online store at ₦450,000. Web apps and custom solutions are priced from a written spec, because the cost depends on what the system has to do. Every price includes structure, copy guidance, mobile performance and launch support.' ),
	array( 'Do you work with businesses outside Nigeria?', 'Yes. We have built for clients in 6 countries: Nigeria, the United States, the United Kingdom, Canada, Kenya and Australia. Projects run through the client portal, so you can track progress, share files and pay online from anywhere.' ),
	array( 'Can I pay in instalments?', 'Yes. Most projects are paid half at the start and half on delivery, or in full upfront. You pay securely by card or bank transfer through our online payment solutions in your client portal.' ),
	array( 'How long does a project take?', 'A website takes about 5 weeks, an online store about 8 weeks, and a website with automation about 8 weeks. Web apps and custom solutions are scoped individually; you see the timeline before you commit.' ),
);
// The four best-told projects, in the order they stack on the page. Names, colours and words come
// from Banks Core, so the section is empty (and skipped) while the plugin is off.
$b_show = array();
foreach ( array( 'kuupsy.com', '1904solutions.com', 'bimbomesele.com', 'peakstonelaw.ca' ) as $b_domain ) {
	foreach ( banks_work_items() as $b_item ) {
		if ( $b_domain !== $b_item['domain'] ) {
			continue;
		}
		$b_study = function_exists( 'banks_core_case_study' ) ? banks_core_case_study( $b_domain ) : null;
		if ( $b_study ) {
			$b_show[] = array( $b_item, $b_study );
		}
	}
}

// The mess most businesses run on, drawn as five loose scraps that the scroll tidies into one list.
$b_scraps = array(
	array( 'sheet', 'quote_final_v7.xlsx', 'Edited by 4 people' ),
	array( 'chat', 'WhatsApp', '43 unread messages' ),
	array( 'mail', 'Re: Re: Re: Invoice', 'Waiting since Tuesday' ),
	array( 'book', 'The blue notebook', 'Page 14, bottom left' ),
	array( 'head', 'Ask Tunde', 'He remembers the price' ),
);
?>
<section class="h-hero" data-hero>
	<div class="h-stage">
		<div class="h-intro">
			<div class="b-wrap h-intro__in">
				<h1 class="h-title">Make every customer enquiry count<span class="h-stop">.</span></h1>
				<div class="h-intro__side">
					<p class="h-lede">We build the websites and connected business systems that help your business attract the right customers, respond faster, keep follow-ups moving, and manage work without relying on scattered tools or someone’s memory.</p>
					<div class="h-actions">
						<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b_start ); ?>" data-magnetic>Start with a Digital Systems Audit</a>
						<a class="b-btn b-btn--ghost b-btn--lg" href="<?php echo esc_url( banks_route( '/solutions/', '/services/' ) ); ?>">See what we build</a>
					</div>
					<p class="h-assure">A clear diagnosis first. The right solution next. No pressure to buy everything.</p>
				</div>
			</div>
		</div>

		<?php // One enquiry carried through a connected system by the yellow dot. Sample data only, no real customers. ?>
		<figure class="h-flow">
			<figcaption class="b-sr">Example: an enquiry from your website becomes a lead in your CRM, automation tells your team and the customer, and AI prepares the next step for a person to approve.</figcaption>
			<ol class="h-scenes" aria-hidden="true">
				<li class="h-scene h-scene--web">
					<p class="b-sr">Website</p>
					<p class="h-word" aria-hidden="true" data-word="Website"></p>
					<p class="h-say">The enquiry arrives.</p>
					<div class="h-ui h-web">
						<div class="h-web__bar"><i></i><i></i><i></i><span>yourbusiness.com/quote</span></div>
						<div class="h-web__form">
							<p class="h-field"><small>Name</small><span data-type>Daniel Okafor</span></p>
							<p class="h-field"><small>Location</small><span data-type>Toronto, Canada</span></p>
							<p class="h-field h-field--wide"><small>What do you need?</small><span data-type>Fit-out for a 3-floor office, start in March</span></p>
							<p class="h-press h-web__send"><span class="h-press__a">Send enquiry</span><span class="h-press__b">Sent</span></p>
						</div>
					</div>
				</li>
				<li class="h-scene h-scene--crm">
					<p class="b-sr">CRM</p>
					<p class="h-word" aria-hidden="true" data-word="CRM"></p>
					<p class="h-say">It becomes a lead with an owner.</p>
					<div class="h-ui h-crm">
						<div class="h-crm__head"><span class="h-crm__av">DO</span><p><b>Daniel Okafor</b><small>From your website, Toronto</small></p><em>Owner: Sade</em></div>
						<p class="h-crm__need">Office fit-out, 3 floors, start in March</p>
						<ol class="h-crm__stages"><li>New</li><li class="is-on">Qualified</li><li>Proposal</li><li>Won</li></ol>
					</div>
				</li>
				<li class="h-scene h-scene--auto">
					<p class="b-sr">Automation</p>
					<p class="h-word" aria-hidden="true" data-word="Automation"></p>
					<p class="h-say">Your team and your customer both hear straight away.</p>
					<div class="h-msgs">
						<p class="h-ui h-msg h-msg--wa"><b>WhatsApp to Sade</b>New lead assigned to you: Daniel Okafor</p>
						<p class="h-ui h-msg h-msg--mail"><b>Email to Daniel</b>We have your enquiry. Here is a link to book a call.</p>
						<p class="h-ui h-msg h-msg--time"><b>Follow-up set</b>Sade gets a reminder if there is no reply in 2 days</p>
					</div>
				</li>
				<li class="h-scene h-scene--ai">
					<p class="b-sr">AI</p>
					<p class="h-word" aria-hidden="true" data-word="AI"></p>
					<p class="h-say">A reply is drafted. A person approves it.</p>
					<div class="h-ui h-ai">
						<p class="h-ai__label">Summary for Sade</p>
						<p class="h-ai__text">Daniel needs a 3-floor office fit-out from March and prefers a call. A reply offering three times this week is ready.</p>
						<div class="h-ai__btns"><p class="h-press"><span class="h-press__a">Approve and send</span><span class="h-press__b">Sent</span></p><p class="h-ai__edit">Edit first</p></div>
					</div>
				</li>
			</ol>
		</figure>
		<span class="h-dot" aria-hidden="true"></span>
	</div>
</section>

<section class="h-clients" id="h-clients" aria-label="Clients">
	<p class="b-wrap h-clients__label">Trusted by businesses in 6 countries</p>
	<div class="h-marquee">
		<ul class="h-marquee__track">
			<?php foreach ( $b_clients as $b_c ) : ?>
				<li><?php echo esc_html( $b_c ); ?></li>
			<?php endforeach; ?>
			<?php foreach ( $b_clients as $b_c ) : ?>
				<li class="h-marquee__dupe" aria-hidden="true" hidden><?php echo esc_html( $b_c ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php if ( $b_show ) : ?>
<section class="h-work" aria-labelledby="h-work-title">
	<div class="b-wrap h-work__head">
		<h2 id="h-work-title" data-split>Built for real businesses.</h2>
		<a class="b-more" href="<?php echo esc_url( banks_route( '/work/', '/solutions/' ) ); ?>">See all our work</a>
	</div>
	<div class="h-work__deck">
		<?php foreach ( $b_show as $b_pair ) : ?>
			<?php list( $b_item, $b_study ) = $b_pair; ?>
			<article class="h-job" style="--c-bg:<?php echo esc_attr( $b_study['theme'][0] ); ?>;--c-on:<?php echo esc_attr( $b_study['theme'][1] ); ?>">
				<div class="b-wrap h-job__in">
					<div class="h-job__copy">
						<p class="h-job__field"><?php echo esc_html( $b_item['industry'] . ( $b_item['place'] ? ', ' . $b_item['place'] : '' ) ); ?></p>
						<h3 class="h-job__name"><?php echo esc_html( $b_item['title'] ); ?></h3>
						<p class="h-job__lede"><?php echo esc_html( $b_study['lede'] ); ?></p>
						<a class="b-btn h-job__go" href="<?php echo esc_url( $b_item['link'] ); ?>">Read the story<span class="b-sr"> of <?php echo esc_html( $b_item['title'] ); ?></span></a>
					</div>
					<div class="h-job__screens">
						<div class="h-job__desk" data-film="<?php echo esc_url( $b_item['video'] ); ?>"><span class="h-job__bar" aria-hidden="true"><i></i><i></i><i></i><b><?php echo esc_html( $b_item['domain'] ); ?></b></span><img src="<?php echo esc_url( $b_item['poster'] ); ?>" width="1280" height="800" loading="lazy" decoding="async" alt="<?php echo esc_attr( 'The ' . $b_item['title'] . ' website on a computer' ); ?>"></div>
						<div class="h-job__phone" data-film="<?php echo esc_url( $b_item['video_phone'] ); ?>"><img src="<?php echo esc_url( $b_item['poster_phone'] ); ?>" width="390" height="844" loading="lazy" decoding="async" alt="<?php echo esc_attr( 'The ' . $b_item['title'] . ' website on a phone' ); ?>"></div>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<section class="h-problem">
	<div class="b-wrap h-problem__in">
		<h2 class="h-problem__title" data-split>Most businesses don't need more software. They need software that fits.</h2>
		<div class="h-scraps" aria-hidden="true">
			<?php foreach ( $b_scraps as $b_s ) : ?>
				<p class="h-scrap h-scrap--<?php echo esc_attr( $b_s[0] ); ?>"><b><?php echo esc_html( $b_s[1] ); ?></b><span><?php echo esc_html( $b_s[2] ); ?></span></p>
			<?php endforeach; ?>
		</div>
		<p class="h-problem__text" data-scrub-words>The website looks fine but brings no enquiries. Leads sit in WhatsApp. Staff copy the same data between three tools. Off-the-shelf apps almost fit, and the gap costs you every week. We start by finding where the work actually breaks, then build the smallest thing that fixes it.</p>
	</div>
</section>

<section class="h-build" id="h-build" data-dark>
	<div class="h-build__pin">
		<div class="b-wrap h-build__head">
			<h2 data-split>Six ways we make a business run better.</h2>
		</div>
		<div class="h-build__viewport">
			<ol class="h-build__track">
				<?php foreach ( $b_build as $b_i => $b_s ) : ?>
					<li class="h-bank h-bank--<?php echo esc_attr( $b_i + 1 ); ?>">
						<a class="h-bank__in" href="<?php echo esc_url( $b_s['url'] ); ?>">
							<div class="h-bank__copy">
								<h3 class="h-bank__title"><?php echo esc_html( $b_s['title'] ); ?></h3>
								<p class="h-bank__text"><?php echo esc_html( $b_s['text'] ); ?></p>
								<p class="h-bank__meta"><?php echo esc_html( $b_s['meta'] ); ?></p>
							</div>
							<div class="h-bank__art" aria-hidden="true"><?php get_template_part( 'template-parts/home-art', null, array( 'n' => $b_i + 1 ) ); ?></div>
						</a>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
		<div class="b-wrap"><div class="h-build__bar" aria-hidden="true"><span></span></div></div>
	</div>
</section>

<section class="h-numbers" aria-label="Banks Solutions in numbers">
	<div class="b-wrap h-numbers__grid">
		<p class="h-stat h-stat--big"><span class="h-stat__num" data-roll>9.0</span><span class="h-stat__label">client rating out of 10</span></p>
		<div class="h-numbers__rest">
			<p class="h-stat"><span class="h-stat__num" data-roll>7+</span><span class="h-stat__label">brands built</span></p>
			<p class="h-stat"><span class="h-stat__num" data-roll>6</span><span class="h-stat__label">countries: Nigeria, US, UK, Canada, Kenya, Australia</span></p>
			<p class="h-stat"><span class="h-stat__num" data-roll>5</span><span class="h-stat__label">weeks to a live website</span></p>
		</div>
	</div>
</section>

<section class="h-process">
	<div class="b-wrap h-process__grid">
		<div class="h-process__head">
			<h2 data-split>How a project runs.</h2>
			<p>From the first brief to launch day, everything lives in your client portal: progress, files, approvals and payments.</p>
			<a class="b-btn b-btn--lagoon b-btn--lg" href="<?php echo esc_url( $b_start ); ?>" data-magnetic>Start the brief</a>
		</div>
		<div class="h-steps">
			<span class="h-steps__rail" aria-hidden="true"><span class="h-steps__fill"></span><span class="h-steps__dot"></span></span>
			<ol class="h-steps__list">
			<?php foreach ( $b_steps as $b_i => $b_s ) : ?>
				<li class="h-step">
					<span class="h-step__num" aria-hidden="true"><?php echo esc_html( $b_i + 1 ); ?></span>
					<div>
						<h3><?php echo esc_html( $b_s[0] ); ?></h3>
						<p><?php echo esc_html( $b_s[1] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>

<section class="h-products">
	<div class="b-wrap">
		<h2 data-split>Things we've built for everyone.</h2>
		<div class="h-products__grid">
			<?php foreach ( $b_products as $b_i => $b_p ) : ?>
				<?php $b_tag = $b_p[3] ? 'a' : 'div'; ?>
				<<?php echo esc_attr( $b_tag ); ?> class="h-product h-product--<?php echo esc_attr( $b_i + 1 ); ?>"<?php echo $b_p[3] ? ' href="' . esc_url( $b_p[3] ) . '"' : ''; ?>>
					<h3><?php echo esc_html( $b_p[0] ); ?></h3>
					<p><?php echo esc_html( $b_p[1] ); ?></p>
					<?php if ( 0 === $b_i ) : ?>
						<div class="h-talk" aria-hidden="true">
							<p class="h-talk__in">Do you deliver to Abuja, and how much for 50 pieces?</p>
							<p class="h-talk__out">Yes, in 3 working days. I can send a quote for 50 now. What name should I put on it?</p>
							<p class="h-talk__lead"><b>New lead</b>50 pieces, Abuja, ready to buy</p>
						</div>
					<?php endif; ?>
					<span class="h-product__go"><?php echo esc_html( $b_p[3] ? $b_p[2] : 'Coming soon' ); ?></span>
				</<?php echo esc_attr( $b_tag ); ?>>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/testimonials' ); ?>

<section class="s-faq">
	<div class="b-wrap s-faq__grid">
		<div>
			<h2 data-split>What people ask before they start.</h2>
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

<section class="s-cta">
	<div class="b-wrap s-cta__inner">
		<h2 class="s-cta__title">Tell us what's slowing the business down<span class="s-dot">.</span></h2>
		<p>Ten minutes on the brief, and we'll come back within two working days with what we'd build, how long it takes and what it costs.</p>
		<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b_start ); ?>" data-magnetic="0.45">Start a project</a>
	</div>
</section>

<script type="application/ld+json">
<?php
echo wp_json_encode(
	array(
		'@context'   => 'https://schema.org',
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
	JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG
);
?>
</script>
<?php
get_footer();
