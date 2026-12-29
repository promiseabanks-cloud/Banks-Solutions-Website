<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BANKS_VERSION', '2.0.0-b10' );
define( 'BANKS_GSAP', '3.13.0' );
define( 'BANKS_LENIS', '1.3.4' );

require_once __DIR__ . '/inc/industries.php';
require_once __DIR__ . '/inc/cities.php';
require_once __DIR__ . '/inc/nav.php';
require_once __DIR__ . '/inc/mobile-type.php';
require_once __DIR__ . '/inc/lab-products.php';
require_once __DIR__ . '/inc/managed.php';
require_once __DIR__ . '/inc/pictures.php';

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/article.css' );
		register_nav_menus(
			array(
				'primary' => 'Header menu',
				'footer'  => 'Footer menu',
			)
		);
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$uri = get_template_directory_uri() . '/assets/';
		wp_enqueue_style( 'banks', $uri . 'main.css', array(), BANKS_VERSION );
		wp_enqueue_script( 'banks-nav', $uri . 'nav.js', array(), BANKS_VERSION, true );
		$scene = banks_scene();
		if ( ! $scene && ( is_singular( array( 'post', 'glossary' ) ) || ( is_page() && ! banks_is_elementor_page() ) ) ) {
			wp_enqueue_style( 'banks-article', $uri . 'article.css', array( 'banks' ), BANKS_VERSION );
		}
		banks_legacy_styles();
		if ( 'main' !== banks_site() ) {
			return;
		}
		// Motion layer for the public site only; the portal stays light and fast.
		wp_enqueue_style( 'banks-motion', $uri . 'motion.css', array( 'banks' ), BANKS_VERSION );
		wp_enqueue_script( 'gsap', $uri . 'vendor/gsap.min.js', array(), BANKS_GSAP, true );
		wp_enqueue_script( 'gsap-scrolltrigger', $uri . 'vendor/ScrollTrigger.min.js', array( 'gsap' ), BANKS_GSAP, true );
		wp_enqueue_script( 'gsap-splittext', $uri . 'vendor/SplitText.min.js', array( 'gsap' ), BANKS_GSAP, true );
		wp_enqueue_script( 'lenis', $uri . 'vendor/lenis.min.js', array(), BANKS_LENIS, true );
		wp_enqueue_script( 'banks-motion', $uri . 'motion.js', array( 'gsap', 'gsap-scrolltrigger', 'gsap-splittext', 'lenis', 'banks-nav' ), BANKS_VERSION, true );
		// Pages built as scenes: the shared scene parts, then that page's own CSS/JS pair.
		if ( $scene ) {
			wp_enqueue_style( 'banks-scenes', $uri . 'scenes.css', array( 'banks-motion' ), BANKS_VERSION );
			wp_enqueue_script( 'banks-scenes', $uri . 'scenes.js', array( 'banks-motion' ), BANKS_VERSION, true );
			$deps = array( 'banks-scenes' );
			// Work and the case studies share the device frames.
			if ( in_array( $scene, array( 'work', 'case', 'industry' ), true ) ) {
				wp_enqueue_style( 'banks-devices', $uri . 'devices.css', array( 'banks-scenes' ), BANKS_VERSION );
				wp_enqueue_script( 'banks-devices', $uri . 'devices.js', array( 'banks-scenes' ), BANKS_VERSION, true );
				$deps = array( 'banks-devices' );
			}
			wp_enqueue_style( 'banks-' . $scene, $uri . $scene . '.css', $deps, BANKS_VERSION );
			wp_enqueue_script( 'banks-' . $scene, $uri . $scene . '.js', $deps, BANKS_VERSION, true );
			// The Banks Business Engine page shares the Labs product pages' capability map.
			if ( 'engine' === $scene ) {
				wp_enqueue_style( 'banks-product', $uri . 'product.css', $deps, BANKS_VERSION );
				wp_enqueue_script( 'banks-product', $uri . 'product.js', $deps, BANKS_VERSION, true );
			}
		}
	}
);

/** GSAP and Lenis load in the footer and never block the first paint. */
add_filter(
	'script_loader_tag',
	function ( $tag, $handle ) {
		if ( in_array( $handle, array( 'gsap', 'gsap-scrolltrigger', 'gsap-splittext', 'lenis', 'banks-motion', 'banks-scenes', 'banks-home', 'banks-solutions', 'banks-solution', 'banks-start', 'banks-work', 'banks-case', 'banks-devices', 'banks-about', 'banks-contact', 'banks-engine', 'banks-shop', 'banks-labs', 'banks-dev', 'banks-legal', 'banks-lost', 'banks-knowledge', 'banks-glossary', 'banks-read', 'banks-industries', 'banks-industry', 'banks-offer', 'banks-guide', 'banks-product', 'banks-managed', 'banks-nav' ), true ) ) {
			return str_replace( ' src=', ' defer src=', $tag );
		}
		return $tag;
	},
	10,
	2
);

/** Apply the saved or system theme before first paint, so dark-mode visitors never see a light flash. */
add_action(
	'wp_head',
	function () {
		echo "<script>(function(d){var t;try{t=localStorage.getItem('banks-theme')}catch(e){}if(t!=='dark'&&t!=='light')t=window.matchMedia&&matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';d.setAttribute('data-theme',t)})(document.documentElement);</script>\n";
	},
	0
);

/**
 * Mark the page as animated before paint; fall back to static if the scripts never arrive.
 * js-lite marks weak phones and data saver (the same test as Banks.lite in motion.js), js-still a phone held
 * on its side, and js-film everything else, where a page may lay itself out for a scroll film. Set here so
 * the first paint is right.
 */
