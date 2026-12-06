<?php
/**
 * Block core/navigation-link: consent link. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * Class of the Cookie settings link of the footer patterns.
 */
const CONSENT_LINK_CLASS = 'leitvia-consent-link';

/**
 * The Cookie settings link of the footers leads where a plugin that keeps consent says: the filter leitvia_consent_link
 * returns the attributes of the link (href and any others, such as aria-haspopup). Without an answer the site has no
 * consent settings, and the item is left out, so the footer shows no dead link.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function consent_link( string $html, array $block ): string {
	if ( ! in_array( CONSENT_LINK_CLASS, explode( ' ', $block['attrs']['className'] ?? '' ), true ) ) {
		return $html;
	}
	/**
	 * Filters the attributes of the Cookie settings link in the footer: array( 'href' => …, 'aria-haspopup' => 'dialog' ).
	 * An empty array or no href leaves the link out.
	 *
	 * @param array<string, string> $attributes Attributes of the link.
	 */
	$attributes = (array) apply_filters( 'leitvia_consent_link', array() );
	if ( empty( $attributes['href'] ) ) {
		return '';
	}
	$tags = new \WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag( 'a' ) ) {
		foreach ( $attributes as $name => $value ) {
			$tags->set_attribute( (string) $name, 'href' === $name ? esc_url_raw( (string) $value ) : (string) $value );
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/navigation-link', __NAMESPACE__ . '\consent_link', 10, 2 );
