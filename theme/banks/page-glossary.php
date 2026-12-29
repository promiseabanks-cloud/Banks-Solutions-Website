<?php
/*
 * Glossary (/glossary/), every term on one page, built as scenes: sentences the way an agency says them,
 * which the dot (or the visitor) puts into plain words one term at a time, the wall taking each word's
 * colour; an A to Z bar that follows you down, the terms beside coloured letter tiles with a search (added
 * by JS; without it everything shows), closing call. Terms
 * keep the old site's fields (bs_definition, bs_short_label). Motion lives in glossary.js.
 */
get_header();

$b_terms = get_posts(
	array(
		'post_type'      => 'glossary',
		'post_status'    => 'publish',
		'posts_per_page' => 300,
		'orderby'        => 'title',
		'order'          => 'ASC',
	)
);

// Grouped by first letter; digits and symbols go under #.
$b_groups = array();
$b_known  = array();
foreach ( $b_terms as $b_t ) {
	$b_title = get_the_title( $b_t );
	$b_first = strtoupper( substr( preg_replace( '/[^a-z0-9]/i', '', $b_title ), 0, 1 ) );
	$b_key   = ctype_alpha( $b_first ) ? $b_first : '#';
	$b_def   = (string) get_post_meta( $b_t->ID, 'bs_definition', true );
	$b_groups[ $b_key ][] = array(
		'title' => $b_title,
		'short' => (string) get_post_meta( $b_t->ID, 'bs_short_label', true ),
		'def'   => $b_def,
		'url'   => get_permalink( $b_t ),
	);
	$b_known[ $b_t->post_name ] = end( $b_groups[ $b_key ] );
}
ksort( $b_groups );

// What an agency might say. A word in it is [ term slug, the word, the same thing in plain words ].
$b_says = array(
	array( 'Your', array( 'bounce-rate', 'bounce rate', 'crowd that leaves straight away' ), 'is high because the', array( 'cms', 'CMS', 'tool you edit the site with' ), 'runs on cheap', array( 'hosting', 'hosting', 'rented computer space' ) ),
	array( 'You need a', array( 'landing-page', 'landing page', 'page with one job' ), 'with an', array( 'api', 'API', 'open door' ), 'to your', array( 'crm', 'CRM', 'customer records' ), 'and better', array( 'ux', 'UX', 'ease of use' ) ),
	array( 'We’ll point your', array( 'domain-name', 'domain name', 'web address' ), 'at a', array( 'vps', 'VPS', 'server of your own' ), 'and fix your', array( 'seo', 'SEO', 'chances of being found on Google' ) ),
);
$b_tones = array( 'coral', 'lilac', 'signal', 'sky' );
$b_turn  = 0;
$b_lines = array();
foreach ( $b_says as $b_s ) {
	$b_line = array();
	foreach ( $b_s as $b_part ) {
		if ( is_array( $b_part ) && isset( $b_known[ $b_part[0] ] ) ) {
			$b_line[] = array(
				'word'  => $b_part[1],
				'plain' => $b_part[2],
				'title' => $b_known[ $b_part[0] ]['title'],
				'def'   => $b_known[ $b_part[0] ]['def'],
				'url'   => $b_known[ $b_part[0] ]['url'],
				'tone'  => $b_tones[ $b_turn++ % count( $b_tones ) ],
			);
		} else {
			$b_line[] = is_array( $b_part ) ? $b_part[2] : $b_part;
		}
	}
	$b_lines[] = $b_line;
}
?>
<section class="gl-hero p-hero p-show f-sky" data-hero>
	<div class="b-wrap">
		<h1 class="p-title gl-title">The jargon, translated<span class="s-dot">.</span></h1>
		<div class="gl-hero__row p-un">
			<p class="p-lede">The words developers, agencies and software sellers use, each explained in plain English for Nigerian business owners, with why it matters to you.</p>
			<div class="p-actions">
				<a class="b-btn b-btn--signal b-btn--lg" href="#terms" data-magnetic>Browse all <?php echo esc_html( count( $b_terms ) ); ?> terms</a>
			</div>
		</div>
	</div>
	<?php // An example sentence and its plain version. With JS each word turns over in place, and "Another one" brings the next sentence. ?>
	<div class="gl-say f-black" data-dark data-lines="<?php echo esc_attr( wp_json_encode( $b_lines ) ); ?>">
		<div class="gl-say__top">
			<p class="gl-say__who">What they say</p>
			<button type="button" class="b-btn b-btn--on gl-say__next" hidden>Another one</button>
		</div>
		<p class="gl-say__line">
			<?php foreach ( $b_lines[0] as $b_part ) : ?>
				<?php if ( is_array( $b_part ) ) : ?>
					<a class="gl-word" style="--c:var(--b-<?php echo esc_attr( $b_part['tone'] ); ?>)" href="<?php echo esc_url( $b_part['url'] ); ?>"><?php echo esc_html( $b_part['word'] ); ?></a>
				<?php else : ?>
					<?php echo esc_html( $b_part ); ?>
				<?php endif; ?>
			<?php endforeach; ?>
		</p>
		<p class="gl-say__def"><b>What it means</b> <?php echo esc_html( implode( ' ', array_map( function ( $b_part ) { return is_array( $b_part ) ? $b_part['plain'] : $b_part; }, $b_lines[0] ) ) . '.' ); ?></p>
	</div>
