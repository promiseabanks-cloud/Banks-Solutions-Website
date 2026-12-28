<?php
/**
 * The closing call every page ends on: one large line, a field for what is slowing the visitor down, and the
 * customer from the homepage, still waiting. What they type stays in this browser and is filled in for them
 * at /start/ (scenes.js, start.js); without JavaScript the field is left out and the button simply goes there.
 *
 * Args: title, text, button, url, field (a colour token without --b-: coral, sky, lilac or signal),
 * tag (what his sticker says after "Hello, I'm"), label (the question above the field, or '' for none) and
 * hints (examples that type themselves into the empty field). With no question and an address on another site,
 * the button is a plain link.
 *
 * @package Banks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$b_c = wp_parse_args(
	$args,
	array(
		'title'  => 'Tell us what’s slowing the business down.',
		'text'   => 'Ten minutes on the brief, and we’ll come back within two working days with what we’d build, how long it takes and what it costs.',
		'button' => 'Start a project',
		'url'    => banks_route( '/start/', '/contact/' ),
		'field'  => 'coral',
		'tag'    => 'still waiting',
		'label'  => 'What’s slowing you down?',
		'hints'  => array( 'We lose enquiries on WhatsApp', 'Quotes take us three days', 'Nobody knows who called back', 'The website brings nothing in', 'We copy everything twice' ),
	)
);

// The last full stop is the dot itself.
$b_line = rtrim( $b_c['title'], '.' );
$b_stop = $b_line !== $b_c['title'];
$b_away = '' === $b_c['label'] && wp_parse_url( $b_c['url'], PHP_URL_HOST ) !== wp_parse_url( home_url(), PHP_URL_HOST );
// A form that is sent by GET drops the query in its address, so it goes along as hidden fields.
$b_query = array();
wp_parse_str( (string) wp_parse_url( $b_c['url'], PHP_URL_QUERY ), $b_query );
?>
<section class="s-cta" style="--c:var(--b-<?php echo esc_attr( $b_c['field'] ); ?>)">
	<div class="b-wrap s-cta__inner">
		<div class="s-cta__say">
			<h2 class="s-cta__title"><?php echo esc_html( $b_line ); ?><?php if ( $b_stop ) : ?><span class="s-dot">.</span><?php endif; ?></h2>
			<?php if ( $b_away ) : ?>
				<p class="s-ask"><a class="b-btn b-btn--signal b-btn--lg" href="<?php echo esc_url( $b_c['url'] ); ?>" target="_blank" rel="noopener" data-magnetic><?php echo esc_html( $b_c['button'] ); ?></a></p>
			<?php else : ?>
			<form class="s-ask" action="<?php echo esc_url( strtok( $b_c['url'], '?' ) ); ?>" method="get">
				<?php foreach ( $b_query as $b_k => $b_v ) : ?>
					<input type="hidden" name="<?php echo esc_attr( $b_k ); ?>" value="<?php echo esc_attr( $b_v ); ?>">
				<?php endforeach; ?>
				<?php if ( $b_c['label'] ) : ?>
					<div class="s-ask__field" hidden>
						<label for="s-ask"><?php echo esc_html( $b_c['label'] ); ?></label>
						<input id="s-ask" type="text" maxlength="300" autocomplete="off" data-hints="<?php echo esc_attr( implode( '|', $b_c['hints'] ) ); ?>">
					</div>
				<?php endif; ?>
				<button class="b-btn b-btn--signal b-btn--lg" type="submit" data-magnetic><?php echo esc_html( $b_c['button'] ); ?></button>
			</form>
			<?php endif; ?>
			<p><?php echo esc_html( $b_c['text'] ); ?></p>
		</div>
		<div class="s-man" aria-hidden="true">
			<?php
			banks_picture(
				array(
					'name'   => 'hero/man',
					'widths' => array( 320, 505, 711 ),
					'ratio'  => array( 711, 1691 ),
					'sizes'  => '(max-width:899px) 60vw, 30vw',
				)
			);
			?>
			<p class="s-tag"><span>Hello, I’m</span> <b><i><?php echo esc_html( $b_c['tag'] ); ?></i><i>all ears</i></b></p>
		</div>
	</div>
</section>
