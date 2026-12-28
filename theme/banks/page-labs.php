<?php
/*
 * Banks Labs (/labs/), the home our software links back to, built as scenes: a release running through
 * its checks in the hero (visitors can sneak a bug into it), the catalogue (from Banks Core), docs and
 * support, how we build, a flask to mix an idea of your own in, questions, closing call. Motion lives in
 * labs.js; every state is in the HTML.
 */
get_header();

$b_products = banks_products();
$b_email    = banks_detail( 'email' );
$b_brief    = add_query_arg( 'need', 'web-app', banks_route( '/start/', '/contact/' ) );
$b_webapps  = banks_route( '/solutions/web-apps/', '/solutions/' );
$b_1904     = banks_route( '/labs/1904-car-wash/', banks_route( '/work/1904-solutions/', '/work/' ) );

// The release in the hero: what every release goes through before it reaches a site.
$b_log = array(
	array( 'sky', 'Coding standards', 'pass' ),
	array( 'lilac', 'Inputs checked, output escaped', 'pass' ),
	array( 'signal', 'Secrets encrypted (AES-256-GCM)', 'pass' ),
	array( 'silver', 'Speed on a mid-range phone, 4G', 'pass' ),
	array( 'cobalt', 'Shipped to every licensed site', 'live' ),
);

// What visitors can pour into the flask, and the colour each one brings.
$b_mix = array(
	'bookings' => array( 'Bookings', 'sky' ),
	'payments' => array( 'Payments', 'coral' ),
	'accounts' => array( 'Customer accounts', 'signal' ),
	'staff'    => array( 'Staff logins', 'cobalt' ),
	'stock'    => array( 'Stock', 'clay' ),
	'invoices' => array( 'Invoices', 'pine' ),
	'whatsapp' => array( 'WhatsApp alerts', 'silver' ),
	'reports'  => array( 'Reports', 'ink' ),
);

$b_principles = array(
	array( 'signal', 'Your data stays yours', 'Leads, customers and settings live with your own website, not on a shared platform. If you ever leave, everything comes with you.' ),
	array( 'sky', 'Secure by default', 'Every input is checked, every output is escaped and every key or password is encrypted before it is stored.' ),
	array( 'coral', 'Fast on real phones', 'Each release is held to a budget: usable in under 2.5 seconds on a mid-range Android on 4G.' ),
	array( 'lilac', 'Built to be extended', 'Clean code with hooks and filters, so a developer can build on our tools instead of around them.' ),
);

