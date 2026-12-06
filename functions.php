<?php
/**
 * Leitvia theme setup.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/inc/post-details.php';
if ( is_admin() ) {
	require_once __DIR__ . '/inc/getting-started.php';
}

/**
 * Translations of the release zip in languages/, for sites without a language pack of WordPress.org. A pack in
 * WP_LANG_DIR wins. The zip holds de_DE only, so de_DE_formal, de_AT, de_CH and the other German variants read that
 * file instead of showing English; the German defaults stay free of du and Sie for this reason.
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
 * Drops the wrapper of a template part without content, so the optional part post-closing leaves no element or gap
 * until something is written into it.
 *
 * @param string $content Rendered block.
 */
function drop_empty_template_part( string $content ): string {
	return preg_match( '#^<(\w+)[^>]*>\s*</\1>$#', trim( $content ) ) ? '' : $content;
}
add_filter( 'render_block_core/template-part', __NAMESPACE__ . '\drop_empty_template_part' );

/**
 * A post without a title still gets one on the front end, so its heading, its links and the document title are not
 * empty (WCAG 2.4.2, 2.4.4; the Theme Unit Test post "Edge case: no title"). The admin shows "(no title)" on its own.
 *
 * @param string $title The title.
 */
function untitled( string $title ): string {
	return '' === trim( $title ) && ! is_admin() ? __( '(Untitled)', 'leitvia' ) : $title;
}
add_filter( 'the_title', __NAMESPACE__ . '\untitled' );

/**
 * One h1 per page (BITV 9.1.3.1): once a template has printed the post title, an h1 in the post content or in a comment
 * becomes an h2 that keeps the h1 size. Templates without a post title (page-landing, the archives) leave the content
 * alone, so a hero pattern keeps its h1 there.
 *
 * @param string $content Rendered block.
 * @param array  $block   Parsed block.
 */
function one_h1( string $content, array $block ): string {
	static $title_printed = false;
	if ( 'core/post-title' === $block['blockName'] ) {
		$title_printed = $title_printed || str_contains( $content, '<h1' );
		return $content;
	}
	return $title_printed ? h1_to_h2( $content ) : $content;
}
add_filter( 'render_block_core/post-title', __NAMESPACE__ . '\one_h1', 10, 2 );
add_filter( 'render_block_core/post-content', __NAMESPACE__ . '\one_h1', 10, 2 );
add_filter( 'render_block_core/comment-content', __NAMESPACE__ . '\one_h1', 10, 2 );

/**
 * The description of a category, tag or other term stands below the title of its archive, which is the h1: an h1 in
 * the description (an intro pasted from another site) becomes an h2 that keeps the h1 size.
 *
 * @param string $content Rendered block.
 */
function term_description_h1( string $content ): string {
	return h1_to_h2( $content );
}
add_filter( 'render_block_core/term-description', __NAMESPACE__ . '\term_description_h1' );

/**
 * Every h1 of rendered HTML as an h2 with the h1 size.
 *
 * @param string $content Rendered HTML.
 */
function h1_to_h2( string $content ): string {
	if ( ! str_contains( $content, '<h1' ) ) {
		return $content;
	}
	$tags = new \WP_HTML_Tag_Processor( $content );
	while ( $tags->next_tag( 'H1' ) ) {
		$tags->add_class( 'has-heading-l-font-size' );
	}
	return str_ireplace( array( '<h1', '</h1>' ), array( '<h2', '</h2>' ), $tags->get_updated_html() );
}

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
 * Prints the stylesheets of the blocks on a page inside the document. At the 20 KB of core, navigation, image and cover
 * stay linked and hold back the first paint; on a throttled phone that alone costs a second and the Speed Index. Core
 * counts smallest first, so 160 KB (160 x 1024 bytes) takes a page of many blocks, such as the demo page of every
 * pattern; stylesheets beyond that, like the classic one of WooCommerce, stay linked. The document grows by a few KB
 * gzip, which arrive with it.
 *
 * @return int Bytes of CSS to print inline.
 */
function inline_styles_limit(): int {
	return 163840;
}
add_filter( 'styles_inline_size_limit', __NAMESPACE__ . '\inline_styles_limit' );

/**
 * The stylesheets of the theme (and of a child theme) that core prints inside the document go out without comments and
 * runs of white space; the files keep both for people who read them. That takes about 40 percent off the CSS of the
 * theme in every page. Runs on wp_head and wp_footer right after wp_maybe_inline_styles (priority 1).
 */
function compact_inline_styles(): void {
	$themes = array_unique( array( wp_normalize_path( get_template_directory() ), wp_normalize_path( get_stylesheet_directory() ) ) );
	foreach ( wp_styles()->registered as $style ) {
		$path = wp_normalize_path( (string) ( $style->extra['path'] ?? '' ) );
		$ours = '' !== $path && array_filter( $themes, static fn( string $dir ): bool => str_starts_with( $path, $dir . '/' ) );
		// Core sets src to false and puts the content of the file first in after once it prints a style inline.
		if ( $ours && false === $style->src && isset( $style->extra['after'][0] ) && is_string( $style->extra['after'][0] ) ) {
			$style->extra['after'][0] = compact_css( $style->extra['after'][0] );
		}
	}
}
add_action( 'wp_head', __NAMESPACE__ . '\compact_inline_styles', 2 );
add_action( 'wp_footer', __NAMESPACE__ . '\compact_inline_styles', 2 );

/**
 * CSS without comments, white space collapsed to one space and none around braces and semicolons. Commas stay as they
 * are, so a list inside a string keeps its spaces.
 *
 * @param string $css Stylesheet.
 */
function compact_css( string $css ): string {
	$css = (string) preg_replace( '#/\*.*?\*/#s', '', $css );
	$css = (string) preg_replace( '/\s+/', ' ', $css );
	return trim( (string) preg_replace( '/\s*([{};])\s*/', '$1', $css ) );
}

/**
 * Core only prints a stylesheet inside the document when it knows the file. Plugins such as WooCommerce enqueue theirs
 * by URL, so the path comes from the URL here, for files of this site. Left out in right-to-left languages when a
 * stylesheet has its own right-to-left file, which only the link picks.
 */
