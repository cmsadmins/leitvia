<?php
/**
 * Text blocks: line breaks of addresses, the theme credit. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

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
 * The credit "Theme: Leitvia" in the default footer shows unless a site switches it off, also in a footer saved in the
 * Site Editor. Deleting the block there works as well. The credit is the paragraph with the class leitvia-theme-credit,
 * or, in footers saved before the class existed, a paragraph without a class of its own that holds exactly the old
 * credit: the text "Theme: %s" (English or in the language of the site) around one link to the theme URI with the
 * theme name as its text. Any other paragraph, also one that links to the theme in other words, stays.
 *
 * @param string               $html  Block HTML.
 * @param array<string, mixed> $block Parsed block.
 */
function theme_credit( string $html, array $block ): string {
	$classes = preg_split( '/\s+/', (string) ( $block['attrs']['className'] ?? '' ), -1, PREG_SPLIT_NO_EMPTY );
	if ( ! in_array( 'leitvia-theme-credit', $classes, true ) && ( $classes || ! is_old_theme_credit( $html ) ) ) {
		return $html;
	}
	/**
	 * Filters whether the default footer shows the credit "Theme: Leitvia" with a link to the theme. Applies to the
	 * paragraph with the class leitvia-theme-credit and to the unchanged credit of footers saved before that class.
	 *
	 * @param bool $show True by default.
	 */
	return apply_filters( 'leitvia_theme_credit', true ) ? $html : '';
}
add_filter( 'render_block_core/paragraph', __NAMESPACE__ . '\theme_credit', 10, 2 );

/**
 * Whether the HTML of a paragraph is exactly the credit of the default footer before it had a class: one link to the
 * theme URI with the theme name as text, inside "Theme: %s" as the pattern printed it (esc_html__).
 *
 * @param string $html Block HTML.
 */
function is_old_theme_credit( string $html ): bool {
	if ( ! preg_match( '#^\s*<p\b[^>]*>(.*)<a href="([^"]*)">([^<]*)</a>(.*)</p>\s*$#s', $html, $m ) || str_contains( $m[1] . $m[4], '<' ) ) {
		return false;
	}
	$theme = wp_get_theme( 'leitvia' );
	if ( esc_url( $theme->get( 'ThemeURI' ) ) !== $m[2] || esc_html( $theme->get( 'Name' ) ) !== $m[3] ) {
		return false;
	}
	/* translators: %s: name of the theme, linked to its website. */
	foreach ( array_unique( array( 'Theme: %s', __( 'Theme: %s', 'leitvia' ) ) ) as $text ) {
		if ( explode( '%s', esc_html( $text ), 2 ) === array( $m[1], $m[4] ) ) {
			return true;
		}
	}
	return false;
}
