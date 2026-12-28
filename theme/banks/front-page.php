<?php
/*
 * Homepage, built as scenes: the hero (your next customer walks from one client's world to the next), clients,
 * the client wheel, the messy desk, one enquiry followed, six ways (pinned sideways run), numbers with a clock
 * for each country, how a project runs, products, reviews, questions, closing call. The larger scenes are in
 * template-parts/home-*.php.
 * Copy: "Banks Solutions website: sitemap and copy" doc. Motion lives in home.js;
 * everything here reads in full with JavaScript off.
 */
get_header();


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

$b_faqs = array(
	array( 'What does Banks Solutions do?', 'Banks Solutions is a Nigerian technology company based in Lagos and Ilorin that designs and builds websites, web apps and custom solutions, automation and AI systems. We work with businesses in any industry, in Nigeria and abroad, and also sell our own software, starting with the Banks Business Engine AI assistant.' ),
	array( 'How much does a website cost in Nigeria?', 'A business website from Banks Solutions starts at ₦380,000 and an online store at ₦450,000. Web apps and custom solutions are priced from a written spec, because the cost depends on what the system has to do. Every price includes structure, copy guidance, mobile performance and launch support.' ),
	array( 'Do you work with businesses outside Nigeria?', 'Yes. We have built for clients in 6 countries: Nigeria, the United States, the United Kingdom, Canada, Kenya and Australia. Projects run through the client portal, so you can track progress, share files and pay online from anywhere.' ),
	array( 'Can I pay in instalments?', 'Yes. Most projects are paid half at the start and half on delivery, or in full upfront. You pay securely by card or bank transfer through our online payment solutions in your client portal.' ),
	array( 'How long does a project take?', 'A website takes about 5 weeks, an online store about 8 weeks, and a website with automation about 8 weeks. Web apps and custom solutions are scoped individually; you see the timeline before you commit.' ),
);

// The mess most businesses run on, and where each thing ends up: before, its new home, what changes.
$b_mess = array(
	array( 'quote_final_v7.xlsx, edited by 4 people', 'Quotes', 'One version, the same for everyone' ),
	array( '43 unread WhatsApp messages', 'Enquiries', 'In one list, each with an owner' ),
	array( 'Re: Re: Re: Invoice, waiting since Tuesday', 'Invoices', 'Sent on time, chased for you' ),
	array( 'The notebook, page 14, bottom left', 'Jobs', 'On one board the whole team sees' ),
	array( 'Ask Tunde, he remembers the price', 'Prices', 'Written down, so Tunde can take leave' ),
);
?>
<?php get_template_part( 'template-parts/home-hero' ); ?>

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

<?php get_template_part( 'template-parts/home-work' ); ?>

<section class="h-mess" aria-labelledby="h-mess-title">
	<div class="h-mess__run">
		<div class="h-mess__stage">
			<div class="b-wrap h-mess__in">
				<h2 class="h-mess__title" id="h-mess-title">Most businesses don’t need more software. <b>They need software that fits.</b></h2>
				<ul class="h-tidy">
					<?php foreach ( $b_mess as $b_m ) : ?>
						<li><s><span class="b-sr">Before: </span><?php echo esc_html( $b_m[0] ); ?></s><b><?php echo esc_html( $b_m[1] ); ?></b><span><?php echo esc_html( $b_m[2] ); ?></span><i aria-hidden="true"></i></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php // The same five, as they lie on the desk before they are filed (home.js). ?>
			<div class="h-litter" aria-hidden="true">
				<div class="h-scrap h-scrap--sheet"><div class="h-scrap__in"><b>quote_final_v7.xlsx</b><table><tr><td>Chairs</td><td>50</td><td>625,000</td></tr><tr><td>Delivery</td><td>1</td><td>ask</td></tr><tr><td>Total</td><td></td><td class="is-bad">#REF!</td></tr></table></div></div>
				<div class="h-scrap h-scrap--chat"><div class="h-scrap__in"><p>Good morning</p><p>Is the price still the same?</p><p>Hello??</p></div></div>
				<div class="h-scrap h-scrap--mail"><div class="h-scrap__in"><small>Waiting since Tuesday</small><b>Re: Re: Re: Invoice</b><p>Just checking you saw my last three emails.</p></div></div>
				<div class="h-scrap h-scrap--book"><div class="h-scrap__in"><svg viewBox="0 0 200 92" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M0 22h200M0 46h200M0 70h200" stroke="var(--b-sky)"/><path d="M4 18c4-10 8-13 10-9s-6 11 0 9 8-8 12-8-4 9 1 8 6-9 11-8-5 9 0 8 9-13 13-12-8 13-2 11 8-7 12-7-3 8 2 7M82 17c6-14 12-14 11-7s-6 10 2 7 7-8 11-7-4 8 2 7 6-8 12-8M4 43c8-13 12-13 11-5s4 6 8 0 7-6 6 0 6 5 10-2 6-3 5 2 5 4 9 0M66 42c4-12 11-12 10-5s4 6 9-1 8-3 6 2 8 3 11-1M4 67c9-14 13-12 10-3s8 5 11-2 9-4 7 1 9 4 12-1" stroke-width="2.4"/><path d="M52 74c20-5 34-5 50-2" stroke-width="2.4"/></svg><p>Page 14, bottom left</p></div></div>
				<div class="h-scrap h-scrap--note"><div class="h-scrap__in"><b>Ask Tunde.</b><p>He remembers the price.</p></div></div>
			</div>
		</div>
	</div>
	<div class="b-wrap"><p class="h-mess__text" data-scrub-words>The website looks fine but brings no enquiries. Leads sit in WhatsApp. Staff copy the same data between three tools. Off-the-shelf apps almost fit, and the gap costs you every week. We start by finding where the work actually breaks, then build the smallest thing that fixes it.</p></div>
</section>

<?php get_template_part( 'template-parts/home-follow' ); ?>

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

<?php
get_template_part( 'template-parts/home-numbers' );
get_template_part( 'template-parts/home-process' );
get_template_part( 'template-parts/home-products' );
get_template_part( 'template-parts/testimonials' );
?>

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

<?php get_template_part( 'template-parts/closing' ); ?>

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
