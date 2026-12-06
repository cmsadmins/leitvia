<?php
/**
 * Block core/post-featured-image: alt text, place, caption and the content after the title. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * A featured image without a link of its own stands next to the post title in every template and post card of the
 * theme, and the title already names the post. An alt text that only repeats the title would be read twice, so it
 * becomes empty and the image decorative. Any other alt text stays.
 *
 * @param string    $html     Block HTML.
 * @param array     $block    Parsed block.
 * @param \WP_Block $instance Block instance with the post context.
 */
function featured_image_alt( string $html, array $block, \WP_Block $instance ): string {
	$post = (int) ( $instance->context['postId'] ?? 0 );
	$tags = new \WP_HTML_Tag_Processor( $html );
	if ( ! empty( $block['attrs']['isLink'] ) || ! $post || ! $tags->next_tag( 'img' ) ) {
		return $html;
	}
	$alt    = trim( (string) $tags->get_attribute( 'alt' ) );
	$titles = array( trim( get_post_field( 'post_title', $post ) ), trim( html_entity_decode( wp_strip_all_tags( get_the_title( $post ) ), ENT_QUOTES ) ) );
	if ( '' === $alt || ! in_array( $alt, $titles, true ) ) {
		return $html;
	}
	$tags->set_attribute( 'alt', '' );
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/post-featured-image', __NAMESPACE__ . '\featured_image_alt', 10, 3 );

/**
 * On the page of its own post the featured image is left out when the content starts with the same image (an image,
 * cover or media and text block, or classic content with that attachment first), as imported posts often do; the
 * photo would stand twice in a row. Cards of a query loop keep it.
 *
 * @param string    $html     Block HTML.
 * @param array     $block    Parsed block.
 * @param \WP_Block $instance Block instance with the post context.
 */
function featured_image_duplicate( string $html, array $block, \WP_Block $instance ): string {
	$post = (int) ( $instance->context['postId'] ?? 0 );
	if ( ! $post || '' === $html || post_template_depth() || ! is_singular() || get_queried_object_id() !== $post ) {
		return $html;
	}
	$thumb = (int) get_post_thumbnail_id( $post );
	return $thumb && first_content_image( (string) get_post_field( 'post_content', $post ) ) === $thumb ? '' : $html;
}
add_filter( 'render_block_core/post-featured-image', __NAMESPACE__ . '\featured_image_duplicate', 5, 3 );

/**
 * State of a featured image that moves below the first block of the content (featured_image_place() after_first): its
 * finished HTML, and whether the content of the post renders right now and its first block is still to come.
 *
 * @param array{html?: string, armed?: bool}|null $set Values to change, null to read.
 * @return array{html: string, armed: bool}
 */
function featured_image_state( ?array $set = null ): array {
	static $state = array(
		'html'  => '',
		'armed' => false,
	);
	$state        = null === $set ? $state : $set + $state;
	return $state;
}

/**
 * On the page of its own post the featured image of the template stands where featured_image_place() says: top keeps
 * it, hidden renders nothing, after_first keeps the finished figure at the width of the text for the end of the first
 * block of the content (featured_image_after_first()). Cards of a query loop keep theirs. Runs after the alt text and
 * the caption.
 *
 * @param string    $html     Block HTML.
 * @param array     $block    Parsed block.
 * @param \WP_Block $instance Block instance with the post context.
 */
function featured_image_placed( string $html, array $block, \WP_Block $instance ): string {
	$post = (int) ( $instance->context['postId'] ?? 0 );
	if ( '' === $html || ! $post || post_template_depth() || ! is_singular() || get_queried_object_id() !== $post ) {
		return $html;
	}
	$place = featured_image_place( $post );
	$tags  = new \WP_HTML_Tag_Processor( $html );
	if ( 'after_first' === $place && $tags->next_tag() ) {
		$tags->remove_class( 'alignwide' );
		$tags->remove_class( 'alignfull' );
	}
	// Every render of the template starts anew: a render without the content block (a check of Studio) leaves nothing.
	featured_image_state( array( 'html' => 'after_first' === $place ? $tags->get_updated_html() : '' ) );
	return 'top' === $place ? $html : '';
}
add_filter( 'render_block_core/post-featured-image', __NAMESPACE__ . '\featured_image_placed', 20, 3 );

/**
 * Marks the first block of the content for a featured image that waits (featured_image_state()): the post content
 * block arms it, the next block at the top level of the content gets the mark, which featured_image_after() reads.
 * Classic content (a block without name) is no first block; the image then stands before the content. Runs on
 * render_block_data.
 *
 * @param array      $parsed Parsed block.
 * @param array      $source Block before the filters.
 * @param mixed|null $parent_block Block around it, null at the top level.
 */
function featured_image_after_first( array $parsed, array $source = array(), $parent_block = null ): array {
	$state = featured_image_state();
	if ( 'core/post-content' === ( $parsed['blockName'] ?? '' ) ) {
		featured_image_state( array( 'armed' => '' !== $state['html'] ) );
	} elseif ( $state['armed'] && null === $parent_block && ( null !== $parsed['blockName'] || '' !== trim( (string) $parsed['innerHTML'] ) ) ) {
		featured_image_state( array( 'armed' => false ) );
		$parsed['leitviaFeaturedAfter'] = null !== $parsed['blockName'];
	}
	return $parsed;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\featured_image_after_first', 10, 3 );

/**
 * The featured image that waits follows the block with the mark of featured_image_after_first(). Runs on render_block.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function featured_image_after( string $html, array $block ): string {
	if ( empty( $block['leitviaFeaturedAfter'] ) ) {
		return $html;
	}
	$image = featured_image_state()['html'];
	featured_image_state( array( 'html' => '' ) );
	return $html . $image;
}
add_filter( 'render_block', __NAMESPACE__ . '\featured_image_after', 10, 2 );

/**
 * The content of the post directly below its title: the block before the post content block is the title, a group
 * with the title (the header of page-article) or a featured image that does not show there (none, hidden or
 * after_first). Then content_after_title() takes the top padding from a first full-width section on the page ground,
 * which the image used to bridge (140 px at 1440 px with the padding xxl): its text follows the H1 at the block gap.
 * The post content block arms the mark, the next block at the top level of the content gets it. Runs on
 * render_block_data.
 *
 * @param array      $parsed       Parsed block.
 * @param array      $source       Block before the filters.
 * @param mixed|null $parent_block Block around it, null at the top level.
 */
function content_after_title_data( array $parsed, array $source = array(), $parent_block = null ): array {
	static $armed = false;
	if ( 'core/post-content' === ( $parsed['blockName'] ?? '' ) ) {
		$before = array();
		foreach ( $parent_block instanceof \WP_Block ? $parent_block->parsed_block['innerBlocks'] : array() as $sibling ) {
			if ( 'core/post-content' === $sibling['blockName'] ) {
				break;
			}
			$before = $sibling['blockName'] ? $sibling : $before;
		}
		$post  = (int) get_queried_object_id();
		$image = 'core/post-featured-image' === ( $before['blockName'] ?? '' );
		$title = 'core/post-title' === ( $before['blockName'] ?? '' ) || ( 'core/group' === ( $before['blockName'] ?? '' ) && in_array( 'core/post-title', block_names( $before['innerBlocks'] ), true ) );
		$armed = is_singular() && $post && ( $title || ( $image && ( ! has_post_thumbnail( $post ) || 'top' !== featured_image_place( $post ) ) ) );
	} elseif ( $armed && null === $parent_block && ! in_array( $parsed['blockName'] ?? null, array( null, 'core/pattern' ), true ) ) {
		// A Pattern block renders its content at the top level as well: its first block takes the mark.
		$armed                       = false;
		$parsed['leitviaAfterTitle'] = true;
	}
	return $parsed;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\content_after_title_data', 10, 3 );

/**
 * A full-width group with the mark of content_after_title_data() on the page ground (no background or surface, not
 * Inverse, not on a dark page, where surface is a light band) drops its top padding, an inline style of the group.
 * Runs on render_block.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function content_after_title( string $html, array $block ): string {
	$attrs = $block['attrs'] ?? array();
	$band  = ! in_array( $attrs['backgroundColor'] ?? 'surface', array( 'surface' ), true ) || ! empty( $attrs['gradient'] ) || ! empty( $attrs['style']['color']['background'] ) || ! empty( $attrs['style']['color']['gradient'] )
		|| str_contains( (string) ( $attrs['className'] ?? '' ), 'is-style-inverse' );
	if ( empty( $block['leitviaAfterTitle'] ) || 'core/group' !== $block['blockName'] || 'full' !== ( $attrs['align'] ?? '' ) || $band || is_dark_page() ) {
		return $html;
	}
	$tags = new \WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag() ) {
		$style = trim( (string) preg_replace( '/(^|;)\s*padding-top:[^;]*;?/', '$1', (string) $tags->get_attribute( 'style' ) ), '; ' );
		'' === $style ? $tags->remove_attribute( 'style' ) : $tags->set_attribute( 'style', $style );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block', __NAMESPACE__ . '\content_after_title', 10, 2 );

/**
 * A featured image that found no first block (empty or classic content) stands before the content. Runs on
 * render_block_core/post-content.
 *
 * @param string $html Block HTML.
 */
function featured_image_before_content( string $html ): string {
	$image = featured_image_state()['html'];
	featured_image_state(
		array(
			'html'  => '',
			'armed' => false,
		)
	);
	return $image . $html;
}
add_filter( 'render_block_core/post-content', __NAMESPACE__ . '\featured_image_before_content' );

/**
 * Attachment ID of the image the content starts with, 0 when it starts with anything else.
 *
 * @param string $content Post content.
 */
function first_content_image( string $content ): int {
	foreach ( parse_blocks( $content ) as $first ) {
		$name = (string) $first['blockName'];
		if ( '' === $name && '' === trim( $first['innerHTML'] ) ) {
			continue;
		}
		$keys = array(
			'core/image'      => 'id',
			'core/cover'      => 'id',
			'core/media-text' => 'mediaId',
		);
		if ( isset( $keys[ $name ] ) ) {
			return (int) ( $first['attrs'][ $keys[ $name ] ] ?? 0 );
		}
		// Classic content: the first element is an image (in a link, paragraph or caption shortcode) of the library.
		if ( '' === $name && preg_match( '#^\s*(?:\[caption[^\]]*\]\s*)?(?:<(?:p|a|figure|div)\b[^>]*>\s*)*<img\b[^>]*\bwp-image-(\d+)\b#i', $first['innerHTML'], $match ) ) {
			return (int) $match[1];
		}
		return 0;
	}
	return 0;
}

/**
 * The featured image of the post a page shows (single, page and their templates) takes the caption of its image in
 * the media library as figcaption, such as a photo credit; core prints none. Cards and lists of a query loop stay
 * without, there the image only leads to the post.
 *
 * @param string    $html     Block HTML.
 * @param array     $block    Parsed block.
 * @param \WP_Block $instance Block instance with the post context.
 */
function featured_image_caption( string $html, array $block, \WP_Block $instance ): string {
	$post = (int) ( $instance->context['postId'] ?? 0 );
	if ( ! $post || post_template_depth() || ! is_singular() || get_queried_object_id() !== $post || ! str_ends_with( rtrim( $html ), '</figure>' ) ) {
		return $html;
	}
	$caption = trim( (string) wp_get_attachment_caption( (int) get_post_thumbnail_id( $post ) ) );
	if ( '' === $caption ) {
		return $html;
	}
	return substr( rtrim( $html ), 0, -9 ) . '<figcaption class="wp-element-caption">' . wp_kses_post( $caption ) . '</figcaption></figure>';
}
add_filter( 'render_block_core/post-featured-image', __NAMESPACE__ . '\featured_image_caption', 10, 3 );
