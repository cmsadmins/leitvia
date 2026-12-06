<?php
/**
 * Parts of a post split with the page break block. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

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
