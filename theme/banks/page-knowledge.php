<?php
/*
 * Knowledge (/knowledge/), the hub for every article, built as scenes: every guide as a book on one long
 * shelf (each topic has its colour, a longer read is a thicker book; taking one out turns its cover to you
 * and gives the wall its colour), the newest guide, the most read beside a hand of their covers, the full
 * library with topic chips and a search (both added by JS; without it every article simply shows), the
 * glossary in coloured stripes, closing call. Articles keep the old site's fields (bs_lead, bs_read_time), with Rank Math's
 * description as the summary. Motion lives in knowledge.js.
 */
get_header();

$b_posts = get_posts(
	array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 200,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);

// One shape per article, so every block below reads the same fields.
$b_items = array();
foreach ( $b_posts as $b_p ) {
	$b_cats    = get_the_category( $b_p->ID );
	$b_cat     = $b_cats ? $b_cats[0] : null;
	$b_sum     = (string) get_post_meta( $b_p->ID, 'rank_math_description', true );
	$b_sum     = $b_sum ? $b_sum : wp_trim_words( wp_strip_all_tags( (string) get_post_meta( $b_p->ID, 'bs_lead', true ) ), 26 );
	$b_read    = (string) get_post_meta( $b_p->ID, 'bs_read_time', true );
	$b_items[] = array(
		'id'    => $b_p->ID,
		'title' => get_the_title( $b_p ),
		'url'   => get_permalink( $b_p ),
		'date'  => get_the_date( 'j M Y', $b_p ),
		'iso'   => get_the_date( 'Y-m-d', $b_p ),
		'cat'   => $b_cat ? $b_cat->slug : '',
		'catn'  => $b_cat ? html_entity_decode( $b_cat->name, ENT_QUOTES ) : '',
		'field' => banks_topic_field( $b_cat ? $b_cat->slug : '' ),
		'sum'   => $b_sum,
		'read'  => $b_read ? $b_read : '',
		'views' => (int) get_post_meta( $b_p->ID, 'wcf_post_views_count', true ),
		'thumb' => (int) get_post_thumbnail_id( $b_p ),
	);
}

$b_topics = get_categories(
	array(
		'hide_empty' => true,
		'exclude'    => array( (int) get_option( 'default_category' ) ),
		'orderby'    => 'count',
		'order'      => 'DESC',
	)
);

$b_terms = get_posts(
	array(
		'post_type'      => 'glossary',
		'post_status'    => 'publish',
		'posts_per_page' => 100,
		'orderby'        => 'title',
		'order'          => 'ASC',
	)
);

$b_latest = array_slice( $b_items, 0, 1 );
$b_rest   = $b_items;
usort(
	$b_rest,
	function ( $a, $b ) {
		return $b['views'] - $a['views'];
	}
);
$b_popular = array_slice(
	array_values(
		array_filter(
			$b_rest,
			function ( $i ) use ( $b_latest ) {
				return ! $b_latest || $i['id'] !== $b_latest[0]['id'];
			}
		)
	),
	0,
	3
);
// The book that is already out when the page opens: the first on a coral topic, the colour the hero starts on.
$b_open = array_search( 'coral', array_column( $b_items, 'field' ), true );
$b_open = false === $b_open ? 0 : $b_open;
$b_tall = array( .8, .93, .74, .87, .97, .78, .9, .7 );

/** What fits on a spine: the title up to its first break, cut at a word. */
$b_spine = function ( $title ) {
	$title = html_entity_decode( $title, ENT_QUOTES );
	$short = preg_split( '/\s[(—–]|:\s|(?<=\?)\s/u', $title )[0];
	if ( mb_strlen( $short ) > 46 ) {
		$short = preg_replace( '/\s+\S*$/u', '', mb_substr( $short, 0, 45 ) ) . '…';
	}
	return $short;
};