add_action(
	'wp_head',
	function () {
		if ( 'main' !== banks_site() ) {
			return;
		}
		echo "<script>(function(d){if(window.matchMedia('(prefers-reduced-motion: reduce)').matches)return;var c=d.classList,n=navigator;c.add('js-motion',(n.deviceMemory&&n.deviceMemory<=2)||(n.hardwareConcurrency||8)<=2||(n.connection&&n.connection.saveData)?'js-lite':window.matchMedia('(max-height:480px)').matches?'js-still':'js-film');setTimeout(function(){if(!window.__banksReady)c.remove('js-motion','js-film')},4000)})(document.documentElement);</script>\n";
	},
	1
);

/** Short page name for the browser-tab titles in motion.js (the real <title> stays Rank Math's). */
add_action(
	'wp_head',
	function () {
		if ( 'main' !== banks_site() ) {
			return;
		}
		$name = is_front_page() ? 'Home' : ( is_singular() ? get_the_title() : wp_strip_all_tags( wp_get_document_title() ) );
		$name = preg_replace( '/\s*[|\-–·]\s*Banks Solutions?$/u', '', html_entity_decode( (string) $name, ENT_QUOTES, 'UTF-8' ) );
		echo '<meta name="banks-tab" content="' . esc_attr( $name ) . '" data-tagline="' . esc_attr( 'Systems, not spreadsheets.' ) . '">' . "\n";
	},
	3
);

add_action(
	'wp_head',
	function () {
		$img = get_template_directory_uri() . '/assets/img/';
		echo '<link rel="icon" href="' . esc_url( $img . 'favicon.ico' ) . '" sizes="any">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . esc_url( $img . 'banks-solutions-icon-180.png' ) . '">' . "\n";
		echo '<meta name="theme-color" content="#EFEFEF" media="(prefers-color-scheme: light)">' . "\n";
		echo '<meta name="theme-color" content="#0A0A0A" media="(prefers-color-scheme: dark)">' . "\n";
	},
	2
);

/**
 * Fonts are self-hosted (assets/fonts/), so nothing is fetched from Google. The @font-face
 * rules are inlined in the head — no render-blocking stylesheet and no third-party round-trip
 * before first paint — and the two files every page paints with are preloaded. Familjen Grotesk and
 * Public Sans are variable fonts: one file carries every weight. Only the Latin
 * and Latin-ext subsets are shipped; Latin-ext carries the ₦ glyph. Keeps the brand fonts
 * exactly (Familjen Grotesk, Public Sans, IBM Plex Mono) and matches the "no CDN" rule.
 */
add_action(
	'wp_head',
	function () {
		$uri = get_template_directory_uri() . '/assets/';
		foreach ( array( 'familjen-grotesk-latin.woff2', 'public-sans-latin.woff2' ) as $f ) {
			echo '<link rel="preload" as="font" type="font/woff2" href="' . esc_url( $uri . 'fonts/' . $f ) . '" crossorigin>' . "\n";
		}
		$css = @file_get_contents( get_template_directory() . '/assets/fonts.css' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		if ( $css ) {
			$css = str_replace( 'url(fonts/', 'url(' . $uri . 'fonts/', $css );
			echo '<style id="banks-fonts">' . $css . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme-generated @font-face CSS.
		}
	},
	1
);

/** Body classes: how the transparent header sits on the page's opening (dark, bright or plain). */
add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'b-site-' . banks_site();
		if ( banks_scene() ) {
			$classes[] = 'b-hero-' . banks_hero_tone();
		}
		return $classes;
	}
);

/**
 * Pages built as scenes, by asset name: front-page.php uses home.{css,js}, page-solutions.php
 * uses solutions.{css,js}, and every solution page (a child of /solutions/, page-<slug>.php)
 * shares solution.{css,js}, and a Work case study (single-banks_work.php) uses case.{css,js}.
 * Every scene page opens on a dark hero. Empty for everything else.
 */
function banks_scene() {
	if ( is_front_page() ) {
		return 'home';
	}
	if ( is_404() ) {
		return 'lost';
	}
	if ( is_singular( 'banks_work' ) ) {
		return 'case';
	}
	if ( is_singular( array( 'post', 'glossary' ) ) ) {
		return 'read';
	}
	if ( ! is_page() ) {
		return '';
	}
	if ( is_page( 'solutions' ) ) {
		return 'solutions';
	}
	if ( is_page( 'banks-business-engine' ) && ! wp_get_post_parent_id( get_queried_object_id() ) ) {
		return 'engine';
	}
	if ( is_page( 'wordpress-development' ) && ! wp_get_post_parent_id( get_queried_object_id() ) ) {
		return 'dev';
	}
	if ( is_page( array( 'privacy-policy', 'terms' ) ) && ! wp_get_post_parent_id( get_queried_object_id() ) ) {
		return 'legal';
	}
	if ( is_page( 'managed-websites' ) && ! wp_get_post_parent_id( get_queried_object_id() ) ) {
		return 'managed';
	}
	foreach ( array( 'start', 'work', 'about', 'contact', 'shop', 'labs', 'knowledge', 'glossary', 'industries' ) as $b_scene ) {
		if ( is_page( $b_scene ) && ! wp_get_post_parent_id( get_queried_object_id() ) ) {
			return $b_scene;
		}
	}
	if ( banks_city() ) {
		return 'industry';
	}
	if ( is_page( array( 'offer', 'offer-preview' ) ) && ! wp_get_post_parent_id( get_queried_object_id() ) ) {
		return 'offer';
	}
	if ( is_page( 'free-guide' ) && ! wp_get_post_parent_id( get_queried_object_id() ) ) {
		return 'guide';
	}
	$parent = wp_get_post_parent_id( get_queried_object_id() );
	if ( $parent && 'industries' === get_post_field( 'post_name', $parent ) && isset( banks_industries()[ get_post_field( 'post_name', get_queried_object_id() ) ] ) ) {
		return 'industry';
	}
	if ( $parent && 'labs' === get_post_field( 'post_name', $parent ) && banks_lab_product( get_post_field( 'post_name', get_queried_object_id() ) ) ) {
		return 'product';
	}
	if ( $parent && 'solutions' === get_post_field( 'post_name', $parent ) && locate_template( 'page-' . get_post_field( 'post_name', get_queried_object_id() ) . '.php' ) ) {
		return 'solution';
	}
	return '';
}

