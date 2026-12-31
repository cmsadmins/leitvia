<?php
/**
 * Block core/post-terms: primary term, sticky label and the tags of a post. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * The category line above the title of a post (post-terms with the class leitvia-primary-term) names one category, not
 * all of them: a post in twenty categories would print twenty links over its headline. It is the primary category that
 * Yoast SEO or Rank Math stores (primary_category()) or, without one, the first. The tag list below the text stays complete.
 *
 * @param string         $html     Block HTML.
 * @param array          $block    Parsed block.
 * @param \WP_Block|null $instance Block instance, its context names the post.
 */
function primary_term_only( string $html, array $block, $instance = null ): string {
	$classes = explode( ' ', $block['attrs']['className'] ?? '' );
	$post_id = $instance instanceof \WP_Block ? (int) ( $instance->context['postId'] ?? 0 ) : 0;
	$terms   = in_array( 'leitvia-primary-term', $classes, true ) && $post_id ? get_the_terms( $post_id, $block['attrs']['term'] ?? 'category' ) : false;
	if ( ! is_array( $terms ) || count( $terms ) < 2 ) {
		return $html;
	}
	$primary = primary_category( $post_id );
	$term    = null;
	foreach ( $terms as $candidate ) {
		$term ??= $candidate;
		if ( $candidate->term_id === $primary ) {
			$term = $candidate;
			break;
		}
	}
	$link = get_term_link( $term );
	if ( is_wp_error( $link ) || ! preg_match( '~<a\b[^>]*\shref="' . preg_quote( esc_url( $link ), '~' ) . '"[^>]*>.*?</a>~s', $html, $anchor ) || ! preg_match( '~^(<[^>]+>).*(</[a-z0-9]+>)\s*$~s', $html, $wrap ) ) {
		return $html;
	}
	return $wrap[1] . $anchor[0] . $wrap[2];
}
add_filter( 'render_block_core/post-terms', __NAMESPACE__ . '\primary_term_only', 10, 3 );

/**
 * A sticky post on the first page of the posts index is told apart from the rest: the category line of its card
 * (post-terms with the class leitvia-primary-term) starts with "Featured". On later pages, where it stands in its
 * chronological place, and everywhere else nothing is added.
 *
 * @param string         $html     Block HTML.
 * @param array          $block    Parsed block.
 * @param \WP_Block|null $instance Block instance, its context names the post.
 */
function sticky_label( string $html, array $block, $instance = null ): string {
	$post_id = $instance instanceof \WP_Block ? (int) ( $instance->context['postId'] ?? 0 ) : 0;
	if ( ! $post_id || ! is_home() || is_paged() || ! is_sticky( $post_id ) || ! in_array( 'leitvia-primary-term', explode( ' ', $block['attrs']['className'] ?? '' ), true ) ) {
		return $html;
	}
	return preg_replace( '#^(<[^>]+>)#', '$1<span class="wp-block-post-terms__prefix">' . esc_html__( 'Featured', 'leitvia' ) . ': </span>', $html, 1 ) ?? $html;
}
add_filter( 'render_block_core/post-terms', __NAMESPACE__ . '\sticky_label', 11, 3 );

/**
 * With tags hidden in post_details() the tag list below the text of the template single renders nothing: the block that
 * stands right in the article of the template. Tag lists of cards, in the content and in template parts stay.
 *
 * @param string|null    $pre          Markup an earlier filter returned, null to render the block.
 * @param array          $block        Parsed block.
 * @param \WP_Block|null $parent_block Block around it, null at the top level.
 * @return string|null
 */
function hidden_post_tags( $pre, array $block, $parent_block = null ) {
	if ( null !== $pre || 'core/post-terms' !== ( $block['blockName'] ?? '' ) || 'post_tag' !== ( $block['attrs']['term'] ?? '' ) || 'hidden' !== post_details()['tags'] ) {
		return $pre;
	}
	$article = $parent_block instanceof \WP_Block && 'article' === ( $parent_block->attributes['tagName'] ?? '' );
	return $article && ! post_template_depth() && ! doing_filter( 'the_content' ) ? '' : $pre;
}
add_filter( 'pre_render_block', __NAMESPACE__ . '\hidden_post_tags', 10, 3 );
