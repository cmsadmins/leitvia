<?php
/**
 * Theme setup: translations, theme supports, block styles, style variations and icons. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * Translations of the release zip in languages/, for sites without a language pack of WordPress.org. A pack in
 * WP_LANG_DIR wins. The zip holds de_DE, fr_FR and es_ES; de_DE_formal, de_AT, de_CH and the other German variants
 * read de_DE instead of showing English, so the German defaults stay free of du and Sie.
 */
function load_translations(): void {
	load_theme_textdomain( 'leitvia', get_template_directory() . '/languages' );
	if ( preg_match( '/^de_(?!DE$)/', determine_locale() ) ) {
		get_translations_for_domain( 'leitvia' ); // Loads a language pack of the variant when there is one.
		if ( ! is_textdomain_loaded( 'leitvia' ) ) {
			load_textdomain( 'leitvia', get_template_directory() . '/languages/de_DE.mo' );
		}
	}
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\load_translations' );

/**
 * Declares WooCommerce support, as the WordPress.org theme review asks for a theme with shop templates (ticket
 * #296762, point 4). WooCommerce treats every block theme as supported anyway; the declaration only makes it explicit
 * and keeps its "theme does not declare support" notice away on classic checks. The gallery features zoom, lightbox
 * and slider stay unregistered: they act on the classic gallery, the theme uses the block woocommerce/product-gallery.
 * leitvia-sticky-header tells Leitvia Studio that the header sticks without a block style (core--group.css), so it
 * measures every header that does not scroll with the page.
 */
function setup(): void {
	add_theme_support( 'woocommerce' );
	add_theme_support( 'leitvia-sticky-header' );
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\setup' );

/**
 * Registers per-block stylesheets so CSS loads only when the block is on the page.
 */
function register_block_styles(): void {
	$dir   = get_theme_file_path( 'assets/css/blocks' );
	$files = glob( $dir . '/*.css' );
	if ( false === $files ) {
		return;
	}
	foreach ( $files as $file ) {
		if ( str_ends_with( $file, 'woocommerce--account.css' ) ) {
			continue;
		}
		$blocks = array( str_replace( '--', '/', basename( $file, '.css' ) ) );
		// One file for the product grid blocks of WooCommerce: all of them render .wc-block-grid.
		if ( str_ends_with( $file, 'woocommerce--product-grid.css' ) ) {
			$blocks = array_map(
				fn( string $name ): string => 'woocommerce/' . $name,
				array( 'handpicked-products', 'product-best-sellers', 'product-category', 'product-new', 'product-on-sale', 'product-tag', 'product-top-rated', 'products-by-attribute' )
			);
		}
		foreach ( $blocks as $block ) {
			wp_enqueue_block_style(
				$block,
				array(
					'handle' => 'leitvia-' . basename( $file, '.css' ),
					'src'    => get_theme_file_uri( 'assets/css/blocks/' . basename( $file ) ),
					'path'   => $file,
					'ver'    => wp_get_theme()->get( 'Version' ),
				)
			);
		}
	}
}
add_action( 'init', __NAMESPACE__ . '\register_block_styles' );

/**
 * Registers block style variations that need theme CSS.
 */
function register_block_style_variations(): void {
	register_block_style(
		'core/columns',
		array(
			'name'  => 'media-right',
			'label' => __( 'Media right', 'leitvia' ),
		)
	);

	$styles = array(
		'core/columns'       => array(
			'overlap'    => __( 'Overlap', 'leitvia' ),
			// Full-width columns whose image covers its cell from edge to edge, see core--columns.css.
			'media-fill' => __( 'Image fills the cell', 'leitvia' ),
			// One below the other at every width, the first column centred, see assets/css/variants/core--columns.is-style-stacked.css.
			'stacked'    => __( 'Stacked', 'leitvia' ),
		),
		'core/buttons'       => array(
			'header-action' => __( 'Header action', 'leitvia' ),
		),
		// Small round mark with a hairline for a row of jump links or tags, see core/button in theme.json and core--button.css.
		'core/button'        => array(
			'chip' => __( 'Chip', 'leitvia' ),
		),
		'core/paragraph'     => array(
			'badge'     => __( 'Badge', 'leitvia' ),
			'eyebrow'   => __( 'Eyebrow', 'leitvia' ),
			'label'     => __( 'Label', 'leitvia' ),
			'claim'     => __( 'Claim', 'leitvia' ),
			'highlight' => __( 'Highlight', 'leitvia' ),
		),
		'core/quote'         => array(
			'compact' => __( 'Compact', 'leitvia' ),
		),
		// A third above display for page titles and claims, see elements.css. Eyebrow as on the paragraph, for a short label
		// that is a heading of its own, such as the column heads of a footer (core--paragraph.css).
		'core/heading'       => array(
			'display-xl' => __( 'Display extra large', 'leitvia' ),
			'eyebrow'    => __( 'Eyebrow', 'leitvia' ),
		),
		'core/post-title'    => array(
			'display-xl' => __( 'Display extra large', 'leitvia' ),
		),
		'core/site-logo'     => array(
			'on-dark'          => __( 'On dark band', 'leitvia' ),
			'large-on-desktop' => __( 'Larger on large screens', 'leitvia' ),
		),
		// Renders only while the site has no logo, for a wordmark that holds the name, see inc/blocks/site-logo.php.
		'core/site-title'    => array(
			'without-logo' => __( 'Only without a logo', 'leitvia' ),
		),
		'core/group'         => array(
			'note'                  => __( 'Note', 'leitvia' ),
			'success'               => __( 'Success', 'leitvia' ),
			'warning'               => __( 'Warning', 'leitvia' ),
			'tip'                   => __( 'Tip', 'leitvia' ),
			'tile'                  => __( 'Tile', 'leitvia' ),
			'card'                  => __( 'Card', 'leitvia' ),
			'card-accent'           => __( 'Card with accent border', 'leitvia' ),
			'inverse'               => __( 'Inverse', 'leitvia' ),
			'header-split'          => __( 'Header split', 'leitvia' ),
			// For the outermost group of a header template part, which sticks by default, see "Sticky header" in core--group.css.
			'scrolling-header'      => __( 'Header scrolls with the page', 'leitvia' ),
			'sticky-header'         => __( 'Sticky header', 'leitvia' ),
			'sticky-header-desktop' => __( 'Sticky header on large screens', 'leitvia' ),
			'sticky-header-mobile'  => __( 'Sticky header on small screens', 'leitvia' ),
			'overlay-header'        => __( 'Header over the stage', 'leitvia' ),
			'full-height'           => __( 'Full height', 'leitvia' ),
			// Logo images of one height, see "Logo row" in assets/css/variants/core--group.is-style-logos.css.
			'logos'                 => __( 'Logo row', 'leitvia' ),
			// The framed cells of a grid without their frame, see assets/css/variants/core--group.is-style-unframed.css.
			'unframed'              => __( 'Cells without frame', 'leitvia' ),
		),
		'core/navigation'    => array(
			'uppercase'   => __( 'Capitals', 'leitvia' ),
			'normal-case' => __( 'Normal case in the open menu', 'leitvia' ),
		),
		'core/cover'         => array(
			'inverse' => __( 'Inverse', 'leitvia' ),
		),
		// Cut-out illustrations: no media radius and no shadow, see core/image in theme.json.
		'core/image'         => array(
			'illustration' => __( 'Illustration', 'leitvia' ),
			// A screenshot in the frame of a browser window, see core--image.css.
			'screen'       => __( 'Screen', 'leitvia' ),
			// Round arch at the top, straight at the bottom: the pill radius on the upper corners, see core/image in theme.json.
			'arch'         => __( 'Arch', 'leitvia' ),
			// A logo file made for dark grounds: keeps its colors in a logo row on a dark band, see core--group.is-style-logos.css.
			'light'        => __( 'Light version', 'leitvia' ),
		),
		// Two to five photos set off and overlapping a little (pattern content-photo-collage), see core--gallery.css.
		'core/gallery'       => array(
			'collage'         => __( 'Collage', 'leitvia' ),
			// A large photo and a small one over its lower right corner, see assets/css/variants/core--gallery.is-style-collage-overlap.css.
			'collage-overlap' => __( 'Collage large and small', 'leitvia' ),
		),
		'core/table'         => array(
			'comparison' => __( 'Comparison', 'leitvia' ),
			// A short event or status table, such as the dark panel of hero-split-panel-table, see variants/core--table.is-style-log.css.
			'log'        => __( 'Log', 'leitvia' ),
		),
		'core/code'          => array(
			'terminal' => __( 'Terminal', 'leitvia' ),
		),
		'core/list'          => array(
			'divided'       => __( 'Divided', 'leitvia' ),
			'checklist'     => __( 'Checklist', 'leitvia' ),
			'checklist-row' => __( 'Checklist row', 'leitvia' ),
			'download'      => __( 'Download', 'leitvia' ),
		),
		'core/post-terms'    => array(
			'badge' => __( 'Badge', 'leitvia' ),
		),
		// Titles, facts and links of neighbouring cards at the same height, see variants/core--post-template.is-style-level.css.
		'core/post-template' => array(
			'level' => __( 'Cards in line', 'leitvia' ),
		),
		'core/categories'    => array(
			'chips' => __( 'Chips', 'leitvia' ),
		),
	);
	foreach ( $styles as $block => $variations ) {
		foreach ( $variations as $name => $label ) {
			register_block_style(
				$block,
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
}
add_action( 'init', __NAMESPACE__ . '\register_block_style_variations' );

/**
 * Registers the icon collection of the theme, so the Icon block draws its icons in the current text color: the demo
 * client logos and the heart of the author tip. The files hold only paths: core keeps svg, path and polygon elements
 * and drops everything else. Without the icon API (a WordPress before the Icon block, or a core build without it) the
 * patterns keep their icon blocks, which render nothing; the theme must not fail on init (ticket #296762, point 3).
 */
function register_icons(): void {
	if ( ! function_exists( 'wp_register_icon_collection' ) || ! function_exists( 'wp_register_icon' ) ) {
		return;
	}
	wp_register_icon_collection( 'leitvia', array( 'label' => __( 'Leitvia', 'leitvia' ) ) );
	$logos = array(
		1 => __( 'Tervane', 'leitvia' ),
		2 => __( 'Kolmar Works', 'leitvia' ),
		3 => __( 'Brinnel & Co', 'leitvia' ),
		4 => __( 'Halvera', 'leitvia' ),
		5 => __( 'Marlow Fenn', 'leitvia' ),
	);
	foreach ( $logos as $number => $label ) {
		wp_register_icon(
			'leitvia/logo-' . $number,
			array(
				'label'     => $label,
				'file_path' => get_theme_file_path( 'assets/images/logo-' . $number . '.svg' ),
			)
		);
	}
	// The heart before the eyebrow of the author tip (patterns/content-author-tip.php): the outline of the Lucide heart,
	// filled in the text color, since core keeps no stroke.
	wp_register_icon(
		'leitvia/heart',
		array(
			'label'     => __( 'Heart', 'leitvia' ),
			'file_path' => get_theme_file_path( 'assets/icons/heart.svg' ),
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\register_icons' );
