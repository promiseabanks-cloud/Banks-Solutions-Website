<?php
/*
 * Industries hub (/industries/), built as scenes: hero with the fields rolling through the headline, each on
 * its own colour and with its own drawing, an index of every field (hovering one floats a preview of what we'd run for it),
 * the standards that stay the same in every field, questions, closing call. Copy for each field
 * is in inc/industries.php. Motion lives in industries.js; everything reads without JS.
 */
get_header();

$b_all   = banks_industries();
$b_start = banks_route( '/start/', '/contact/' );

// How many published projects each field has, from Banks Core.
$b_slugs = wp_list_pluck( banks_work_items(), 'slug' );
$b_count = array();
foreach ( $b_all as $b_k => $b_i ) {
	$b_count[ $b_k ] = count( array_intersect( $b_i['work'], $b_slugs ) );
}

// The words that roll through the headline, by the field whose colour and drawing they bring.
$b_roll = array(
	'finance'     => 'finance',
	'legal'       => 'law firms',
	'hospitality' => 'hotels',
	'education'   => 'schools',
	'health'      => 'clinics',
	'non-profit'  => 'foundations',
	'fashion'     => 'fashion',
);

$b_faqs = array(
	array( 'Which industries does Banks Solutions work with?', 'Any field. We have pages for finance, legal, hospitality, education, health, non-profits and fashion because that is where most of our clients are, and we also work with retail, coaching, entertainment, beauty and professional services.' ),
	array( 'Do you have experience in my industry?', 'Each industry page shows the projects we have published in that field. Where we have none yet, the page says so, and we will walk you through how we would approach your business before you commit to anything.' ),
	array( 'Is the price different by industry?', 'No. Business websites start at ₦380,000 and online stores at ₦450,000 in every field. Web apps and custom solutions are priced from a written spec, because the cost depends on what they need to do, not on your industry.' ),
	array( 'Do you work with businesses outside Nigeria?', 'Yes. We work with clients in Nigeria, the United States, the United Kingdom, Canada, Kenya and Australia.' ),
);
?>
<section <?php echo banks_field_attr( banks_field_look( 'finance' )['field'], 'ix-hero p-hero p-show' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?> data-hero>
	<span class="ix-wall" aria-hidden="true"></span>
	<div class="b-wrap">
		<h1 class="ix-title">
			<span class="ix-title__line">Technology built for</span>
			<span class="ix-roll" aria-hidden="true">
				<?php foreach ( $b_roll as $b_k => $b_w ) : ?>
					<span class="ix-roll__word<?php echo 'finance' === $b_k ? ' is-on' : ''; ?>" data-field="<?php echo esc_attr( banks_field_look( $b_k )['field'] ); ?>"<?php echo banks_field_dark( banks_field_look( $b_k )['field'] ) ? ' data-deep' : ''; ?> style="--n:<?php echo esc_attr( mb_strlen( $b_w ) ); ?>"><?php echo esc_html( $b_w ); ?><span class="ix-stop"></span></span>
				<?php endforeach; ?>
				<span class="ix-ball"></span>
			</span>
			<span class="b-sr">finance, law firms, hotels, schools, clinics, foundations and fashion.</span>
		</h1>
		<div class="ix-hero__row p-un">
			<p class="p-lede">Every field runs on its own paperwork, its own customers and its own rules. Banks Solutions builds websites, web apps and custom solutions around how yours actually works, in Nigeria and abroad.</p>
			<div class="p-actions"><a class="b-btn b-btn--signal b-btn--lg" href="#fields" data-magnetic>Find your field</a></div>
		</div>
	</div>
	<?php // The drawing of each field stands on the bottom edge and changes with the word. Same order. ?>
	<div class="ix-art" aria-hidden="true">
		<?php
		foreach ( array_keys( $b_roll ) as $b_k ) {
			get_template_part( 'template-parts/field-drawing', null, array( 'key' => $b_k, 'on' => 'finance' === $b_k ) );
		}
		?>
	</div>
</section>

<section class="ix-index" id="fields">
	<div class="b-wrap">
		<h2 class="p-h2" data-split>Where we work.</h2>
		<ul class="p-rows">
			<?php $b_n = 0; ?>
			<?php foreach ( $b_all as $b_k => $b_i ) : ?>
				<li class="p-row" style="<?php echo esc_attr( banks_row_style( banks_field_look( $b_k )['field'] ) ); ?>">
					<a class="p-row__in" href="<?php echo esc_url( banks_route( '/industries/' . $b_k . '/', '/industries/' ) ); ?>" data-peek="<?php echo esc_attr( $b_n++ ); ?>">
						<span class="p-row__name"><?php echo esc_html( $b_i['name'] ); ?></span>
						<span class="p-row__text"><?php echo esc_html( $b_i['short'] ); ?><?php echo $b_count[ $b_k ] ? '<b>' . esc_html( sprintf( _n( '%d project', '%d projects', $b_count[ $b_k ], 'banks' ), $b_count[ $b_k ] ) ) . '</b>' : ''; ?></span>
						<span class="p-row__go" aria-hidden="true"></span>
					</a>
				</li>
			<?php endforeach; ?>
			<li class="p-row" style="<?php echo esc_attr( banks_row_style( 'silver' ) ); ?>">
				<a class="p-row__in" href="<?php echo esc_url( $b_start ); ?>">
					<span class="p-row__name">Something else</span>
					<span class="p-row__text">Retail, coaching, logistics, entertainment, professional services. Tell us how yours runs.</span>
					<span class="p-row__go" aria-hidden="true"></span>
				</a>
			</li>
		</ul>
		<div class="ix-peek" aria-hidden="true">
			<?php foreach ( $b_all as $b_k => $b_i ) : ?>
				<div class="ix-peek__card"<?php echo 'black' === banks_field_look( $b_k )['field'] ? ' style="--pn:var(--b-coral);--pk:var(--b-ink)"' : ''; ?>>
					<?php foreach ( $b_i['feed'] as $b_f ) : ?>
						<p class="ix-peek__note"><strong><?php echo esc_html( $b_f[0] ); ?></strong><?php echo esc_html( $b_f[1] ); ?></p>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="ix-same f-black" data-dark>
	<div class="b-wrap">
		<h2 class="p-h2" data-split>Different problems. Same standard.</h2>
		<ul class="p-cols">
			<li class="p-col"><h3>A written spec and a fixed price</h3><p>Before any work starts you know what we’ll build, how long it takes and what it costs. Websites from ₦380,000, stores from ₦450,000.</p></li>
			<li class="p-col"><h3>Built for phones on mobile data</h3><p>Your customers are on a phone, often on a slow connection. Every build is made and tested for that first.</p></li>
			<li class="p-col"><h3>Yours to own</h3><p>The website, the code and the data belong to you, documented so any developer could take over.</p></li>
		</ul>
	</div>
</section>

<section class="s-faq">
	<div class="b-wrap s-faq__grid">
		<div>
			<h2 data-split>About industries.</h2>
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
		'title'  => 'Tell us how your business runs.',
		'text'   => 'Within two working days you’ll have what we’d build, how long it takes and a fixed price.',
		'button' => 'Start a brief',
		'url'    => $b_start,
		'field'  => 'lilac',
		'tag'    => 'in logistics',
	)
);
?>

<script type="application/ld+json">
<?php
$b_n = 0;
echo wp_json_encode(
	array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'       => 'CollectionPage',
				'name'        => 'Industries Banks Solutions works with',
				'url'         => banks_main_url( '/industries/' ),
				'description' => 'Websites, web apps and custom solutions for finance, legal, hospitality, education, health, non-profit and fashion businesses in Nigeria and abroad.',
				'mainEntity'  => array(
					'@type'           => 'ItemList',
					'itemListElement' => array_map(
						function ( $k, $i ) use ( &$b_n ) {
							return array(
								'@type'    => 'ListItem',
								'position' => ++$b_n,
								'name'     => $i['label'],
								'url'      => banks_main_url( '/industries/' . $k . '/' ),
							);
						},
						array_keys( $b_all ),
						$b_all
					),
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
