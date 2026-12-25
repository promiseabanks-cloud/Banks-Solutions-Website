<?php
/*
 * Banks Labs (/labs/), the home our software links back to, built as scenes: a release log
 * running across the foot of the hero, the catalogue (from Banks Core), docs and support, how we build,
 * building for you, questions, closing call. Motion lives in labs.js; every state is in the HTML.
 */
get_header();

$b_products = banks_products();
$b_email    = banks_detail( 'email' );
$b_brief    = add_query_arg( 'need', 'web-app', banks_route( '/start/', '/contact/' ) );
$b_webapps  = banks_route( '/solutions/web-apps/', '/solutions/' );
$b_1904     = banks_route( '/labs/1904-car-wash/', banks_route( '/work/1904-solutions/', '/work/' ) );

// The release log in the hero: what every release goes through before it reaches a site.
$b_log = array(
	array( 'cmd', 'release banks-business-engine' ),
	array( 'ok', 'Coding standards', 'pass' ),
	array( 'ok', 'Inputs checked, output escaped', 'pass' ),
	array( 'ok', 'Secrets encrypted (AES-256-GCM)', 'pass' ),
	array( 'ok', 'Speed on a mid-range phone, 4G', 'pass' ),
	array( 'go', 'Shipped to every licensed site', 'live' ),
);

$b_principles = array(
	array( 'Your data stays yours', 'Leads, customers and settings live with your own website, not on a shared platform. If you ever leave, everything comes with you.' ),
	array( 'Secure by default', 'Every input is checked, every output is escaped and every key or password is encrypted before it is stored.' ),
	array( 'Fast on real phones', 'Each release is held to a budget: usable in under 2.5 seconds on a mid-range Android on 4G.' ),
	array( 'Built to be extended', 'Clean code with hooks and filters, so a developer can build on our tools instead of around them.' ),
);

$b_faqs = array(
	array( 'What is Banks Labs?', 'Banks Labs is the software side of Banks Solutions. It is where our products, such as Banks Business Engine, are built, documented and supported, and where you can see how we work.' ),
	array( 'Where do I find the documentation?', 'Every product ships with a setup guide written for your business, handed over at setup. Public documentation for each product is being written and will be published here.' ),
	array( 'How do I get support?', 'Email us, and the team that built the product answers. Support is included for as long as your licence is active.' ),
	array( 'How are updates delivered?', 'New versions reach your website as they are released, as part of your licence. We test each release before it ships.' ),
	array( 'Can you build software for my business?', 'Yes. Most of what we build is custom: web apps and custom solutions shaped around how a business works, priced from a spec. Start a brief and we come back within two working days.' ),
);
?>
<section class="lb-hero p-hero f-foam" data-hero>
	<div class="b-wrap">
		<h1 class="p-title lb-title">Where we build the tools<span class="s-dot">.</span></h1>
		<div class="lb-hero__row">
			<p class="p-lede">Banks Labs is the software side of Banks Solutions. It’s where our products are made, documented and supported, and where you can see how we work.</p>
			<div class="p-actions">
				<a class="b-btn b-btn--signal b-btn--lg" href="#catalogue" data-magnetic>See the software</a>
				<a class="b-btn b-btn--on b-btn--lg" href="#support">Get support</a>
			</div>
		</div>
	</div>

	<?php // A release, typed out line by line across the foot of the screen. The dot is the cursor, then it checks off each line. ?>
	<figure class="lb-term f-ink" aria-label="What every release goes through before it reaches a website">
		<ol class="lb-log">
			<?php foreach ( $b_log as $b_l ) : ?>
				<?php if ( 'cmd' === $b_l[0] ) : ?>
					<li class="lb-line lb-line--cmd"><span class="lb-type"><?php echo esc_html( $b_l[1] ); ?></span></li>
				<?php else : ?>
					<li class="lb-line lb-line--<?php echo esc_attr( $b_l[0] ); ?>"><span class="lb-mark" aria-hidden="true"></span><span class="lb-line__t"><?php echo esc_html( $b_l[1] ); ?></span><span class="lb-line__s"><?php echo esc_html( $b_l[2] ); ?></span></li>
				<?php endif; ?>
			<?php endforeach; ?>
		</ol>
		<span class="lb-ball" aria-hidden="true"></span>
	</figure>
</section>

