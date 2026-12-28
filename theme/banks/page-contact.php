<?php
/*
 * Contact (/contact/), built as scenes: the sky over our Lagos office, with the dot as its sun where the
 * sun is now (or wherever the visitor moves it), a live clock, a chat that types itself, the two ways to
 * reach us, where we are, questions, closing call. Copy: "Banks Solutions website: sitemap and copy" doc.
 * Motion lives in contact.js; every message is in the HTML, so the page reads in full with JavaScript off.
 */
get_header();

$b_start = banks_route( '/start/', '/contact/' );
$b_mail  = banks_detail( 'email' );

$b_chat = array(
	array( 'in', 'Hi, we run a hotel in Ilorin. Can you help us take bookings on our website?' ),
	array( 'out', 'Hello! Yes, we build booking websites with online payments. What happens with bookings now?' ),
	array( 'in', 'Mostly phone calls and WhatsApp, and we miss a lot of them.' ),
	array( 'out', 'That’s fixable. Fill in the brief and within two working days you’ll have what we’d build, the timeline and a fixed price.' ),
);

$b_ways = array(
	array(
		'key'   => 'email',
		'label' => 'Email',
		'value' => $b_mail,
		'note'  => 'Best for details, files and anything long.',
		'url'   => 'mailto:' . $b_mail,
		'field' => 'sky',
	),
	array(
		'key'   => 'brief',
		'label' => 'Start a project',
		'value' => 'The 10-minute brief',
		'note'  => 'The fastest way to a proposal and a fixed price.',
		'url'   => $b_start,
		'field' => 'coral',
	),
);

$b_faqs = array(
	array( 'How quickly does Banks Solutions reply?', 'Within one working day, Monday to Friday, by email. Briefs sent through the form at /start/ get a full reply within two working days, with what we would build, how long it takes and what it costs.' ),
	array( 'What is the fastest way to get a quote?', 'Fill in the brief at /start/. It takes about 10 minutes and asks the questions we would ask on a call, so the reply can include a fixed price rather than a range.' ),
	array( 'Where is Banks Solutions based?', 'In Nigeria, with offices in Lagos and Ilorin. We work with businesses across Nigeria and in the United States, the United Kingdom, Canada, Kenya and Australia.' ),
);
?>
<?php
// It opens at first light; contact.js moves the sun on to the time it is. The path is a day: midnight at both edges, noon at the top.
$b_day = array();
for ( $b_x = 0; $b_x <= 48; $b_x++ ) {
	$b_day[] = round( $b_x / 48 * 100, 2 ) . ' ' . round( 100 - 100 * sin( M_PI * $b_x / 48 ), 2 );
}
?>
<section class="ct-hero p-hero f-lilac" data-hero>
	<div class="ct-sky" aria-hidden="true">
		<svg class="ct-sky__path" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M<?php echo esc_attr( implode( 'L', $b_day ) ); ?>"/></svg>
		<span class="ct-sun"><i></i></span>
	</div>
	<span class="ct-tip" aria-hidden="true">Move me</span>
	<div class="b-wrap ct-top">
		<h1 class="p-title ct-title">Talk to a person<span class="s-dot">.</span></h1>
		<div class="ct-hero__row">
			<p class="p-lede">Email <a href="mailto:<?php echo esc_attr( $b_mail ); ?>"><?php echo esc_html( $b_mail ); ?></a> and we reply within one working day, Monday to Friday. Starting a project? The brief at <a href="<?php echo esc_url( $b_start ); ?>">/start/</a> gets you a proposal faster.</p>
			<div class="p-actions">
				<a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b_start ); ?>" data-magnetic>Start the brief</a>
				<a class="b-btn b-btn--on b-btn--lg" href="mailto:<?php echo esc_attr( $b_mail ); ?>">Send an email</a>
			</div>
		</div>
	</div>
	<?php $b_now = new DateTimeZone( 'Africa/Lagos' ); ?>
	<div class="ct-desk">
		<div class="ct-clock">
			<p class="ct-clock__time" aria-hidden="true"><span data-clock="h"><?php echo esc_html( wp_date( 'H', null, $b_now ) ); ?></span><i></i><span data-clock="m"><?php echo esc_html( wp_date( 'i', null, $b_now ) ); ?></span></p>
			<p class="ct-clock__label"><b data-hello>The time in our Lagos office.</b> <span data-by>We reply within one working day, Monday to Friday.</span></p>
		</div>
		<figure class="ct-chat" aria-label="An example conversation with Banks Solutions">
			<ol class="ct-chat__log">
				<?php foreach ( $b_chat as $b_m ) : ?>
					<li class="ct-msg ct-msg--<?php echo esc_attr( $b_m[0] ); ?>"><span class="b-sr"><?php echo 'in' === $b_m[0] ? 'Client:' : 'Banks Solutions:'; ?> </span><?php echo esc_html( $b_m[1] ); ?></li>
				<?php endforeach; ?>
			</ol>
		</figure>
	</div>
