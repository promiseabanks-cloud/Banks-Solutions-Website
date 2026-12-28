<?php
/**
 * Pictures that belong to the theme, printed as AVIF with a WebP fallback.
 * Files live in assets/img/ as <name>-<width>.avif and <name>-<width>.webp.
 *
 * @package Banks
 */

defined( 'ABSPATH' ) || exit;

/**
 * The srcset for one picture in one format.
 *
 * @param string $name   Path under assets/img/, without width or extension.
 * @param int[]  $widths Widths that exist.
 * @param string $ext    File extension.
 * @return string
 */
function banks_srcset( $name, $widths, $ext ) {
	$set = array();
	foreach ( $widths as $w ) {
		$set[] = esc_url( add_query_arg( 'ver', BANKS_VERSION, banks_img( $name . '-' . $w . '.' . $ext ) ) ) . ' ' . (int) $w . 'w';
	}
	return implode( ', ', $set );
}

/**
 * Print a <picture>.
 *
 * @param array $p name, widths, ratio (width, height of the original), sizes, and optionally alt, class,
 *                 eager (load at once), first (the page's most important picture) and small: another crop for
 *                 narrow screens, as an array with name, widths, sizes and media.
 */
function banks_picture( $p ) {
	$p      = wp_parse_args(
		$p,
		array(
			'alt'   => '',
			'class' => '',
			'sizes' => '100vw',
			'eager' => false,
			'first' => false,
			'small' => array(),
		)
	);
	$source = function ( $s, $ext ) {
		$media = empty( $s['media'] ) ? '' : ' media="' . esc_attr( $s['media'] ) . '"';
		return '<source type="image/' . $ext . '"' . $media . ' srcset="' . banks_srcset( $s['name'], $s['widths'], $ext ) . '" sizes="' . esc_attr( $s['sizes'] ) . '">';
	};
	$html   = '<picture>';
	if ( $p['small'] ) {
		$html .= $source( $p['small'], 'avif' ) . $source( $p['small'], 'webp' );
	}
	$html .= $source( $p, 'avif' );
	$last  = end( $p['widths'] );
	$html .= '<img src="' . esc_url( banks_img( $p['name'] . '-' . $last . '.webp' ) ) . '" srcset="' . banks_srcset( $p['name'], $p['widths'], 'webp' ) . '" sizes="' . esc_attr( $p['sizes'] ) . '"';
	$html .= ' width="' . (int) $p['ratio'][0] . '" height="' . (int) $p['ratio'][1] . '" alt="' . esc_attr( $p['alt'] ) . '"' . ( $p['class'] ? ' class="' . esc_attr( $p['class'] ) . '"' : '' );
	$html .= $p['eager'] ? ' decoding="async"' . ( $p['first'] ? ' fetchpriority="high"' : '' ) : ' loading="lazy" decoding="async"';
	echo $html . '></picture>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- every part escaped above.
}
