<?php
/**
 * Stylesheets of the theme on the front end and in the editor. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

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
 * Rules of core--group.css and core--navigation.css that match only with a block style or a class of the theme on the
 * page, one file per class: assets/css/variants/<source>.<class>.css. Both sources load on nearly every page, so a page
 * without the class now prints none of its rules (about 9 KB inline in all). The class is looked up in the rendered
 * HTML, so classes that PHP adds on render (header_action_in_overlay()) count as well. A block theme renders the whole
 * template before wp_head, so the rules still print in the head.
 *
 * @return array<string, array{0: string, 1: string}> Path of each file => [ handle of its source, class ], sorted by
 *                                                    source and class, the order the files were cut in.
 */
function variant_styles(): array {
	static $files = null;
	if ( null === $files ) {
		$files = array();
		$list  = glob( get_theme_file_path( 'assets/css/variants' ) . '/*.css' );
		foreach ( false === $list ? array() : $list as $file ) {
			$files[ basename( $file, '.css' ) ] = $file;
		}
		ksort( $files, SORT_STRING );
		$files = array_combine(
			$files,
			array_map( static fn( string $name ): array => array( 'leitvia-' . strtok( $name, '.' ), substr( $name, strpos( $name, '.' ) + 1 ) ), array_keys( $files ) )
		);
	}
	return $files;
}

/**
 * Marks the outermost blocks of a render (no parent block), so variant_classes() searches each part of the page once
 * and not again in every block inside it. The search runs after the last filter of the block name, which may add
 * markup with classes of its own (header_action_in_overlay() on core/template-part).
 *
 * @param array      $block        Parsed block.
 * @param array      $source       Parsed block before other filters.
 * @param mixed|null $parent_block Parent block, null for an outermost block.
 */
function mark_outermost_block( array $block, array $source = array(), $parent_block = null ): array {
	if ( null === $parent_block ) {
		$block['leitvia_outermost'] = true;
		add_filter( 'render_block_' . ( $block['blockName'] ?? '' ), __NAMESPACE__ . '\find_variant_classes', PHP_INT_MAX, 2 );
	}
	return $block;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\mark_outermost_block', 10, 3 );

/**
 * Classes of variant_styles() in the HTML of outermost blocks rendered so far.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 */
function find_variant_classes( string $html, array $block ): string {
	if ( ! empty( $block['leitvia_outermost'] ) ) {
		variant_classes( $html );
	}
	return $html;
}

/**
 * Every template part is searched after its last filter, also one rendered without the block loop (a pre_render_block
 * that renders the part itself and applies render_block_core/template-part, as the test header of dev/mu-plugins):
 * header_action_in_overlay() adds the copies of button and service bar there.
 *
 * @param string $html Rendered template part.
 */
function find_variant_classes_in_part( string $html ): string {
	variant_classes( $html );
	return $html;
}
add_filter( 'render_block_core/template-part', __NAMESPACE__ . '\find_variant_classes_in_part', PHP_INT_MAX );

/**
 * Collects the classes of variant_styles() found in the given HTML and returns all found so far.
 *
 * @param string $html Rendered HTML, or empty to only read. Class attributes in double or single quotes.
 * @return array<string, true> Found classes.
 */
function variant_classes( string $html = '' ): array {
	static $found = array();
	foreach ( variant_styles() as [ , $class ] ) {
		if ( ! isset( $found[ $class ] ) && str_contains( $html, $class ) && preg_match( '/class=(["\'])(?:(?!\1).)*(?<![\w-])' . preg_quote( $class, '/' ) . '(?![\w-])/s', $html ) ) {
			$found[ $class ] = true;
		}
	}
	return $found;
}

/**
 * Appends the variant rules of the classes found to their source stylesheet, compacted like the inline styles of the
 * theme, so they print right after it: the same place in the cascade as inside the source. Skipped while the source is
 * not on the page, as the rules were before. A block rendered after the head that brings a new class gets the rules in
 * a style of its own in the footer.
 */
function enqueue_variant_styles(): void {
	static $done = array();
	$found       = variant_classes();
	foreach ( variant_styles() as $file => [ $source, $class ] ) {
		if ( isset( $done[ $file ] ) || ! isset( $found[ $class ] ) || ! wp_style_is( $source ) ) {
			continue;
		}
		$done[ $file ] = true;
		$handle        = $source;
		if ( wp_style_is( $source, 'done' ) ) {
			$handle = $source . '-variants';
			wp_register_style( $handle, false, array(), wp_get_theme()->get( 'Version' ) );
			wp_enqueue_style( $handle );
		}
		wp_add_inline_style( $handle, compact_css( (string) file_get_contents( $file ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.
	}
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_variant_styles', 1000 );
add_action( 'wp_footer', __NAMESPACE__ . '\enqueue_variant_styles', 1 );

/**
 * In the editor every variant follows its source, as the editor loads every block stylesheet.
 */
function enqueue_editor_variant_styles(): void {
	if ( ! is_admin() ) {
		return;
	}
	foreach ( variant_styles() as $file => [ $source ] ) {
		wp_add_inline_style( $source, (string) file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.
	}
}
add_action( 'enqueue_block_assets', __NAMESPACE__ . '\enqueue_editor_variant_styles', 20 );
