<?php
/**
 * Groups and layouts: start alignment in RTL, inverse style, scroll region of the post sidebar, grid columns. Loaded by
 * functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * Start-aligned content in right-to-left languages. Templates and patterns align their constrained content to the
 * start edge ("justifyContent":"left", contract layout), and core writes that as a physical margin-left: 0 !important
 * on the children, so in RTL the column would stay on the left. On an RTL site the theme reads "left" as the start
 * edge and hands core "right". Flex layouts already justify with flex-start and stay as they are.
 *
 * @param array $block Parsed block.
 */
function rtl_start_justification( array $block ): array {
	$layout = $block['attrs']['layout'] ?? null;
	if ( ! is_rtl() || ! is_array( $layout ) || 'constrained' !== ( $layout['type'] ?? '' ) || 'left' !== ( $layout['justifyContent'] ?? '' ) ) {
		return $block;
	}
	$block['attrs']['layout']['justifyContent'] = 'right';
	return $block;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\rtl_start_justification' );

/**
 * Inverse wins over a surface or surface-alt ground. Patterns set "backgroundColor":"surface" (stages) or
 * "surface-alt" (tinted sections), and core writes that as a preset
 * class with !important, so a group switched to the Inverse style later (in the editor, or by an agent through
 * className) kept the light ground under the light text of the style. On render the theme drops the ground class of
 * an inverse group, so the style sets ground and text together, as on every other band.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function inverse_over_surface( string $html, array $block ): string {
	if ( ! in_array( $block['attrs']['backgroundColor'] ?? '', array( 'surface', 'surface-alt' ), true ) || ! in_array( 'is-style-inverse', explode( ' ', (string) ( $block['attrs']['className'] ?? '' ) ), true ) ) {
		return $html;
	}
	$tags = new \WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag() ) {
		$tags->remove_class( 'has-' . $block['attrs']['backgroundColor'] . '-background-color' );
		$tags->remove_class( 'has-background' );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/group', __NAMESPACE__ . '\inverse_over_surface', 10, 2 );

/**
 * The post sidebar (class leitvia-post-aside) scrolls in itself beside the text when it is taller than the window,
 * see core--group.leitvia-post-columns.css. As a tab stop it scrolls with the arrow keys in every browser, also where
 * nothing in it takes the focus (WCAG 2.1.1); its aria-label names it.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function post_aside_scroll_region( string $html, array $block ): string {
	return str_contains( (string) ( $block['attrs']['className'] ?? '' ), 'leitvia-post-aside' ) ? add_scroll_region( $html, 'aside', 'leitvia-post-aside' ) : $html;
}
add_filter( 'render_block_core/group', __NAMESPACE__ . '\post_aside_scroll_region', 10, 2 );

/**
 * Grids of four columns wrap 4, 2, 1, never three and one. Core fills a grid with columnCount and minimumColumnWidth
 * with as many columns of that width as fit, so four cards of 17rem stood three and one at 1024 px. Core puts the
 * minimum width into min(width, 100%); the theme hands it a width that switches: below zero where four columns fit
 * (core then takes its quarter), half the grid where two fit, the whole grid below that. The factor 999 makes each
 * switch a step. Only on the front end; the editor computes its grids itself.
 *
 * @param array $block Parsed block.
 */
function grid_four_two_one( array $block ): array {
	$layout = $block['attrs']['layout'] ?? null;
	if ( ! is_array( $layout ) || 'grid' !== ( $layout['type'] ?? '' ) || 4 !== (int) ( $layout['columnCount'] ?? 0 ) || empty( $layout['minimumColumnWidth'] ) ) {
		return $block;
	}
	$gap = $block['attrs']['style']['spacing']['blockGap'] ?? 'var(--wp--style--block-gap)';
	$gap = (string) ( is_array( $gap ) ? ( $gap['left'] ?? reset( $gap ) ) : $gap );
	$gap = '0' === $gap ? '0px' : preg_replace( '/^var:preset\|spacing\|([a-z0-9-]+)$/', 'var(--wp--preset--spacing--$1)', $gap );
	$min = (string) $layout['minimumColumnWidth'];

	$block['attrs']['layout']['minimumColumnWidth'] = "max(min((100% - $gap) / 2, (4 * $min + 3 * $gap - 100%) * 999), min(100%, (2 * $min + $gap - 100%) * 999))";
	return $block;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\grid_four_two_one' );
