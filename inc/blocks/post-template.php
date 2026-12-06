<?php
/**
 * Block core/post-template: depth of query loops and image ratio of cards. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * Number of query loops (core/post-template) rendering right now. The post template hands its blocks only postId and
 * postType, not the queryId of the query, so the blocks of a card cannot tell from their context that they are in one.
 *
 * @param int $step 1 when a post template starts, -1 when it is done, 0 to read.
 */
function post_template_depth( int $step = 0 ): int {
	static $depth = 0;
	$depth        = max( 0, $depth + $step );
	return $depth;
}

/**
 * A query loop starts: counts one more for post_template_depth(). Runs on render_block_data.
 *
 * @param array $parsed Parsed block.
 */
function post_template_enter( array $parsed ): array {
	if ( 'core/post-template' === ( $parsed['blockName'] ?? '' ) ) {
		post_template_depth( 1 );
	}
	return $parsed;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\post_template_enter' );

/**
 * A query loop is done: counts one less for post_template_depth(). Runs on render_block_core/post-template.
 *
 * @param string $html Block HTML.
 */
function post_template_leave( string $html ): string {
	post_template_depth( -1 );
	return $html;
}
add_filter( 'render_block_core/post-template', __NAMESPACE__ . '\post_template_leave' );

/**
 * The featured image above the text of a post (post-featured-image with the class leitvia-post-image, template single)
 * takes the aspect ratio of post_details(); auto shows the image in its own ratio.
 *
 * @param array $parsed Parsed block.
 */
function post_image_ratio( array $parsed ): array {
	if ( 'core/post-featured-image' !== $parsed['blockName'] || ! in_array( 'leitvia-post-image', explode( ' ', $parsed['attrs']['className'] ?? '' ), true ) ) {
		return $parsed;
	}
	$ratio = post_details()['image_ratio'];
	if ( 'auto' === $ratio ) {
		unset( $parsed['attrs']['aspectRatio'] );
	} else {
		$parsed['attrs']['aspectRatio'] = $ratio;
	}
	return $parsed;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\post_image_ratio' );
