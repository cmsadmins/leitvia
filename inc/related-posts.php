<?php
/**
 * Related posts and related news queries. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * Namespace of the related posts query below a single post, see patterns/hidden-page-related-posts.php.
 */
const RELATED_POSTS = 'leitvia/related-posts';

/**
 * Namespace of the query of patterns/teaser-related-news.php.
 */
const RELATED_NEWS = 'leitvia/related-news';

/**
 * Namespace of a query on the topic of a category page, see term_query_vars() in inc/blocks/query.php.
 */
const TOPIC_POSTS = 'leitvia/topic';

/**
 * The related posts query takes the categories of the current post, or its primary category or its tags by
 * post_details(); core leaves the post itself out (excludeCurrent). Without such terms it lists the latest other posts.
 * The related news query and a topic query are marked, so related_news_vars() and term_query_vars() find them. All
 * changes go into the query context of the blocks inside the query, not into its attribute: core builds that context
 * from the attributes of a query inside another block (the group of patterns/teaser-related-news.php) before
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
	} elseif ( TOPIC_POSTS === $namespace ) {
		$context['query']['leitviaTopic'] = true;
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
 * The section of patterns/teaser-related-news.php (class leitvia-related-news) and any group with the class
 * leitvia-hide-empty is left out with its heading while no query in it finds a post: core renders no post template then.
 * A section whose query has a text for no results (core/query-no-results) stays, so that text shows, also from a
 * template part or pattern inside the group.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function related_news_empty( string $html, array $block ): string {
	return array_intersect( array( 'leitvia-related-news', 'leitvia-hide-empty' ), explode( ' ', $block['attrs']['className'] ?? '' ) ) && ! str_contains( $html, 'wp-block-post-template' ) && ! str_contains( $html, 'wp-block-query-no-results' ) && ! in_array( 'core/query-no-results', block_names( $block['innerBlocks'] ?? array() ), true ) ? '' : $html;
}
add_filter( 'render_block_core/group', __NAMESPACE__ . '\related_news_empty', 10, 2 );
