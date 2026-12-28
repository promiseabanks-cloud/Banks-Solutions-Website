<?php
/*
 * Shop (/shop/), built as scenes: a licence key that activates in the hero (for the visitor's own
 * address, if they type it), the shelf (the catalogue from Banks Core), what every licence includes,
 * how buying works, questions, closing call. Motion lives in shop.js; every state is in the HTML.
 */
get_header();

$b_products = array_values( array_filter( banks_products(), function ( $p ) { return ! isset( $p['shop'] ) || false !== $p['shop']; } ) );
$b_custom   = banks_route( '/solutions/web-apps/', '/start/' );
$b_key      = array( 'BBE', '7Q4M', 'K2XD', '9F8A' );

$b_includes = array(
	array( 'A licence key', 'One key per website. It switches the software on and ties it to your domain.', 'signal', '<path d="M27 2a12 12 0 1 1-8.500 20.500L15 26v4h-4v4H7v4H1v-7l13.500-13.500A12 12 0 0 1 27 2z"/><circle class="d" cx="29" cy="11" r="3.500"/>' ),
	array( 'Updates in your dashboard', 'New versions arrive as we release them, so your tools keep getting better.', 'sky', '<path d="M20 2l13 14h-8v14H15V16H7z"/><path d="M5 34h30v5H5z"/><circle class="d" cx="20" cy="22" r="3.500"/>' ),
	array( 'Set up for you', 'We install it, shape it to your business, connect your accounts and test it before it goes live.', 'coral', '<path d="M36 9a10 10 0 0 1-13 12L10 36a5 5 0 0 1-7-7l15-13A10 10 0 0 1 30 3l-6 6 1 6 6 1z"/><circle class="d" cx="7.500" cy="32.500" r="2.500"/>' ),
	array( 'A person to ask', 'Support by email from the team that built it, not a ticket queue abroad.', 'lilac', '<path d="M5 3h30a3 3 0 0 1 3 3v20a3 3 0 0 1-3 3H20l-9 9v-9H5a3 3 0 0 1-3-3V6a3 3 0 0 1 3-3z"/><circle class="d" cx="20" cy="16" r="5"/>' ),
);

$b_steps = array(
	array( 'Pick a tool', 'Read what it does, then tell us about your business in a short brief.' ),
	array( 'Get your quote', 'We price it on what it needs to do on your site and come back within two working days.' ),
	array( 'Pay and go live', 'Pay the invoice online, we set it up, and your licence key is active.' ),
);

