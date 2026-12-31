<?php
/**
 * Byline of a single post: its place, the sidebar without it and the photo of the author. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * With byline title in post_details() the byline under the title shows at every width: the group around it in the
 * templates single and page-article loses the class that hides it beside the sidebar. The sidebar leaves out its
 * details then (patterns/hidden-page-post-aside.php).
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function byline_under_title( string $html, array $block ): string {
	if ( ! in_array( 'leitvia-narrow-only', explode( ' ', $block['attrs']['className'] ?? '' ), true ) || ! str_contains( $html, 'leitvia-byline' ) || 'title' !== post_details()['byline'] ) {
		return $html;
	}
	$tags = new \WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag() ) {
		$tags->remove_class( 'leitvia-narrow-only' );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/group', __NAMESPACE__ . '\byline_under_title', 10, 2 );

/**
 * A post sidebar with nothing in it (byline under the title, no table of contents) leaves no landmark, tab stop or
 * empty column.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function drop_empty_post_aside( string $html, array $block ): string {
	return in_array( 'leitvia-post-aside', explode( ' ', $block['attrs']['className'] ?? '' ), true ) ? drop_empty_template_part( $html ) : $html;
}
add_filter( 'render_block_core/group', __NAMESPACE__ . '\drop_empty_post_aside', 10, 2 );

/**
 * Whether a block is the photo of an author: core/avatar with the class leitvia-author-photo in the byline, the
 * sidebar, the author box, on the author page and in the author card of Leitvia Studio.
 *
 * @param array|null $block Parsed block.
 */
function is_author_photo( ?array $block ): bool {
	return 'core/avatar' === ( $block['blockName'] ?? '' ) && in_array( 'leitvia-author-photo', explode( ' ', $block['attrs']['className'] ?? '' ), true );
}

/**
 * The photo of an author shows also where the site switched avatars off (show_avatars), which is about the pictures
 * beside comments: only while such a block renders the option counts as on. Runs on pre_option_show_avatars.
 *
 * @param mixed $pre Value of an earlier filter, false to read the option.
 * @return mixed
 */
function show_author_photo( $pre ) {
	return is_author_photo( \WP_Block_Supports::$block_to_render ) ? 1 : $pre;
}
add_filter( 'pre_option_show_avatars', __NAMESPACE__ . '\show_author_photo' );

/**
 * The photo of an author loads lazily and does not count as an image of the page: it stands above the featured image
 * and would take the one place for an image that loads at once (eager_images()), even where author_photo() drops it.
 * Runs on pre_wp_get_loading_optimization_attributes, before core counts.
 *
 * @param array|false $attributes Attributes of an earlier filter, false to let core find them.
 * @param string      $tag        Tag name.
 * @param array       $attr       Attributes of the tag.
 * @param string      $context    Where the image comes from.
 * @return array|false
 */
function author_photo_loading( $attributes, string $tag, array $attr, string $context ) {
	if ( 'get_avatar' !== $context || ! is_author_photo( \WP_Block_Supports::$block_to_render ) ) {
		return $attributes;
	}
	return array(
		'loading'  => 'lazy',
		'decoding' => 'async',
	);
}
add_filter( 'pre_wp_get_loading_optimization_attributes', __NAMESPACE__ . '\author_photo_loading', 10, 4 );

/**
 * The photo of an author is an image of this site or nothing: no placeholder and no picture of another host, so no
 * visitor asks Gravatar for one, with or without Leitvia Studio. A post that names an author without an account (meta
 * of Leitvia Studio) shows none, it would be the face of the account that imported the post. The name beside it links
 * to the same page, so the photo is decorative and its link stays out of the tab order and the accessibility tree; an
 * author without a page (empty address) has no link.
 *
 * @param string         $html     Block HTML.
 * @param array          $block    Parsed block.
 * @param \WP_Block|null $instance Block instance, its context names the post.
 */
function author_photo( string $html, array $block, $instance = null ): string {
	if ( ! is_author_photo( $block ) ) {
		return $html;
	}
	// A block with a user of its own (author_page_photo()) is not about the author of a post.
	$post = $instance instanceof \WP_Block && empty( $block['attrs']['userId'] ) ? (int) ( $instance->context['postId'] ?? 0 ) : 0;
	if ( $post && '' !== (string) get_post_meta( $post, '_leitvia_author_name', true ) ) {
		return '';
	}
	$tags  = new \WP_HTML_Tag_Processor( $html );
	$local = false;
	$link  = false;
	while ( $tags->next_tag() ) {
		if ( 'A' === $tags->get_tag() ) {
			$link = '' !== (string) $tags->get_attribute( 'href' );
			$tags->set_attribute( 'aria-hidden', 'true' );
			$tags->set_attribute( 'tabindex', '-1' );
		} elseif ( 'IMG' === $tags->get_tag() ) {
			// shortcut: media on another host (a CDN) counts as foreign, compare with that host when a site needs it.
			$local = ! $tags->has_class( 'avatar-default' ) && wp_parse_url( (string) $tags->get_attribute( 'src' ), PHP_URL_HOST ) === wp_parse_url( wp_get_upload_dir()['baseurl'], PHP_URL_HOST );
			$tags->set_attribute( 'alt', '' );
		}
	}
	if ( ! $local ) {
		return '';
	}
	return $link ? $tags->get_updated_html() : (string) preg_replace( '#</?a\b[^>]*>#', '', $tags->get_updated_html() );
}
add_filter( 'render_block_core/avatar', __NAMESPACE__ . '\author_photo', 10, 3 );

/**
 * The author page shows the photo above the name with author_photo shown in post_details().
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function author_page_photo( string $html, array $block ): string {
	if ( 'archive' !== ( $block['attrs']['type'] ?? '' ) || ! is_author() || 'shown' !== post_details()['author_photo'] ) {
		return $html;
	}
	return do_blocks( '<!-- wp:avatar {"userId":' . (int) get_queried_object_id() . ',"size":64,"className":"leitvia-author-photo","style":{"border":{"radius":"var:preset|border-radius|pill"}}} /-->' ) . $html;
}
add_filter( 'render_block_core/query-title', __NAMESPACE__ . '\author_page_photo', 10, 2 );
