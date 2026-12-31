<?php
/**
 * Block core/post-excerpt: own excerpts only. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * The lead under the title of a post (post-excerpt with the class leitvia-own-excerpt) only shows an excerpt the author
 * wrote. WordPress otherwise cuts one from the text, and the same words would stand right below in the content. A lead
 * is short: an excerpt of more than two sentences, or one whose text the post repeats near its start (a summary
 * copied from the first paragraph), stays out of it and keeps serving search results and cards. With excerpt hidden in
 * post_details() no lead shows.
 *
 * @param string         $html     Block HTML.
 * @param array          $block    Parsed block.
 * @param \WP_Block|null $instance Block instance, its context names the post.
 */
function own_excerpt_only( string $html, array $block, $instance = null ): string {
	if ( ! in_array( 'leitvia-own-excerpt', explode( ' ', $block['attrs']['className'] ?? '' ), true ) ) {
		return $html;
	}
	$post_id = $instance instanceof \WP_Block ? (int) ( $instance->context['postId'] ?? 0 ) : 0;
	if ( ! $post_id || ! has_excerpt( $post_id ) || 'hidden' === post_details()['excerpt'] ) {
		return '';
	}
	$plain   = static fn( string $text ): string => trim( (string) preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
	$excerpt = $plain( (string) get_post_field( 'post_excerpt', $post_id ) );
	// ponytail: a sentence ends with . ! ? or … before a space and a capital letter, not after a single letter, so
	// "z. B. Server" and "Nr. 5" do not count; a longer abbreviation before a capitalized noun does. A list of
	// abbreviations if it bites.
	$sentences = preg_match_all( '/(?<!^\p{L}|[\s.(]\p{L})[.!?…](?=\s+\p{Lu})/u', $excerpt ) + 1;
	$start     = mb_substr( $plain( (string) get_post_field( 'post_content', $post_id ) ), 0, 600 );
	return $sentences > 2 || ( '' !== $excerpt && str_contains( $start, mb_substr( $excerpt, 0, 120 ) ) ) ? '' : $html;
}
add_filter( 'render_block_core/post-excerpt', __NAMESPACE__ . '\own_excerpt_only', 10, 3 );