function style_paths(): void {
	$styles = wp_styles();
	$root   = content_url( '/' );
	foreach ( $styles->queue as $handle ) {
		$src = $styles->registered[ $handle ]->src ?? '';
		if ( ! is_string( $src ) || ! str_starts_with( $src, $root ) || $styles->get_data( $handle, 'path' ) || ( is_rtl() && $styles->get_data( $handle, 'rtl' ) ) ) {
			continue;
		}
		$path = WP_CONTENT_DIR . '/' . substr( (string) strtok( $src, '?' ), strlen( $root ) );
		if ( is_readable( $path ) ) {
			wp_style_add_data( $handle, 'path', $path );
		}
	}
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\style_paths', 1000 );

/**
 * The account pages of WooCommerce come in through a shortcode, not a block, so their stylesheet loads by page.
 */
function enqueue_account_styles(): void {
	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		wp_enqueue_style( 'leitvia-woocommerce--account', get_theme_file_uri( 'assets/css/blocks/woocommerce--account.css' ), array(), wp_get_theme()->get( 'Version' ) );
		wp_style_add_data( 'leitvia-woocommerce--account', 'path', get_theme_file_path( 'assets/css/blocks/woocommerce--account.css' ) );
	}
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_account_styles' );

/**
 * Gravity Forms in the tokens of the theme (assets/css/blocks/gravityforms--form.css). The block gravityforms/form
 * loads the stylesheet through register_block_styles(); a form of the shortcode loads it here. Runs on
 * gform_enqueue_scripts, which fires only while Gravity Forms is active and puts a form on the page. The theme needs
 * no form plugin; without Gravity Forms none of the five hooks below ever runs.
 */
function enqueue_gravity_forms_styles(): void {
	$file = 'assets/css/blocks/gravityforms--form.css';
	wp_enqueue_style( 'leitvia-gravityforms--form', get_theme_file_uri( $file ), array(), wp_get_theme()->get( 'Version' ) );
	wp_style_add_data( 'leitvia-gravityforms--form', 'path', get_theme_file_path( $file ) );
}
add_action( 'gform_enqueue_scripts', __NAMESPACE__ . '\enqueue_gravity_forms_styles', 10, 0 );

/**
 * Orbital prints the colors and sizes of each form in a style element with an id selector, which a rule of the
 * theme could only outweigh with !important. Without it Orbital falls back to the custom properties of its stylesheet,
 * which the theme sets from the tokens. Colors chosen in the form block of Gravity Forms then no longer apply; the
 * token set of the site decides. The same goes for the look of image choice fields picked in the block (card or no
 * card, square or round): Gravity Forms reads it from the styles of the form, so they keep its default, a square card.
 * Runs on gform_pre_render, before the form markup is built.
 *
 * @param mixed $form Form object of Gravity Forms.
 * @return mixed
 */
function gravity_forms_theme_styles( $form ) {
	if ( is_array( $form ) ) {
		$form['styles'] = false;
	}
	return $form;
}
add_filter( 'gform_pre_render', __NAMESPACE__ . '\gravity_forms_theme_styles' );

/**
 * The next, back and submit buttons of a form take the button of the theme (theme.json elements.button) in every style
 * variation: the Gravity Forms 2.5 theme gives them no colors. Back stays an outline (gravityforms--form.css). Orbital
 * keeps its own button rules and reads the tokens from its custom properties. An image button keeps its markup, it has
 * no text a button style could carry. Runs on gform_next_button, gform_previous_button and gform_submit_button.
 *
 * @param mixed $button Button markup of Gravity Forms; another filter may have returned something else.
 * @return mixed
 */
function gravity_forms_button( $button ) {
	if ( ! is_string( $button ) ) {
		return $button;
	}
	$tags = new \WP_HTML_Tag_Processor( $button );
	while ( $tags->next_tag() ) {
		if ( in_array( $tags->get_tag(), array( 'INPUT', 'BUTTON' ), true ) ) {
			// Gravity Forms 3 renders an image button as a button with an img inside, older versions as input type image.
			if ( 'image' === strtolower( (string) $tags->get_attribute( 'type' ) ) || $tags->has_class( 'gform_image_button' ) ) {
				return $button;
			}
			$tags->add_class( 'wp-element-button' );
			break;
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'gform_next_button', __NAMESPACE__ . '\gravity_forms_button' );
add_filter( 'gform_previous_button', __NAMESPACE__ . '\gravity_forms_button' );
add_filter( 'gform_submit_button', __NAMESPACE__ . '\gravity_forms_button' );

/**
 * Fluent Booking in the tokens of the theme (assets/css/blocks/fluent-booking--calendar.css). Every calendar of the
 * plugin, from the shortcode [fluent_booking] or from its block fluent-booking/calendar, which renders that shortcode,
 * passes do_shortcode_tag: the stylesheet loads here (a block theme renders the content before wp_head, so it lands in
 * the head), and the dark theme of the plugin becomes its light one. Its dark rules write fixed colors such as white
 * day numbers, which would sit on the surface of the card; the token set of the site decides light or dark instead.
 * Without Fluent Booking the shortcode never renders.
 *
 * @param mixed  $output Output of the shortcode; another filter may have returned something else.
 * @param string $tag    Shortcode name.
 * @return mixed
 */
function fluent_booking_calendar( $output, $tag ) {
	if ( 'fluent_booking' !== $tag ) {
		return $output;
	}
	remove_filter( 'fluent_booking/public_event_vars', __NAMESPACE__ . '\fluent_booking_title_tag' );
	if ( ! is_string( $output ) ) {
		return $output;
	}
	$file = 'assets/css/blocks/fluent-booking--calendar.css';
	wp_enqueue_style( 'leitvia-fluent-booking--calendar', get_theme_file_uri( $file ), array(), wp_get_theme()->get( 'Version' ) );
	wp_style_add_data( 'leitvia-fluent-booking--calendar', 'path', get_theme_file_path( $file ) );
	return str_replace( 'fcal-dark-mode', 'fcal-light-mode', $output );
}
add_filter( 'do_shortcode_tag', __NAMESPACE__ . '\fluent_booking_calendar', 10, 2 );

/**
 * The title of the event in a calendar of Fluent Booking on a page of the site is an h2, so the page keeps one h1, its
 * own title. The plugin takes the level from title_tag of the data it hands its script (h2, h3 or h4) and prints an h1
 * without it. Only while the shortcode renders (fluent_booking_title_level()): the booking pages of the plugin itself
 * have no other title and keep their h1.
 *
 * @param mixed $vars Data of the calendar script.
 * @return mixed
 */
function fluent_booking_title_tag( $vars ) {
	return is_array( $vars ) && empty( $vars['title_tag'] ) ? array( 'title_tag' => 'h2' ) + $vars : $vars;
}

/**
 * Hands the calendar of the shortcode [fluent_booking] the level of its title, see fluent_booking_title_tag();
 * fluent_booking_calendar() takes it back once the shortcode has rendered.
 *
 * @param mixed  $output Short-circuit value of the shortcode, false to render it.
 * @param string $tag    Shortcode name.
 * @return mixed
 */
function fluent_booking_title_level( $output, $tag ) {
	if ( 'fluent_booking' === $tag ) {
		add_filter( 'fluent_booking/public_event_vars', __NAMESPACE__ . '\fluent_booking_title_tag' );
	}
	return $output;
}
add_filter( 'pre_do_shortcode_tag', __NAMESPACE__ . '\fluent_booking_title_level', 10, 2 );

/**
 * The double focus ring of the theme (assets/css/focus.css), one rule for all elements that draw it, on every page
 * and in the editor. Enqueued once the blocks of the template are rendered, so it comes after their styles and holds
 * against block CSS of equal specificity. Printed inline like the block styles (path data).
 */
function enqueue_focus_ring(): void {
	wp_enqueue_style( 'leitvia-focus', get_theme_file_uri( 'assets/css/focus.css' ), array(), wp_get_theme()->get( 'Version' ) );
	wp_style_add_data( 'leitvia-focus', 'path', get_theme_file_path( 'assets/css/focus.css' ) );
}
add_action( 'enqueue_block_assets', __NAMESPACE__ . '\enqueue_focus_ring' );

/**
 * Core preset slugs (base, contrast, spacing 50, large) as aliases of the roles (assets/css/core-presets.css, generated
 * from coreAliases in the contract), so markup written for a default theme keeps the look of its role. In the editor
 * as a stylesheet; on the front end appended to the inline global styles, where the presets it points to live, so the
 * aliases take nothing from the inline budget of the block styles (styles_inline_size_limit).
 */
function enqueue_core_presets(): void {
	if ( ! is_admin() ) {
		return;
	}
	wp_enqueue_style( 'leitvia-core-presets', get_theme_file_uri( 'assets/css/core-presets.css' ), array(), wp_get_theme()->get( 'Version' ) );
	wp_style_add_data( 'leitvia-core-presets', 'path', get_theme_file_path( 'assets/css/core-presets.css' ) );
}
add_action( 'enqueue_block_assets', __NAMESPACE__ . '\enqueue_core_presets' );

/**
 * Rules the editor needs where the theme changes blocks on render (assets/css/editor.css): the inverse ground over a
 * surface class. Only in the admin, so the front end loads nothing of it.
 */
function enqueue_editor_styles(): void {
	if ( ! is_admin() ) {
		return;
	}
	wp_enqueue_style( 'leitvia-editor', get_theme_file_uri( 'assets/css/editor.css' ), array(), wp_get_theme()->get( 'Version' ) );
	wp_style_add_data( 'leitvia-editor', 'path', get_theme_file_path( 'assets/css/editor.css' ) );
}
add_action( 'enqueue_block_assets', __NAMESPACE__ . '\enqueue_editor_styles' );

/**
 * The aliases of enqueue_core_presets() on the front end, after core enqueued the global styles.
 */
function inline_core_presets(): void {
	wp_add_inline_style( 'global-styles', (string) file_get_contents( get_theme_file_path( 'assets/css/core-presets.css' ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\inline_core_presets', 20 );

/**
 * Native elements outside any block (assets/css/elements.css): option lists and element buttons in the outline style.
 * In the editor as a stylesheet; on the front end appended to the inline global styles like the core presets, so it
 * takes nothing from the inline budget of the block styles.
 */
function enqueue_elements(): void {
	if ( ! is_admin() ) {
		return;
	}
	wp_enqueue_style( 'leitvia-elements', get_theme_file_uri( 'assets/css/elements.css' ), array(), wp_get_theme()->get( 'Version' ) );
	wp_style_add_data( 'leitvia-elements', 'path', get_theme_file_path( 'assets/css/elements.css' ) );
}
add_action( 'enqueue_block_assets', __NAMESPACE__ . '\enqueue_elements' );

/**
 * The rules of enqueue_elements() on the front end, after core enqueued the global styles.
 */
function inline_elements(): void {
	wp_add_inline_style( 'global-styles', (string) file_get_contents( get_theme_file_path( 'assets/css/elements.css' ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\inline_elements', 20 );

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
		'core/columns'    => array(
			'overlap'    => __( 'Overlap', 'leitvia' ),
			// Full-width columns whose image covers its cell from edge to edge, see core--columns.css.
			'media-fill' => __( 'Image fills the cell', 'leitvia' ),
		),
		'core/buttons'    => array(
			'header-action' => __( 'Header action', 'leitvia' ),
		),
		'core/paragraph'  => array(
			'badge'     => __( 'Badge', 'leitvia' ),
			'eyebrow'   => __( 'Eyebrow', 'leitvia' ),
			'label'     => __( 'Label', 'leitvia' ),
			'claim'     => __( 'Claim', 'leitvia' ),
			'highlight' => __( 'Highlight', 'leitvia' ),
		),
		'core/quote'      => array(
			'compact' => __( 'Compact', 'leitvia' ),
		),
		// A third above display for page titles and claims, see elements.css.
		'core/heading'    => array(
			'display-xl' => __( 'Display extra large', 'leitvia' ),
		),
		'core/post-title' => array(
			'display-xl' => __( 'Display extra large', 'leitvia' ),
		),
		'core/site-logo'  => array(
			'on-dark'          => __( 'On dark band', 'leitvia' ),
			'large-on-desktop' => __( 'Larger on large screens', 'leitvia' ),
		),
		'core/group'      => array(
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
			// Logo images of one height, see "Logo row" in core--group.css.
			'logos'                 => __( 'Logo row', 'leitvia' ),
		),
		'core/navigation' => array(
			'uppercase'   => __( 'Capitals', 'leitvia' ),
			'normal-case' => __( 'Normal case in the open menu', 'leitvia' ),
		),
		'core/cover'      => array(
			'inverse' => __( 'Inverse', 'leitvia' ),
		),
		// Cut-out illustrations: no media radius and no shadow, see core/image in theme.json.
		'core/image'      => array(
			'illustration' => __( 'Illustration', 'leitvia' ),
			// A screenshot in the frame of a browser window, see core--image.css.
			'screen'       => __( 'Screen', 'leitvia' ),
		),
		// Three to five photos set off and overlapping a little (pattern content-photo-collage), see core--gallery.css.
		'core/gallery'    => array(
			'collage' => __( 'Collage', 'leitvia' ),
		),
		'core/table'      => array(
			'comparison' => __( 'Comparison', 'leitvia' ),
		),
		'core/code'       => array(
			'terminal' => __( 'Terminal', 'leitvia' ),
		),
		'core/list'       => array(
			'divided'       => __( 'Divided', 'leitvia' ),
			'checklist'     => __( 'Checklist', 'leitvia' ),
			'checklist-row' => __( 'Checklist row', 'leitvia' ),
			'download'      => __( 'Download', 'leitvia' ),
		),
		'core/post-terms' => array(
			'badge' => __( 'Badge', 'leitvia' ),
		),
		'core/categories' => array(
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

/**
 * Block bindings source leitvia/site-meta for values that change by themselves. The copyright line of the footer
 * patterns binds its content to the key copyright, so it shows the current year on every request. A footer saved in
 * the Site Editor keeps the binding instead of the year it was saved in. Presentation only: nothing is stored.
 */
function register_site_meta_binding(): void {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}
	register_block_bindings_source(
		'leitvia/site-meta',
		array(
			'label'              => __( 'Site details', 'leitvia' ),
			'get_value_callback' => __NAMESPACE__ . '\site_meta_value',
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\register_site_meta_binding' );

/**
 * Value of a leitvia/site-meta binding, null for an unknown key so the block keeps its saved content. The copyright
 * line is the current year, or the years from since to now, followed by a holder: since (YYYY) and holder come from
 * the binding arguments and from the filter leitvia_copyright, where a plugin adds them from its settings.
 *
 * @param array $args Binding arguments, key names the value; since and holder for the copyright line.
 */
function site_meta_value( array $args ): ?string {
	if ( 'copyright' !== ( $args['key'] ?? '' ) ) {
		return null;
	}
	$copyright = array(
		'since'  => (string) ( $args['since'] ?? '' ),
		'holder' => (string) ( $args['holder'] ?? '' ),
	);
	/**
	 * Filters the start year and the holder of the copyright line in the footer.
	 *
	 * @param array{since: string, holder: string} $copyright since as YYYY or '', holder as plain text or ''.
	 */
	$copyright = (array) apply_filters( 'leitvia_copyright', $copyright );
	$year      = wp_date( 'Y' );
	$since     = (string) ( $copyright['since'] ?? '' );
	$years     = preg_match( '/^\d{4}$/', $since ) && $since < $year ? $since . '–' . $year : $year;
	$holder    = trim( (string) ( $copyright['holder'] ?? '' ) );
	return '© ' . $years . ( '' !== $holder ? ' ' . esc_html( $holder ) : '' );
}

/**
 * Block bindings source leitvia/term-image: the url of an image block inside a term template becomes the image of the
 * term (term meta thumbnail_id, as WooCommerce stores the image of a product category). Without an image the block
 * keeps no src and core drops it, so the tile shows name and description only.
 */
function register_term_image_binding(): void {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}
	register_block_bindings_source(
		'leitvia/term-image',
		array(
			'label'              => __( 'Term image', 'leitvia' ),
			'get_value_callback' => __NAMESPACE__ . '\term_image_value',
			'uses_context'       => array( 'termId' ),
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\register_term_image_binding' );

/**
 * URL of the term image in the size of the block, null without a term or an image.
 *
 * @param array     $args      Binding arguments, unused.
 * @param \WP_Block $block     Image block.
 * @param string    $attribute Bound attribute.
 */
function term_image_value( array $args, \WP_Block $block, string $attribute ): ?string {
	$image = 'url' === $attribute ? (int) get_term_meta( (int) ( $block->context['termId'] ?? 0 ), 'thumbnail_id', true ) : 0;
	$url   = $image ? wp_get_attachment_image_url( $image, (string) ( $block->attributes['sizeSlug'] ?? 'large' ) ) : false;
	return $url ? $url : null;
}

/**
 * Width and height for an image bound to leitvia/term-image, from the attachment in the size of the block (CLS).
 *
 * @param string    $html     Block HTML.
 * @param array     $block    Parsed block.
 * @param \WP_Block $instance Block instance with the term context.
 */
function term_image_size( string $html, array $block, \WP_Block $instance ): string {
	if ( 'leitvia/term-image' !== ( $block['attrs']['metadata']['bindings']['url']['source'] ?? '' ) ) {
		return $html;
	}
	$image = (int) get_term_meta( (int) ( $instance->context['termId'] ?? 0 ), 'thumbnail_id', true );
	$size  = $image ? wp_get_attachment_image_src( $image, (string) ( $block['attrs']['sizeSlug'] ?? 'large' ) ) : false;
	$tags  = new \WP_HTML_Tag_Processor( $html );
	if ( $size && $tags->next_tag( 'img' ) && null === $tags->get_attribute( 'width' ) ) {
		$tags->set_attribute( 'width', (string) $size[1] );
		$tags->set_attribute( 'height', (string) $size[2] );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', __NAMESPACE__ . '\term_image_size', 10, 3 );

/**
 * Block bindings source leitvia/query-archive: the url of a button inside a query becomes the archive of what the
 * query lists, so "More from this category" follows the category or tag chosen in the filters of the query
 * (patterns/teaser-posts-trio.php, teaser-posts-row.php). Presentation only: nothing is stored. A url of its own
 * replaces the binding in the editor and through the abilities of Leitvia Studio.
 */
function register_query_archive_binding(): void {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}
	register_block_bindings_source(
		'leitvia/query-archive',
		array(
			'label'              => __( 'Archive of the query', 'leitvia' ),
			'get_value_callback' => __NAMESPACE__ . '\query_archive_value',
			'uses_context'       => array( 'query', 'postId' ),
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\register_query_archive_binding' );

/**
 * Address of the archive of the first term in the filters of the query (taxQuery); else the url the button saved, for
 * a query without a term whose list has no archive of its own; else the archive of its post type, for posts the posts
 * page or the home page. The filter leitvia_query_archive_url may name another target, such as the page of the place
 * whose events the query lists. Null outside a query, so the block keeps its saved url.
 *
 * @param array     $args      Binding arguments, unused.
 * @param \WP_Block $block     Button block inside a query.
 * @param string    $attribute Bound attribute.
 */
function query_archive_value( array $args, \WP_Block $block, string $attribute ): ?string {
	$query = $block->context['query'] ?? null;
	if ( 'url' !== $attribute || ! is_array( $query ) ) {
		return null;
	}
	$link    = null;
	$filters = (array) ( $query['taxQuery'] ?? array() );
	// Newer editors keep the chosen terms under include (and the left out ones under exclude).
	$filters = is_array( $filters['include'] ?? null ) ? $filters['include'] : $filters;
	foreach ( $filters as $taxonomy => $terms ) {
		$term = is_array( $terms ) && $terms ? get_term( (int) reset( $terms ), (string) $taxonomy ) : null;
		$term = $term instanceof \WP_Term ? get_term_link( $term ) : '';
		if ( is_string( $term ) && '' !== $term ) {
			$link = $term;
			break;
		}
	}
	if ( null === $link ) {
		$tags = new \WP_HTML_Tag_Processor( (string) ( $block->parsed_block['innerHTML'] ?? '' ) );
		$href = $tags->next_tag( 'a' ) ? $tags->get_attribute( 'href' ) : null;
		$type = get_post_type_archive_link( (string) ( $query['postType'] ?? 'post' ) );
		$link = is_string( $href ) && '' !== $href ? $href : ( $type ? $type : null );
	}
	/**
	 * Filters the target of a button bound to leitvia/query-archive, for lists the term and post type archives do not
	 * describe, such as the events of one place.
	 *
	 * @param string|null $link  Address, null to keep the saved url of the block.
	 * @param array       $query Query attribute of the query around the button.
	 * @param \WP_Block   $block Button block.
	 */
	$link = apply_filters( 'leitvia_query_archive_url', $link, $query, $block );
	return is_string( $link ) && '' !== $link ? $link : null;
}

/**
 * Makes the outer element of a block keyboard focusable, so wide content can be scrolled with the arrow keys
 * in every browser (WCAG 2.1.1). An existing tabindex is kept.
 *
 * @param string $html       Block HTML.
 * @param string $tag        Outer tag name.
 * @param string $class_name Outer class name.
 */
function add_scroll_region( string $html, string $tag, string $class_name ): string {
	$tags = new \WP_HTML_Tag_Processor( $html );
	if ( ! $tags->next_tag(
		array(
			'tag_name'   => $tag,
			'class_name' => $class_name,
		)
	) ) {
		return $html;
	}
	if ( null === $tags->get_attribute( 'tabindex' ) ) {
		$tags->set_attribute( 'tabindex', '0' );
	}
	return $tags->get_updated_html();
}

/**
 * Table blocks scroll sideways when their columns do not fit, see core--table.css. A captioned figure is named by
 * its figcaption already; role="region" is not allowed on a figure with a caption (ARIA in HTML), so none is added.
 *
 * @param string $html Block HTML.
 */
function table_scroll_region( string $html ): string {
	return add_scroll_region( $html, 'figure', 'wp-block-table' );
}
add_filter( 'render_block_core/table', __NAMESPACE__ . '\table_scroll_region' );

/**
 * Comparison tables align figures to the end, text to the start: a column after the first whose body cells (not the
 * footer) are all numbers or prices (a short word before, a currency, percent or short unit after, "/ month" and the
 * like; empty cells and dashes do not count) gets the class is-figure on each of its cells, head and footer too, see
 * core--table.css.
 * Columns with words ("Up to 5", "Unlimited") stay at the start. A table with merged cells is left as it is.
 *
 * @param string $html Block HTML.
 */
function table_figure_columns( string $html ): string {
	if ( ! str_contains( $html, 'is-style-comparison' ) || str_contains( $html, 'colspan' ) ) {
		return $html;
	}
	$figures = array();
	// The body decides; the footer may sum up in words ("On request") and follows the column.
	preg_match_all( '#<tbody\b.*?</tbody>#is', $html, $sections );
	foreach ( $sections[0] as $section ) {
		preg_match_all( '#<tr\b[^>]*>(.*?)</tr>#is', $section, $rows );
		foreach ( $rows[1] as $row ) {
			preg_match_all( '#<t[hd]\b[^>]*>(.*?)</t[hd]>#is', $row, $cells );
			foreach ( $cells[1] as $column => $cell ) {
				$text = trim( (string) preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $cell ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
				if ( 0 === $column || preg_match( '/^[\-\x{2013}\x{2014}]?$/u', $text ) ) {
					continue;
				}
				$figure             = 1 === preg_match( '/^(?:\p{L}{1,4}\.? )?[+\-\x{2212}~<>\p{Sc}]* ?\d[\d.,\x{2009}\x{202F} ]*(?: ?(?:\p{Sc}|%|\p{L}{1,4}\.?))?(?: ?\/ ?\p{L}{1,8}\.?)?$/u', $text );
				$figures[ $column ] = ( $figures[ $column ] ?? true ) && $figure;
			}
		}
	}
	$figures = array_filter( $figures );
	if ( ! $figures ) {
		return $html;
	}
	$tags   = new \WP_HTML_Tag_Processor( $html );
	$column = -1;
	while ( $tags->next_tag() ) {
		$name = $tags->get_tag();
		if ( 'TR' === $name && ! $tags->is_tag_closer() ) {
			$column = -1;
		} elseif ( in_array( $name, array( 'TH', 'TD' ), true ) && ! $tags->is_tag_closer() ) {
			++$column;
			if ( isset( $figures[ $column ] ) ) {
				$tags->add_class( 'is-figure' );
			}
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/table', __NAMESPACE__ . '\table_figure_columns' );

/**
 * Only the terminal style scrolls sideways, see core--code.css; plain code blocks wrap.
 *
 * @param string $html Block HTML.
 */
function code_scroll_region( string $html ): string {
	return add_scroll_region( $html, 'pre', 'is-style-terminal' );
}
add_filter( 'render_block_core/code', __NAMESPACE__ . '\code_scroll_region' );

/**
 * A heading that is one link and nothing else, such as the title of a service in a row or a cross link, gets the
 * class leitvia-link-title: on dark pages and bands it reads in the text color without underline and shows the accent
 * and the underline on hover and focus (dark-page.css, core--group.css). It is a link of its own, not a link inside
 * running text, so color alone need not mark it (WCAG 1.4.1); a heading with a link inside its words keeps the
 * underline.
 *
 * @param string $html Block HTML.
 */
function link_title( string $html ): string {
	if ( ! preg_match( '#^\s*<h[1-6]\b[^>]*>\s*<a\b[^>]*>(?:(?!</a>).)*</a>\s*</h[1-6]>\s*$#s', $html ) ) {
		return $html;
	}
	$tags = new \WP_HTML_Tag_Processor( $html );
	$tags->next_tag();
	$tags->add_class( 'leitvia-link-title' );
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/heading', __NAMESPACE__ . '\link_title' );

/**
 * A link whose text is an e-mail address or a URL breaks after @ and / and before a dot when it does not fit, not in
 * the middle of a word: a <wbr> at each of these places, the text stays the same for reading, copying and screen
 * readers. Large type on a phone ("hello@" over "example.com") needs it most. Hyphens stay off in these links
 * (elements.css), a hyphen would change the address. Runs once per text block, a second run finds no plain address.
 *
 * @param string $html Block HTML.
 */
function address_breaks( string $html ): string {
	if ( ! str_contains( $html, '</a>' ) ) {
		return $html;
	}
	return (string) preg_replace_callback(
		'#(<a\b[^>]*>)([^<\s]+)(</a>)#i',
		static function ( array $link ): string {
			if ( ! preg_match( '#^(?:[^@]+@[^@]+\.\w{2,}|(?:https?://|www\.)\S+\.\S+)$#i', $link[2] ) ) {
				return $link[0];
			}
			$text = (string) preg_replace( '#(?<=[^.])\.(?=[^.])#', '<wbr>.', $link[2] );
			return $link[1] . preg_replace( '#(@|/+)(?=.)#', '$1<wbr>', $text ) . $link[3];
		},
		$html
	);
}
add_filter( 'render_block_core/paragraph', __NAMESPACE__ . '\address_breaks' );
add_filter( 'render_block_core/heading', __NAMESPACE__ . '\address_breaks' );
add_filter( 'render_block_core/list-item', __NAMESPACE__ . '\address_breaks' );
add_filter( 'render_block_core/button', __NAMESPACE__ . '\address_breaks' );

/**
 * Every search block is a search landmark. Several on one page (header, documentation sidebar, 404, shop) need
 * different names, so the landmark takes the label of the block's field, which the theme patterns set per place
 * (lint rule search-landmark-name). A name set in another way is kept.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function search_landmark_name( string $html, array $block ): string {
	$tags = new \WP_HTML_Tag_Processor( $html );
	if ( ! $tags->next_tag( array( 'class_name' => 'wp-block-search' ) ) || null !== $tags->get_attribute( 'aria-label' ) ) {
		return $html;
	}
	$label = trim( wp_strip_all_tags( (string) ( $block['attrs']['label'] ?? '' ) ) );
	$tags->set_attribute( 'aria-label', '' !== $label ? $label : __( 'Search', 'leitvia' ) );
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/search', __NAMESPACE__ . '\search_landmark_name', 10, 2 );

/**
 * A featured image without a link of its own stands next to the post title in every template and post card of the
 * theme, and the title already names the post. An alt text that only repeats the title would be read twice, so it
 * becomes empty and the image decorative. Any other alt text stays.
 *
 * @param string    $html     Block HTML.
 * @param array     $block    Parsed block.
 * @param \WP_Block $instance Block instance with the post context.
 */
function featured_image_alt( string $html, array $block, \WP_Block $instance ): string {
	$post = (int) ( $instance->context['postId'] ?? 0 );
	$tags = new \WP_HTML_Tag_Processor( $html );
	if ( ! empty( $block['attrs']['isLink'] ) || ! $post || ! $tags->next_tag( 'img' ) ) {
		return $html;
	}
	$alt    = trim( (string) $tags->get_attribute( 'alt' ) );
	$titles = array( trim( get_post_field( 'post_title', $post ) ), trim( html_entity_decode( wp_strip_all_tags( get_the_title( $post ) ), ENT_QUOTES ) ) );
	if ( '' === $alt || ! in_array( $alt, $titles, true ) ) {
		return $html;
	}
	$tags->set_attribute( 'alt', '' );
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/post-featured-image', __NAMESPACE__ . '\featured_image_alt', 10, 3 );

/**
 * On the page of its own post the featured image is left out when the content starts with the same image (an image,
 * cover or media and text block, or classic content with that attachment first), as imported posts often do; the
 * photo would stand twice in a row. Cards of a query loop keep it.
 *
 * @param string    $html     Block HTML.
 * @param array     $block    Parsed block.
 * @param \WP_Block $instance Block instance with the post context.
 */
function featured_image_duplicate( string $html, array $block, \WP_Block $instance ): string {
	$post = (int) ( $instance->context['postId'] ?? 0 );
	if ( ! $post || '' === $html || post_template_depth() || ! is_singular() || get_queried_object_id() !== $post ) {
		return $html;
	}
	$thumb = (int) get_post_thumbnail_id( $post );
	return $thumb && first_content_image( (string) get_post_field( 'post_content', $post ) ) === $thumb ? '' : $html;
}
add_filter( 'render_block_core/post-featured-image', __NAMESPACE__ . '\featured_image_duplicate', 5, 3 );

/**
 * State of a featured image that moves below the first block of the content (featured_image_place() after_first): its
 * finished HTML, and whether the content of the post renders right now and its first block is still to come.
 *
 * @param array{html?: string, armed?: bool}|null $set Values to change, null to read.
 * @return array{html: string, armed: bool}
 */
function featured_image_state( ?array $set = null ): array {
	static $state = array(
		'html'  => '',
		'armed' => false,
	);
	$state        = null === $set ? $state : $set + $state;
	return $state;
}

/**
 * On the page of its own post the featured image of the template stands where featured_image_place() says: top keeps
 * it, hidden renders nothing, after_first keeps the finished figure at the width of the text for the end of the first
 * block of the content (featured_image_after_first()). Cards of a query loop keep theirs. Runs after the alt text and
 * the caption.
 *
 * @param string    $html     Block HTML.
 * @param array     $block    Parsed block.
 * @param \WP_Block $instance Block instance with the post context.
 */
function featured_image_placed( string $html, array $block, \WP_Block $instance ): string {
	$post = (int) ( $instance->context['postId'] ?? 0 );
	if ( '' === $html || ! $post || post_template_depth() || ! is_singular() || get_queried_object_id() !== $post ) {
		return $html;
	}
	$place = featured_image_place( $post );
	$tags  = new \WP_HTML_Tag_Processor( $html );
	if ( 'after_first' === $place && $tags->next_tag() ) {
		$tags->remove_class( 'alignwide' );
		$tags->remove_class( 'alignfull' );
	}
	// Every render of the template starts anew: a render without the content block (a check of Studio) leaves nothing.
	featured_image_state( array( 'html' => 'after_first' === $place ? $tags->get_updated_html() : '' ) );
	return 'top' === $place ? $html : '';
}
add_filter( 'render_block_core/post-featured-image', __NAMESPACE__ . '\featured_image_placed', 20, 3 );

/**
 * Marks the first block of the content for a featured image that waits (featured_image_state()): the post content
 * block arms it, the next block at the top level of the content gets the mark, which featured_image_after() reads.
 * Classic content (a block without name) is no first block; the image then stands before the content. Runs on
 * render_block_data.
 *
 * @param array      $parsed Parsed block.
 * @param array      $source Block before the filters.
 * @param mixed|null $parent_block Block around it, null at the top level.
 */
function featured_image_after_first( array $parsed, array $source = array(), $parent_block = null ): array {
	$state = featured_image_state();
	if ( 'core/post-content' === ( $parsed['blockName'] ?? '' ) ) {
		featured_image_state( array( 'armed' => '' !== $state['html'] ) );
	} elseif ( $state['armed'] && null === $parent_block && ( null !== $parsed['blockName'] || '' !== trim( (string) $parsed['innerHTML'] ) ) ) {
		featured_image_state( array( 'armed' => false ) );
		$parsed['leitviaFeaturedAfter'] = null !== $parsed['blockName'];
	}
	return $parsed;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\featured_image_after_first', 10, 3 );

/**
 * The featured image that waits follows the block with the mark of featured_image_after_first(). Runs on render_block.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function featured_image_after( string $html, array $block ): string {
	if ( empty( $block['leitviaFeaturedAfter'] ) ) {
		return $html;
	}
	$image = featured_image_state()['html'];
	featured_image_state( array( 'html' => '' ) );
	return $html . $image;
}
add_filter( 'render_block', __NAMESPACE__ . '\featured_image_after', 10, 2 );

/**
 * The content of the post directly below its title: the block before the post content block is the title, a group
 * with the title (the header of page-article) or a featured image that does not show there (none, hidden or
 * after_first). Then content_after_title() takes the top padding from a first full-width section on the page ground,
 * which the image used to bridge (140 px at 1440 px with the padding xxl): its text follows the H1 at the block gap.
 * The post content block arms the mark, the next block at the top level of the content gets it. Runs on
 * render_block_data.
 *
 * @param array      $parsed       Parsed block.
 * @param array      $source       Block before the filters.
 * @param mixed|null $parent_block Block around it, null at the top level.
 */
function content_after_title_data( array $parsed, array $source = array(), $parent_block = null ): array {
	static $armed = false;
	if ( 'core/post-content' === ( $parsed['blockName'] ?? '' ) ) {
		$before = array();
		foreach ( $parent_block instanceof \WP_Block ? $parent_block->parsed_block['innerBlocks'] : array() as $sibling ) {
			if ( 'core/post-content' === $sibling['blockName'] ) {
				break;
			}
			$before = $sibling['blockName'] ? $sibling : $before;
		}
		$post  = (int) get_queried_object_id();
		$image = 'core/post-featured-image' === ( $before['blockName'] ?? '' );
		$title = 'core/post-title' === ( $before['blockName'] ?? '' ) || ( 'core/group' === ( $before['blockName'] ?? '' ) && in_array( 'core/post-title', block_names( $before['innerBlocks'] ), true ) );
		$armed = is_singular() && $post && ( $title || ( $image && ( ! has_post_thumbnail( $post ) || 'top' !== featured_image_place( $post ) ) ) );
	} elseif ( $armed && null === $parent_block && ! in_array( $parsed['blockName'] ?? null, array( null, 'core/pattern' ), true ) ) {
		// A Pattern block renders its content at the top level as well: its first block takes the mark.
		$armed                       = false;
		$parsed['leitviaAfterTitle'] = true;
	}
	return $parsed;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\content_after_title_data', 10, 3 );

/**
 * A full-width group with the mark of content_after_title_data() on the page ground (no background or surface, not
 * Inverse, not on a dark page, where surface is a light band) drops its top padding, an inline style of the group.
 * Runs on render_block.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function content_after_title( string $html, array $block ): string {
	$attrs = $block['attrs'] ?? array();
	$band  = ! in_array( $attrs['backgroundColor'] ?? 'surface', array( 'surface' ), true ) || ! empty( $attrs['gradient'] ) || ! empty( $attrs['style']['color']['background'] ) || ! empty( $attrs['style']['color']['gradient'] )
		|| str_contains( (string) ( $attrs['className'] ?? '' ), 'is-style-inverse' );
	if ( empty( $block['leitviaAfterTitle'] ) || 'core/group' !== $block['blockName'] || 'full' !== ( $attrs['align'] ?? '' ) || $band || is_dark_page() ) {
		return $html;
	}
	$tags = new \WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag() ) {
		$style = trim( (string) preg_replace( '/(^|;)\s*padding-top:[^;]*;?/', '$1', (string) $tags->get_attribute( 'style' ) ), '; ' );
		'' === $style ? $tags->remove_attribute( 'style' ) : $tags->set_attribute( 'style', $style );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block', __NAMESPACE__ . '\content_after_title', 10, 2 );

/**
 * A featured image that found no first block (empty or classic content) stands before the content. Runs on
 * render_block_core/post-content.
 *
 * @param string $html Block HTML.
 */
function featured_image_before_content( string $html ): string {
	$image = featured_image_state()['html'];
	featured_image_state(
		array(
			'html'  => '',
			'armed' => false,
		)
	);
	return $image . $html;
}
add_filter( 'render_block_core/post-content', __NAMESPACE__ . '\featured_image_before_content' );

/**
 * The call of a static card (paragraph leitvia-card-cta with a link, the last line of a teaser) may be short, up to
 * three words such as Read more: like core/read-more with the post title, its link takes the heading of the card before
 * it as hidden text for screen readers, so every link of a row names its target (WCAG 2.4.4) and the visible text
 * starts the name (2.5.3). A longer link, one that names the heading already, or one with hidden text or an aria-label
 * of its own stays as it is.
 * Runs on the innermost group with a heading before the call; outer groups find the call done.
 *
 * @param string $html Block HTML.
 */
function card_cta_target( string $html ): string {
	if ( ! str_contains( $html, 'leitvia-card-cta' ) || ! preg_match( '#<h[2-6]\b#', $html ) ) {
		return $html;
	}
	return (string) preg_replace_callback(
		'#(<p\b[^>]*\bclass="[^"]*\bleitvia-card-cta\b[^"]*"[^>]*>\s*<a\b(?![^>]*\baria-label=)[^>]*>)(.*?)(</a>)#s',
		static function ( array $call ) use ( $html ): string {
			if ( str_contains( $call[2][0], 'screen-reader-text' ) || ! preg_match_all( '#<h[2-6]\b[^>]*>(.*?)</h[2-6]>#s', substr( $html, 0, $call[0][1] ), $headings ) ) {
				return $call[0][0];
			}
			$heading = trim( wp_strip_all_tags( end( $headings[1] ) ) );
			$text    = html_entity_decode( wp_strip_all_tags( $call[2][0] ), ENT_QUOTES );
			// A call of four words and more names its target itself ("Learn more about planning").
			if ( '' === $heading || count( preg_split( '/\s+/u', trim( $text ) ) ) > 3 || false !== mb_stripos( $text, html_entity_decode( $heading, ENT_QUOTES ) ) ) {
				return $call[0][0];
			}
			return $call[1][0] . $call[2][0] . '<span class="screen-reader-text">: ' . $heading . '</span>' . $call[3][0];
		},
		$html,
		-1,
		$count,
		PREG_OFFSET_CAPTURE
	);
}
add_filter( 'render_block_core/group', __NAMESPACE__ . '\card_cta_target' );

/**
 * Attachment ID of the image the content starts with, 0 when it starts with anything else.
 *
 * @param string $content Post content.
 */
function first_content_image( string $content ): int {
	foreach ( parse_blocks( $content ) as $first ) {
		$name = (string) $first['blockName'];
		if ( '' === $name && '' === trim( $first['innerHTML'] ) ) {
			continue;
		}
		$keys = array(
			'core/image'      => 'id',
			'core/cover'      => 'id',
			'core/media-text' => 'mediaId',
		);
		if ( isset( $keys[ $name ] ) ) {
			return (int) ( $first['attrs'][ $keys[ $name ] ] ?? 0 );
		}
		// Classic content: the first element is an image (in a link, paragraph or caption shortcode) of the library.
		if ( '' === $name && preg_match( '#^\s*(?:\[caption[^\]]*\]\s*)?(?:<(?:p|a|figure|div)\b[^>]*>\s*)*<img\b[^>]*\bwp-image-(\d+)\b#i', $first['innerHTML'], $match ) ) {
			return (int) $match[1];
		}
		return 0;
	}
	return 0;
}

/**
 * The featured image of the post a page shows (single, page and their templates) takes the caption of its image in
 * the media library as figcaption, such as a photo credit; core prints none. Cards and lists of a query loop stay
 * without, there the image only leads to the post.
 *
 * @param string    $html     Block HTML.
 * @param array     $block    Parsed block.
 * @param \WP_Block $instance Block instance with the post context.
 */
function featured_image_caption( string $html, array $block, \WP_Block $instance ): string {
	$post = (int) ( $instance->context['postId'] ?? 0 );
	if ( ! $post || post_template_depth() || ! is_singular() || get_queried_object_id() !== $post || ! str_ends_with( rtrim( $html ), '</figure>' ) ) {
		return $html;
	}
	$caption = trim( (string) wp_get_attachment_caption( (int) get_post_thumbnail_id( $post ) ) );
	if ( '' === $caption ) {
		return $html;
	}
	return substr( rtrim( $html ), 0, -9 ) . '<figcaption class="wp-element-caption">' . wp_kses_post( $caption ) . '</figcaption></figure>';
}
add_filter( 'render_block_core/post-featured-image', __NAMESPACE__ . '\featured_image_caption', 10, 3 );

/**
 * Number of query loops (core/post-template) rendering right now. The post template hands its blocks only postId and
 * postType, not the queryId of the query, so the blocks of a card cannot tell from their context that they are in one.
 *
 * @param int $step 1 when a post template starts, -1 when it is done, 0 to read.
 */
function post_template_depth( int $step = 0 ): int {
	static $depth = 0;
	$depth        = max( 0, $depth + $step );
	return $depth;
}
/**
 * A query loop starts: counts one more for post_template_depth(). Runs on render_block_data.
 *
 * @param array $parsed Parsed block.
 */
function post_template_enter( array $parsed ): array {
	if ( 'core/post-template' === ( $parsed['blockName'] ?? '' ) ) {
		post_template_depth( 1 );
	}
	return $parsed;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\post_template_enter' );

/**
 * A query loop is done: counts one less for post_template_depth(). Runs on render_block_core/post-template.
 *
 * @param string $html Block HTML.
 */
function post_template_leave( string $html ): string {
	post_template_depth( -1 );
	return $html;
}
add_filter( 'render_block_core/post-template', __NAMESPACE__ . '\post_template_leave' );

/**
 * The Chips style of the categories block (patterns/hidden-page-category-chips.php) starts with a link to all posts,
 * marked as the current page on the posts index; core marks the current category (current-cat, aria-current). With a
 * static front page and no posts page there is no index to link to, and the list starts with the categories.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function category_chips_all( string $html, array $block ): string {
	if ( ! in_array( 'is-style-chips', explode( ' ', $block['attrs']['className'] ?? '' ), true ) ) {
		return $html;
	}
	// The block lists the terms of another taxonomy (patterns/content-term-chips.php): then "All" leads to the archive of
	// its post type, if that type has one.
	$taxonomy = (string) ( $block['attrs']['taxonomy'] ?? 'category' );
	if ( 'category' === $taxonomy ) {
		$page    = (int) get_option( 'page_for_posts' );
		$url     = $page ? get_permalink( $page ) : ( 'posts' === get_option( 'show_on_front' ) ? home_url( '/' ) : '' );
		$current = is_home();
	} else {
		$type    = (string) ( get_taxonomy( $taxonomy )->object_type[0] ?? '' );
		$url     = '' === $type ? '' : (string) get_post_type_archive_link( $type );
		$current = '' !== $type && is_post_type_archive( $type );
	}
	$item = ! $url ? '' : sprintf(
		'<li class="cat-item"><a href="%1$s"%2$s>%3$s</a></li>',
		esc_url( $url ),
		$current ? ' aria-current="page"' : '',
		esc_html_x( 'All', 'all post categories', 'leitvia' )
	);
	// A site with dozens of categories would fill the screen with chips before the first post: from thirteen on, the
	// row keeps the twelve with the most posts and the current one, the rest stay reachable on the posts themselves.
	if ( substr_count( $html, '<li' ) > 12 && ! str_contains( $html, 'class="children"' ) ) {
		$terms = get_terms(
			array(
				'taxonomy' => $taxonomy,
				'orderby'  => 'count',
				'order'    => 'DESC',
				'number'   => 12,
				'fields'   => 'ids',
			)
		);
		$keep  = is_array( $terms ) ? array_map( 'intval', $terms ) : array();
		$html  = preg_replace_callback(
			'#<li class="cat-item cat-item-(\d+)(?: [^"]*)?">.*?</li>#s',
			fn( array $li ): string => in_array( (int) $li[1], $keep, true ) || str_contains( $li[0], 'current-cat' ) ? $li[0] : '',
			$html
		);
	}
	if ( '' === $item ) {
		return $html;
	}
	return preg_replace_callback( '/<ul\b[^>]*>/', fn( array $ul ): string => $ul[0] . $item, $html, 1 );
}
add_filter( 'render_block_core/categories', __NAMESPACE__ . '\category_chips_all', 10, 2 );

/**
 * The category line above the title of a post (post-terms with the class leitvia-primary-term) names one category, not
 * all of them: a post in twenty categories would print twenty links over its headline. It is the primary category that
 * Yoast SEO or Rank Math stores (primary_category()) or, without one, the first. The tag list below the text stays complete.
 *
 * @param string         $html     Block HTML.
 * @param array          $block    Parsed block.
 * @param \WP_Block|null $instance Block instance, its context names the post.
 */
function primary_term_only( string $html, array $block, $instance = null ): string {
	$classes = explode( ' ', $block['attrs']['className'] ?? '' );
	$post_id = $instance instanceof \WP_Block ? (int) ( $instance->context['postId'] ?? 0 ) : 0;
	$terms   = in_array( 'leitvia-primary-term', $classes, true ) && $post_id ? get_the_terms( $post_id, $block['attrs']['term'] ?? 'category' ) : false;
	if ( ! is_array( $terms ) || count( $terms ) < 2 ) {
		return $html;
	}
	$primary = primary_category( $post_id );
	$term    = null;
	foreach ( $terms as $candidate ) {
		$term ??= $candidate;
		if ( $candidate->term_id === $primary ) {
			$term = $candidate;
			break;
		}
	}
	$link = get_term_link( $term );
	if ( is_wp_error( $link ) || ! preg_match( '~<a\b[^>]*\shref="' . preg_quote( esc_url( $link ), '~' ) . '"[^>]*>.*?</a>~s', $html, $anchor ) || ! preg_match( '~^(<[^>]+>).*(</[a-z0-9]+>)\s*$~s', $html, $wrap ) ) {
		return $html;
	}
	return $wrap[1] . $anchor[0] . $wrap[2];
}
add_filter( 'render_block_core/post-terms', __NAMESPACE__ . '\primary_term_only', 10, 3 );

/**
 * The featured image above the text of a post (post-featured-image with the class leitvia-post-image, template single)
 * takes the aspect ratio of post_details(); auto shows the image in its own ratio.
 *
 * @param array $parsed Parsed block.
 */
function post_image_ratio( array $parsed ): array {
	if ( 'core/post-featured-image' !== $parsed['blockName'] || ! in_array( 'leitvia-post-image', explode( ' ', $parsed['attrs']['className'] ?? '' ), true ) ) {
		return $parsed;
	}
	$ratio = post_details()['image_ratio'];
	if ( 'auto' === $ratio ) {
		unset( $parsed['attrs']['aspectRatio'] );
	} else {
		$parsed['attrs']['aspectRatio'] = $ratio;
	}
	return $parsed;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\post_image_ratio' );

/**
 * A sticky post on the first page of the posts index is told apart from the rest: the category line of its card
 * (post-terms with the class leitvia-primary-term) starts with "Featured". On later pages, where it stands in its
 * chronological place, and everywhere else nothing is added.
 *
 * @param string         $html     Block HTML.
 * @param array          $block    Parsed block.
 * @param \WP_Block|null $instance Block instance, its context names the post.
 */
function sticky_label( string $html, array $block, $instance = null ): string {
	$post_id = $instance instanceof \WP_Block ? (int) ( $instance->context['postId'] ?? 0 ) : 0;
	if ( ! $post_id || ! is_home() || is_paged() || ! is_sticky( $post_id ) || ! in_array( 'leitvia-primary-term', explode( ' ', $block['attrs']['className'] ?? '' ), true ) ) {
		return $html;
	}
	return preg_replace( '#^(<[^>]+>)#', '$1<span class="wp-block-post-terms__prefix">' . esc_html__( 'Featured', 'leitvia' ) . ' · </span>', $html, 1 ) ?? $html;
}
add_filter( 'render_block_core/post-terms', __NAMESPACE__ . '\sticky_label', 11, 3 );

/**
 * The lead under the title of a post (post-excerpt with the class leitvia-own-excerpt) only shows an excerpt the author
 * wrote. WordPress otherwise cuts one from the text, and the same words would stand right below in the content. A lead
 * is short: an excerpt of more than two sentences, or one whose text the post repeats near its start (a summary
 * copied from the first paragraph), stays out of it and keeps serving search results and cards.
 *
 * @param string         $html     Block HTML.
 * @param array          $block    Parsed block.
 * @param \WP_Block|null $instance Block instance, its context names the post.
 */
function own_excerpt_only( string $html, array $block, $instance = null ): string {
	if ( ! in_array( 'leitvia-own-excerpt', explode( ' ', $block['attrs']['className'] ?? '' ), true ) ) {
		return $html;
	}
	$post_id = $instance instanceof \WP_Block ? (int) ( $instance->context['postId'] ?? 0 ) : 0;
	if ( ! $post_id || ! has_excerpt( $post_id ) ) {
		return '';
	}
	$plain   = static fn( string $text ): string => trim( (string) preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
	$excerpt = $plain( (string) get_post_field( 'post_excerpt', $post_id ) );
	// ponytail: a sentence ends with . ! ? or … before a space and a capital letter, not after a single letter, so
	// "z. B. Server" and "Nr. 5" do not count; a longer abbreviation before a capitalized noun does. A list of
	// abbreviations if it bites.
	$sentences = preg_match_all( '/(?<!^\p{L}|[\s.(]\p{L})[.!?…](?=\s+\p{Lu})/u', $excerpt ) + 1;
	$start     = mb_substr( $plain( (string) get_post_field( 'post_content', $post_id ) ), 0, 600 );
	return $sentences > 2 || ( '' !== $excerpt && str_contains( $start, mb_substr( $excerpt, 0, 120 ) ) ) ? '' : $html;
}
add_filter( 'render_block_core/post-excerpt', __NAMESPACE__ . '\own_excerpt_only', 10, 3 );

/**
 * Namespace of the related posts query below a single post, see patterns/hidden-page-related-posts.php.
 */
const RELATED_POSTS = 'leitvia/related-posts';

/**
 * Namespace of the query of patterns/teaser-related-news.php.
 */
const RELATED_NEWS = 'leitvia/related-news';

/**
 * The related posts query takes the categories of the current post, or its primary category or its tags by
 * post_details(); core leaves the post itself out (excludeCurrent). Without such terms it lists the latest other posts. The related news query is marked, so related_news_vars() finds
 * it. Both changes go into the query context of the blocks inside the query, not into its attribute: core builds that
 * context from the attributes of a query inside another block (the group of patterns/teaser-related-news.php) before
 * render_block_data runs on it, so a changed attribute never reached the post template there.
 *
 * @param array          $context Context of a block inside the query.
 * @param array          $parsed  Parsed block.
 * @param \WP_Block|null $outer   Parent block, the query.
 */
function related_query_context( array $context, array $parsed, $outer = null ): array {
	if ( ! $outer instanceof \WP_Block || 'core/query' !== $outer->name || ! is_array( $context['query'] ?? null ) ) {
		return $context;
	}
	$namespace = $outer->attributes['namespace'] ?? '';
	if ( RELATED_NEWS === $namespace ) {
		$context['query']['leitviaRelatedNews'] = true;
	} elseif ( RELATED_POSTS === $namespace ) {
		$post  = (int) get_the_ID();
		$by    = post_details()['related_by'];
		$first = wp_get_post_categories( $post );
		$terms = match ( $by ) {
			'tags'    => wp_get_post_tags( $post, array( 'fields' => 'ids' ) ),
			'primary' => array_slice( array_filter( array( primary_category( $post ) ) ) + $first, 0, 1 ),
			default   => $first,
		};
		if ( $terms ) {
			$context['query']['taxQuery'] = array( ( 'tags' === $by ? 'post_tag' : 'category' ) => array_map( 'intval', (array) $terms ) );
		}
	}
	return $context;
}
add_filter( 'render_block_context', __NAMESPACE__ . '\related_query_context', 10, 3 );

/**
 * The related news query lists posts with any of the terms of the current page or post: the filter
 * leitvia_related_terms names them (a plugin reads them from the page), else the categories of a post. When no other
 * post has one of them, the filter leitvia_related_fallback may name the posts to list instead (a plugin picks the
 * posts that point to the page); without those it lists the latest posts. Core leaves the current post out
 * (excludeCurrent).
 *
 * @param array     $query Query vars.
 * @param \WP_Block $block Post template block.
 */
function related_news_vars( array $query, $block ): array {
	if ( empty( $block->context['query']['leitviaRelatedNews'] ) ) {
		return $query;
	}
	$post = (int) get_queried_object_id();
	/**
	 * Filters the terms related news looks for, by taxonomy: array( 'category' => array( 3 ), 'post_tag' => array( 7 ) ).
	 *
	 * @param array<string, int[]> $terms Terms by taxonomy, the categories of a post by default.
	 * @param int                  $post  ID of the current page or post.
	 */
	$terms = (array) apply_filters( 'leitvia_related_terms', 'post' === get_post_type( $post ) ? array( 'category' => wp_get_post_categories( $post ) ) : array(), $post );
	$tax   = array( 'relation' => 'OR' );
	foreach ( $terms as $taxonomy => $ids ) {
		$ids = array_filter( array_map( 'intval', (array) $ids ) );
		if ( $ids && taxonomy_exists( (string) $taxonomy ) ) {
			$tax[] = array(
				'taxonomy' => (string) $taxonomy,
				'terms'    => $ids,
			);
		}
	}
	$found = count( $tax ) > 1 && get_posts(
		array(
			'post_type'      => 'post',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'post__not_in'   => array( $post ),
			'tax_query'      => $tax, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- One small query per related news section.
		)
	);
	if ( $found ) {
		$query['tax_query'] = $tax; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- See above.
		return $query;
	}
	/**
	 * Filters the posts related news lists when no post has one of the terms, newest first; none lists the latest posts.
	 *
	 * @param int[] $posts Post IDs, none by default.
	 * @param int   $post  ID of the current page or post.
	 */
	$fallback = array_diff( array_filter( array_map( 'intval', (array) apply_filters( 'leitvia_related_fallback', array(), $post ) ) ), array( $post ) );
	if ( $fallback ) {
		$query['post__in'] = array_values( $fallback );
	}
	return $query;
}
add_filter( 'query_loop_block_query_vars', __NAMESPACE__ . '\related_news_vars', 10, 2 );

/**
 * The section of patterns/teaser-related-news.php (class leitvia-related-news) is left out with its heading while its
 * query finds no post: core renders no post template then. A section whose query has a text for no results
 * (core/query-no-results) stays, so that text shows.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function related_news_empty( string $html, array $block ): string {
	return in_array( 'leitvia-related-news', explode( ' ', $block['attrs']['className'] ?? '' ), true ) && ! str_contains( $html, 'wp-block-post-template' ) && ! in_array( 'core/query-no-results', block_names( $block['innerBlocks'] ?? array() ), true ) ? '' : $html;
}
add_filter( 'render_block_core/group', __NAMESPACE__ . '\related_news_empty', 10, 2 );

/**
 * Class of the Cookie settings link of the footer patterns.
 */
const CONSENT_LINK_CLASS = 'leitvia-consent-link';

/**
 * The Cookie settings link of the footers leads where a plugin that keeps consent says: the filter leitvia_consent_link
 * returns the attributes of the link (href and any others, such as aria-haspopup). Without an answer the site has no
 * consent settings, and the item is left out, so the footer shows no dead link.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function consent_link( string $html, array $block ): string {
	if ( ! in_array( CONSENT_LINK_CLASS, explode( ' ', $block['attrs']['className'] ?? '' ), true ) ) {
		return $html;
	}
	/**
	 * Filters the attributes of the Cookie settings link in the footer: array( 'href' => …, 'aria-haspopup' => 'dialog' ).
	 * An empty array or no href leaves the link out.
	 *
	 * @param array<string, string> $attributes Attributes of the link.
	 */
	$attributes = (array) apply_filters( 'leitvia_consent_link', array() );
	if ( empty( $attributes['href'] ) ) {
		return '';
	}
	$tags = new \WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag( 'a' ) ) {
		foreach ( $attributes as $name => $value ) {
			$tags->set_attribute( (string) $name, 'href' === $name ? esc_url_raw( (string) $value ) : (string) $value );
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/navigation-link', __NAMESPACE__ . '\consent_link', 10, 2 );

/**
 * Start-aligned content in right-to-left languages. Templates and patterns align their constrained content to the
 * start edge ("justifyContent":"left", contract layout), and core writes that as a physical margin-left: 0 !important
 * on the children, so in RTL the column would stay on the left. On an RTL site the theme reads "left" as the start
 * edge and hands core "right". Flex layouts already justify with flex-start and stay as they are.
 *
 * @param array $block Parsed block.
 */
function rtl_start_justification( array $block ): array {
	$layout = $block['attrs']['layout'] ?? null;
	if ( ! is_rtl() || ! is_array( $layout ) || 'constrained' !== ( $layout['type'] ?? '' ) || 'left' !== ( $layout['justifyContent'] ?? '' ) ) {
		return $block;
	}
	$block['attrs']['layout']['justifyContent'] = 'right';
	return $block;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\rtl_start_justification' );

/**
 * Inverse wins over a surface or surface-alt ground. Patterns set "backgroundColor":"surface" (stages) or
 * "surface-alt" (tinted sections), and core writes that as a preset
 * class with !important, so a group switched to the Inverse style later (in the editor, or by an agent through
 * className) kept the light ground under the light text of the style. On render the theme drops the ground class of
 * an inverse group, so the style sets ground and text together, as on every other band.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function inverse_over_surface( string $html, array $block ): string {
	if ( ! in_array( $block['attrs']['backgroundColor'] ?? '', array( 'surface', 'surface-alt' ), true ) || ! in_array( 'is-style-inverse', explode( ' ', (string) ( $block['attrs']['className'] ?? '' ) ), true ) ) {
		return $html;
	}
	$tags = new \WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag() ) {
		$tags->remove_class( 'has-' . $block['attrs']['backgroundColor'] . '-background-color' );
		$tags->remove_class( 'has-background' );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/group', __NAMESPACE__ . '\inverse_over_surface', 10, 2 );

/**
 * Grids of four columns wrap 4, 2, 1, never three and one. Core fills a grid with columnCount and minimumColumnWidth
 * with as many columns of that width as fit, so four cards of 17rem stood three and one at 1024 px. Core puts the
 * minimum width into min(width, 100%); the theme hands it a width that switches: below zero where four columns fit
 * (core then takes its quarter), half the grid where two fit, the whole grid below that. The factor 999 makes each
 * switch a step. Only on the front end; the editor computes its grids itself.
 *
 * @param array $block Parsed block.
 */
function grid_four_two_one( array $block ): array {
	$layout = $block['attrs']['layout'] ?? null;
	if ( ! is_array( $layout ) || 'grid' !== ( $layout['type'] ?? '' ) || 4 !== (int) ( $layout['columnCount'] ?? 0 ) || empty( $layout['minimumColumnWidth'] ) ) {
		return $block;
	}
	$gap = $block['attrs']['style']['spacing']['blockGap'] ?? 'var(--wp--style--block-gap)';
	$gap = (string) ( is_array( $gap ) ? ( $gap['left'] ?? reset( $gap ) ) : $gap );
	$gap = '0' === $gap ? '0px' : preg_replace( '/^var:preset\|spacing\|([a-z0-9-]+)$/', 'var(--wp--preset--spacing--$1)', $gap );
	$min = (string) $layout['minimumColumnWidth'];

	$block['attrs']['layout']['minimumColumnWidth'] = "max(min((100% - $gap) / 2, (4 * $min + 3 * $gap - 100%) * 999), min(100%, (2 * $min + $gap - 100%) * 999))";
	return $block;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\grid_four_two_one' );

/**
 * Whether the page shows in the dark scheme: a page with the template page-dark or page-landing-dark while the palette
 * (theme, style variation or token set) is light, its surface lighter than its ink. A dark palette is dark already, so
 * the templates then look like their light twins.
 */
function is_dark_page(): bool {
	if ( ! is_singular() || ! str_ends_with( (string) get_page_template_slug(), '-dark' ) ) {
		return false;
	}
	$palette = (array) wp_get_global_settings( array( 'color', 'palette' ) );
	$colors  = array_column( array_merge( (array) ( $palette['theme'] ?? array() ), (array) ( $palette['custom'] ?? array() ) ), 'color', 'slug' );
	// Relative luminance of a hex color, 1 when it is no hex color (a light palette is the default).
	$luminance = static function ( $hex ): float {
		if ( ! is_string( $hex ) || ! preg_match( '/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $hex, $m ) ) {
			return 1.0;
		}
		$hex = 3 === strlen( $m[1] ) ? preg_replace( '/(.)/', '$1$1', $m[1] ) : $m[1];
		$sum = 0.0;
		foreach ( array( 0.2126, 0.7152, 0.0722 ) as $i => $weight ) {
			$c    = hexdec( substr( (string) $hex, 2 * $i, 2 ) ) / 255;
			$sum += $weight * ( $c <= 0.04045 ? $c / 12.92 : ( ( $c + 0.055 ) / 1.055 ) ** 2.4 );
		}
		return $sum;
	};
	return $luminance( $colors['surface'] ?? null ) > $luminance( $colors['ink'] ?? '#000000' );
}

/**
 * Marks a dark page with the body class leitvia-dark-page, and a dark twin also with the class of its light template
 * (page-template-page-landing), so the rules of the landing page apply to page-landing-dark as well.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function dark_page_class( array $classes ): array {
	$slug = (string) get_page_template_slug();
	if ( is_singular() && str_ends_with( $slug, '-dark' ) ) {
		$classes[] = 'page-template-' . sanitize_html_class( substr( $slug, 0, -5 ) );
	}
	if ( is_dark_page() ) {
		$classes[] = 'leitvia-dark-page';
	}
	return $classes;
}
add_filter( 'body_class', __NAMESPACE__ . '\dark_page_class' );

/**
 * The scheme of the dark page (assets/css/dark-page.css), appended to the inline global styles of that page only.
 */
function inline_dark_page(): void {
	if ( is_dark_page() ) {
		wp_add_inline_style( 'global-styles', (string) file_get_contents( get_theme_file_path( 'assets/css/dark-page.css' ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.
	}
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\inline_dark_page', 20 );

/**
 * Drops a list of posts with its heading while there is no post to show: the related posts query, and every post
 * teaser (leitvia/teaser-* with a query) as a whole section, so no heading and button stand above an empty grid. A
 * teaser is found by the patternName the editor and Studio put on its root block, or as a Pattern block in a
 * template. Teasers without a query (cards, tiles, services) stay as they are, so does a list whose query has a text
 * for no results (core/query-no-results): core shows that text in place of the posts.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function hide_empty_post_lists( string $html, array $block ): string {
	if ( 'core/pattern' === $block['blockName'] ) {
		$slug    = (string) ( $block['attrs']['slug'] ?? '' );
		$pattern = str_starts_with( $slug, 'leitvia/teaser-' ) ? \WP_Block_Patterns_Registry::get_instance()->get_registered( $slug ) : null;
		$list    = $pattern && str_contains( (string) $pattern['content'], '<!-- wp:query ' ) && ! str_contains( (string) $pattern['content'], '<!-- wp:query-no-results' );
	} else {
		$name = $block['attrs']['metadata']['patternName'] ?? '';
		$list = ( 'core/query' === $block['blockName'] && RELATED_POSTS === ( $block['attrs']['namespace'] ?? '' ) )
			|| ( is_string( $name ) && str_starts_with( $name, 'leitvia/teaser-' ) && in_array( 'core/query', block_names( array( $block ) ), true ) );
		$list = $list && ! in_array( 'core/query-no-results', block_names( array( $block ) ), true );
	}
	return $list && ! str_contains( $html, 'wp-block-post-template' ) ? '' : $html;
}
add_filter( 'render_block', __NAMESPACE__ . '\hide_empty_post_lists', 10, 2 );

/**
 * The documentation sidebar marks its page list with this class, see patterns/hidden-page-docs-sidebar.php.
 */
const DOCS_PAGES_CLASS = 'leitvia-docs-pages';

/**
 * On the documentation template the sidebar's page list shows the current documentation section: the topmost
 * ancestor page first, then its child pages, instead of every page of the site. Other page lists and a parent page
 * set in the editor are left alone.
 *
 * @param string|null $html  Markup from an earlier filter, null to render normally.
 * @param array       $block Parsed block.
 */
function docs_section_pages( ?string $html, array $block ): ?string {
	if ( null !== $html
		|| 'core/page-list' !== $block['blockName']
		|| ! empty( $block['attrs']['parentPageID'] )
		|| ! in_array( DOCS_PAGES_CLASS, explode( ' ', $block['attrs']['className'] ?? '' ), true )
		|| ! is_page_template( 'page-docs' ) ) {
		return $html;
	}
	$page      = get_queried_object_id();
	$ancestors = get_post_ancestors( $page );
	$root      = $ancestors ? (int) end( $ancestors ) : $page;

	$block['attrs']['parentPageID'] = $root;
	$children                       = render_block( $block );

	$current = $root === $page;
	$item    = sprintf(
		'<li class="wp-block-pages-list__item%1$s"><a class="wp-block-pages-list__item__link" href="%2$s"%3$s>%4$s</a></li>',
		$current ? ' current-menu-item' : '',
		esc_url( get_permalink( $root ) ),
		$current ? ' aria-current="page"' : '',
		esc_html( get_the_title( $root ) )
	);
	if ( '' === trim( (string) $children ) ) {
		return '<ul class="wp-block-page-list ' . DOCS_PAGES_CLASS . '">' . $item . '</ul>';
	}
	return preg_replace_callback( '/<ul\b[^>]*>/', fn( array $ul ): string => $ul[0] . $item, $children, 1 );
}
add_filter( 'pre_render_block', __NAMESPACE__ . '\docs_section_pages', 10, 2 );

/**
 * A page list inside a navigation gives its pages to the list of the navigation. Core keeps its own <ul>, so the header
 * of a site without a menu, where core falls back to a page list, had a list directly in a list (WCAG 1.3.1).
 *
 * @param string    $html     Rendered block.
 * @param array     $block    Parsed block.
 * @param \WP_Block $instance Block instance; every child of a navigation has the context showSubmenuIcon.
 */
function page_list_items_in_navigation( string $html, array $block, \WP_Block $instance ): string {
	if ( ! array_key_exists( 'showSubmenuIcon', $instance->context ) ) {
		return $html;
	}
	return preg_replace( '#^\s*<ul\b[^>]*>(.*)</ul>\s*$#s', '$1', $html ) ?? $html;
}
add_filter( 'render_block_core/page-list', __NAMESPACE__ . '\page_list_items_in_navigation', 10, 3 );

/**
 * Entry that leads to the page of a submenu parent, see submenu_parent_link().
 *
 * @param string $url     Address of the parent.
 * @param string $label   Label of the parent, safe markup as core printed it.
 * @param bool   $current Whether the parent is the current page.
 */
function submenu_parent_item( string $url, string $label, bool $current ): string {
	return sprintf(
		'<li class="wp-block-navigation-item wp-block-navigation-link"><a class="wp-block-navigation-item__content" href="%s"%s><span class="wp-block-navigation-item__label">%s</span></a></li>',
		esc_url( $url ),
		$current ? ' aria-current="page"' : '',
		$label
	);
}

/**
 * Where submenus open on click (submenuVisibility click, as in the header patterns), core prints the parent as a button
 * and drops its link: the page of the parent could not be reached with pointer or keyboard. The page becomes the first
 * entry of its own submenu, under the label of the parent. It lies in the closed submenu, so the menu bar gains no tab
 * stop, and screen readers hear the button first and the link once the submenu is open. Parents without an address of
 * their own (none, or an anchor) stay as they are.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 */
function submenu_parent_link( string $html, array $block ): string {
	$url = trim( (string) ( $block['attrs']['url'] ?? '' ) );
	if ( '' === $url || '#' === $url[0] || ! preg_match( '#^\s*<li\b[^>]*\bclass="([^"]*\bopen-on-click\b[^"]*)"#', $html, $item ) ) {
		return $html;
	}
	$entry = submenu_parent_item( $url, wp_kses_post( (string) ( $block['attrs']['label'] ?? '' ) ), str_contains( $item[1], 'current-menu-item' ) );
	return preg_replace_callback( '#<ul\b[^>]*\bwp-block-navigation__submenu-container\b[^>]*>#', static fn( array $open ): string => $open[0] . $entry, $html, 1 ) ?? $html;
}
add_filter( 'render_block_core/navigation-submenu', __NAMESPACE__ . '\submenu_parent_link', 10, 2 );

/**
 * The same for a page list in a navigation, the fallback of a site without a menu: a page with child pages is a button
 * there too. The markup of core names no ID, so the page is found by its title among the pages that have children.
 * ponytail: two parent pages with the same title stay without the entry; match by position if that ever matters.
 *
 * @param string $html Rendered block.
 */
function page_list_parent_links( string $html ): string {
	if ( ! str_contains( $html, 'open-on-click' ) ) {
		return $html;
	}
	$pages   = get_pages();
	$parents = array_flip( wp_list_pluck( $pages, 'post_parent' ) );
	$links   = array();
	foreach ( $pages as $page ) {
		if ( isset( $parents[ $page->ID ] ) ) {
			// The title as core prints it in the list: the stored one, without the filter the_title.
			$title           = wp_kses_post( $page->post_title );
			$links[ $title ] = isset( $links[ $title ] ) ? '' : (string) get_permalink( $page );
		}
	}
	return preg_replace_callback(
		'#<li class="wp-block-pages-list__item([^"]*)"[^>]*><button\b[^>]*>(.*?)</button><span\b[^>]*>.*?</span><ul class="wp-block-navigation__submenu-container">#s',
		static fn( array $item ): string => $item[0] . ( empty( $links[ $item[2] ] ) ? '' : submenu_parent_item( $links[ $item[2] ], $item[2], str_contains( $item[1], 'current-menu-item' ) ) ),
		$html
	) ?? $html;
}
add_filter( 'render_block_core/page-list', __NAMESPACE__ . '\page_list_parent_links' );

/**
 * Polylang translates posts and pages but not template parts. While Polylang shows a language other than its default
 * one, the template part <slug>-<language> (for example header-de) stands in for <slug>, if the theme or the Site
 * Editor has one. Without Polylang nothing changes.
 *
 * @param array $block Parsed block.
 */
function translated_template_part( array $block ): array {
	if ( 'core/template-part' !== $block['blockName'] || empty( $block['attrs']['slug'] ) || ! function_exists( 'pll_current_language' ) ) {
		return $block;
	}
	$language = pll_current_language();
	if ( ! $language || pll_default_language() === $language ) {
		return $block;
	}
	$slug = $block['attrs']['slug'] . '-' . $language;
	if ( get_block_template( ( $block['attrs']['theme'] ?? get_stylesheet() ) . '//' . $slug, 'wp_template_part' ) ) {
		$block['attrs']['slug'] = $slug;
	}
	return $block;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\translated_template_part' );

/**
 * Core starts the Breadcrumbs block with home_url( '/' ), the start page of the default language. On a page in another
 * language the first crumb leads to the start page of that language instead, as Polylang (pll_home_url) or WPML and
 * plugins that answer its filter wpml_home_url name it. Without such a plugin nothing changes.
 *
 * @param array $items Breadcrumb items, each with label and url.
 */
function translated_breadcrumb_home( array $items ): array {
	// Polylang filters home_url() for calls from theme files, so here it would already name the start page of the
	// current language. The item core built is the start page of the default language: compare with that one.
	if ( function_exists( 'pll_home_url' ) && function_exists( 'pll_default_language' ) ) {
		$default = pll_home_url( (string) pll_default_language() );
		$current = pll_home_url();
	} else {
		$default = home_url( '/' );
		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- the filter of WPML, answered by WPML and compatible plugins.
		$current = apply_filters( 'wpml_home_url', $default );
	}
	if ( ! empty( $items[0]['url'] ) && untrailingslashit( $items[0]['url'] ) === untrailingslashit( $default ) ) {
		$items[0]['url'] = $current;
	}
	return $items;
}
add_filter( 'block_core_breadcrumbs_items', __NAMESPACE__ . '\translated_breadcrumb_home' );

/**
 * Soft hyphens help a heading on the page and nowhere else: in the title of the document, in feeds and in breadcrumbs
 * they end up in search results, bookmarks and readers as stray characters or broken words. Headings hyphenate by
 * themselves (core--group.css), so nobody needs to set them; titles that still carry some lose them here.
 *
 * @param mixed $text Title or label.
 * @return mixed
 */
function without_soft_hyphens( $text ) {
	return is_string( $text ) ? str_replace( array( '&shy;', '&#173;', '&#xAD;', '&#xad;', "\u{AD}" ), '', $text ) : $text;
}
add_filter( 'document_title', __NAMESPACE__ . '\without_soft_hyphens' );
add_filter( 'the_title_rss', __NAMESPACE__ . '\without_soft_hyphens' );

/**
 * The public post type whose entries a request lists without an archive of its own (has_archive off): WordPress shows
 * such a list as the posts index, so heading and document title would read "Latest writing" or stay empty. Null on
 * every other request.
 */
function listed_post_type(): ?\WP_Post_Type {
	$type = is_home() ? get_query_var( 'post_type' ) : '';
	if ( ! is_string( $type ) || '' === $type || 'post' === $type ) {
		return null;
	}
	$object = get_post_type_object( $type );
	return $object && $object->public && '' !== (string) $object->labels->name ? $object : null;
}

/**
 * The title of the document of such a list is the name of the post type.
 *
 * @param array<string, string> $parts Parts of the title.
 * @return array<string, string>
 */
function listed_post_type_title( array $parts ): array {
	$object = listed_post_type();
	if ( $object ) {
		$parts['title'] = $object->labels->name;
	}
	return $parts;
}
add_filter( 'document_title_parts', __NAMESPACE__ . '\listed_post_type_title' );

/**
 * Breadcrumb labels without soft hyphens, see without_soft_hyphens().
 *
 * @param array $items Breadcrumb items, each with label and url.
 */
function plain_breadcrumbs( array $items ): array {
	foreach ( $items as $index => $item ) {
		if ( is_array( $item ) && isset( $item['label'] ) ) {
			$items[ $index ]['label'] = without_soft_hyphens( $item['label'] );
		}
	}
	return $items;
}
add_filter( 'block_core_breadcrumbs_items', __NAMESPACE__ . '\plain_breadcrumbs' );

/**
 * A posts page named like the category of a post ("News" and the category News) gives two neighbouring crumbs with the
 * same label. One goes: the earlier one stays (it leads to the posts page), unless the later one is the current page.
 *
 * @param array $items Breadcrumb items, each with label and url.
 */
function distinct_breadcrumbs( array $items ): array {
	$last = count( $items ) - 1;
	for ( $i = $last; $i > 0; $i-- ) {
		if ( isset( $items[ $i ]['label'], $items[ $i - 1 ]['label'] ) && 0 === strcasecmp( trim( wp_strip_all_tags( $items[ $i ]['label'] ) ), trim( wp_strip_all_tags( $items[ $i - 1 ]['label'] ) ) ) ) {
			unset( $items[ $i === $last ? $i - 1 : $i ] );
		}
	}
	return array_values( $items );
}
add_filter( 'block_core_breadcrumbs_items', __NAMESPACE__ . '\distinct_breadcrumbs', 20 );

/**
 * Pattern images point to fixed files in assets/images/. The block editor's markup for core/image and core/cover
 * carries no width and height attributes, so the browser cannot reserve the space before the file arrives and the page
 * shifts (CLS). This adds the file's intrinsic size to such images on render; the saved markup stays canonical.
 * Images that already carry a width, and images from anywhere else (the media library sizes its own), are left alone.
 *
 * @param string $html Block HTML.
 */
function theme_image_size( string $html ): string {
	static $sizes = array();
	$tags         = new \WP_HTML_Tag_Processor( $html );
	$base         = get_theme_file_uri( 'assets/images/' );
	// Content saved with a path relative to the site root (/wp-content/themes/...) counts as well.
	$root = (string) wp_parse_url( $base, PHP_URL_PATH );
	while ( $tags->next_tag( 'img' ) ) {
		$src = (string) $tags->get_attribute( 'src' );
		if ( null !== $tags->get_attribute( 'width' ) || ! ( str_starts_with( $src, $base ) || str_starts_with( $src, $root ) ) ) {
			continue;
		}
		$file = basename( (string) wp_parse_url( $src, PHP_URL_PATH ) );
		if ( ! array_key_exists( $file, $sizes ) ) {
			$path = get_theme_file_path( 'assets/images/' . $file );
			if ( ! is_readable( $path ) ) {
				$sizes[ $file ] = false;
			} elseif ( str_ends_with( $file, '.svg' ) ) {
				// An SVG has no pixel size for wp_getimagesize(); the drawings of the theme state theirs on the root element.
				$sizes[ $file ] = preg_match( '/<svg[^>]*?\swidth="(\d+)"[^>]*?\sheight="(\d+)"/', (string) file_get_contents( $path ), $size ) ? array( (int) $size[1], (int) $size[2] ) : false; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.
			} else {
				$sizes[ $file ] = wp_getimagesize( $path );
			}
		}
		if ( $sizes[ $file ] ) {
			$tags->set_attribute( 'width', (string) $sizes[ $file ][0] );
			$tags->set_attribute( 'height', (string) $sizes[ $file ][1] );
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', __NAMESPACE__ . '\theme_image_size' );
add_filter( 'render_block_core/cover', __NAMESPACE__ . '\theme_image_size' );

/**
 * An image block with a fixed height but no aspect ratio (common after a migration: width and height in pixels from the
 * old page) stretched its image: core sets the height inline, max-width shrinks the width on smaller screens, and
 * without object-fit the picture is squeezed. The height then comes from the image itself (height: auto), so it keeps
 * its proportions at every width. With an aspect ratio the block crops (object-fit: cover) and stays as core renders
 * it. Done on render, because a stylesheet cannot beat the inline height without !important; the saved markup stays
 * as it is, and Leitvia Studio warns about such blocks when they are written (leitvia_image_fixed_height).
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function image_height_from_file( string $html, array $block ): string {
	if ( empty( $block['attrs']['height'] ) || ! empty( $block['attrs']['aspectRatio'] ) ) {
		return $html;
	}
	$tags = new \WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag( 'img' ) ) {
		$style = (string) preg_replace( '/(^|;)\s*height\s*:[^;]*/i', '$1height:auto', (string) $tags->get_attribute( 'style' ), -1, $count );
		if ( $count ) {
			$tags->set_attribute( 'style', $style );
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', __NAMESPACE__ . '\image_height_from_file', 10, 2 );

/**
 * The lightbox of core ("Enlarge on click", theme.json settings.blocks.core/image.lightbox) is on for every image
 * that links nowhere. Core brings the dialog, focus handling, Escape, arrow keys and the previous and next buttons
 * inside a gallery. The theme adjusts these things here, the button text below:
 *
 * - Decorative images (empty alt, such as logos and ornaments) stay plain: there is nothing to look at more closely,
 *   and a button "Enlarge" for an image without a description would only be one more tab stop. A gallery decides
 *   for all its images, so they are left alone there, as is an image whose editor set the lightbox explicitly.
 * - Images inside a block of a plugin (a slider, a before and after comparison, an image with hotspots) stay plain
 *   too: that block has its own controls on the image, and a second button there would cover them.
 * - Outside galleries the lightbox is for articles: single posts and other single entries, not pages. Pages are
 *   composed of patterns whose images are part of the layout (overlaps, teasers, heroes); the trigger would change
 *   their stacking and add a tab stop to every card. An image on a page still opens when its editor switches
 *   "Enlarge on click" on.
 * - Gallery images open in full. Core sizes the lightbox like the thumbnail, so a cropped gallery (the default)
 *   showed the crop there too; "contain" makes core measure the uncropped image instead.
 *
 * @param array          $block        Parsed block.
 * @param array          $source       Unused.
 * @param \WP_Block|null $parent_block Parent block.
 */
function lightbox_image( array $block, array $source = array(), $parent_block = null ): array {
	if ( 'core/image' !== $block['blockName'] || isset( $block['attrs']['lightbox'] ) ) {
		return $block;
	}
	$parent = $parent_block instanceof \WP_Block ? (string) $parent_block->name : '';
	if ( 'core/gallery' === $parent ) {
		$block['attrs']['scale'] = 'contain';
	} elseif ( ! is_singular() || is_page() || ( '' !== $parent && ! str_starts_with( $parent, 'core/' ) ) || preg_match( '/<img\b[^>]*\balt=""/', (string) ( $block['innerHTML'] ?? '' ) ) ) {
		$block['attrs']['lightbox'] = array( 'enabled' => false );
	}
	return $block;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\lightbox_image', 10, 3 );

/**
 * The buttons of the lightbox show their text next to the icon ("Close", "Previous", "Next"), so they say what they do
 * without hovering. Core shows icons only; a gallery that saved its own choice of buttons keeps it.
 *
 * @param array          $context      Block context.
 * @param array          $block        Parsed block.
 * @param \WP_Block|null $parent_block Parent block.
 */
function lightbox_button_text( array $context, array $block, $parent_block = null ): array {
	if ( 'core/image' !== $block['blockName'] ) {
		return $context;
	}
	$chosen = $parent_block instanceof \WP_Block && 'core/gallery' === $parent_block->name && isset( $parent_block->parsed_block['attrs']['navigationButtonType'] );
	if ( ! $chosen ) {
		$context['navigationButtonType'] = 'both';
	}
	return $context;
}
add_filter( 'render_block_context', __NAMESPACE__ . '\lightbox_button_text', 10, 3 );

/**
 * The trigger button of core's lightbox gets its name ("Enlarge") only from the Interactivity API in the browser; the
 * server drops an aria-label written into the markup, because it cannot resolve the binding. Until hydration, without
 * JavaScript and in an accessibility check that runs on load, it was a button without a name (axe button-name, WCAG
 * 4.1.2). A visually hidden text gives it that name; once hydrated, the aria-label of core takes over with the same words.
 *
 * @param string $content Rendered block HTML, after core added the lightbox (priority 15).
 */
function lightbox_trigger_label( string $content ): string {
	return (string) preg_replace( '/<button\s+class="lightbox-trigger"[^>]*>/', '$0<span class="screen-reader-text">' . esc_html__( 'Enlarge', 'leitvia' ) . '</span>', $content, 1 );
}
add_filter( 'render_block_core/image', __NAMESPACE__ . '\lightbox_trigger_label', 20 );

/**
 * Pinch zoom in the lightbox of core images (WCAG 1.4.4, 1.4.10), for every lightbox of the site, the scroll gallery
 * of Leitvia Pro included. Core cancels every touchmove on the open overlay (actions.handleTouchMove calls
 * preventDefault), which also cancels the pinch of two fingers, so an enlarged image could not be zoomed on a phone.
 * The overlay is printed without that directive; core--image.css gives it touch-action: pinch-zoom instead, so one
 * finger still does not scroll the page behind it. Swipe to the next image (touchstart, touchend), Escape and the
 * close button stay as core made them.
 */
function lightbox_pinch_zoom(): void {
	if ( ! function_exists( 'block_core_image_print_lightbox_overlay' ) || ! has_action( 'wp_footer', 'block_core_image_print_lightbox_overlay' ) ) {
		return;
	}
	remove_action( 'wp_footer', 'block_core_image_print_lightbox_overlay' );
	ob_start();
	block_core_image_print_lightbox_overlay();
	echo str_replace( 'data-wp-on--touchmove="actions.handleTouchMove"', '', (string) ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup of core, escaped there.
}
add_action( 'wp_footer', __NAMESPACE__ . '\lightbox_pinch_zoom', 9 );

/**
 * Preloads the Latin upright files of the body, heading and button fonts in the active style, in the weight each one
 * uses. The body and headings can be the largest paint. The button font also sets navigation and other interface text,
 * where a late swap changes the line breaks and moves the page (CLS 0.33 on the Plumbline demo with a monospace button
 * font). Every preloaded file delays the first paint on a slow connection, so other weights, italics, Latin Extended
 * and monospace load on demand. The files come from this site; style variations and token sets that change the fonts are resolved through
 * the global settings. Core prints the links (filter wp_preload_resources, wp_head at priority 1).
 *
 * @param array<int, array<string, string>> $resources Resources core preloads.
 * @return array<int, array<string, string>>
 */
function preload_fonts( $resources ): array {
	$resources = (array) $resources;
	$families  = array();
	foreach ( (array) wp_get_global_settings( array( 'typography', 'fontFamilies' ) ) as $origin ) {
		foreach ( (array) $origin as $family ) {
			$families[ $family['slug'] ?? '' ] = $family;
		}
	}
	// A preset without files of its own (body: "Inter, sans-serif") uses the faces of the family of that name, as
	// installed through the Font Library.
	$first_name = static fn( array $family ): string => strtolower( trim( explode( ',', (string) ( $family['fontFamily'] ?? '' ) )[0], " \"'" ) );
	$faces      = array();
	foreach ( $families as $family ) {
		if ( ! empty( $family['fontFace'] ) ) {
			$faces[ $first_name( $family ) ] = $family['fontFace'];
		}
	}
	$urls = array();
	foreach ( array( array( 'typography' ), array( 'elements', 'heading', 'typography' ), array( 'elements', 'button', 'typography' ) ) as $path ) {
		$value  = wp_get_global_styles( array( ...$path, 'fontFamily' ) );
		$weight = wp_get_global_styles( array( ...$path, 'fontWeight' ) );
		$weight = is_numeric( $weight ) ? (int) $weight : 400;
		if ( ! is_string( $value ) || ! preg_match( '/(?:\||--)font-family(?:\||--)([a-z0-9-]+)/', $value, $m ) ) {
			continue;
		}
		foreach ( $families[ $m[1] ]['fontFace'] ?? $faces[ $first_name( $families[ $m[1] ] ?? array() ) ] ?? array() as $face ) {
			$src   = (array) ( $face['src'] ?? array() );
			$first = (string) reset( $src );
			// fontWeight is one weight, or a range ("400 700") for a variable font.
			$range = array_map( 'intval', explode( ' ', (string) ( $face['fontWeight'] ?? '400' ) ) );
			if ( $weight < $range[0] || $weight > end( $range ) ) {
				continue;
			}
			if ( 'normal' !== ( $face['fontStyle'] ?? 'normal' ) || ! str_starts_with( $face['unicodeRange'] ?? 'U+0000', 'U+0000' ) ) {
				continue;
			}
			if ( str_starts_with( $first, 'file:./' ) ) {
				$urls[] = get_theme_file_uri( substr( $first, 7 ) );
			} elseif ( str_starts_with( $first, content_url( '/' ) ) ) {
				// Fonts a plugin adds to a token set, served from this site.
				$urls[] = $first;
			}
		}
	}
	foreach ( array_unique( $urls ) as $url ) {
		$resources[] = array(
			'href'        => $url,
			'as'          => 'font',
			'type'        => 'font/woff2',
			'crossorigin' => 'anonymous',
		);
	}
	return $resources;
}
add_filter( 'wp_preload_resources', __NAMESPACE__ . '\preload_fonts' );

/**
 * Only the first image of the main content loads at once (with fetchpriority high); every later one loads lazily.
 * Core keeps the first three eager, but the templates of Leitvia show at most one large image above the fold on a
 * phone: the featured image of a post or the hero of a page. The two after it are below the fold there and took
 * bandwidth from the largest paint (Lighthouse mobile on the showcase demo: a post with two images further down at
 * 93 instead of 98, LCP 3.2 s instead of 2.3 s). An image a site marks as eager or high priority keeps its choice.
 *
 * @return int
 */
function eager_images(): int {
	return 1;
}
add_filter( 'wp_omit_loading_attr_threshold', __NAMESPACE__ . '\eager_images' );

/**
 * The shop header starter pattern is offered in the inserter only while WooCommerce registers its mini cart block, so a
 * site without WooCommerce never gets a header with blocks it cannot render. It stays registered either way, because the
 * template part header-shop references it.
 */
function hide_shop_header_without_woocommerce(): void {
	$registry = \WP_Block_Patterns_Registry::get_instance();
	$pattern  = $registry->get_registered( 'leitvia/header-shop' );
	if ( ! $pattern || \WP_Block_Type_Registry::get_instance()->is_registered( 'woocommerce/mini-cart' ) ) {
		return;
	}
	$registry->unregister( 'leitvia/header-shop' );
	$registry->register( 'leitvia/header-shop', array_merge( $pattern, array( 'inserter' => false ) ) );
}
add_action( 'init', __NAMESPACE__ . '\hide_shop_header_without_woocommerce', 20 );

/**
 * Block names used anywhere in a list of parsed blocks.
 *
 * @param array $blocks Parsed blocks.
 * @return string[]
 */
function block_names( array $blocks ): array {
	$names = array();
	foreach ( $blocks as $block ) {
		if ( $block['blockName'] ) {
			$names[] = $block['blockName'];
		}
		$names = array_merge( $names, block_names( $block['innerBlocks'] ) );
	}
	return $names;
}

/**
 * The pattern category of the shop patterns, while WooCommerce runs. On init 9, before core registers the theme
 * patterns on init, so the category exists when a pattern names it.
 */
function register_pattern_categories(): void {
	if ( function_exists( 'WC' ) ) {
		register_block_pattern_category( 'leitvia-shop', array( 'label' => __( 'Shop', 'leitvia' ) ) );
	}
}
add_action( 'init', __NAMESPACE__ . '\register_pattern_categories', 9 );

/**
 * The shop patterns (leitvia/shop-*) exist only while WooCommerce runs and every block they use is registered, so the
 * inserter never offers a pattern with missing blocks. The legal information pattern also needs the blocks of Germanized;
 * without them it is gone and the product template, which references it, renders nothing in its place.
 */
function register_shop_patterns(): void {
	$registry = \WP_Block_Patterns_Registry::get_instance();
	$blocks   = \WP_Block_Type_Registry::get_instance();
	$woo      = function_exists( 'WC' );
	foreach ( (array) glob( get_theme_file_path( 'patterns/shop-*.php' ) ) as $file ) {
		$name = 'leitvia/' . basename( $file, '.php' );
		if ( ! $registry->is_registered( $name ) ) {
			continue;
		}
		$used = $woo ? block_names( parse_blocks( $registry->get_registered( $name )['content'] ) ) : array();
		if ( ! $woo || array_filter( $used, fn( string $block ): bool => ! $blocks->is_registered( $block ) ) ) {
			$registry->unregister( $name );
		}
	}
}
add_action( 'init', __NAMESPACE__ . '\register_shop_patterns', 20 );

/**
 * The shop templates are offered only while WooCommerce runs, like the shop patterns. Without it WordPress would list
 * them as custom templates named by their slug, and a template assigned from that list renders WooCommerce blocks that
 * are not registered (WordPress.org theme review, ticket #300777, recommendation 1).
 *
 * @param \WP_Block_Template[] $templates     Templates found.
 * @param array                $query         Query arguments.
 * @param string               $template_type wp_template or wp_template_part.
 * @return \WP_Block_Template[]
 */
function hide_shop_templates_without_woocommerce( array $templates, array $query, string $template_type ): array {
	if ( 'wp_template' !== $template_type || function_exists( 'WC' ) ) {
		return $templates;
	}
	$shop = array( 'archive-product', 'single-product', 'product-search-results', 'order-confirmation', 'page-cart', 'page-checkout' );
	return array_values( array_filter( $templates, fn( \WP_Block_Template $template ): bool => ! in_array( $template->slug, $shop, true ) ) );
}
add_filter( 'get_block_templates', __NAMESPACE__ . '\hide_shop_templates_without_woocommerce', 10, 3 );

/**
 * Upsells as a block: where the product template shows the upsells as a product collection (the pattern
 * leitvia/hidden-page-product-details or the collection woocommerce/product-collection/upsells itself), the classic
 * upsell list that WooCommerce's compatibility layer prints after the last product block leaves, so the upsells stand
 * once, in the grid of the related products. Other templates keep the classic list. Filter
 * woocommerce_blocks_hook_compatibility_additional_data.
 *
 * @param mixed  $data       Hooked functions the layer removes.
 * @param string $class_name Compatibility class asking.
 * @return mixed
 */
function upsells_as_block( $data, $class_name = '' ) {
	global $_wp_current_template_content;
	$template = is_string( $_wp_current_template_content ) ? $_wp_current_template_content : '';
	if ( 'SingleProductTemplateCompatibility' !== $class_name || ! is_array( $data ) || ! preg_match( '#leitvia/hidden-page-product-details|woocommerce/product-collection/upsells#', $template ) ) {
		return $data;
	}
	$data[] = array(
		'hook'     => 'woocommerce_after_single_product_summary',
		'function' => 'woocommerce_upsell_display',
		'priority' => 15,
	);
	return $data;
}
add_filter( 'woocommerce_blocks_hook_compatibility_additional_data', __NAMESPACE__ . '\upsells_as_block', 10, 2 );

/**
 * "Clear" next to the options of a variable product resets the form: an action, so a button instead of WooCommerce's
 * link to "#" (WCAG 4.1.2, a link would announce a page change and Space would not press it). WooCommerce finds it by
 * the class reset_variations; woocommerce--add-to-cart-form.css draws it as a text link. Replaces the markup of the
 * filter woocommerce_reset_variations_link.
 */
function reset_variations_button(): string {
	return '<button type="button" class="reset_variations" aria-label="' . esc_attr__( 'Clear options', 'leitvia' ) . '">' . esc_html__( 'Clear', 'leitvia' ) . '</button>';
}
add_filter( 'woocommerce_reset_variations_link', __NAMESPACE__ . '\reset_variations_button' );

/**
 * Workaround for WooCommerce 11.1 to 11.2.2 (woocommerce/woocommerce#68484, fixed in 11.3.0): on the cart and checkout
 * pages the mini cart renders only a hidden button, yet core still loads its script module woocommerce/mini-cart. Its
 * Interactivity state is missing there, so refreshCartItems() polls undefinedwc/store/v1/cart, a 404 page, again and
 * again with growing retries (404 errors in the console, load on the server). The mini cart is not interactive on these
 * pages, so the module leaves the queue. Remove this once the theme requires WooCommerce 11.3.0 or later; from that
 * version on it does nothing.
 *
 * @param string $html Rendered mini cart block.
 */
function mini_cart_module_off_cart( string $html ): string {
	if ( defined( 'WC_VERSION' ) && version_compare( WC_VERSION, '11.3.0', '<' ) && function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ) ) {
		wp_dequeue_script_module( 'woocommerce/mini-cart' );
	}
	return $html;
}
add_filter( 'render_block_woocommerce/mini-cart', __NAMESPACE__ . '\mini_cart_module_off_cart' );

/**
 * The name of a WooCommerce purchase button has to start with its visible text (WCAG 2.5.3, axe label-content-name-mismatch).
 * WooCommerce sets aria-label to the description of the product ("Add to cart: ...", in translations a sentence that does
 * not start with the button text, or "1 in cart" next to a label about adding). Runs over the blocks that render the
 * loop button (product button, which product collections use, and the product grids of handpicked, new, on sale and the
 * like). A button the block script updates in place loses the label, so its name follows the visible text. Where the
 * label of any other button does not start with the visible text it becomes "visible text: product name"; the name comes from
 * data-product_id or the block context and only for published products. Without a name it is the visible text alone, the
 * title link next to the button names the product. Same idea as the buy link of leitvia/product-compare.
 *
 * @param string         $content  Rendered block.
 * @param array          $block    Parsed block.
 * @param \WP_Block|null $instance Block instance, its context names the product.
 */
function purchase_button_label( string $content, array $block = array(), $instance = null ): string {
	$fallback = $instance instanceof \WP_Block ? (int) ( $instance->context['postId'] ?? 0 ) : 0;
	$html     = new \WP_HTML_Tag_Processor( $content );
	while ( $html->next_tag() ) {
		if ( ! in_array( $html->get_tag(), array( 'A', 'BUTTON' ), true ) || ! ( $html->has_class( 'wc-block-components-product-button__button' ) || $html->has_class( 'add_to_cart_button' ) ) ) {
			continue;
		}
		$label = $html->get_attribute( 'aria-label' );
		if ( ! is_string( $label ) ) {
			continue;
		}
		// The button of the product button block adds in place, and its script changes the text ("1 in cart") but not
		// the label: without a label its name is always the visible text.
		if ( null !== $html->get_attribute( 'data-wp-on--click' ) ) {
			$html->remove_attribute( 'aria-label' );
			continue;
		}
		$id = (int) $html->get_attribute( 'data-product_id' );
		$id = $id > 0 ? $id : $fallback;
		$html->set_bookmark( 'button' );
		$text = '';
		while ( $html->next_token() && ! ( $html->is_tag_closer() && in_array( $html->get_tag(), array( 'A', 'BUTTON' ), true ) ) ) {
			$text .= '#text' === $html->get_token_name() ? $html->get_modifiable_text() : '';
		}
		$html->seek( 'button' );
		$text = trim( (string) preg_replace( '~\s+~', ' ', $text ) );
		if ( '' === $text || str_starts_with( mb_strtolower( $label ), mb_strtolower( $text ) ) ) {
			continue;
		}
		$name = $id && 'publish' === get_post_status( $id ) ? wp_strip_all_tags( get_the_title( $id ) ) : '';
		$html->set_attribute( 'aria-label', '' !== $name ? $text . ': ' . $name : $text );
	}
	return $html->get_updated_html();
}
foreach ( array( 'woocommerce/product-button', 'woocommerce/handpicked-products', 'woocommerce/product-best-sellers', 'woocommerce/product-category', 'woocommerce/product-new', 'woocommerce/product-on-sale', 'woocommerce/product-tag', 'woocommerce/product-top-rated', 'woocommerce/products-by-attribute' ) as $leitvia_button_block ) {
	add_filter( 'render_block_' . $leitvia_button_block, __NAMESPACE__ . '\purchase_button_label', 10, 3 );
}
unset( $leitvia_button_block );

/**
 * The EU notice on the legal guarantee from Germanized as a disclosure from core blocks. Germanized opens it in a popover
 * from a link to the image file, closes it with a link to "#" inside a tooltip, and its full variant is a poster of
 * 1,654 px. Here a details block with a text summary holds the official label (the image of Germanized, served from the
 * site) at 20rem and a text link to the notice on europa.eu: keyboard and screen readers get a native disclosure, no
 * script, no link without a target. The full variant starts open. The note Germanized adds in a mixed cart stays as text,
 * before the disclosure or, in the link variant, as part of its summary. Germanized prints this filter's result in the
 * product block, the cart and checkout blocks, the shortcode [gzd_legal_guarantee] and its global locations; without
 * Germanized the filter never runs. Styles come from core/details and core/image, the theme CSS stays as it is.
 * Presentation only: this and the two functions below change how and where the notice of Germanized shows; they add
 * no shop function, store nothing and decide nothing legal. The text, image and link come from Germanized.
 *
 * @param string $html    Markup from Germanized.
 * @param string $variant full, preview or link.
 * @param string $lang    Language of the label, empty for the language of the request.
 */
function legal_guarantee_notice( $html, $variant = '', $lang = '' ): string {
	if ( ! function_exists( 'wc_gzd_get_legal_guarantee_image_url' ) || ! function_exists( 'wc_gzd_get_legal_guarantee_url' ) ) {
		return (string) $html;
	}
	$html    = (string) $html;
	$summary = __( 'Your legal guarantee rights', 'leitvia' );
	$note    = preg_match( '#class="wc-gzd-legal-guarantee-mixed-cart-notice">(.*?)</p>#s', $html, $match ) ? wp_strip_all_tags( $match[1] ) : '';
	if ( 'link' === $variant && preg_match( '#class="wc-gzd-popover-trigger"[^>]*>(.*?)</a>#s', $html, $match ) && '' !== trim( wp_strip_all_tags( $match[1] ) ) ) {
		$summary = trim( wp_strip_all_tags( $match[1] ) );
	}
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Germanized's filter, so a shop's own alt text applies here too.
	$alt   = apply_filters( 'woocommerce_gzd_legal_guarantee_alt_text', __( 'Your legal guarantee rights: Minimum two-year legal guarantee protection for goods sold in the European Union.', 'leitvia' ), $variant, $lang, '' );
	$open  = 'full' === $variant;
	$block = sprintf(
		'<!-- wp:details {"showContent":%1$s} --><details class="wp-block-details"%2$s><summary>%3$s</summary>'
		. '<!-- wp:image {"width":"20rem","sizeSlug":"full"} --><figure class="wp-block-image size-full is-resized"><img src="%4$s" alt="%5$s" width="1654" height="2339" loading="lazy" decoding="async" style="width:20rem"/></figure><!-- /wp:image -->'
		. '<!-- wp:paragraph --><p><a href="%6$s">%7$s</a></p><!-- /wp:paragraph --></details><!-- /wp:details -->',
		$open ? 'true' : 'false',
		$open ? ' open' : '',
		esc_html( $summary ),
		esc_url( wc_gzd_get_legal_guarantee_image_url( $lang ) ),
		esc_attr( (string) $alt ),
		esc_url( wc_gzd_get_legal_guarantee_url( $lang ) ),
		esc_html__( 'The legal guarantee in the EU, explained on europa.eu', 'leitvia' )
	);
	$note  = ( '' !== $note && 'link' !== $variant ) ? '<p class="wc-gzd-legal-guarantee-mixed-cart-notice">' . esc_html( $note ) . '</p>' : '';
	return '<div class="wc-gzd-legal-guarantee-label leitvia-legal-guarantee">' . $note . do_blocks( $block ) . '</div>';
}
add_filter( 'woocommerce_gzd_legal_guarantee_html', __NAMESPACE__ . '\legal_guarantee_notice', 10, 3 );

/**
 * Germanized prints its global notice for the location "footer" on wp_footer, after the footer of a block theme and so
 * outside every landmark. Its hook goes to leitvia_footer_end instead, which footer_end() fires inside the footer.
 *
 * @param array  $hook     Hook name and priority.
 * @param string $location Location of the notice.
 */
function legal_guarantee_footer_hook( $hook, $location = '' ): array {
	return 'footer' === $location ? array(
		'hook'     => 'leitvia_footer_end',
		'priority' => 10,
	) : (array) $hook;
}
add_filter( 'woocommerce_gzd_legal_guarantee_location_hook', __NAMESPACE__ . '\legal_guarantee_footer_hook', 10, 2 );

/**
 * Fires leitvia_footer_end at the end of every footer template part (tagName footer), inside the contentinfo landmark,
 * so plugins can add legal notes there. Nothing changes while no callback is hooked.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function footer_end( string $html, array $block ): string {
	$end = strrpos( $html, '</footer>' );
	if ( false === $end || 'footer' !== ( $block['attrs']['tagName'] ?? '' ) || ! has_action( 'leitvia_footer_end' ) ) {
		return $html;
	}
	ob_start();
	/**
	 * Fires at the end of every footer template part, inside the contentinfo landmark, so plugins can add legal notes
	 * there. Echo the markup.
	 */
	do_action( 'leitvia_footer_end' );
	return substr_replace( $html, (string) ob_get_clean(), $end, 0 );
}
add_filter( 'render_block_core/template-part', __NAMESPACE__ . '\footer_end', 10, 2 );

/**
 * The header button leaves the header below 600 px, see core--buttons.css. A copy goes to the end of the menu, so the
 * main action stays one tap away on a phone even when its page is not in the navigation. The copy follows the button:
 * its text and address come from the header, nothing is stored twice, and a hand-made overlay part gets it as well.
 * The same for a service bar (group with the class leitvia-service-bar, pattern header-utility): below 600 px it keeps
 * only the first entry on its right, the phone number, so it stays one line (core--group.css). Its whole content goes
 * below the button, so opening hours, mail and the other links stay reachable, without ids that would repeat.
 * The anchor is the last list before the closing tags of the responsive container, in the default and in a custom
 * overlay; core--navigation.css hides the copies while the menu is not open as an overlay.
 *
 * @param string $html Rendered template part.
 */
function header_action_in_overlay( string $html ): string {
	$copy = '';
	if ( preg_match( '#<div class="wp-block-buttons\b[^"]*\bis-style-header-action\b.*?</div>\s*</div>#s', $html, $action ) ) {
		$copy = str_replace( 'is-style-header-action', 'leitvia-overlay-action', $action[0] );
	}
	if ( preg_match( '#<div class="[^"]*\bleitvia-service-bar\b[^>]*>#', $html, $bar, PREG_OFFSET_CAPTURE ) ) {
		// Inner HTML of the bar: count nested divs up to its closing tag.
		$start = $bar[0][1] + strlen( $bar[0][0] );
		$end   = $start;
		$depth = 1;
		while ( $depth > 0 && preg_match( '#<(/?)div\b#', $html, $tag, PREG_OFFSET_CAPTURE, $end ) ) {
			$depth += '' === $tag[1][0] ? 1 : -1;
			$end    = $tag[0][1] + 4;
		}
		if ( 0 === $depth ) {
			$copy .= '<div class="leitvia-overlay-service">' . preg_replace( '# id="[^"]*"#', '', substr( $html, $start, $tag[0][1] - $start ) ) . '</div>';
		}
	}
	if ( '' === $copy ) {
		return $html;
	}
	// Both stay at the bottom of the open menu while it scrolls (leitvia-overlay-end, core--navigation.css).
	$copy = '<div class="leitvia-overlay-end">' . $copy . '</div>';
	return preg_replace_callback( '#^(.*</ul>)(?=(?:\s*</div>){4,}\s*</nav>)#s', fn( array $start ): string => $start[1] . $copy, $html, 1 ) ?? $html;
}
add_filter( 'render_block_core/template-part', __NAMESPACE__ . '\header_action_in_overlay' );

/**
 * Parts of a post split with the page break block (core/nextpage). The post content block appends wp_link_pages()
 * below the text of such a post; instead of the bare numbers it gets a navigation named "Part 2 of 5", the list of all
 * parts with their titles, the current one marked with aria-current and in bold, and large links to the previous and
 * the next part. A part is titled with its first heading, or "Part n" when it has none. Only on a single post or page
 * in the main loop, nothing on posts with one page, in lists or in feeds.
 * Address and title of each part stay as WordPress makes them. The links core built are replaced, not used.
 *
 * Styled with preset classes and the flex layout of core only, so the theme CSS budget stays as it is.
 */
function post_parts(): string {
	global $page, $numpages, $multipage, $pages;
	if ( ! is_singular() || ! in_the_loop() || ! $multipage || $numpages < 2 ) {
		return '';
	}
	$current = min( max( 1, (int) $page ), (int) $numpages );
	$titles  = array();
	for ( $n = 1; $n <= $numpages; $n++ ) {
		$heading = preg_match( '#<h[1-6]\b[^>]*>(.*?)</h[1-6]>#is', (string) ( $pages[ $n - 1 ] ?? '' ), $m ) ? trim( html_entity_decode( wp_strip_all_tags( $m[1] ), ENT_QUOTES ) ) : '';
		/* translators: %d: number of the part. */
		$titles[ $n ] = '' !== $heading ? $heading : sprintf( __( 'Part %d', 'leitvia' ), $n );
	}
	$link = static fn( int $n, string $attr, string $text ): string => str_replace( '<a ', rtrim( '<a ' . $attr ) . ' ', _wp_link_page( $n ) ) . $text . '</a>';
	$id   = wp_unique_id( 'leitvia-post-parts-' );
	$html = '<nav class="leitvia-post-parts" aria-labelledby="' . esc_attr( $id ) . '"><h2 id="' . esc_attr( $id ) . '" class="wp-block-heading has-heading-s-font-size">'
		/* translators: 1: number of the current part, 2: number of parts. */
		. esc_html( sprintf( __( 'Part %1$d of %2$d', 'leitvia' ), $current, $numpages ) ) . '</h2><ol>';
	foreach ( $titles as $n => $title ) {
		$html .= '<li>' . ( $n === $current ? $link( $n, 'aria-current="page"', '<strong>' . esc_html( $title ) . '</strong>' ) : $link( $n, '', esc_html( $title ) ) ) . '</li>';
	}
	$html .= '</ol><p class="is-layout-flex items-justified-space-between has-heading-font-family has-lead-font-size">';
	if ( $current > 1 ) {
		$html .= $link( $current - 1, 'rel="prev"', esc_html__( 'Previous:', 'leitvia' ) . ' ' . esc_html( $titles[ $current - 1 ] ) );
	}
	if ( $current < $numpages ) {
		$html .= $link( $current + 1, 'rel="next"', esc_html__( 'Next:', 'leitvia' ) . ' ' . esc_html( $titles[ $current + 1 ] ) );
	}
	return $html . '</p></nav>';
}
add_filter( 'wp_link_pages', __NAMESPACE__ . '\post_parts' );

/**
 * Core appends the page links only when it finds the page break block in the post (has_block); a classic post split
 * with the <!--nextpage--> tag got none and its further pages could not be reached. Here such a post gets them too,
 * inside the content wrapper like core places them.
 *
 * @param string $html Block HTML.
 */
function classic_post_parts( string $html ): string {
	global $multipage;
	if ( ! $multipage || has_block( 'core/nextpage' ) ) {
		return $html;
	}
	return preg_replace( '#</div>\s*$#', wp_link_pages( array( 'echo' => 0 ) ) . '</div>', $html, 1 ) ?? $html;
}
add_filter( 'render_block_core/post-content', __NAMESPACE__ . '\classic_post_parts' );