/** One article card. */
$b_card = function ( $i, $size = 'medium_large', $eager = false ) {
	?>
	<a class="kn-card" href="<?php echo esc_url( $i['url'] ); ?>">
		<span class="kn-card__img">
			<?php
			if ( $i['thumb'] ) {
				echo wp_get_attachment_image(
					$i['thumb'],
					$size,
					false,
					array(
						'alt'     => '',
						'loading' => $eager ? 'eager' : 'lazy',
						'sizes'   => '(max-width: 700px) 92vw, 33vw',
					)
				);
			}
			?>
			<b class="kn-tag f-<?php echo esc_attr( $i['field'] ); ?>"><?php echo esc_html( $i['catn'] ); ?></b>
		</span>
		<span class="kn-card__title"><?php echo esc_html( $i['title'] ); ?></span>
		<span class="kn-card__meta"><?php echo esc_html( $i['read'] ); ?></span>
		<span class="kn-card__sum"><?php echo esc_html( $i['sum'] ); ?></span>
	</a>
	<?php
};
?>
<section class="kn-hero p-hero p-show f-<?php echo $b_items ? 'coral' : 'graphite'; ?>"<?php echo $b_items ? '' : ' data-dark'; ?> data-hero>
	<div class="b-wrap">
		<h1 class="p-title kn-title">We’d rather you understood it<span class="s-dot">.</span></h1>
		<div class="kn-hero__row p-un">
			<p class="p-lede">Plain guides on websites, AI, automation, money, law and growth for Nigerian business owners. A lot of what gets sold in this industry depends on the buyer not understanding it, so we explain it instead.</p>
			<div class="p-actions">
				<a class="b-btn b-btn--signal b-btn--lg" href="#library" data-magnetic>Browse every guide</a>
				<?php if ( banks_route( '/glossary/' ) ) : ?>
					<a class="b-btn b-btn--on b-btn--lg" href="<?php echo esc_url( banks_route( '/glossary/' ) ); ?>">Glossary</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php if ( $b_items ) : ?>
		<?php // Every guide, newest first. The longer the read, the thicker the book. ?>
		<div class="kn-shelf f-black" data-dark>
			<p class="kn-shelf__say"><?php echo esc_html( sprintf( '%1$d free guides on %2$d topics. Take one out.', count( $b_items ), count( $b_topics ) ) ); ?></p>
			<div class="kn-shelf__rail" tabindex="-1">
				<div class="kn-shelf__row">
					<ul class="kn-books">
						<?php foreach ( $b_items as $b_k => $b_i ) : ?>
							<li <?php echo banks_field_attr( $b_i['field'], 'kn-book' . ( $b_k === $b_open ? ' is-open' : '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?> data-field="<?php echo esc_attr( $b_i['field'] ); ?>" style="--s:<?php echo esc_attr( $b_tall[ $b_k % 8 ] ); ?>;--w:<?php echo esc_attr( 28 + 5 * min( 9, max( 3, (int) $b_i['read'] ) ) ); ?>px">
								<a href="<?php echo esc_url( $b_i['url'] ); ?>">
									<span class="kn-book__spine" aria-hidden="true"><span><?php echo esc_html( $b_spine( $b_i['title'] ) ); ?></span></span>
									<span class="kn-book__front"><span class="kn-book__in">
										<span class="kn-book__img">
											<?php
											$b_src = $b_i['thumb'] ? wp_get_attachment_image_src( $b_i['thumb'], 'medium_large' ) : false;
											if ( $b_src ) {
												echo '<img alt="" width="' . (int) $b_src[1] . '" height="' . (int) $b_src[2] . '" ' . ( $b_k === $b_open ? 'src' : 'data-src' ) . '="' . esc_url( $b_src[0] ) . '">';
											}
											?>
										</span>
										<b><?php echo esc_html( $b_i['title'] ); ?></b>
										<span class="kn-book__go"><?php echo esc_html( $b_i['read'] ? $b_i['read'] : 'Read it' ); ?></span>
									</span></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
					<i class="kn-ball" aria-hidden="true"></i>
				</div>
			</div>
		</div>
	<?php endif; ?>
</section>

<?php if ( $b_latest ) : ?>
	<?php $b_n = $b_latest[0]; ?>
	<section <?php echo banks_field_attr( $b_n['field'], 'kn-new' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
		<div class="kn-new__pic">
			<?php
			if ( $b_n['thumb'] ) {
				echo wp_get_attachment_image( $b_n['thumb'], 'large', false, array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '(max-width: 899px) 100vw, 50vw' ) );
			}
			?>
		</div>
		<div class="kn-new__say">
			<p class="kn-label">Newest</p>
			<h2><a href="<?php echo esc_url( $b_n['url'] ); ?>"><?php echo esc_html( $b_n['title'] ); ?></a></h2>
			<p class="kn-new__sum"><?php echo esc_html( $b_n['sum'] ); ?></p>
			<p class="kn-new__go"><span class="b-btn b-btn--signal b-btn--lg" aria-hidden="true">Read it</span><?php echo esc_html( trim( $b_n['catn'] . ', ' . $b_n['read'], ', ' ) ); ?></p>
		</div>
	</section>
<?php endif; ?>

<?php if ( $b_popular ) : ?>
	<section class="kn-most">
		<div class="b-wrap kn-most__in">
			<h2 class="p-h2" data-split>Most read.</h2>
			<ol class="p-rows">
				<?php foreach ( $b_popular as $b_i ) : ?>
					<li class="p-row" style="<?php echo esc_attr( banks_row_style( $b_i['field'] ) ); ?>"><a class="p-row__in" href="<?php echo esc_url( $b_i['url'] ); ?>"><span class="p-row__name"><?php echo esc_html( $b_i['title'] ); ?></span><span class="p-row__text"><?php echo esc_html( trim( $b_i['catn'] . ', ' . $b_i['read'], ', ' ) ); ?></span><span class="p-row__go" aria-hidden="true"></span></a></li>
				<?php endforeach; ?>
			</ol>
			<ul class="kn-hand" aria-hidden="true">
				<?php foreach ( $b_popular as $b_k => $b_i ) : ?>
					<li <?php echo banks_field_attr( $b_i['field'], 'kn-hand__card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?> style="--i:<?php echo esc_attr( $b_k - 1 ); ?>">
						<?php
						if ( $b_i['thumb'] ) {
							echo wp_get_attachment_image( $b_i['thumb'], 'medium_large', false, array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '(max-width: 899px) 60vw, 24vw' ) );
						}
						?>
						<b><?php echo esc_html( $b_spine( $b_i['title'] ) ); ?></b>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<section class="kn-lib f-paper" id="library">
	<div class="b-wrap">
		<div class="kn-lib__head">
			<h2 class="p-h2" data-split>Every guide, by topic.</h2>
			<div class="kn-tools" hidden>
				<label class="kn-search">
					<span class="b-sr">Search the guides</span>
					<input type="search" placeholder="Search the guides" autocomplete="off">
				</label>
			</div>
		</div>
		<div class="kn-chips" role="group" aria-label="Filter by topic" hidden>
			<button type="button" class="kn-chip is-on" data-topic="" data-field="paper" aria-pressed="true">All <span><?php echo esc_html( count( $b_items ) ); ?></span></button>
			<?php foreach ( $b_topics as $b_t ) : ?>
				<button type="button" class="kn-chip" data-topic="<?php echo esc_attr( $b_t->slug ); ?>" data-field="<?php echo esc_attr( banks_topic_field( $b_t->slug ) ); ?>" aria-pressed="false"><i style="background:var(--b-<?php echo esc_attr( banks_topic_field( $b_t->slug ) ); ?>)"></i><?php echo esc_html( html_entity_decode( $b_t->name, ENT_QUOTES ) ); ?> <span><?php echo esc_html( $b_t->count ); ?></span></button>
			<?php endforeach; ?>
		</div>
		<ul class="kn-grid">
			<?php foreach ( $b_items as $b_i ) : ?>
				<li class="kn-grid__item" data-topic="<?php echo esc_attr( $b_i['cat'] ); ?>" data-text="<?php echo esc_attr( strtolower( $b_i['title'] . ' ' . $b_i['sum'] . ' ' . $b_i['catn'] ) ); ?>"><?php $b_card( $b_i ); ?></li>
			<?php endforeach; ?>
		</ul>
		<p class="kn-more" hidden><button type="button" class="b-btn b-btn--black">Show all <?php echo esc_html( count( $b_items ) ); ?> guides</button></p>
		<p class="kn-empty" hidden>No guide matches that yet. <a href="<?php echo esc_url( banks_route( '/start/', '/contact/' ) ); ?>">Ask us instead</a>, and it might become the next one.</p>
	</div>
</section>

<?php if ( $b_terms ) : ?>
	<section class="kn-gloss f-black" data-dark>
		<div class="b-wrap">
			<div class="p-head">
				<h2 class="p-h2" data-split>The jargon, translated.</h2>
				<div>
					<p><?php echo esc_html( count( $b_terms ) ); ?> terms you’ll hear from developers, agencies and software sellers, each explained in a few lines.</p>
					<?php if ( banks_route( '/glossary/' ) ) : ?>
						<a class="b-btn b-btn--on b-btn--lg" href="<?php echo esc_url( banks_route( '/glossary/' ) ); ?>">Open the glossary</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<ul class="kn-terms">
			<?php foreach ( $b_terms as $b_t ) : ?>
				<li><a href="<?php echo esc_url( get_permalink( $b_t ) ); ?>"><?php echo esc_html( get_the_title( $b_t ) ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</section>
<?php endif; ?>

<?php
get_template_part(
	'template-parts/closing',
	null,
	array(
		'title'  => 'Want it explained for your business?',
		'text'   => 'Ask us anything. We’ll come back within two working days with a straight answer, even if the answer is that you don’t need us.',
		'button' => 'Ask us',
		'field'  => 'coral',
		'tag'    => 'not technical',
		'label'  => 'What would you like explained?',
		'hints'  => array( 'Do I need a website or an app?', 'What should a website cost me?', 'Is hosting the same as a domain?', 'What would AI actually do for us?' ),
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
				'@type'       => 'CollectionPage',
				'name'        => 'Knowledge: guides for Nigerian businesses',
				'url'         => banks_main_url( '/knowledge/' ),
				'description' => 'Free guides from Banks Solutions on websites, AI, automation, finance, law and growth for Nigerian business owners.',
				'publisher'   => array(
					'@type' => 'Organization',
					'@id'   => banks_main_url( '/' ) . '#organization',
					'name'  => 'Banks Solutions',
					'url'   => banks_main_url( '/' ),
				),
				'mainEntity'  => array(
					'@type'           => 'ItemList',
					'numberOfItems'   => count( $b_items ),
					'itemListElement' => array_map(
						function ( $i, $n ) {
							return array(
								'@type'    => 'ListItem',
								'position' => $n + 1,
								'url'      => $i['url'],
								'name'     => $i['title'],
							);
						},
						$b_items,
						array_keys( $b_items )
					),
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
