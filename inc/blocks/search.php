<?php
/**
 * Block core/search: name of the search landmark. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * Every search block is a search landmark. Several on one page (header, documentation sidebar, 404, shop) need
 * different names, so the landmark takes the label of the block's field, which the theme patterns set per place
 * (lint rule search-landmark-name). A name set in another way is kept.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function search_landmark_name( string $html, array $block ): string {
	$tags = new \WP_HTML_Tag_Processor( $html );
	if ( ! $tags->next_tag( array( 'class_name' => 'wp-block-search' ) ) || null !== $tags->get_attribute( 'aria-label' ) ) {
		return $html;
	}
	$label = trim( wp_strip_all_tags( (string) ( $block['attrs']['label'] ?? '' ) ) );
	$tags->set_attribute( 'aria-label', '' !== $label ? $label : __( 'Search', 'leitvia' ) );
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/search', __NAMESPACE__ . '\search_landmark_name', 10, 2 );
