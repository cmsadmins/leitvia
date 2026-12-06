<?php
/**
 * Block core/query: lists of posts without posts. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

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
