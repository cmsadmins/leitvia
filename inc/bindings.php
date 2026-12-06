<?php
/**
 * Block bindings of the theme: site meta, term image, query archive. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * Block bindings source leitvia/site-meta for values that change by themselves. The copyright line of the footer
 * patterns binds its content to the key copyright, so it shows the current year on every request. A footer saved in
 * the Site Editor keeps the binding instead of the year it was saved in. Presentation only: nothing is stored.
 */
function register_site_meta_binding(): void {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}
	register_block_bindings_source(
		'leitvia/site-meta',
		array(
			'label'              => __( 'Site details', 'leitvia' ),
			'get_value_callback' => __NAMESPACE__ . '\site_meta_value',
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\register_site_meta_binding' );

/**
 * Value of a leitvia/site-meta binding, null for an unknown key so the block keeps its saved content. The copyright
 * line is the current year, or the years from since to now, followed by a holder: since (YYYY) and holder come from
 * the binding arguments and from the filter leitvia_copyright, where a plugin adds them from its settings.
 *
 * @param array $args Binding arguments, key names the value; since and holder for the copyright line.
 */
function site_meta_value( array $args ): ?string {
	if ( 'copyright' !== ( $args['key'] ?? '' ) ) {
		return null;
	}
	$copyright = array(
		'since'  => (string) ( $args['since'] ?? '' ),
		'holder' => (string) ( $args['holder'] ?? '' ),
	);
	/**
	 * Filters the start year and the holder of the copyright line in the footer.
	 *
	 * @param array{since: string, holder: string} $copyright since as YYYY or '', holder as plain text or ''.
	 */
	$copyright = (array) apply_filters( 'leitvia_copyright', $copyright );
	$year      = wp_date( 'Y' );
	$since     = (string) ( $copyright['since'] ?? '' );
	$years     = preg_match( '/^\d{4}$/', $since ) && $since < $year ? $since . '-' . $year : $year;
	$holder    = trim( (string) ( $copyright['holder'] ?? '' ) );
	return '© ' . $years . ( '' !== $holder ? ' ' . esc_html( $holder ) : '' );
}

/**
 * Block bindings source leitvia/term-image: the url of an image block inside a term template becomes the image of the
 * term (term meta thumbnail_id, as WooCommerce stores the image of a product category). Without an image the block
 * keeps no src and core drops it, so the tile shows name and description only.
 */
function register_term_image_binding(): void {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}
	register_block_bindings_source(
		'leitvia/term-image',
		array(
			'label'              => __( 'Term image', 'leitvia' ),
			'get_value_callback' => __NAMESPACE__ . '\term_image_value',
			'uses_context'       => array( 'termId' ),
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\register_term_image_binding' );

/**
 * URL of the term image in the size of the block, null without a term or an image.
 *
 * @param array     $args      Binding arguments, unused.
 * @param \WP_Block $block     Image block.
 * @param string    $attribute Bound attribute.
 */
function term_image_value( array $args, \WP_Block $block, string $attribute ): ?string {
	$image = 'url' === $attribute ? (int) get_term_meta( (int) ( $block->context['termId'] ?? 0 ), 'thumbnail_id', true ) : 0;
	$url   = $image ? wp_get_attachment_image_url( $image, (string) ( $block->attributes['sizeSlug'] ?? 'large' ) ) : false;
	return $url ? $url : null;
}

/**
 * Width and height for an image bound to leitvia/term-image, from the attachment in the size of the block (CLS).
 *
 * @param string    $html     Block HTML.
 * @param array     $block    Parsed block.
 * @param \WP_Block $instance Block instance with the term context.
 */
function term_image_size( string $html, array $block, \WP_Block $instance ): string {
	if ( 'leitvia/term-image' !== ( $block['attrs']['metadata']['bindings']['url']['source'] ?? '' ) ) {
		return $html;
	}
	$image = (int) get_term_meta( (int) ( $instance->context['termId'] ?? 0 ), 'thumbnail_id', true );
	$size  = $image ? wp_get_attachment_image_src( $image, (string) ( $block['attrs']['sizeSlug'] ?? 'large' ) ) : false;
	$tags  = new \WP_HTML_Tag_Processor( $html );
	if ( $size && $tags->next_tag( 'img' ) && null === $tags->get_attribute( 'width' ) ) {
		$tags->set_attribute( 'width', (string) $size[1] );
		$tags->set_attribute( 'height', (string) $size[2] );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', __NAMESPACE__ . '\term_image_size', 10, 3 );

/**
 * Block bindings source leitvia/query-archive: the url of a button inside a query becomes the archive of what the
 * query lists, so "More from this category" follows the category or tag chosen in the filters of the query
 * (patterns/teaser-posts-trio.php, teaser-posts-row.php). Presentation only: nothing is stored. A url of its own
 * replaces the binding in the editor and through the abilities of Leitvia Studio.
 */
function register_query_archive_binding(): void {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}
	register_block_bindings_source(
		'leitvia/query-archive',
		array(
			'label'              => __( 'Archive of the query', 'leitvia' ),
			'get_value_callback' => __NAMESPACE__ . '\query_archive_value',
			'uses_context'       => array( 'query', 'postId' ),
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\register_query_archive_binding' );

/**
 * Address of the archive of the first term in the filters of the query (taxQuery); else the url the button saved, for
 * a query without a term whose list has no archive of its own; else the archive of its post type, for posts the posts
 * page or the home page. The filter leitvia_query_archive_url may name another target, such as the page of the place
 * whose events the query lists. Null outside a query, so the block keeps its saved url.
 *
 * @param array     $args      Binding arguments, unused.
 * @param \WP_Block $block     Button block inside a query.
 * @param string    $attribute Bound attribute.
 */
function query_archive_value( array $args, \WP_Block $block, string $attribute ): ?string {
	$query = $block->context['query'] ?? null;
	if ( 'url' !== $attribute || ! is_array( $query ) ) {
		return null;
	}
	$link    = null;
	$filters = (array) ( $query['taxQuery'] ?? array() );
	// Newer editors keep the chosen terms under include (and the left out ones under exclude).
	$filters = is_array( $filters['include'] ?? null ) ? $filters['include'] : $filters;
	foreach ( $filters as $taxonomy => $terms ) {
		$term = is_array( $terms ) && $terms ? get_term( (int) reset( $terms ), (string) $taxonomy ) : null;
		$term = $term instanceof \WP_Term ? get_term_link( $term ) : '';
		if ( is_string( $term ) && '' !== $term ) {
			$link = $term;
			break;
		}
	}
	if ( null === $link ) {
		$tags = new \WP_HTML_Tag_Processor( (string) ( $block->parsed_block['innerHTML'] ?? '' ) );
		$href = $tags->next_tag( 'a' ) ? $tags->get_attribute( 'href' ) : null;
		$type = get_post_type_archive_link( (string) ( $query['postType'] ?? 'post' ) );
		$link = is_string( $href ) && '' !== $href ? $href : ( $type ? $type : null );
	}
	/**
	 * Filters the target of a button bound to leitvia/query-archive, for lists the term and post type archives do not
	 * describe, such as the events of one place.
	 *
	 * @param string|null $link  Address, null to keep the saved url of the block.
	 * @param array       $query Query attribute of the query around the button.
	 * @param \WP_Block   $block Button block.
	 */
	$link = apply_filters( 'leitvia_query_archive_url', $link, $query, $block );
	return is_string( $link ) && '' !== $link ? $link : null;
}
