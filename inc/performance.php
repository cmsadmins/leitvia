<?php
/**
 * Performance: inline styles, preloaded fonts, eager images. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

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