$b_faqs = array(
	array( 'What can I buy in the Banks Solutions shop?', 'Ready-made software for business websites, built by Banks Solutions. Right now that is Banks Business Engine, an AI assistant and lead CRM that answers enquiries, qualifies visitors and books them in. A booking platform is next.' ),
	array( 'Will it work with my website?', 'Yes. We set each tool up on your website, whatever it was built with. If you don’t have a website yet, we can build one with the tool included.' ),
	array( 'What does a licence cover?', 'One website. The licence switches the software on, keeps the updates coming and gives you support from our team for as long as it is active.' ),
	array( 'Who sets it up?', 'We do. Every product comes with setup on your website: installed, shaped to your business, connected to your accounts and tested before it goes live.' ),
	array( 'How much does it cost?', 'Each tool is priced on scope, meaning what it needs to do on your website, and runs on a monthly licence per site. Send a brief and the quote comes back within two working days.' ),
	array( 'How do I pay?', 'We send an invoice, and you can pay online by card, bank transfer or USSD.' ),
	array( 'What happens if I stop renewing?', 'Updates and support stop, and the software’s public features pause. Your data stays on your own website and nothing is deleted.' ),
	array( 'Can you build something that isn’t in the shop?', 'Yes. Most of what we build is custom: web apps and custom solutions shaped around how your business works, priced from a spec.' ),
);
?>
<section class="sh-hero p-hero p-show f-lilac" data-hero>
	<div class="b-wrap">
		<h1 class="p-title sh-title">Ready-made tools for your website<span class="s-dot">.</span></h1>
		<div class="sh-hero__row p-un">
			<p class="p-lede">The Banks Solutions shop sells software we built for our own clients, ready to add to your website. Every tool comes with a licence key, updates and a person who sets it up for you.</p>
			<div class="p-actions"><a class="b-btn b-btn--signal b-btn--lg" href="#shelf" data-magnetic>See what’s on the shelf</a></div>
		</div>
	</div>

	<?php // A licence being issued: the dot hops along the key, setting each part as it lands, and ends as the light that says it is active, which lights up the wall. An example. ?>
	<figure class="sh-key f-black" aria-label="An example licence key, active on one website">
		<p class="sh-key__top"><span>Banks Business Engine, licence for one website</span><span class="sh-key__state"><i class="sh-lamp" aria-hidden="true"></i><span class="sh-key__t">Active on yourbusiness.ng</span></span></p>
		<p class="sh-key__code"><span class="b-sr">Licence key <?php echo esc_html( implode( '-', $b_key ) ); ?></span><?php foreach ( $b_key as $b_i => $b_seg ) : ?><?php echo $b_i ? '<i aria-hidden="true"></i>' : ''; ?><span class="sh-seg" aria-hidden="true"><?php echo esc_html( $b_seg ); ?></span><?php endforeach; ?></p>
		<p class="sh-notice"><span>A new version is ready</span><b>Updates included</b></p>
		<form class="sh-try" hidden>
			<label for="sh-site">Issue one for your website</label>
			<input id="sh-site" type="text" maxlength="60" autocomplete="off" autocapitalize="off" spellcheck="false" inputmode="url" placeholder="yourbusiness.ng">
			<button class="b-btn b-btn--signal b-btn--lg" type="submit">Issue a key</button>
		</form>
		<span class="sh-ball" aria-hidden="true"></span>
	</figure>
</section>

<section class="sh-shelf" id="shelf">
	<div class="b-wrap">
		<div class="p-head">
			<h2 class="p-h2" data-split>Built for our clients first. Now ready for yours.</h2>
			<p>Each tool started as something a client needed. When it worked, we made it ready for any business.</p>
		</div>
		<div class="sh-grid">
			<?php foreach ( $b_products as $b_p ) : ?>
				<?php
				$b_live = 'available' === $b_p['status'];
				$b_page = $b_p['url'] ? banks_route( $b_p['url'] ) : '';
				?>
				<article class="sh-product sh-product--<?php echo esc_attr( $b_live ? 'live f-cobalt' : 'soon f-sky' ); ?>"<?php echo $b_live ? ' data-dark' : ''; ?>>
					<div class="sh-product__body">
						<p class="sh-product__kind"><?php echo esc_html( $b_p['kind'] . ', ' . ( $b_live ? 'available now' : 'in the works' ) ); ?></p>
						<h3 class="sh-product__name"><?php echo esc_html( $b_p['name'] ); ?></h3>
						<p class="sh-product__sum"><?php echo esc_html( $b_p['summary'] ); ?></p>
						<ul class="sh-product__feats">
							<?php foreach ( $b_p['features'] as $b_f ) : ?>
								<li><?php echo esc_html( $b_f ); ?></li>
							<?php endforeach; ?>
						</ul>
						<p class="sh-product__price"><?php echo esc_html( $b_p['price'] ); ?></p>
						<div class="p-actions">
							<?php if ( $b_live ) : ?>
								<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( add_query_arg( 'need', $b_p['need'], banks_route( '/start/', '/contact/' ) ) ); ?>" data-magnetic>Book a setup</a>
								<?php if ( $b_page ) : ?>
									<a class="b-btn b-btn--on b-btn--lg" href="<?php echo esc_url( $b_page ); ?>">See how it works</a>
								<?php endif; ?>
							<?php else : ?>
								<a class="b-btn b-btn--on b-btn--lg" href="<?php echo esc_url( $b_p['need'] ? add_query_arg( 'need', $b_p['need'], banks_route( '/start/', '/contact/' ) ) : banks_route( '/start/', '/contact/' ) ); ?>">Tell me when it’s ready</a>
							<?php endif; ?>
						</div>
					</div>
					<?php if ( 'banks-business-engine' === $b_p['slug'] ) : ?>
						<div class="sh-art" aria-hidden="true">
							<p class="sh-art__msg sh-art__msg--in">Do you deliver to Abuja?</p>
							<p class="sh-art__msg sh-art__msg--out">Yes, in two to three days for ₦6,500. Shall I start your order?</p>
							<div class="sh-art__lead"><p>New lead</p><strong>Tunde A.</strong><p>Order to Abuja, this week</p><b>86</b></div>
						</div>
					<?php elseif ( ! $b_live ) : ?>
						<?php // A week of slots filling up. ?>
						<div class="sh-week" aria-hidden="true">
							<?php foreach ( array( 'Mon' => '101', 'Tue' => '110', 'Wed' => '011', 'Thu' => '111', 'Fri' => '101' ) as $b_d => $b_s ) : ?>
								<span><b><?php echo esc_html( $b_d ); ?></b><?php foreach ( str_split( $b_s ) as $b_t => $b_on ) : ?><i class="<?php echo $b_on ? 'is-on' : ''; ?>"><?php echo esc_html( array( '9:00', '12:00', '3:00' )[ $b_t ] ); ?></i><?php endforeach; ?></span>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
			<a class="sh-custom f-coral" href="<?php echo esc_url( $b_custom ); ?>">
				<span class="sh-custom__label">Not on the shelf?</span>
				<span class="sh-custom__title">We build web apps and custom solutions around how your business works.</span>
				<span class="sh-custom__foot"><span>Priced from a spec</span><span class="p-row__go" aria-hidden="true"></span></span>
			</a>
		</div>
	</div>
