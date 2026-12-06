<?php
/**
 * Block core/code: scroll region. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * Only the terminal style scrolls sideways, see core--code.css; plain code blocks wrap.
 *
 * @param string $html Block HTML.
 */
function code_scroll_region( string $html ): string {
	return add_scroll_region( $html, 'pre', 'is-style-terminal' );
}
add_filter( 'render_block_core/code', __NAMESPACE__ . '\code_scroll_region' );
