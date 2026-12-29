<?php
/*
 * Solutions hub (/solutions/), built as scenes: hero with the six solutions shown working in six
 * coloured panels, "start where it hurts" (symptom to solution), the six in depth as full-width slabs, prices at a glance, the
 * fields we work in, questions, closing call. Copy: "Banks Solutions website: sitemap and copy" doc.
 * Motion lives in solutions.js; everything here reads in full with JavaScript off.
 */
get_header();

$b_start = banks_route( '/start/', '/contact/' );

$b_solutions = array(
	array(
		'title'  => 'Websites & e-commerce',
		'short'  => 'Websites',
		'pain'   => 'Visitors arrive and leave without a word.',
		'line'   => 'A website that does a job, not one that just exists.',
		'answer' => 'Business websites start at ₦380,000 and take about 5 weeks. Online stores start at ₦450,000 and take about 8 weeks. Both are built around how your customers decide.',
		'items'  => array( 'Business websites', 'Online stores', 'Landing pages', 'Copy guidance', 'Fast on mobile data', 'Launch support' ),
		'price'  => 'From ₦380,000 · about 5 weeks',
		'field'  => banks_solution_field( 'websites' ),
		'url'    => banks_route( '/solutions/websites/', '/services/digital-foundation/' ),
	),
	array(
		'title'  => 'Web apps & custom solutions',
		'short'  => 'Web apps',
		'pain'   => 'Nothing off the shelf does what you need.',
		'line'   => 'Software that fits the way you already work.',
		'answer' => 'Client portals, booking systems, dashboards, membership sites and internal tools, scoped from a short brief and paid in stages. You own the code, and it is documented so another developer could take over.',
		'items'  => array( 'Client and member portals', 'Booking and scheduling', 'Order and inventory tools', 'Dashboards and reports', 'Online payment solutions', 'WhatsApp, Zoho and HubSpot links' ),
		'price'  => 'Priced from a written spec',
		'field'  => banks_solution_field( 'web-apps' ),
		'url'    => banks_route( '/solutions/web-apps/', '/services/' ),
	),
	array(
		'title'  => 'Automation & CRM',
		'short'  => 'Automation',
		'pain'   => 'Leads go cold in WhatsApp before anyone replies.',
		'line'   => 'Systems, not spreadsheets.',
		'answer' => 'Every enquiry captured, followed up and tracked to payment, with WhatsApp first because that is where Nigerian customers talk. We set up Zoho, HubSpot or a custom system.',
		'items'  => array( 'CRM setup', 'WhatsApp automation', 'Lead capture', 'Follow-up sequences', 'Invoices and reminders', 'Team dashboards' ),
		'price'  => 'Quoted from your brief',
		'field'  => banks_solution_field( 'automation-crm' ),
		'url'    => banks_route( '/solutions/automation-crm/', '/services/automation-crm/' ),
	),
	array(
		'title'  => 'AI solutions',
		'short'  => 'AI',
		'pain'   => 'The same questions eat your team’s whole day.',
		'line'   => 'AI, aimed at a specific job you can name.',
		'answer' => 'Assistants that answer routine customer questions, tools that sort enquiries, and systems that draft documents or find answers in your own files. We will also tell you when a simpler fix will do more for less.',
		'items'  => array( 'Customer assistants', 'Enquiry sorting', 'Document drafting', 'Search across your files', 'Banks Business Engine' ),
		'price'  => 'Scoped to one job at a time',
		'field'  => banks_solution_field( 'ai' ),
		'url'    => banks_route( '/solutions/ai/', '/services/ai-custom-solutions/' ),
	),
	array(
		'title'  => 'Care plans',
		'short'  => 'Care',
		'pain'   => 'Something breaks and nobody knows who to call.',
		'line'   => 'Someone who already knows your setup.',
		'answer' => 'Updates, verified backups, security, monitoring and a monthly allowance for changes, handled by a named person. Every plan is sized to what you run.',
		'items'  => array( 'Updates', 'Verified backups', 'Security monitoring', 'Uptime checks', 'Monthly changes', 'A named contact' ),
		'price'  => 'Sized to what you run',
		'field'  => banks_solution_field( 'care-plans' ),
		'url'    => banks_route( '/solutions/care-plans/', '/services/managed-technology/' ),
	),
	array(
		'title'  => 'SEO & AI search',
		'short'  => 'SEO & AEO',
		'pain'   => 'Customers ask Google and ChatGPT, and find your competitor.',
		'line'   => 'Be the answer, on Google and in AI.',
		'answer' => 'Search engine optimisation (SEO) and answer engine optimisation (AEO), done together: clear answers, structured data, consistent business facts and fast pages, so Google ranks you and ChatGPT, Gemini and Perplexity quote you.',
		'items'  => array( 'Technical SEO', 'Structured data', 'Answer-first content', 'Business facts across the web', 'Page speed', 'AI visibility checks' ),
		'price'  => 'SEO and AEO, built together',
		'field'  => banks_solution_field( 'seo-aeo' ),
		'url'    => banks_route( '/solutions/seo-aeo/', '/aeo/' ),
	),
);

