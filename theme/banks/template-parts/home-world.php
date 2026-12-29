<?php
/**
 * The picture behind each story in the homepage opening. Everything is laid out in cqw/cqh, so the same scene
 * works as a card, as a full screen and as a plain panel. Decorative: the words are in home-hero.php.
 *
 * @package Banks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$b_key = isset( $args['key'] ) ? $args['key'] : '';

if ( 'kuupsy' === $b_key ) : // A scene from the house's own campaign.
	banks_picture(
		array(
			'name'   => 'hero/kuupsy-wide',
			'widths' => array( 960, 1600, 2048 ),
			'ratio'  => array( 2048, 1412 ),
			'sizes'  => '640px',
			'class'  => 'h-scene__bg',
			'eager'  => true,
			'small'  => array(
				'name'   => 'hero/kuupsy-tall',
				'widths' => array( 480, 820 ),
				'sizes'  => '200px',
				'media'  => '(max-width:899px),(max-width:1080px) and (orientation:portrait)',
			),
		)
	);
elseif ( '1904' === $b_key ) : // Four businesses, four colours, one wall. ?>
	<svg class="n-suds" viewBox="0 0 676 420" fill="none" stroke="var(--k)" stroke-width="2"><circle cx="96" cy="372" r="24"/><circle cx="208" cy="268" r="50"/><circle cx="338" cy="384" r="16"/><circle cx="366" cy="192" r="28"/><circle cx="292" cy="330" r="8"/><circle cx="638" cy="120" r="40"/></svg>
	<i class="n-col n-col--kids">
		<?php
		banks_picture(
			array(
				'name'   => 'hero/1904-book',
				'widths' => array( 280, 438 ),
				'ratio'  => array( 438, 607 ),
				'sizes'  => '220px',
				'eager'  => true,
			)
		);
		?>
	</i>
	<i class="n-col n-col--cafe">
		<?php
		banks_picture(
			array(
				'name'   => 'hero/1904-latte',
				'widths' => array( 280, 427 ),
				'ratio'  => array( 427, 350 ),
				'sizes'  => '220px',
				'eager'  => true,
			)
		);
		?>
	</i>
	<i class="n-col n-col--farm"><svg viewBox="0 0 200 400" preserveAspectRatio="xMidYMax slice"><circle cx="100" cy="104" r="42" fill="var(--c2)"/><path d="M-40 262q140-74 280 0v160H-40Z" fill="var(--c5)"/><path d="M100 228v190M62 232 14 420M138 232l48 188M24 243-70 420M176 243l94 177" stroke="var(--c4)" stroke-width="6" fill="none"/></svg></i>
<?php elseif ( 'bimbo' === $b_key ) : // A clock striking twelve behind her. ?>
	<svg class="m-clock" viewBox="0 0 200 200" fill="none" stroke="var(--a)">
		<circle cx="100" cy="100" r="98.5" stroke-width="1"/>
		<?php for ( $b_t = 0; $b_t < 12; $b_t++ ) : ?>
			<path d="M100 <?php echo $b_t % 3 ? '5' : '4'; ?>V<?php echo $b_t % 3 ? '9' : '15'; ?>" stroke-width="<?php echo $b_t % 3 ? '1' : '2.4'; ?>" transform="rotate(<?php echo (int) ( $b_t * 30 ); ?> 100 100)"/>
		<?php endfor; ?>
		<path class="m-hour" d="M100 100V44" stroke-width="3"/>
		<path class="m-min" d="M100 100V20" stroke-width="1.6"/>
	</svg>
	<?php
	banks_picture(
		array(
			'name'   => 'hero/bimbo',
			'widths' => array( 560, 900, 1100 ),
			'ratio'  => array( 1100, 1199 ),
			'sizes'  => '(max-width:1080px) 260px, 420px',
			'class'  => 'm-her',
			'eager'  => true,
		)
	);
endif;
