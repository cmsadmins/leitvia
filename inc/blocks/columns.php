<?php
/**
 * Block core/columns: the text beside a table of contents. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * Template page-legal (and any columns with a column of the class leitvia-toc beside the content): the first section
 * of the text is often a full-width pattern with a top padding of its own, so the text started a section padding
 * lower than the table of contents beside it. Here that padding goes from the inline style of the first block of the
 * content, and its first heading its top margin, so text and contents start on one line.
 * Done on render, because a stylesheet cannot beat the inline padding without !important; the saved content stays as
 * it is, and the same section keeps its padding on any other template.
 *
 * @param string $html Rendered columns.
 */
function text_beside_contents( string $html ): string {
	if ( ! str_contains( $html, 'leitvia-toc' ) || ! str_contains( $html, 'wp-block-post-content' ) ) {
		return $html;
	}
	$tags = new \WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag( array( 'class_name' => 'leitvia-toc' ) ) && $tags->next_tag( array( 'class_name' => 'wp-block-post-content' ) ) && $tags->next_tag() ) {
		$style = (string) preg_replace( '/(^|;)\s*padding-top\s*:[^;]*;?/i', '$1', (string) $tags->get_attribute( 'style' ), 1, $count );
		if ( $count ) {
			$tags->set_attribute( 'style', $style );
		}
		// Its first heading, the first element inside it, without the top margin of a heading.
		if ( $tags->next_tag() && in_array( $tags->get_tag(), array( 'H2', 'H3', 'H4' ), true ) ) {
			$tags->set_attribute( 'style', 'margin-top:0;' . (string) $tags->get_attribute( 'style' ) );
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/columns', __NAMESPACE__ . '\text_beside_contents' );
