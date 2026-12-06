<?php
/**
 * Dark pages: body class and inline styles. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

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