$b_faqs = array(
	array( 'What is Banks Labs?', 'Banks Labs is the software side of Banks Solutions. It is where our products, such as Banks Business Engine, are built, documented and supported, and where you can see how we work.' ),
	array( 'Where do I find the documentation?', 'Every product ships with a setup guide written for your business, handed over at setup. Public documentation for each product is being written and will be published here.' ),
	array( 'How do I get support?', 'Email us, and the team that built the product answers. Support is included for as long as your licence is active.' ),
	array( 'How are updates delivered?', 'New versions reach your website as they are released, as part of your licence. We test each release before it ships.' ),
	array( 'Can you build software for my business?', 'Yes. Most of what we build is custom: web apps and custom solutions shaped around how a business works, priced from a spec. Start a brief and we come back within two working days.' ),
);
?>
<section class="lb-hero p-hero p-show f-black" data-hero data-dark>
	<div class="b-wrap">
		<h1 class="p-title lb-title">Where we build the tools<span class="s-dot">.</span></h1>
		<div class="lb-hero__row p-un">
			<p class="p-lede">Banks Labs is the software side of Banks Solutions. It’s where our products are made, documented and supported, and where you can see how we work.</p>
			<div class="p-actions">
				<a class="b-btn b-btn--signal b-btn--lg" href="#catalogue" data-magnetic>See the software</a>
				<a class="b-btn b-btn--on b-btn--lg" href="#support">Get support</a>
			</div>
		</div>
	</div>

	<?php // A release running through its checks: the dot is the cursor, then it falls from check to check and each one it passes lights up in its own colour. ?>
	<figure class="lb-run" aria-label="What every release goes through before it reaches a website">
		<p class="lb-cmd"><span class="lb-type">release banks-business-engine</span></p>
		<ol class="lb-bars" data-part>
			<?php foreach ( $b_log as $b_l ) : ?>
				<li <?php echo banks_field_attr( $b_l[0], 'lb-bar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>><div class="lb-bar__in"><span class="lb-mark" aria-hidden="true"></span><span class="lb-bar__t"><?php echo esc_html( $b_l[1] ); ?></span><span class="lb-bar__s"><?php echo esc_html( $b_l[2] ); ?></span></div></li>
			<?php endforeach; ?>
		</ol>
		<div class="lb-toy" hidden><button class="lb-sneak" type="button"><svg viewBox="0 0 60 44" aria-hidden="true" focusable="false"><use href="#lb-bug"/></svg><span>Sneak a bug in</span></button><p class="lb-toy__say" role="status">Go on. See if it gets through.</p></div>
		<svg class="lb-bug" viewBox="0 0 60 44" aria-hidden="true" focusable="false"><g id="lb-bug"><path class="lb-legs" d="M24 32l-7 9M35 34v9M46 31l7 8"/><path class="lb-legs" d="M24 12L17 3M35 10V1M46 13l7-8"/><path class="lb-feel" d="M12 17L4 10M12 27l-8 7"/><ellipse cx="37" cy="22" rx="20" ry="14"/><circle cx="14" cy="22" r="8"/><path class="lb-back" d="M20 22h35"/></g></svg>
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
				<li class="p-row" style="<?php echo esc_attr( banks_row_style( banks_product_look( $b_p['slug'] )['field'] ) ); ?>">
					<<?php echo $b_page ? 'a href="' . esc_url( $b_page ) . '"' : 'div'; ?> class="p-row__in">
						<?php banks_product_tile( $b_p['slug'] ); ?>
						<span class="p-row__name"><?php echo esc_html( $b_p['name'] ); ?></span>
						<span class="p-row__text"><?php echo esc_html( $b_p['kind'] ); ?><b><?php echo esc_html( $b_state ); ?></b></span>
						<?php if ( $b_page ) : ?><span class="p-row__go" aria-hidden="true"></span><?php endif; ?>
					</<?php echo esc_html( $b_tag ); ?>>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="lb-support f-sky" id="support">
	<div class="b-wrap">
		<h2 class="p-h2" data-split>Help from the people who wrote the code.</h2>
		<div class="p-cols">
			<article class="p-col">
				<svg class="lb-draw" viewBox="0 0 48 48" aria-hidden="true" focusable="false"><path d="M3 7h14a7 7 0 0 1 7 7 7 7 0 0 1 7-7h14v31H31a7 7 0 0 0-7 5 7 7 0 0 0-7-5H3z"/><path class="n" d="M24 15v26M10 16h7M10 23h7"/><circle class="d" cx="35" cy="19" r="4.500"/></svg>
				<h3>Setup guide</h3>
				<p>Every product comes with a guide written for your business, handed over when we set it up. Public documentation is being written and will live here.</p>
			</article>
			<article class="p-col">
				<svg class="lb-draw" viewBox="0 0 48 48" aria-hidden="true" focusable="false"><path d="M8 3h22l11 11v31H8z"/><path class="n" d="M15 21h18M15 29h18"/><circle class="d" cx="18" cy="37" r="4"/></svg>
				<h3>Updates and release notes</h3>
				<p>New versions reach your website as they’re released, with notes on what changed. Each one is tested before it ships.</p>
			</article>
			<article class="p-col">
				<svg class="lb-draw" viewBox="0 0 48 48" aria-hidden="true" focusable="false"><path d="M8 5h32a5 5 0 0 1 5 5v20a5 5 0 0 1-5 5H25L14 44v-9H8a5 5 0 0 1-5-5V10a5 5 0 0 1 5-5z"/><path class="n" d="M12 16h24"/><circle class="d" cx="16" cy="26" r="4"/></svg>
				<h3>Talk to us</h3>
				<p>Questions, bugs or ideas go straight to the team that built it. Included for as long as your licence is active.</p>
				<?php if ( $b_email ) : ?>
					<a class="b-btn b-btn--signal b-btn--lg" href="mailto:<?php echo esc_attr( $b_email ); ?>?subject=<?php echo rawurlencode( 'Support request' ); ?>" data-magnetic>Email us</a>
				<?php endif; ?>
			</article>
		</div>
	</div>
</section>

<section class="lb-how f-black" data-dark>
	<div class="b-wrap">
		<h2 class="p-h2" data-split>Four rules every release has to pass.</h2>
		<div class="lb-gates">
			<span class="lb-gates__ball" aria-hidden="true"></span>
			<ol class="lb-rules">
				<?php foreach ( $b_principles as $b_r ) : ?>
					<li class="lb-rule">
						<span class="lb-gate" style="--c:var(--b-<?php echo esc_attr( $b_r[0] ); ?>)" aria-hidden="true"></span>
						<h3><?php echo esc_html( $b_r[1] ); ?></h3>
						<p><?php echo esc_html( $b_r[2] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>

<section class="lb-build f-lilac">
	<div class="b-wrap">
		<div class="lb-mix">
			<div class="lb-mix__say">
				<h2 class="p-h2" data-split>Need something that doesn’t exist yet?</h2>
				<p>Most of what we build is made for one business. Some of it becomes a product. Either way it starts with a short brief.</p>
				<fieldset class="lb-parts" hidden>
					<legend>Pour in what it should do</legend>
					<?php foreach ( $b_mix as $b_k => $b_m ) : ?>
						<label style="--c:var(--b-<?php echo esc_attr( $b_m[1] ); ?>)"><input type="checkbox" value="<?php echo esc_attr( $b_k ); ?>"><span><?php echo esc_html( $b_m[0] ); ?></span></label>
					<?php endforeach; ?>
				</fieldset>
				<p class="lb-mix__line" role="status" hidden></p>
				<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b_brief ); ?>" data-magnetic>Start a brief</a>
			</div>
			<?php // Every part is a layer of its own colour. Drawn from the top one down, so a lower layer covers the foot of the one above it. ?>
			<svg class="lb-flask" viewBox="0 0 300 384" aria-hidden="true" focusable="false">
				<defs><clipPath id="lb-glass"><path d="M118 22v112L31 316q-20 50 32 50h174q52 0 32-50l-87-182V22z"/></clipPath></defs>
				<path class="lb-flask__in" d="M118 22v112L31 316q-20 50 32 50h174q52 0 32-50l-87-182V22z"/>
				<g clip-path="url(#lb-glass)">
					<circle class="lb-drop" cx="150" cy="-30" r="13"/>
					<g class="lb-float" transform="translate(0 78)"><circle cx="150" cy="-4" r="17"/></g>
					<?php foreach ( array_reverse( array_keys( $b_mix ) ) as $b_i => $b_k ) : ?>
						<g class="lb-layer" data-mix="<?php echo esc_attr( $b_k ); ?>" transform="translate(0 <?php echo esc_attr( 78 + 36 * $b_i ); ?>)"><path fill="var(--b-<?php echo esc_attr( $b_mix[ $b_k ][1] ); ?>)" d="M-150 0q37.500-11 75 0t75 0 75 0 75 0 75 0 75 0 75 0 75 0 75 0V400H-150z"/></g>
					<?php endforeach; ?>
				</g>
				<path class="lb-flask__glass" d="M118 22v112L31 316q-20 50 32 50h174q52 0 32-50l-87-182V22z"/>
				<rect class="lb-flask__lip" x="98" y="6" width="104" height="22" rx="11"/>
				<g transform="rotate(-5 150 276)"><rect class="lb-flask__tag" x="86" y="238" width="128" height="76" rx="10"/><text x="150" y="272">Your idea</text><text class="lb-flask__n" x="150" y="297">8 parts</text></g>
			</svg>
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

<?php
get_template_part(
	'template-parts/closing',
	null,
	array(
		'title'  => 'Tell us what you need built.',
		'text'   => 'Send a short brief and we’ll come back within two working days with how we’d build it, the timeline and the price.',
		'button' => 'Start a brief',
		'url'    => $b_brief,
		'field'  => 'coral',
		'tag'    => 'one tool short',
		'hints'  => array( 'Stock lives in a notebook', 'Bookings come in from four places', 'Staff text each other the rota', 'Customers can’t see their orders' ),
	)
);
?>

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
