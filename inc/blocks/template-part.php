<?php
/**
 * Block core/template-part: empty parts, translated parts, footer end, header action in the overlay. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * Drops the wrapper of a template part without content, so the optional part post-closing leaves no element or gap
 * until something is written into it.
 *
 * @param string $content Rendered block.
 */
function drop_empty_template_part( string $content ): string {
	return preg_match( '#^<(\w+)[^>]*>\s*</\1>$#', trim( $content ) ) ? '' : $content;
}
add_filter( 'render_block_core/template-part', __NAMESPACE__ . '\drop_empty_template_part' );

/**
 * Polylang translates posts and pages but not template parts. While Polylang shows a language other than its default
 * one, the template part <slug>-<language> (for example header-de) stands in for <slug>, if the theme or the Site
 * Editor has one. Without Polylang nothing changes.
 *
 * @param array $block Parsed block.
 */
function translated_template_part( array $block ): array {
	if ( 'core/template-part' !== $block['blockName'] || empty( $block['attrs']['slug'] ) || ! function_exists( 'pll_current_language' ) ) {
		return $block;
	}
	$language = pll_current_language();
	if ( ! $language || pll_default_language() === $language ) {
		return $block;
	}
	$slug = $block['attrs']['slug'] . '-' . $language;
	if ( get_block_template( ( $block['attrs']['theme'] ?? get_stylesheet() ) . '//' . $slug, 'wp_template_part' ) ) {
		$block['attrs']['slug'] = $slug;
	}
	return $block;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\translated_template_part' );

/**
 * Fires leitvia_footer_end at the end of every footer template part (tagName footer), inside the contentinfo landmark,
 * so plugins can add legal notes there. Nothing changes while no callback is hooked.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function footer_end( string $html, array $block ): string {
	$end = strrpos( $html, '</footer>' );
	if ( false === $end || 'footer' !== ( $block['attrs']['tagName'] ?? '' ) || ! has_action( 'leitvia_footer_end' ) ) {
		return $html;
	}
	ob_start();
	/**
	 * Fires at the end of every footer template part, inside the contentinfo landmark, so plugins can add legal notes
	 * there. Echo the markup.
	 */
	do_action( 'leitvia_footer_end' );
	return substr_replace( $html, (string) ob_get_clean(), $end, 0 );
}
add_filter( 'render_block_core/template-part', __NAMESPACE__ . '\footer_end', 10, 2 );

/**
 * The header button leaves the header below 600 px, see core--buttons.css. A copy goes to the end of the menu, so the
 * main action stays one tap away on a phone even when its page is not in the navigation. The copy follows the button:
 * its text and address come from the header, nothing is stored twice, and a hand-made overlay part gets it as well.
 * The same for a service bar (group with the class leitvia-service-bar, pattern header-utility): below 600 px it keeps
 * only the first entry on its right, the phone number, so it stays one line (variants/core--group.leitvia-service-bar.css).
 * Its whole content goes below the button, so opening hours, mail and the other links stay reachable, without ids that
 * would repeat.
 * The anchor is the last list before the closing tags of the responsive container, in the default and in a custom
 * overlay; core--navigation.css hides the copies while the menu is not open as an overlay.
 *
 * @param string $html Rendered template part.
 */
function header_action_in_overlay( string $html ): string {
	$copy = '';
	if ( preg_match( '#<div class="wp-block-buttons\b[^"]*\bis-style-header-action\b.*?</div>\s*</div>#s', $html, $action ) ) {
		$copy = str_replace( 'is-style-header-action', 'leitvia-overlay-action', $action[0] );
	}
	if ( preg_match( '#<div class="[^"]*\bleitvia-service-bar\b[^>]*>#', $html, $bar, PREG_OFFSET_CAPTURE ) ) {
		// Inner HTML of the bar: count nested divs up to its closing tag.
		$start = $bar[0][1] + strlen( $bar[0][0] );
		$end   = $start;
		$depth = 1;
		while ( $depth > 0 && preg_match( '#<(/?)div\b#', $html, $tag, PREG_OFFSET_CAPTURE, $end ) ) {
			$depth += '' === $tag[1][0] ? 1 : -1;
			$end    = $tag[0][1] + 4;
		}
		if ( 0 === $depth ) {
			$copy .= '<div class="leitvia-overlay-service">' . preg_replace( '# id="[^"]*"#', '', substr( $html, $start, $tag[0][1] - $start ) ) . '</div>';
		}
	}
	if ( '' === $copy ) {
		return $html;
	}
	// Both stay at the bottom of the open menu while it scrolls (leitvia-overlay-end, core--navigation.css), on the
	// ground of the open menu (overlay_ground()).
	$end  = fn( array $start ): string => $start[1] . '<div class="leitvia-overlay-end"' . overlay_ground( $start[1] ) . '>' . $copy . '</div>';
	$done = preg_replace_callback( '#^(.*</ul>)(?=(?:\s*</div>){4,}\s*</nav>)#s', $end, $html, 1, $count );
	if ( $count ) {
		return (string) $done;
	}
	// An overlay part with more below its menu (navigation-overlay-dark: logo and contact link): right after the last
	// list of the part, so the copies follow the menu items there too.
	return preg_replace_callback( '#^(.*wp-block-navigation__overlay-container.*</ul>)(?=(?:(?!<ul\b|</ul>).)*</nav>)#s', $end, $html, 1 ) ?? $html;
}

/**
 * Ground of the open menu for the foot with the header copies: the first background color of the palette from the
 * start of the responsive container on, which is the overlay color of the navigation or the ground of an overlay part
 * (navigation-overlay-dark on ink). The foot takes it as --leitvia-overlay-ground, so the buttons stand on the ground
 * of the menu and take their inverse colors there (core--button.css), instead of on a light band. Without such a
 * color the foot keeps the surface of the page.
 *
 * @param string $before Markup up to the place of the foot.
 * @return string Style attribute with a leading space, or ''.
 */
function overlay_ground( string $before ): string {
	if ( ! preg_match_all( '#wp-block-navigation__responsive-container[\s"]#', $before, $open, PREG_OFFSET_CAPTURE ) ) {
		return '';
	}
	$from = (int) end( $open[0] )[1];
	return preg_match( '#\bhas-([a-z0-9-]+)-background-color\b#', $before, $ground, 0, $from ) ? ' style="--leitvia-overlay-ground:var(--wp--preset--color--' . $ground[1] . ')"' : '';
}
add_filter( 'render_block_core/template-part', __NAMESPACE__ . '\header_action_in_overlay' );