$b_prices = array(
	array( 'Business website', 380000, '', 'About 5 weeks' ),
	array( 'Online store', 450000, '', 'About 8 weeks' ),
	array( 'Automation & CRM', 0, 'Quoted from your brief', 'Scoped from the brief' ),
	array( 'Care plan', 0, 'Sized to what you run', 'Ongoing, cancel any time' ),
	array( 'Web apps, custom solutions and AI', 0, 'Priced from a written spec', 'Timeline before you commit' ),
);

$b_fields  = array( 'Finance', 'Legal', 'Hospitality', 'Education', 'Health', 'Non-profit', 'Fashion' );
$b_places  = array( 'Nigeria', 'United States', 'United Kingdom', 'Canada', 'Kenya', 'Australia' );

$b_faqs = array(
	array( 'What does Banks Solutions build?', 'Banks Solutions, a technology company based in Lagos and Ilorin, Nigeria, builds six kinds of system: websites and online stores, web apps and custom solutions, automation and CRM, AI solutions, care plans, and SEO for Google and AI search. Most clients start with one and add others as the business grows.' ),
	array( 'How do I know which solution I need?', 'Start with the brief. It takes about 10 minutes and asks what is slowing the business down. Within two working days we come back with what we would build, how long it takes and what it costs. We will also tell you which solutions you do not need.' ),
	array( 'Can you combine solutions in one project?', 'Yes. A common pairing is a website with automation, so every enquiry from the site lands in a CRM and gets a WhatsApp reply. That takes about 8 weeks. You get one plan, one timeline and one client portal for the whole project.' ),
	array( 'How much do your solutions cost?', 'Websites start at ₦380,000 and online stores at ₦450,000. Automation and CRM, care plans, web apps, custom solutions and AI are priced from a written spec, so you see the full cost before you commit.' ),
	array( 'Do you only work with certain industries?', 'No. We work with businesses in any field. Clients include a microfinance bank, law firms, a hotel, a fashion designer, beauty salons, a coach and a foundation, in Nigeria, the United States, the United Kingdom, Canada, Kenya and Australia. We also build for schools, clinics and the wider health sector.' ),
);
?>
<section class="sl-hero p-hero p-show f-paper" data-hero>
	<div class="b-wrap sl-hero__copy">
		<h1 class="p-title sl-hero__title">Whatever the business runs on, we can build it<span class="s-dot">.</span></h1>
		<div class="sl-hero__row p-un">
			<p class="p-lede">Banks Solutions builds six kinds of system: websites, web apps and custom solutions, automation and CRM, AI, care plans, and SEO for Google and AI search. Most clients start with one. The brief tells us which, and often which ones you don’t need.</p>
			<div class="p-actions">
				<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b_start ); ?>" data-magnetic>Start a project</a>
				<a class="b-btn b-btn--on b-btn--lg" href="#sl-pain">Find your starting point</a>
			</div>
		</div>
	</div>
	<?php // Six systems shown at work. The dot rolls along the open panel and opens the next one. Sample data only. ?>
	<div class="sl-reel" aria-hidden="true">
		<span class="sl-reel__ball"></span>
		<div class="sl-reel__row">
			<?php $b_s = $b_solutions[ 0 ]; ?>
			<div <?php echo banks_field_attr( $b_s['field'], 'sl-slab is-on' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
				<button type="button" tabindex="-1" class="sl-slab__tab"><span><?php echo esc_html( $b_s['short'] ); ?></span></button>
				<div class="sl-slab__open">
					<p class="sl-slab__line"><?php echo esc_html( $b_s['line'] ); ?></p>
					<div class="sl-slab__scr">
						<div class="sl-scr sl-scr--site">
							<p class="sl-scr__bar"><i></i><i></i><i></i><span>yourbusiness.ng</span></p>
							<p class="sl-scr__h">Cakes worth crossing Lagos for</p>
							<span class="sl-scr__pill">Get a quote</span>
							<div class="sl-scr__tiles"><span></span><span></span><span></span></div>
							<p class="sl-scr__toast"><b>New enquiry</b>Wedding cake, 3 tiers</p>
						</div>
					</div>
				</div>
			</div>
			<?php $b_s = $b_solutions[ 1 ]; ?>
			<div <?php echo banks_field_attr( $b_s['field'], 'sl-slab' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
				<button type="button" tabindex="-1" class="sl-slab__tab"><span><?php echo esc_html( $b_s['short'] ); ?></span></button>
				<div class="sl-slab__open">
					<p class="sl-slab__line"><?php echo esc_html( $b_s['line'] ); ?></p>
					<div class="sl-slab__scr">
						<div class="sl-scr sl-scr--portal">
							<p class="sl-scr__bar"><i></i><i></i><i></i><span>portal.yourbusiness.ng</span></p>
							<p class="sl-scr__big"><span data-reel-count="68">68</span>%</p>
							<span class="sl-scr__meter"><span style="width:68%"></span></span>
							<ul class="sl-scr__steps"><li class="is-done">Brief approved</li><li class="is-done">Design signed off</li><li class="is-now">Build in progress</li><li>Launch</li></ul>
						</div>
					</div>
				</div>
			</div>
			<?php $b_s = $b_solutions[ 2 ]; ?>
			<div <?php echo banks_field_attr( $b_s['field'], 'sl-slab' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
				<button type="button" tabindex="-1" class="sl-slab__tab"><span><?php echo esc_html( $b_s['short'] ); ?></span></button>
				<div class="sl-slab__open">
					<p class="sl-slab__line"><?php echo esc_html( $b_s['line'] ); ?></p>
					<div class="sl-slab__scr">
						<div class="sl-scr sl-scr--flow">
							<p class="sl-scr__node"><b>WhatsApp, 09:41</b>Hi, how much for an online store?</p>
							<span class="sl-scr__link"></span>
							<p class="sl-scr__node"><b>Lead created</b>Tagged Store, assigned to sales</p>
							<span class="sl-scr__link"></span>
							<p class="sl-scr__node is-ok"><b>40 seconds later</b>Price guide and booking link sent</p>
						</div>
					</div>
				</div>
			</div>
			<?php $b_s = $b_solutions[ 3 ]; ?>
			<div <?php echo banks_field_attr( $b_s['field'], 'sl-slab' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
				<button type="button" tabindex="-1" class="sl-slab__tab"><span><?php echo esc_html( $b_s['short'] ); ?></span></button>
				<div class="sl-slab__open">
					<p class="sl-slab__line"><?php echo esc_html( $b_s['line'] ); ?></p>
					<div class="sl-slab__scr">
						<div class="sl-scr sl-scr--chat">
							<p class="sl-scr__msg sl-scr__msg--in">Do you deliver to Abuja?</p>
							<p class="sl-scr__msg">Yes. Abuja orders arrive in 2 to 3 days. Shall I start one for you?</p>
							<p class="sl-scr__msg sl-scr__msg--in">Yes please</p>
							<p class="sl-scr__msg sl-scr__typing"><span></span><span></span><span></span></p>
						</div>
					</div>
				</div>
			</div>
			<?php $b_s = $b_solutions[ 4 ]; ?>
			<div <?php echo banks_field_attr( $b_s['field'], 'sl-slab' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
				<button type="button" tabindex="-1" class="sl-slab__tab"><span><?php echo esc_html( $b_s['short'] ); ?></span></button>
				<div class="sl-slab__open">
					<p class="sl-slab__line"><?php echo esc_html( $b_s['line'] ); ?></p>
					<div class="sl-slab__scr">
						<div class="sl-scr sl-scr--care">
							<p class="sl-scr__stat"><b>99.98%</b>Uptime, 30 days</p>
							<p class="sl-scr__stat"><b>Verified</b>Last night’s backup</p>
							<p class="sl-scr__stat"><b>Clean</b>Security scan</p>
							<p class="sl-scr__stat"><b>3 of 5</b>Changes this month</p>
							<div class="sl-scr__uptime"><?php echo str_repeat( '<span></span>', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?></div>
						</div>
					</div>
				</div>
			</div>
			<?php $b_s = $b_solutions[ 5 ]; ?>
			<div <?php echo banks_field_attr( $b_s['field'], 'sl-slab' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
				<button type="button" tabindex="-1" class="sl-slab__tab"><span><?php echo esc_html( $b_s['short'] ); ?></span></button>
				<div class="sl-slab__open">
					<p class="sl-slab__line"><?php echo esc_html( $b_s['line'] ); ?></p>
					<div class="sl-slab__scr">
						<div class="sl-scr sl-scr--search">
							<p class="sl-scr__query">Who makes the best wedding cakes in Ilorin?</p>
							<div class="sl-scr__answer"><p>Customers often recommend <mark>Your Business</mark>, known for custom tiered cakes and delivery across Ilorin.</p><span class="sl-scr__src">Source: yourbusiness.ng</span></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="sl-pain" id="sl-pain">
	<div class="b-wrap sl-pain__head">
		<p class="b-eyebrow">Start where it hurts</p>
		<h2 class="p-h2" data-split>Which of these sounds like your business?</h2>
	</div>
	<ol class="sl-pain__list">
		<?php foreach ( $b_solutions as $b_i => $b_s ) : ?>
			<li>
				<a class="sl-row f-<?php echo esc_attr( $b_s['field'] ); ?>" href="#sl-<?php echo esc_attr( $b_i + 1 ); ?>">
					<span class="sl-row__pain"><?php echo esc_html( $b_s['pain'] ); ?></span>
					<span class="sl-row__fix"><?php echo esc_html( $b_s['title'] ); ?><span class="sl-row__arrow" aria-hidden="true"></span></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ol>
</section>

<section class="sl-deep" aria-label="The six solutions">
	<div class="b-wrap sl-deep__head">
		<h2 class="p-h2" data-split>Six systems, each built to do one job well.</h2>
	</div>
	<?php foreach ( $b_solutions as $b_i => $b_s ) : ?>
		<article <?php echo banks_field_attr( $b_s['field'], 'sl-card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?> id="sl-<?php echo esc_attr( $b_i + 1 ); ?>">
			<div class="b-wrap sl-card__in">
				<h3 class="sl-card__title"><?php echo esc_html( $b_s['title'] ); ?></h3>
				<div class="sl-card__main">
					<p class="sl-card__line"><?php echo esc_html( $b_s['line'] ); ?></p>
					<p><?php echo esc_html( $b_s['answer'] ); ?></p>
					<p class="sl-card__price"><?php echo esc_html( $b_s['price'] ); ?></p>
					<a class="b-btn b-btn--on b-btn--lg" href="<?php echo esc_url( $b_s['url'] ); ?>">Explore <?php echo esc_html( 'AI' === $b_s['short'] ? 'AI solutions' : $b_s['title'] ); ?></a>
				</div>
				<ul class="sl-card__items" aria-label="What’s included">
					<?php foreach ( $b_s['items'] as $b_item ) : ?>
						<li><?php echo esc_html( $b_item ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</article>
	<?php endforeach; ?>
</section>

<section class="sl-prices">
	<div class="b-wrap">
		<div class="sl-prices__head">
			<h2 class="p-h2" data-split>How much does it cost?</h2>
			<p>Starting prices in naira, before anything is built. Every quote includes structure, copy guidance, mobile performance and launch support, and most projects are paid half at the start and half on delivery.</p>
		</div>
		<table class="sl-table">
			<caption class="b-sr">Banks Solutions starting prices and timelines</caption>
			<thead class="b-sr"><tr><th scope="col">Solution</th><th scope="col">Starts at</th><th scope="col">Timeline</th></tr></thead>
			<tbody>
				<?php foreach ( $b_prices as $b_p ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $b_p[0] ); ?></th>
						<td class="sl-table__price">
							<?php if ( $b_p[1] ) : ?>
								<strong>₦<span data-naira="<?php echo esc_attr( $b_p[1] ); ?>"><?php echo esc_html( number_format( $b_p[1] ) ); ?></span></strong><?php echo esc_html( $b_p[2] ); ?>
							<?php else : ?>
								<?php echo esc_html( $b_p[2] ); ?>
							<?php endif; ?>
						</td>
						<td><?php echo esc_html( $b_p[3] ); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</section>

<section class="sl-fields f-black" data-dark>
	<div class="b-wrap sl-fields__head">
		<h2 class="p-h2" data-split>Built for businesses in any field.</h2>
		<p>Banks Solutions, a technology company based in Lagos and Ilorin, Nigeria, has built for businesses in 6 countries. Projects run through the client portal, so distance never slows the work.</p>
	</div>
	<div class="sl-fields__rows" aria-hidden="true">
		<p class="sl-fields__row"><?php foreach ( $b_fields as $b_f ) : ?><span><?php echo esc_html( $b_f ); ?></span><?php endforeach; ?></p>
		<p class="sl-fields__row sl-fields__row--2"><?php foreach ( $b_places as $b_f ) : ?><span><?php echo esc_html( $b_f ); ?></span><?php endforeach; ?></p>
	</div>
	<p class="b-sr">Industries: <?php echo esc_html( implode( ', ', $b_fields ) ); ?>. Countries: <?php echo esc_html( implode( ', ', $b_places ) ); ?>.</p>
</section>

<section class="s-faq">
	<div class="b-wrap s-faq__grid">
		<div>
			<h2 data-split>What people ask before choosing.</h2>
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
		'title' => 'Not sure where to start? Start with the brief.',
		'text'  => 'Ten minutes on the brief, and within two working days we’ll tell you what we’d build, how long it takes and what it costs.',
		'url'   => $b_start,
		'field' => 'signal',
		'tag'   => 'still choosing',
	)
);
?>

<script type="application/ld+json">
<?php
$b_org = array(
	'@type' => 'Organization',
	'name'  => 'Banks Solutions',
	'url'   => banks_main_url( '/' ),
);
echo wp_json_encode(
	array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'           => 'ItemList',
				'name'            => 'Banks Solutions: solutions',
				'itemListElement' => array_map(
					function ( $s, $i ) use ( $b_org ) {
						return array(
							'@type'    => 'ListItem',
							'position' => $i + 1,
							'item'     => array(
								'@type'       => 'Service',
								'name'        => $s['title'],
								'description' => $s['answer'],
								'url'         => $s['url'],
								'provider'    => $b_org,
								'areaServed'  => 'Worldwide',
							),
						);
					},
					$b_solutions,
					array_keys( $b_solutions )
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
	JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG
);
?>
</script>
<?php
get_footer();
