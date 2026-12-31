<?php
/**
 * Block core/query: lists of posts without posts, child terms, topic and lead of a category page. Loaded by functions.php.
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

/**
 * Terms of a query loop. With leitviaChildTerms in its query attribute the terms of taxQuery take their child terms
 * along, which core leaves out, so a row of a category lists the posts of its subcategories too. A query with the
 * namespace leitvia/topic always does so and on a category page lists only posts that are in that category or below it
 * as well, without the lead post of the page (category_lead()). On other pages its taxQuery counts alone.
 *
 * @param array     $query Query vars.
 * @param \WP_Block $block Post template block.
 */
function term_query_vars( array $query, $block ): array {
	$topic = ! empty( $block->context['query']['leitviaTopic'] );
	if ( ( $topic || ! empty( $block->context['query']['leitviaChildTerms'] ) ) && ! empty( $query['tax_query'] ) ) {
		array_walk_recursive(
			$query['tax_query'],
			static function ( &$value, $key ): void {
				$value = 'include_children' === $key ? true : $value;
			}
		);
	}
	if ( $topic && is_category() ) {
		// The filters stand as one clause beside the category: with a post format alone core joins them with OR.
		$query['tax_query']    = array_filter( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- One small query per row.
			array(
				$query['tax_query'] ?? array(),
				array(
					'taxonomy' => 'category',
					'terms'    => array( get_queried_object_id() ),
				),
			)
		);
		$query['post__not_in'] = array_merge( $query['post__not_in'] ?? array(), array( category_lead() ) );
	}
	return $query;
}
add_filter( 'query_loop_block_query_vars', __NAMESPACE__ . '\term_query_vars', 10, 2 );

/**
 * Namespace of the query of patterns/hidden-page-category-lead.php.
 */
const CATEGORY_LEAD = 'leitvia/category-lead';

/**
 * ID of the lead post of the category page on screen, 0 without one: the latest post of the category and its
 * subcategories that has the term category_lead of post_details(). category_lead_query() looks it up once per request.
 */
function category_lead(): int {
	return (int) get_query_var( 'leitvia_category_lead' );
}

/**
 * Finds the lead post of a category page and takes it out of the list below on every page of it, so the page numbers
 * count the posts the list shows. Runs on pre_get_posts, for the main query of the front end only, not for feeds.
 *
 * @param \WP_Query $query Query.
 */
function category_lead_query( \WP_Query $query ): void {
	if ( ! $query->is_main_query() || ! $query->is_category() || $query->is_feed() || is_admin() ) {
		return;
	}
	$lead     = explode( ':', post_details()['category_lead'], 2 );
	$category = $query->get_queried_object();
	if ( ! isset( $lead[1] ) || ! $category instanceof \WP_Term ) {
		return;
	}
	$type  = $query->get( 'post_type' );
	$found = get_posts(
		array(
			'post_type'      => $type ? $type : 'post',
			'posts_per_page' => 1,
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- One small query per category page.
				array(
					'taxonomy' => 'category',
					'terms'    => array( $category->term_id ),
				),
				array(
					'taxonomy' => $lead[0],
					'field'    => 'slug',
					'terms'    => array( $lead[1] ),
				),
			),
		)
	);
	if ( $found ) {
		$query->set( 'leitvia_category_lead', $found[0]->ID );
		$query->set( 'post__not_in', array_merge( (array) $query->get( 'post__not_in' ), array( $found[0]->ID ) ) );
	}
}
add_action( 'pre_get_posts', __NAMESPACE__ . '\category_lead_query' );

/**
 * The query of patterns/hidden-page-category-lead.php shows the lead post on the first page of a category and renders
 * nothing anywhere else. It runs as the main loop with that one post, which needs no query and lets its image load at
 * once, as the first image of the page. Without an image the text stands without the empty column beside it.
 *
 * @param string|null $pre   HTML of another filter.
 * @param array       $block Parsed block.
 */
function category_lead_block( $pre, array $block ) {
	global $wp_query;
	$pattern = 'core/pattern' === $block['blockName'] && 'leitvia/hidden-page-category-lead' === ( $block['attrs']['slug'] ?? '' );
	if ( null !== $pre || ( ! $pattern && ( 'core/query' !== $block['blockName'] || CATEGORY_LEAD !== ( $block['attrs']['namespace'] ?? '' ) ) ) ) {
		return $pre;
	}
	$lead = category_lead();
	if ( ! $lead || is_paged() ) {
		return '';
	}
	if ( $pattern ) {
		return $pre;
	}
	set_query_var( 'leitvia_category_lead_shown', true );
	unset( $block['attrs']['namespace'] );
	$block['attrs']['query']['inherit'] = true;

	$posts                = $wp_query->posts;
	$first                = $wp_query->post;
	$wp_query->posts      = array( get_post( $lead ) );
	$wp_query->post_count = 1;
	$html                 = render_block( $block );
	$wp_query->posts      = $posts;
	$wp_query->post_count = count( $posts );
	$wp_query->post       = $first;
	wp_reset_postdata();
	return preg_replace( '#<div class="wp-block-column\b[^>]*>\s*</div>#', '', $html, 1 );
}
add_filter( 'pre_render_block', __NAMESPACE__ . '\category_lead_block', 10, 2 );

/**
 * A template saved before it had the pattern of the lead gets the lead above its list, so the post is never missing.
 * It renders here, before the list, so its image is the first of the page and loads at once; category_lead_list() puts
 * it above the list.
 *
 * @param string|null $pre   HTML of another filter.
 * @param array       $block Parsed block.
 */
function category_lead_before_list( $pre, array $block ) {
	if ( null === $pre && 'core/query' === $block['blockName'] && ! empty( $block['attrs']['query']['inherit'] ) && category_lead() && ! is_paged() && ! get_query_var( 'leitvia_category_lead_shown' ) ) {
		set_query_var( 'leitvia_category_lead_html', do_blocks( '<!-- wp:pattern {"slug":"leitvia/hidden-page-category-lead"} /-->' ) );
	}
	return $pre;
}
add_filter( 'pre_render_block', __NAMESPACE__ . '\category_lead_before_list', 10, 2 );

/**
 * The list of a category page with a lead post, below the lead of category_lead_before_list(). Where the lead is the
 * only post, the list and its text for no results are left out.
 *
 * @param string         $html     Block HTML.
 * @param array          $block    Parsed block.
 * @param \WP_Block|null $instance Block instance.
 */
function category_lead_list( string $html, array $block, $instance = null ): string {
	global $wp_query;
	if ( ! category_lead() || is_paged() || ! $instance instanceof \WP_Block || empty( $instance->attributes['query']['inherit'] ) ) {
		return $html;
	}
	$lead = (string) get_query_var( 'leitvia_category_lead_html' );
	set_query_var( 'leitvia_category_lead_html', '' );
	return $lead . ( $wp_query->post_count ? $html : '' );
}
add_filter( 'render_block_core/query', __NAMESPACE__ . '\category_lead_list', 10, 3 );

/**
 * The template part category-intro, such as rows of guides above the list, stands on the first page of a category only.
 *
 * @param string|null $pre   HTML of another filter.
 * @param array       $block Parsed block.
 */
function category_intro_first_page( $pre, array $block ) {
	return null === $pre && 'core/template-part' === $block['blockName'] && 'category-intro' === ( $block['attrs']['slug'] ?? '' ) && is_paged() ? '' : $pre;
}
add_filter( 'pre_render_block', __NAMESPACE__ . '\category_intro_first_page', 10, 2 );
