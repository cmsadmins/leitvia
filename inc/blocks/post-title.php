<?php
/**
 * Label of a post before its title, such as Advertisement for a paid one. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * The label of a post as a line of plain text without a link, '' without one. Not in the admin and not in answers of
 * the REST API, so the editor stays without it.
 *
 * @param int    $post_id Post ID.
 * @param string $tag     Element around the text: p, or div in a list that spaces its lines itself.
 */
function post_label( int $post_id, string $tag = 'p' ): string {
	if ( ! $post_id || is_admin() || wp_is_serving_rest_request() ) {
		return '';
	}
	/**
	 * Filters the label of a post, plain text that stands before its title in lists and at the top of its own page. A
	 * plugin fills it, as Leitvia Studio does with the terms of a taxonomy marked postLabel.
	 *
	 * @param string $label   Label, '' by default.
	 * @param int    $post_id Post ID.
	 */
	$label = trim( (string) apply_filters( 'leitvia_post_label', '', $post_id ) );
	return '' === $label ? '' : '<' . $tag . ' class="has-ink-muted-color has-text-color has-meta-font-size">' . esc_html( $label ) . '</' . $tag . '>';
}

/**
 * Puts the label of a post before its title in a query loop. On the page of the post it stands before the category line
 * (post-terms with the class leitvia-primary-term), without one before the title. The first of these blocks takes it
 * and keeps it when the template renders again in the same request; the others stay without, so it never stands twice.
 * Runs on the post terms after sticky_label(), which writes into the first tag, and on the title before the notices
 * plugins put above it, so the label stays next to the title.
 *
 * @param string         $html     Block HTML.
 * @param array          $block    Parsed block.
 * @param \WP_Block|null $instance Block instance, its context names the post.
 */
function post_label_before( string $html, array $block, $instance = null ): string {
	static $first = array();
	$post_id      = $instance instanceof \WP_Block ? (int) ( $instance->context['postId'] ?? 0 ) : 0;
	$terms        = 'core/post-terms' === $block['blockName'];
	if ( '' === $html || ( $terms && ! in_array( 'leitvia-primary-term', explode( ' ', $block['attrs']['className'] ?? '' ), true ) ) ) {
		return $html;
	}
	if ( post_template_depth() ) {
		return $terms ? $html : post_label( $post_id ) . $html;
	}
	if ( ! $post_id || ! is_singular() || get_queried_object_id() !== $post_id ) {
		return $html;
	}
	$place               = array( $block['blockName'], $block['attrs'] );
	$first[ $post_id ] ??= $place;
	return $first[ $post_id ] === $place ? post_label( $post_id ) . $html : $html;
}
add_filter( 'render_block_core/post-terms', __NAMESPACE__ . '\post_label_before', 12, 3 );
add_filter( 'render_block_core/post-title', __NAMESPACE__ . '\post_label_before', 9, 3 );

/**
 * IDs of the posts in the block Latest Posts by the address of their link, which is all its HTML names them by.
 *
 * @param string $url     Address of a post to add.
 * @param int    $post_id ID of that post, 0 to read the list only.
 * @return array<string, int>
 */
function latest_posts_ids( string $url = '', int $post_id = 0 ): array {
	static $ids = array();
	if ( $post_id ) {
		$ids[ esc_url( $url ) ] = $post_id;
	}
	return $ids;
}

/**
 * Notes the posts of the block Latest Posts while it renders their links, so latest_posts_label() needs no query to
 * find them again. Runs on post_link after all other filters, only while a plugin gives labels.
 *
 * @param string   $url  Address of the post.
 * @param \WP_Post $post Post.
 */
function latest_posts_link( $url, $post ) {
	if ( 'core/latest-posts' === ( \WP_Block_Supports::$block_to_render['blockName'] ?? '' ) && has_filter( 'leitvia_post_label' ) ) {
		latest_posts_ids( (string) $url, $post->ID );
	}
	return $url;
}
add_filter( 'post_link', __NAMESPACE__ . '\latest_posts_link', PHP_INT_MAX, 2 );

/**
 * The label before each title of the block Latest Posts, which lists posts without the title block. Its lines of author
 * and date are divs without margins, so the label is one too.
 *
 * @param string $html Block HTML.
 */
function latest_posts_label( string $html ): string {
	if ( ! has_filter( 'leitvia_post_label' ) ) {
		return $html;
	}
	$ids = latest_posts_ids();
	return preg_replace_callback(
		'#<a class="wp-block-latest-posts__post-title" href="([^"]*)">#',
		static fn( array $link ): string => post_label( $ids[ $link[1] ] ?? 0, 'div' ) . $link[0],
		$html
	) ?? $html;
}
add_filter( 'render_block_core/latest-posts', __NAMESPACE__ . '\latest_posts_label' );