/** True when a colour field is deep enough to need light text (see the .f-* classes in scenes.css). */
function banks_field_dark( $field ) {
	return in_array( $field, array( 'black', 'graphite', 'ink', 'cobalt', 'pine' ), true );
}

/** The classes and the light-text marker of a colour field, ready to print inside a tag. */
function banks_field_attr( $field, $classes = '' ) {
	return 'class="' . esc_attr( trim( $classes . ' f-' . $field ) ) . '"' . ( banks_field_dark( $field ) ? ' data-dark' : '' );
}

/** The dark colour given, or white where that would be too faint on a client's own colour (both as #RRGGBB). */
function banks_ink_on( $colour, $ink = '#0A0A0A' ) {
	$light = function ( $hex ) {
		$hex = ltrim( (string) $hex, '#' );
		if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
			return null;
		}
		$sum = 0;
		foreach ( array( 0.2126, 0.7152, 0.0722 ) as $i => $share ) {
			$c    = hexdec( substr( $hex, $i * 2, 2 ) ) / 255;
			$sum += $share * ( $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 ) );
		}
		return $sum;
	};
	$on   = $light( $colour );
	$text = $light( $ink );
	if ( null === $on || null === $text ) {
		return $ink;
	}
	return ( $on + 0.05 ) / ( $text + 0.05 ) < 4.5 ? '#FFFFFF' : $ink;
}

/** Inline colours for a row that floods when it is pointed at (.p-row in scenes.css). */
function banks_row_style( $field ) {
	return '--rf:var(--b-' . $field . ');--rk:var(--b-' . ( banks_field_dark( $field ) ? 'white' : 'ink' ) . ')';
}

/**
 * Each solution owns one flat colour: its page opens on it, and so does its panel on the hub. The rest of its
 * page is a mix chosen to sit well beside that colour: what a tick fills with, the statement, the three blocks of
 * what is included, the closing call and what the customer's sticker says there.
 */
function banks_solution_look( $slug ) {
	$looks = array(
		'websites'       => array(
			'field'   => 'sky',
			'tick'    => 'sky',
			'say'     => 'cobalt',
			'groups'  => array( 'coral', 'lilac', 'black' ),
			'closing' => 'coral',
			'tag'     => 'still loading',
		),
		'web-apps'       => array(
			'field'   => 'coral',
			'tick'    => 'coral',
			'say'     => 'black',
			'groups'  => array( 'sky', 'cobalt', 'signal' ),
			'closing' => 'lilac',
			'tag'     => 'row 214',
		),
		'automation-crm' => array(
			'field'   => 'cobalt',
			'tick'    => 'cobalt',
			'say'     => 'sky',
			'groups'  => array( 'lilac', 'black', 'coral' ),
			'closing' => 'signal',
			'tag'     => 'still unread',
		),
		'ai'             => array(
			'field'   => 'lilac',
			'tick'    => 'lilac',
			'say'     => 'black',
			'groups'  => array( 'coral', 'cobalt', 'sky' ),
			'closing' => 'sky',
			'tag'     => 'question 41',
		),
		'care-plans'     => array(
			'field'   => 'black',
			'tick'    => 'lilac',
			'say'     => 'coral',
			'groups'  => array( 'sky', 'cobalt', 'lilac' ),
			'closing' => 'sky',
			'tag'     => 'ticket #215',
		),
		'seo-aeo'        => array(
			'field'   => 'signal',
			'tick'    => 'signal',
			'say'     => 'cobalt',
			'groups'  => array( 'black', 'coral', 'sky' ),
			'closing' => 'lilac',
			'tag'     => 'still searching',
		),
	);
	return isset( $looks[ $slug ] ) ? $looks[ $slug ] : $looks['websites'];
}

function banks_solution_field( $slug ) {
	return banks_solution_look( $slug )['field'];
}

/**
 * How the header sits on the page's opening colour: dark (light text on a deep colour), bright
 * (dark text on a light colour in both themes) or plain (the opening follows the theme).
 */