</section>

<section class="ct-ways" aria-labelledby="ct-ways-h">
	<div class="b-wrap">
		<h2 class="p-h2" id="ct-ways-h" data-split>Two ways in. Pick whichever suits you.</h2>
		<ul class="p-rows">
			<?php foreach ( $b_ways as $b_w ) : ?>
				<li class="p-row" style="<?php echo esc_attr( banks_row_style( $b_w['field'] ) ); ?>"><a class="p-row__in" href="<?php echo esc_url( $b_w['url'] ); ?>"><span class="p-row__name"><?php echo esc_html( $b_w['value'] ); ?></span><span class="p-row__text"><b><?php echo esc_html( $b_w['label'] ); ?></b><?php echo esc_html( $b_w['note'] ); ?></span><span class="p-row__go" aria-hidden="true"></span></a></li>
			<?php endforeach; ?>
		</ul>
		<p class="ct-copy" hidden>No mail app on this device? <button type="button" class="b-more" data-copy="<?php echo esc_attr( $b_mail ); ?>">Copy the address</button></p>
	</div>
</section>

<section class="ct-where f-black" data-dark>
	<div class="b-wrap">
		<div class="p-head">
			<h2 class="p-h2" data-split>Two offices, clients in six countries.</h2>
			<p>We work from Lagos and Ilorin, and with clients in Nigeria, the United States, the United Kingdom, Canada, Kenya and Australia.</p>
		</div>
	</div>
	<ul class="ct-cities">
		<?php
		foreach ( array(
			array( 'web-design-lagos', 'Lagos', 'Lagos State, Nigeria', 'sky' ),
			array( 'web-developer-ilorin', 'Ilorin', 'Kwara State, Nigeria', 'lilac' ),
		) as $b_c ) :
			?>
			<li class="ct-city f-<?php echo esc_attr( $b_c[3] ); ?>">
				<span class="ct-city__name"><?php echo esc_html( $b_c[1] ); ?></span>
				<span class="ct-city__meta"><?php echo esc_html( $b_c[2] ); ?></span>
				<?php get_template_part( 'template-parts/field-drawing', null, array( 'key' => $b_c[0] ) ); ?>
			</li>
		<?php endforeach; ?>
	</ul>
</section>

<section class="s-faq">
	<div class="b-wrap s-faq__grid">
		<div>
			<h2 data-split>Before you write.</h2>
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
		'title'  => 'Rather skip the back and forth?',
		'text'   => 'The brief asks what we would ask on a call. Ten minutes, and within two working days you’ll have a fixed price.',
		'button' => 'Start the brief',
		'url'    => $b_start,
		'field'  => 'coral',
		'tag'    => 'still on hold',
	)
);
?>

<script type="application/ld+json">
<?php
echo wp_json_encode(
	array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'      => 'ContactPage',
				'name'       => 'Contact Banks Solutions',
				'url'        => banks_main_url( '/contact/' ),
				'mainEntity' => array(
					'@type'        => 'Organization',
					'@id'          => banks_main_url( '/' ) . '#organization',
					'name'         => 'Banks Solutions',
					'legalName'    => banks_detail( 'legal' ),
					'url'          => banks_main_url( '/' ),
					'email'        => $b_mail,
					'contactPoint' => array(
						'@type'             => 'ContactPoint',
						'contactType'       => 'customer service',
						'email'             => $b_mail,
						'areaServed'        => array( 'NG', 'US', 'GB', 'CA', 'KE', 'AU' ),
						'availableLanguage' => 'English',
						'hoursAvailable'    => array(
							'@type'     => 'OpeningHoursSpecification',
							'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ),
						),
					),
					'address'      => array(
						array(
							'@type'           => 'PostalAddress',
							'addressLocality' => 'Lagos',
							'addressCountry'  => 'NG',
						),
						array(
							'@type'           => 'PostalAddress',
							'addressLocality' => 'Ilorin',
							'addressRegion'   => 'Kwara',
							'addressCountry'  => 'NG',
						),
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