</section>

<section class="sh-incl f-black" data-dark>
	<div class="b-wrap">
		<div class="p-head">
			<h2 class="p-h2" data-split>Not just a download.</h2>
			<p>Software is only useful once it’s working on your site. So every licence comes with the people who make that happen.</p>
		</div>
		<ol class="sh-incl__list">
			<?php foreach ( $b_includes as $b_in ) : ?>
				<li class="sh-incl__item" style="--c:var(--b-<?php echo esc_attr( $b_in[2] ); ?>)"><svg viewBox="0 0 40 40" aria-hidden="true" focusable="false"><?php echo $b_in[3]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup from the list above. ?></svg><h3><?php echo esc_html( $b_in[0] ); ?></h3><p><?php echo esc_html( $b_in[1] ); ?></p></li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="sh-buy f-silver">
	<div class="b-wrap">
		<h2 class="p-h2" data-split>Three steps, and we do the hard one.</h2>
		<?php get_template_part( 'template-parts/steps', null, array( 'steps' => $b_steps ) ); ?>
	</div>
</section>

<section class="s-faq">
	<div class="b-wrap s-faq__grid">
		<div>
			<h2 data-split>About the shop.</h2>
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
		'title'  => 'Add a tool that works while you sleep.',
		'text'   => 'Start with Banks Business Engine. Tell us about your business and we’ll come back within two working days with the setup and the price.',
		'button' => 'Book a setup',
		'url'    => add_query_arg( 'need', 'ai', banks_route( '/start/', '/contact/' ) ),
		'field'  => 'signal',
		'tag'    => 'up at 3am',
		'hints'  => array( 'Nobody answers after 6pm', 'We reply to enquiries days later', 'The same five questions all day', 'We never know who was serious' ),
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
		'operatingSystem'     => 'Web',
		'description'         => $b_p['summary'],
	);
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
				'name'        => 'Banks Solutions shop',
				'url'         => banks_main_url( '/shop/' ),
				'description' => 'Ready-made software for business websites from Banks Solutions, with a licence key, updates and setup included.',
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