function banks_hero_tone() {
	$scene = banks_scene();
	$slug  = get_post_field( 'post_name', get_queried_object_id() );
	$field = '';
	if ( 'solution' === $scene ) {
		$field = banks_solution_field( $slug );
	} elseif ( 'industry' === $scene ) {
		$field = banks_field_look( $slug )['field'];
	} elseif ( 'product' === $scene ) {
		$field = banks_lab_product( $slug )['field'];
	} elseif ( 'case' === $scene ) {
		$field = banks_work_wall( banks_core_work_item( get_queried_object() ) );
	} elseif ( 'read' === $scene ) {
		$cats  = get_the_category( get_queried_object_id() );
		$field = is_singular( 'glossary' ) ? banks_letter_field( get_the_title( get_queried_object_id() ) ) : banks_topic_field( $cats ? $cats[0]->slug : '' );
	} elseif ( 'work' === $scene ) {
		$items = banks_work_items();
		$field = $items ? banks_work_wall( $items[0] ) : 'cobalt';
	}
	if ( $field ) {
		if ( banks_field_dark( $field ) ) {
			return 'dark';
		}
		return in_array( $field, array( 'white', 'paper' ), true ) ? 'plain' : 'bright';
	}
	$tones = array(
		'home'      => 'bright',
		'solutions' => 'plain',
		'contact'   => 'bright',
		'start'     => 'bright',
		'glossary'  => 'bright',
		'knowledge' => 'bright',
		'legal'     => 'bright',
		'lost'      => 'bright',
		'offer'     => 'bright',
		'guide'     => 'bright',
		'shop'      => 'bright',
		'managed'   => 'bright',
	);
	// Project Desk's payment pages at the same address open on the page's own colour.
	if ( 'managed' === $scene && ( isset( $_GET['confirm'] ) || isset( $_GET['pay'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
		return 'plain';
	}
	return isset( $tones[ $scene ] ) ? $tones[ $scene ] : 'dark';
}

/** Which front door we are on: the public site or the client portal. */
function banks_site() {
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	return ( $host && 0 === strpos( $host, 'portal.' ) ) ? 'portal' : 'main';
}

function banks_main_url( $path = '/' ) {
	return is_multisite() ? get_home_url( get_main_site_id(), $path ) : home_url( $path );
}

/** True when the page at this path is published (a draft, such as an unreviewed legal page, is not). */
function banks_page_live( $slug ) {
	$page = get_page_by_path( $slug );
	return $page && 'publish' === $page->post_status;
}

/**
 * Link to a main-site page that may not be built yet. Until the page exists the link
 * goes to $fallback, or is dropped when there is none, so the menus never lead to a 404.
 */
function banks_route( $path, $fallback = '' ) {
	$slug = trim( $path, '/' );
	if ( '' === $slug || 'main' !== banks_site() || banks_page_live( $slug ) ) {
		return banks_main_url( $path );
	}
	return $fallback ? banks_main_url( $fallback ) : '';
}

/** One menu item through banks_route(); prints nothing when the page has no stand-in yet. */
function banks_nav_item( $path, $label, $fallback = '' ) {
	$url = banks_route( $path, $fallback );
	if ( $url ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
}

/** The portal links stay hidden until the portal site (or a /portal/ page) exists. */
function banks_has_portal() {
	return defined( 'BANKS_PORTAL_DOMAIN' ) || 'main' !== banks_site() || get_page_by_path( 'portal' );
}

function banks_portal_url( $path = '/' ) {
	return defined( 'BANKS_PORTAL_DOMAIN' ) ? 'https://' . BANKS_PORTAL_DOMAIN . $path : banks_main_url( '/portal' . $path );
}

/** Projects for /work/ and the case studies, from Banks Core. Empty while the plugin is off. */
function banks_work_items() {
	return function_exists( 'banks_core_work_items' ) ? banks_core_work_items() : array();
}

/** How many characters the longest line of a project's name holds, so the page can set it as large as fits. */
function banks_work_fit( $name ) {
	$len = mb_strlen( $name );
	return max( 9, $len > 16 ? (int) ceil( $len / 2 ) + 3 : $len );
}

/** The wall a project stands on, everywhere on the site: one flat colour that goes with the client's own. */
function banks_work_wall( $item ) {
	$walls = array(
		'1904solutions.com'              => 'cobalt',
		'67bc.org'                       => 'signal',
		'bimbomesele.com'                => 'sky',
		'peakstonelaw.ca'                => 'pine',
		'umihairbraids.com'              => 'coral',
		'ejshairworld.com'               => 'black',
		'cedrusmfb.com'                  => 'white',
		'kuupsy.com'                     => 'clay',
		'thestanleyjegedefoundation.org' => 'lilac',
		'theamorhotels.com'              => 'silver',
	);
	if ( ! empty( $item['domain'] ) && isset( $walls[ $item['domain'] ] ) ) {
		return $walls[ $item['domain'] ];
	}
	$turn = array( 'sky', 'coral', 'pine', 'lilac', 'signal', 'cobalt' );
	return $turn[ abs( crc32( $item['title'] ) ) % count( $turn ) ];
}

/** The colour of a Knowledge topic: its books on the shelf, its chip in the library and the wall its guides open on. */
function banks_topic_field( $slug ) {
	$fields = array(
		'ai-custom-solutions'      => 'lilac',
		'automation-crm'           => 'sky',
		'digital-foundation'       => 'cobalt',
		'business-finance-funding' => 'signal',
		'operations-growth'        => 'clay',
		'legal-compliance'         => 'cloud',
		'marketing-branding'       => 'coral',
		'managed-technology'       => 'pine',
		'aeo'                      => 'graphite',
	);
	return isset( $fields[ $slug ] ) ? $fields[ $slug ] : 'cloud';
}

/** The small marks inside a page (progress line, list points, the dot in the contents) in its colour, on white and on black. */
function banks_mark_style( $field ) {
	$swap = array(
		'cloud'    => 'cobalt',
		'graphite' => 'coral',
		'pine'     => 'sky',
	);
	$mark = isset( $swap[ $field ] ) ? $swap[ $field ] : $field;
	return '--c:var(--b-' . $mark . ');--ck:var(--b-' . ( banks_field_dark( $mark ) ? 'white' : 'ink' ) . ')';
}

/** A closing call that never repeats the colour of the page it ends: coral, sky, lilac or signal. */
function banks_closing_field( $field ) {
	$after = array(
		'coral'  => 'sky',
		'sky'    => 'coral',
		'lilac'  => 'signal',
		'signal' => 'lilac',
		'clay'   => 'sky',
		'cloud'  => 'signal',
		'pine'   => 'lilac',
	);
	return isset( $after[ $field ] ) ? $after[ $field ] : 'coral';
}

/** The colour of a glossary term: six colours take turns through the alphabet. */
function banks_letter_field( $title ) {
	$turn  = array( 'sky', 'coral', 'lilac', 'signal', 'cobalt', 'clay' );
	$first = strtoupper( substr( preg_replace( '/[^a-z]/i', '', $title ), 0, 1 ) );
	return $turn[ $first ? ( ord( $first ) - 65 ) % count( $turn ) : 0 ];
}

/** The shop catalogue from Banks Core, or nothing when the plugin is off. */
function banks_products() {
	return function_exists( 'banks_core_products' ) ? banks_core_products() : array();
}

/**
 * Each product wears one flat colour and one small drawing: on Labs, on its own page and in the shop. In the
 * drawings .d is the dot and .n is a line in the colour of the tile.
 *
 * @param string $slug A slug from banks_products().
 * @return array field and icon
 */
function banks_product_look( $slug ) {
	$looks = array(
		'banks-business-engine' => array( 'cobalt', '<path d="M8 6h32a5 5 0 0 1 5 5v19a5 5 0 0 1-5 5H25L14 44v-9H8a5 5 0 0 1-5-5V11a5 5 0 0 1 5-5z"/><circle class="d" cx="24" cy="20.500" r="6.500"/>' ),
		'project-desk'          => array( 'lilac', '<path d="M4 7h25v9H4zM4 20h36v9H4zM4 33h16v9H4z"/><circle class="d" cx="32" cy="37.500" r="6"/>' ),
		'invoicenaija'          => array( 'coral', '<path d="M8 3h32v42l-5.330-4-5.340 4L24 41l-5.330 4-5.340-4L8 45z"/><path class="n" d="M18 30V12l12 18V12M14 18.500h20M14 23.500h20"/>' ),
		'1904-car-wash'         => array( 'sky', '<path d="M7 28l4.500-8.500A6 6 0 0 1 17 16h13a6 6 0 0 1 5 2.700L41 28a6 6 0 0 1 5 6v5h-6a5.500 5.500 0 0 1-11 0H19a5.500 5.500 0 0 1-11 0H2v-6a5 5 0 0 1 5-5z"/><path class="n" d="M15 26l2.500-5H23v5zM27.500 26v-5h3l3.500 5z"/><circle class="d" cx="38" cy="8" r="5"/>' ),
		'booking-platform'      => array( 'signal', '<path d="M4 9h8V4h5v5h14V4h5v5h8v35H4z"/><path class="n" d="M10 18.500h28"/><circle class="d" cx="31" cy="32" r="6"/>' ),
	);
	$look  = isset( $looks[ $slug ] ) ? $looks[ $slug ] : array( 'silver', '<circle cx="24" cy="24" r="18"/>' );
	return array(
		'field' => $look[0],
		'icon'  => $look[1],
	);
}

/** The product's drawing on a tile of its colour, like an app on a phone. */
function banks_product_tile( $slug ) {
	$look = banks_product_look( $slug );
	echo '<span class="b-app f-' . esc_attr( $look['field'] ) . '" aria-hidden="true"><svg viewBox="0 0 48 48" focusable="false">' . $look['icon'] . '</svg></span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup from the list above.
}

/**
 * A project's field as filter tags: "Automobile & hospitality" gives automobile and hospitality.
 *
 * @param string $industry The field as written in the dashboard.
 * @return array slug => label
 */
function banks_work_tags( $industry ) {
	$tags = array();
	foreach ( preg_split( '/\s*(?:&|,|\band\b)\s*/i', (string) $industry ) as $b_part ) {
		if ( '' !== trim( $b_part ) ) {
			$tags[ sanitize_title( $b_part ) ] = ucfirst( trim( $b_part ) );
		}
	}
	return $tags;
}

function banks_img( $file ) {
	return get_template_directory_uri() . '/assets/img/' . $file;
}

/** Contact details shared by header and footer, editable in Appearance > Customize > Banks details. */
function banks_detail( $key ) {
	$defaults = array(
		'legal'     => 'Banks Solution Limited',
		'rc'        => '8259372',
		'email'     => 'hello@bankssolution.ng',
		'whatsapp'  => '+2349132826032',
		'locations' => 'Lagos and Ilorin, Nigeria',
		'instagram' => 'https://instagram.com/bankssolutions',
		'linkedin'  => '',
		'facebook'  => '',
		'x'         => '',
		'gbp'       => '',
		'tagline'   => 'Websites, web apps and custom solutions, automation and AI for businesses in any field.',
	);
	$v = get_option( 'banks_' . $key, null );
	$v = null === $v || '' === $v ? ( $defaults[ $key ] ?? '' ) : $v;
	// Saved with or without its "RC": the pages write the letters themselves.
	return 'rc' === $key ? preg_replace( '/^\s*RC\s*/i', '', (string) $v ) : $v;
}

add_action(
	'customize_register',
	function ( WP_Customize_Manager $c ) {
		$c->add_section( 'banks', array( 'title' => 'Banks details', 'priority' => 30 ) );
		$fields = array(
			'tagline'   => 'Footer tagline',
			'legal'     => 'Registered company name',
			'rc'        => 'CAC registration number',
			'locations' => 'Locations',
			'email'     => 'Email',
			'whatsapp'  => 'WhatsApp number (international, e.g. 2348030000000)',
			'instagram' => 'Instagram URL',
			'linkedin'  => 'LinkedIn URL',
			'facebook'  => 'Facebook URL',
			'x'         => 'X (Twitter) URL',
			'gbp'       => 'Google Business Profile URL',
		);
		foreach ( $fields as $k => $label ) {
			$c->add_setting( 'banks_' . $k, array( 'type' => 'option', 'sanitize_callback' => 'sanitize_text_field' ) );
			$c->add_control( 'banks_' . $k, array( 'label' => $label, 'section' => 'banks', 'type' => 'tagline' === $k ? 'textarea' : 'text' ) );
		}
	}
);

/**
 * Alt text for an attachment: its own alt if set, else the given fallback (usually the post title).
 *
 * @param int    $id       Attachment ID.
 * @param string $fallback Text to use when the attachment has no alt.
 * @return string
 */
function banks_image_alt( $id, $fallback = '' ) {
	$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
	return '' !== $alt ? $alt : wp_strip_all_tags( $fallback );
}

/** The sizes WordPress makes from new JPEG uploads are saved as WebP, about a third smaller. */
add_filter(
	'image_editor_output_format',
	function ( $formats ) {
		$formats['image/jpeg'] = 'image/webp';
		return $formats;
	}
);

function banks_brand( $variant = 'black' ) {
	$a = '<a class="b-brand" href="' . esc_url( banks_main_url( '/' ) ) . '">';
	$i = '<img class="b-brand__img%s" src="%s" width="239" height="36" alt="%s">';
	if ( 'auto' === $variant ) {
		// Header: the mark alone, inline so it takes the header's colour and can animate in
		// (motion.css: the two banks draw in, then the Signal dot settles with one ripple).
		$a  = '<a class="b-brand b-brand--mark" href="' . esc_url( banks_main_url( '/' ) ) . '" aria-label="Banks Solutions home">';
		$a .= '<svg class="b-mark" viewBox="10 12 82 76" width="36" height="34" aria-hidden="true" focusable="false">';
		$a .= '<path class="b-mark__bank b-mark__bank--top" d="M12 14H51a17 17 0 0 1 0 34H12Z"/>';
		$a .= '<path class="b-mark__bank b-mark__bank--bot" d="M12 54H55a16 16 0 0 1 0 32H12Z"/>';
		$a .= '<circle class="b-mark__ripple" cx="83" cy="51" r="6.5"/>';
		$a .= '<circle class="b-mark__dot" cx="83" cy="51" r="6.5"/>';
		$a .= '</svg>';
	} else {
		$file = 'reverse' === $variant ? 'banks-solutions-lockup-reverse.svg' : 'banks-solutions-lockup-lagoon.svg';
		$a   .= sprintf( $i, '', esc_url( banks_img( $file ) ), 'Banks Solutions' );
	}
	echo $a . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts above.
}

/** Light/dark switch for the header. */
function banks_theme_toggle() {
	echo '<button class="b-theme" type="button" data-theme-toggle aria-label="Switch to dark mode"><svg class="b-theme__moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5Z"/></svg><svg class="b-theme__sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg></button>';
}

/**
 * Transition only: the old Elementor pages were styled by Baseplate (its base.css plus
 * the "baseplate" Customizer CSS), not by Elementor alone. Load that on those pages until
 * each one is rebuilt as a theme template, then delete this function.
 */
function banks_legacy_styles() {
	// Contact, Knowledge and Glossary are theme templates now, but their pages still hold the old Elementor content.
	if ( banks_scene() || is_front_page() || ! is_page() || ! banks_is_elementor_page() ) {
		return;
	}
	$dir = get_theme_root() . '/baseplate/assets/css/';
	$uri = get_theme_root_uri() . '/baseplate/assets/css/';
	if ( file_exists( $dir . 'base.css' ) ) {
		wp_enqueue_style( 'baseplate-fonts', $uri . 'fonts.css', array(), (string) filemtime( $dir . 'fonts.css' ) );
		wp_enqueue_style( 'baseplate', $uri . 'base.css', array( 'baseplate-fonts', 'banks' ), (string) filemtime( $dir . 'base.css' ) );
	}
	$css = wp_get_custom_css( 'baseplate' );
	if ( $css ) {
		wp_register_style( 'baseplate-custom', false, array( 'banks' ), BANKS_VERSION );
		wp_enqueue_style( 'baseplate-custom' );
		wp_add_inline_style( 'baseplate-custom', wp_strip_all_tags( $css ) );
	}
}

/** True when Elementor owns this page's layout (Canvas template or an Elementor-built page). */
function banks_is_elementor_page( $id = null ) {
	$id = $id ? $id : get_the_ID();
	if ( ! $id || ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}
	$doc = \Elementor\Plugin::$instance->documents->get( $id );
	return $doc && $doc->is_built_with_elementor();
}

/**
 * The old site's Elementor Pro theme-builder templates (header, footer, article single,
 * glossary single) would otherwise replace this theme's templates. Elementor stays for
 * page content and Canvas campaign pages only.
 */
add_filter(
	'elementor/theme/get_location_templates/template_id',
	function ( $template_id, $location ) {
		return in_array( $location, array( 'header', 'footer', 'single', 'archive' ), true ) ? 0 : $template_id;
	},
	10,
	2
);

/**
 * Scene pages always use the theme's own template. The old homepage was built in Elementor with
 * its "Elementor Full Width" template, which would otherwise replace front-page.php. The old
 * Elementor content stays in the database, untouched, until switchover.
 */
add_filter(
	'template_include',
	function ( $template ) {
		$scene = banks_scene();
		if ( ! $scene || 'main' !== banks_site() ) {
			return $template;
		}
		// Articles, glossary terms and case studies are single posts: never swap in the page that shares their slug.
		if ( in_array( $scene, array( 'case', 'read', 'lost' ), true ) ) {
			return $template;
		}
		if ( 'industry' === $scene ) {
			return locate_template( banks_city() ? 'page-city.php' : 'page-industry.php' );
		}
		if ( 'offer' === $scene ) {
			return locate_template( 'page-offer.php' );
		}
		if ( 'product' === $scene ) {
			return locate_template( 'page-lab-product.php' );
		}
		$file = 'home' === $scene ? 'front-page.php' : 'page-' . get_post_field( 'post_name', get_queried_object_id() ) . '.php';
		$own  = locate_template( $file );
		return $own ? $own : $template;
	},
	999
);

/**
 * Scene pages are built entirely from theme markup, so WordPress's default block-editor
 * stylesheets (block-library, the classic-theme shim, global styles) are dead weight there.
 * Dropping them removes render-blocking CSS the page never uses. Non-scene pages (legacy
 * Elementor content, article bodies) keep them.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! banks_scene() || 'main' !== banks_site() ) {
			return;
		}
		foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles' ) as $handle ) {
			wp_dequeue_style( $handle );
		}
	},
	100
);

/** Elementor's styles and scripts are not used on scene pages; its kit CSS would restyle the headings. */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! banks_scene() ) {
			return;
		}
		// Its widget styles (widget-heading and so on) would pull the main stylesheet back in.
		foreach ( wp_styles()->queue as $handle ) {
			if ( 0 === strpos( $handle, 'elementor' ) || 0 === strpos( $handle, 'widget-' ) ) {
				wp_dequeue_style( $handle );
			}
		}
		foreach ( wp_scripts()->queue as $handle ) {
			if ( 0 === strpos( $handle, 'elementor' ) ) {
				wp_dequeue_script( $handle );
			}
		}
	},
	999
);

/** Nor the Google Fonts its kit asks for: the theme carries its own fonts. */
add_filter(
	'elementor/frontend/print_google_fonts',
	function ( $show ) {
		return banks_scene() ? false : $show;
	}
);

add_filter(
	'body_class',
	function ( $classes ) {
		return banks_scene() ? preg_grep( '/^elementor/', $classes, PREG_GREP_INVERT ) : $classes;
	},
	999
);

/**
 * Old addresses that now live elsewhere. A redirect only fires once its new page exists, so an
 * old page keeps working until its replacement is published. Full map: archive/redirects.md.
 */
function banks_redirects() {
	return array(
		'services/digital-foundation'  => '/solutions/websites/',
		'services/automation-crm'      => '/solutions/automation-crm/',
		'services/ai-custom-solutions' => '/solutions/ai/',
		'services/managed-technology'  => '/solutions/care-plans/',
		'services/aeo'                 => '/solutions/seo-aeo/',
		'aeo'                          => '/solutions/seo-aeo/',
		'services'                     => '/solutions/',
		'pricing'                      => '/solutions/',
		'invoice-naija'                => '/labs/invoicenaija/',
		'audit'                        => '/start/',
		'banks-solution'               => '/',
		'home-v2'                      => '/',
		'homepage-v3-jasper-clone'     => '/',
		'author/creator'               => '/about/',
		'category/uncategorized'       => '/knowledge/',
	);
}

/** The old site's knowledge topics, each mapped to the article category that covers it. */
function banks_old_topics() {
	return array(
		'ai-for-business'              => 'ai-custom-solutions',
		'crm-and-automation'           => 'automation-crm',
		'search-and-being-found'       => 'aeo',
		'trust-and-compliance'         => 'legal-compliance',
		'websites-and-digital-presence' => 'digital-foundation',
		'cost-and-practical-basics'    => '',
	);
}

/**
 * Where an old path should go now, or '' to leave it alone. Archive pages (topics, categories,
 * glossary letters) fold into the Knowledge and Glossary hubs, which filter and jump instead.
 *
 * @param string $path Request path without slashes at either end.
 * @return string
 */
function banks_redirect_target( $path ) {
	$map = banks_redirects();
	if ( isset( $map[ $path ] ) ) {
		return $map[ $path ];
	}
	$path = preg_replace( '#/page/\d+$#', '', $path );
	if ( preg_match( '#^category/([a-z0-9-]+)$#', $path, $m ) ) {
		return 'uncategorized' === $m[1] ? '/knowledge/' : '/knowledge/?topic=' . $m[1] . '#library';
	}
	if ( preg_match( '#^knowledge-topic/([a-z0-9-]+)$#', $path, $m ) ) {
		$topics = banks_old_topics();
		return empty( $topics[ $m[1] ] ) ? '/knowledge/#library' : '/knowledge/?topic=' . $topics[ $m[1] ] . '#library';
	}
	if ( preg_match( '#^glossary-letter/([a-z])$#', $path, $m ) ) {
		return '/glossary/#letter-' . $m[1];
	}
	return '';
}

add_action(
	'template_redirect',
	function () {
		if ( 'main' !== banks_site() || is_admin() ) {
			return;
		}
		$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- matched against fixed patterns only.
		$to   = banks_redirect_target( $path );
		if ( ! $to ) {
			return;
		}
		$page = trim( (string) wp_parse_url( $to, PHP_URL_PATH ), '/' );
		if ( '' === $page || banks_page_live( $page ) ) {
			wp_safe_redirect( banks_main_url( $to ), 301 );
			exit;
		}
	},
	1
);

/**
 * Scene pages write their own questions schema, so Rank Math's copy (left on the old Elementor
 * homepage) would list the same questions twice.
 */
add_filter(
	'rank_math/json_ld',
	function ( $data ) {
		if ( ! banks_scene() || ! is_array( $data ) ) {
			return $data;
		}
		foreach ( $data as $key => $entity ) {
			if ( is_array( $entity ) && isset( $entity['@type'] ) && 'FAQPage' === $entity['@type'] ) {
				unset( $data[ $key ] );
			}
		}
		return $data;
	},
	99
);

/**
 * The old site's FAQ snippet (wp-content/novamira-sandbox/bs-schema-faq-service.php) reads the
 * old Elementor accordions. Scene pages write their own questions schema, so it stays off there.
 */
add_action(
	'wp',
	function () {
		if ( banks_scene() ) {
			remove_action( 'wp_head', 'bs_output_faq_service_schema', 20 );
		}
	}
);

/**
 * Analytics, deferred. Rank Math prints the Google Analytics snippet in the head, where gtag.js
 * runs about 350ms on the main thread while the page loads — the single biggest drag on the
 * mobile PageSpeed score. We switch its on-site snippet off at read time (no database change;
 * undo by removing this filter) and load the exact same GA property ourselves after the visitor
 * first interacts, or after a short fallback, so the page becomes interactive first and the
 * pageview still fires. The measurement ID and the data collected are unchanged.
 */
add_filter(
	'option_rank_math_google_analytic_options',
	function ( $value ) {
		if ( is_array( $value ) ) {
			$value['install_code'] = '';
		}
		return $value;
	}
);

add_action(
	'wp_footer',
	function () {
		if ( 'main' !== banks_site() || is_admin() ) {
			return;
		}
		$opts = get_option( 'rank_math_google_analytic_options' );
		$id   = is_array( $opts ) && ! empty( $opts['measurement_id'] ) ? $opts['measurement_id'] : '';
		if ( ! $id ) {
			return;
		}
		$id = esc_js( $id );
		echo "<script>(function(){var id='" . $id . "',done=false;function load(){if(done){return}done=true;window.dataLayer=window.dataLayer||[];window.gtag=function(){dataLayer.push(arguments)};gtag('js',new Date());gtag('config',id);var s=document.createElement('script');s.async=true;s.src='https://www.googletagmanager.com/gtag/js?id='+id;document.head.appendChild(s)}var evts=['scroll','pointerdown','keydown','touchstart'];function go(){evts.forEach(function(n){window.removeEventListener(n,go)});load()}evts.forEach(function(n){window.addEventListener(n,go,{passive:true,once:true})});setTimeout(load,5000)})();</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- id escaped with esc_js above.
	},
	99
);

/** Same profile URL, upgraded to https and without www, so duplicates collapse. */
function banks_clean_url( $url ) {
	$url = preg_replace( '#^http://#i', 'https://', esc_url_raw( trim( $url ) ) );
	return preg_replace( '#^https://www\.(instagram|x|twitter|linkedin)\.#i', 'https://$1.', (string) $url );
}

/** Profile URLs that confirm the brand to search and AI engines. Empty ones are skipped. */
function banks_same_as() {
	$urls = array();
	foreach ( array( 'instagram', 'linkedin', 'facebook', 'x', 'gbp' ) as $k ) {
		$u = banks_detail( $k );
		if ( $u ) {
			$urls[] = banks_clean_url( $u );
		}
	}
	return $urls;
}

/**
 * Organisation facts and the two offices as structured data. Rank Math already prints an
 * Organization node; we add the legal name, RC number and profile links to it, and on the pages
 * that show the address (home, About, Contact) add a ProfessionalService with both locations.
 */
add_filter(
	'rank_math/json_ld',
	function ( $data ) {
		if ( ! is_array( $data ) ) {
			return $data;
		}
		$org_id = banks_main_url( '/' ) . '#organization';
		foreach ( $data as $key => $entity ) {
			if ( ! is_array( $entity ) || empty( $entity['@type'] ) ) {
				continue;
			}
			$types = (array) $entity['@type'];
			if ( in_array( 'Organization', $types, true ) ) {
				$data[ $key ]['legalName'] = banks_detail( 'legal' );
				$same                      = array_map( 'banks_clean_url', array_merge( isset( $entity['sameAs'] ) ? (array) $entity['sameAs'] : array(), banks_same_as() ) );
				$data[ $key ]['sameAs']    = array_values( array_unique( $same ) );
			}
		}
		if ( is_front_page() || is_page( array( 'about', 'contact' ) ) ) {
			$offices = array( 'Lagos', 'Ilorin' );
			foreach ( $offices as $city ) {
				$data[ 'banksOffice' . $city ] = array(
					'@type'           => 'ProfessionalService',
					'@id'             => banks_main_url( '/' ) . '#office-' . strtolower( $city ),
					'name'            => 'Banks Solutions, ' . $city,
					'url'             => banks_main_url( '/' ),
					'email'           => banks_detail( 'email' ),
					'image'           => banks_img( 'banks-solutions-og.jpg' ),
					'priceRange'      => '₦₦',
					'parentOrganization' => array( '@id' => $org_id ),
					'address'         => array(
						'@type'           => 'PostalAddress',
						'addressLocality' => $city,
						'addressCountry'  => 'NG',
					),
					'areaServed'      => array( 'Nigeria', 'United States', 'United Kingdom', 'Canada', 'Kenya', 'Australia' ),
					'sameAs'          => banks_same_as(),
				);
			}
		}
		return $data;
	},
	98
);

/**
 * Google cuts titles near 60 characters. When a title with the brand suffix is longer than that,
 * drop the suffix (Google adds the site name itself) so the keywords stay visible.
 */
add_filter(
	'rank_math/frontend/title',
	function ( $title ) {
		$plain = html_entity_decode( (string) $title, ENT_QUOTES, 'UTF-8' );
		if ( mb_strlen( $plain ) > 60 ) {
			$short = preg_replace( '/\s*[|\x{2013}\x{2014}-]\s*Banks Solutions\s*$/u', '', $plain );
			if ( is_string( $short ) && mb_strlen( $short ) >= 25 && $short !== $plain ) {
				return $short;
			}
		}
		return $title;
	},
	99
);