</section>

<section class="gl-body" id="terms">
	<nav class="gl-az" aria-label="Jump to a letter">
		<div class="b-wrap gl-az__in">
			<ol class="gl-az__list">
				<?php foreach ( $b_groups as $b_k => $b_list ) : ?>
					<li style="<?php echo esc_attr( banks_row_style( banks_letter_field( $b_k ) ) ); ?>"><a href="#letter-<?php echo esc_attr( '#' === $b_k ? 'num' : strtolower( $b_k ) ); ?>"><?php echo esc_html( $b_k ); ?></a></li>
				<?php endforeach; ?>
			</ol>
			<label class="gl-search" hidden>
				<span class="b-sr">Search the glossary</span>
				<input type="search" placeholder="Search terms" autocomplete="off">
			</label>
		</div>
	</nav>

	<div class="b-wrap gl-groups">
		<?php foreach ( $b_groups as $b_k => $b_list ) : ?>
			<?php $b_f = banks_letter_field( $b_k ); ?>
			<section class="gl-group" style="<?php echo esc_attr( banks_row_style( $b_f ) ); ?>" id="letter-<?php echo esc_attr( '#' === $b_k ? 'num' : strtolower( $b_k ) ); ?>" aria-labelledby="letter-<?php echo esc_attr( '#' === $b_k ? 'num' : strtolower( $b_k ) ); ?>-h">
				<h2 class="gl-letter f-<?php echo esc_attr( $b_f ); ?>" id="letter-<?php echo esc_attr( '#' === $b_k ? 'num' : strtolower( $b_k ) ); ?>-h"><?php echo esc_html( $b_k ); ?></h2>
				<ul class="gl-list">
					<?php foreach ( $b_list as $b_i ) : ?>
						<li class="gl-item p-row" data-text="<?php echo esc_attr( strtolower( $b_i['title'] . ' ' . $b_i['short'] . ' ' . $b_i['def'] ) ); ?>">
							<a class="gl-term p-row__in" href="<?php echo esc_url( $b_i['url'] ); ?>">
								<span class="p-row__name"><?php echo esc_html( $b_i['title'] ); ?></span>
								<?php if ( $b_i['def'] ) : ?>
									<span class="p-row__text"><?php echo esc_html( $b_i['def'] ); ?></span>
								<?php endif; ?>
								<span class="p-row__go" aria-hidden="true"></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endforeach; ?>
	</div>
	<div class="b-wrap">
		<p class="gl-empty" hidden>No term matches that. <a href="<?php echo esc_url( $b_brief ); ?>">Ask us what it means</a>, and we’ll add it.</p>
	</div>
</section>

<?php
get_template_part(
	'template-parts/closing',
	null,
	array(
		'title'  => 'Heard a word you didn’t know?',
		'text'   => 'Ask us. We’ll explain it, and tell you honestly whether it matters for your business.',
		'button' => 'Ask us',
		'field'  => 'lilac',
		'tag'    => 'still googling it',
		'label'  => 'Which word was it?',
		'hints'  => array( 'What is a webhook?', 'What does “headless” mean?', 'Is SSL the same as hosting?', 'What is an SLA?' ),
	)
);
?>

<script type="application/ld+json">
<?php
$b_defined = array();
foreach ( $b_groups as $b_list ) {
	foreach ( $b_list as $b_i ) {
		$b_defined[] = array(
			'@type'       => 'DefinedTerm',
			'name'        => $b_i['title'],
			'description' => $b_i['def'],
			'url'         => $b_i['url'],
		);
	}
}
echo wp_json_encode(
	array(
		'@context'     => 'https://schema.org',
		'@type'        => 'DefinedTermSet',
		'name'         => 'Banks Solutions glossary',
		'url'          => banks_main_url( '/glossary/' ),
		'description'  => 'Technology and digital business terms explained in plain English for Nigerian business owners.',
		'hasDefinedTerm' => $b_defined,
		'publisher'    => array(
			'@type' => 'Organization',
			'@id'   => banks_main_url( '/' ) . '#organization',
			'name'  => 'Banks Solutions',
			'url'   => banks_main_url( '/' ),
		),
	),
	JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
?>
</script>
<?php
get_footer();