<section class="lb-cat" id="catalogue">
	<div class="b-wrap">
		<h2 class="p-h2" data-split>Everything we ship, and where it stands.</h2>
		<ul class="p-rows">
			<?php foreach ( $b_products as $b_p ) : ?>
				<?php
				$b_state = array(
					'available' => 'Available',
					'client'    => 'In use',
				);
				$b_state = isset( $b_state[ $b_p['status'] ] ) ? $b_state[ $b_p['status'] ] : 'In development';
				if ( ! empty( $b_p['version'] ) ) {
					$b_state .= ', version ' . $b_p['version'];
				}
				$b_page = $b_p['url'] ? banks_route( $b_p['url'] ) : '';
				$b_tag  = $b_page ? 'a' : 'div';
				?>
				<li class="p-row">
					<<?php echo $b_page ? 'a href="' . esc_url( $b_page ) . '"' : 'div'; ?> class="p-row__in">
						<span class="p-row__name"><?php echo esc_html( $b_p['name'] ); ?></span>
						<span class="p-row__text"><?php echo esc_html( $b_p['kind'] ); ?><b><?php echo esc_html( $b_state ); ?></b></span>
						<?php if ( $b_page ) : ?><span class="p-row__go" aria-hidden="true"></span><?php endif; ?>
					</<?php echo esc_html( $b_tag ); ?>>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="lb-support f-soft" id="support">
	<div class="b-wrap">
		<h2 class="p-h2" data-split>Help from the people who wrote the code.</h2>
		<div class="lb-help">
			<article class="lb-help__one">
				<h3>Setup guide</h3>
				<p>Every product comes with a guide written for your business, handed over when we set it up. Public documentation is being written and will live here.</p>
			</article>
			<article class="lb-help__one">
				<h3>Updates and release notes</h3>
				<p>New versions reach your website as they’re released, with notes on what changed. Each one is tested before it ships.</p>
			</article>
			<article class="lb-help__one">
				<h3>Talk to us</h3>
				<p>Questions, bugs or ideas go straight to the team that built it. Included for as long as your licence is active.</p>
				<?php if ( $b_email ) : ?>
					<a class="b-btn b-btn--signal b-btn--lg" href="mailto:<?php echo esc_attr( $b_email ); ?>?subject=<?php echo rawurlencode( 'Support request' ); ?>" data-magnetic>Email us</a>
				<?php endif; ?>
			</article>
		</div>
	</div>
</section>

<section class="lb-how f-lagoon" data-dark>
	<div class="b-wrap">
		<h2 class="p-h2" data-split>Four rules every release has to pass.</h2>
		<div class="lb-gates">
			<span class="lb-gates__ball" aria-hidden="true"></span>
			<ol class="lb-rules">
				<?php foreach ( $b_principles as $b_r ) : ?>
					<li class="lb-rule">
						<span class="lb-gate" aria-hidden="true"></span>
						<h3><?php echo esc_html( $b_r[0] ); ?></h3>
						<p><?php echo esc_html( $b_r[1] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>

<section class="lb-build">
	<div class="b-wrap">
		<div class="p-head">
			<h2 class="p-h2" data-split>Need something that doesn’t exist yet?</h2>
			<div>
				<p>Most of what we build is made for one business. Some of it becomes a product. Either way it starts with a short brief.</p>
				<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b_brief ); ?>" data-magnetic>Start a brief</a>
			</div>
		</div>
		<ul class="p-rows">
			<?php
			$b_cases = array(
				array( '1904 Solutions', 'Built for one client. A custom system and web app built around how a car wash and hospitality business actually runs.', $b_1904 ),
				array( 'Banks Business Engine', 'Built as a product. It answers, qualifies and books every enquiry on a business’s website, at any hour.', banks_route( '/banks-business-engine/', '/shop/' ) ),
				array( 'Your idea', 'Portals, booking systems, dashboards and tools, priced from a spec. See how we build web apps and custom solutions.', $b_webapps ),
			);
			foreach ( $b_cases as $b_c ) :
				?>
				<li class="p-row"><a class="p-row__in" href="<?php echo esc_url( $b_c[2] ); ?>"><span class="p-row__name"><?php echo esc_html( $b_c[0] ); ?></span><span class="p-row__text"><?php echo esc_html( $b_c[1] ); ?></span><span class="p-row__go" aria-hidden="true"></span></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="s-faq">
	<div class="b-wrap s-faq__grid">
		<div>
			<h2 data-split>About Banks Labs.</h2>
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
		<h2 class="s-cta__title" data-split>Tell us what you need built<span class="s-dot">.</span></h2>
		<p>Send a short brief and we’ll come back within two working days with how we’d build it, the timeline and the price.</p>
		<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b_brief ); ?>" data-magnetic="0.45">Start a brief</a>
	</div>
</section>

<script type="application/ld+json">
<?php
$b_list = array();
foreach ( $b_products as $b_i => $b_p ) {
	$b_item = array(
		'@type'               => 'SoftwareApplication',
		'name'                => $b_p['name'],
		'applicationCategory' => 'BusinessApplication',
		'description'         => $b_p['summary'],
	);
	if ( ! empty( $b_p['version'] ) ) {
		$b_item['softwareVersion'] = $b_p['version'];
	}
	if ( $b_p['url'] ) {
		$b_item['url'] = banks_main_url( $b_p['url'] );
	}
	$b_list[] = array(
		'@type'    => 'ListItem',
		'position' => $b_i + 1,
		'item'     => $b_item,
	);
}
echo wp_json_encode(
	array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'       => 'CollectionPage',
				'name'        => 'Banks Labs',
				'url'         => banks_main_url( '/labs/' ),
				'description' => 'Banks Labs is the software side of Banks Solutions: the products we build, their documentation and support, and how we build them.',
				'publisher'   => array(
					'@type' => 'Organization',
					'@id'   => banks_main_url( '/' ) . '#organization',
					'name'  => 'Banks Solutions',
					'url'   => banks_main_url( '/' ),
				),
				'mainEntity'  => array(
					'@type'           => 'ItemList',
					'numberOfItems'   => count( $b_list ),
					'itemListElement' => $b_list,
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
