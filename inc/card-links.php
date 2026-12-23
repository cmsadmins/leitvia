<?php
/**
 * Calls of static cards name their target. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * The call of a static card (paragraph leitvia-card-cta with a link, the last line of a teaser) may be short, up to
 * three words such as Read more: like core/read-more with the post title, its link takes the heading of the card before
 * it as hidden text for screen readers, so every link of a row names its target (WCAG 2.4.4) and the visible text
 * starts the name (2.5.3). A longer link, one that names the heading already, or one with hidden text or an aria-label
 * of its own stays as it is. A card without a heading of its own, such as a logo card, takes the alt text of its first
 * image or the label of its first icon instead, so the cards of a row do not all name the heading of their section.
 * Runs on the innermost group with a heading or an image before the call; outer groups find the call done.
 *
 * @param string $html Block HTML.
 */
function card_cta_target( string $html ): string {
	if ( ! str_contains( $html, 'leitvia-card-cta' ) ) {
		return $html;
	}
	return (string) preg_replace_callback(
		'#(<p\b[^>]*\bclass="[^"]*\bleitvia-card-cta\b[^"]*"[^>]*>\s*<a\b(?![^>]*\baria-label=)[^>]*>)(.*?)(</a>)#s',
		static function ( array $call ) use ( $html ): string {
			if ( str_contains( $call[2][0], 'screen-reader-text' ) ) {
				return $call[0][0];
			}
			$before = substr( $html, 0, $call[0][1] );
			// The card of this call starts after the call before it.
			$card = substr( $before, (int) strrpos( $before, 'leitvia-card-cta' ) );
			if ( preg_match_all( '#<h[2-6]\b[^>]*>(.*?)</h[2-6]>#s', $card, $headings ) ) {
				$heading = end( $headings[1] );
			} elseif ( preg_match( '#<img\b[^>]*\balt="([^"]+)"|\brole="img"[^>]*\baria-label="([^"]+)"#', $card, $image ) ) {
				$heading = end( $image );
			} elseif ( preg_match_all( '#<h[2-6]\b[^>]*>(.*?)</h[2-6]>#s', $before, $headings ) ) {
				$heading = end( $headings[1] );
			} else {
				return $call[0][0];
			}
			$heading = trim( wp_strip_all_tags( $heading ) );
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
