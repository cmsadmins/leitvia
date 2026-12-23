<?php
/**
 * Blocks core/site-logo and core/site-title: a wide wordmark in the place of a mark, and the title beside it. Loaded by
 * functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * Widest logo setting that is the size of a mark (the header patterns set 40): see logo_by_height().
 */
const LOGO_MARK_WIDTH = 48;

/**
 * The header patterns size the logo for a square mark (width 40). A wide wordmark at that width shrank to 40 × 6 px.
 * A logo wider than tall with a width up to LOGO_MARK_WIDTH takes that value as its height instead; core then sets
 * width, height and sizes of the image from it. At most six times as wide as high, so a header still fits a phone.
 * A larger width somebody set stays as it is.
 *
 * @param array $block Parsed block.
 */
function logo_by_height( array $block ): array {
	$width = (int) ( $block['attrs']['width'] ?? 0 );
	if ( 'core/site-logo' !== ( $block['blockName'] ?? '' ) || $width < 1 || $width > LOGO_MARK_WIDTH ) {
		return $block;
	}
	$image = wp_get_attachment_image_src( (int) get_theme_mod( 'custom_logo' ), 'full' );
	if ( $image && $image[1] > $image[2] && $image[2] > 0 ) {
		$block['attrs']['width'] = (int) min( round( $width * $image[1] / $image[2] ), 6 * $width );
	}
	return $block;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\logo_by_height' );

/**
 * Block style Only without a logo of the site title: a logo that holds the name (a wordmark) makes the title beside it
 * a repeat, so the title renders only while the site has no logo. The link of the logo keeps the name: core gives the
 * logo the site name as alt text unless one was set in the media library.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 */
function site_title_without_logo( string $html, array $block ): string {
	return has_custom_logo() && str_contains( (string) ( $block['attrs']['className'] ?? '' ), 'is-style-without-logo' ) ? '' : $html;
}
add_filter( 'render_block_core/site-title', __NAMESPACE__ . '\site_title_without_logo', 10, 2 );
