<?php
/**
 * Titles of posts and documents: untitled posts, soft hyphens, post type lists. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * A post without a title still gets one on the front end, so its heading, its links and the document title are not
 * empty (WCAG 2.4.2, 2.4.4; the Theme Unit Test post "Edge case: no title"). The admin shows "(no title)" on its own.
 *
 * @param string $title The title.
 */
function untitled( string $title ): string {
	return '' === trim( $title ) && ! is_admin() ? __( '(Untitled)', 'leitvia' ) : $title;
}
add_filter( 'the_title', __NAMESPACE__ . '\untitled' );

/**
 * Soft hyphens help a heading on the page and nowhere else: in the title of the document, in feeds and in breadcrumbs
 * they end up in search results, bookmarks and readers as stray characters or broken words. Headings hyphenate by
 * themselves (core--group.css), so nobody needs to set them; titles that still carry some lose them here.
 *
 * @param mixed $text Title or label.
 * @return mixed
 */
function without_soft_hyphens( $text ) {
	return is_string( $text ) ? str_replace( array( '&shy;', '&#173;', '&#xAD;', '&#xad;', "\u{AD}" ), '', $text ) : $text;
}
add_filter( 'document_title', __NAMESPACE__ . '\without_soft_hyphens' );
add_filter( 'the_title_rss', __NAMESPACE__ . '\without_soft_hyphens' );

/**
 * The public post type whose entries a request lists without an archive of its own (has_archive off): WordPress shows
 * such a list as the posts index, so heading and document title would read "Latest writing" or stay empty. Null on
 * every other request.
 */
function listed_post_type(): ?\WP_Post_Type {
	$type = is_home() ? get_query_var( 'post_type' ) : '';
	if ( ! is_string( $type ) || '' === $type || 'post' === $type ) {
		return null;
	}
	$object = get_post_type_object( $type );
	return $object && $object->public && '' !== (string) $object->labels->name ? $object : null;
}

/**
 * The title of the document of such a list is the name of the post type.
 *
 * @param array<string, string> $parts Parts of the title.
 * @return array<string, string>
 */
function listed_post_type_title( array $parts ): array {
	$object = listed_post_type();
	if ( $object ) {
		$parts['title'] = $object->labels->name;
	}
	return $parts;
}
add_filter( 'document_title_parts', __NAMESPACE__ . '\listed_post_type_title' );
