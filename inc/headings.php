<?php
/**
 * One H1 per page: headings in post title, content, comments and term descriptions. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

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
