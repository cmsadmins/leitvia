<?php
/**
 * Block core/heading: headings that are one link. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * A heading that is one link and nothing else, such as the title of a service in a row or a cross link, gets the
 * class leitvia-link-title: on dark pages and bands it reads in the text color without underline and shows the accent
 * and the underline on hover and focus (dark-page.css, core--group.css). It is a link of its own, not a link inside
 * running text, so color alone need not mark it (WCAG 1.4.1); a heading with a link inside its words keeps the
 * underline.
 *
 * @param string $html Block HTML.
 */
function link_title( string $html ): string {
	if ( ! preg_match( '#^\s*<h[1-6]\b[^>]*>\s*<a\b[^>]*>(?:(?!</a>).)*</a>\s*</h[1-6]>\s*$#s', $html ) ) {
		return $html;
	}
	$tags = new \WP_HTML_Tag_Processor( $html );
	$tags->next_tag();
	$tags->add_class( 'leitvia-link-title' );
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/heading', __NAMESPACE__ . '\link_title' );
