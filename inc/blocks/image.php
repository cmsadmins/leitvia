<?php
/**
 * Block core/image: theme image sizes, heights and the lightbox. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * Pattern images point to fixed files in assets/images/. The block editor's markup for core/image and core/cover
 * carries no width and height attributes, so the browser cannot reserve the space before the file arrives and the page
 * shifts (CLS). This adds the file's intrinsic size to such images on render; the saved markup stays canonical.
 * Images that already carry a width, and images from anywhere else (the media library sizes its own), are left alone.
 *
 * @param string $html Block HTML.
 */
function theme_image_size( string $html ): string {
	static $sizes = array();
	$tags         = new \WP_HTML_Tag_Processor( $html );
	$base         = get_theme_file_uri( 'assets/images/' );
	// Content saved with a path relative to the site root (/wp-content/themes/...) counts as well.
	$root = (string) wp_parse_url( $base, PHP_URL_PATH );
	while ( $tags->next_tag( 'img' ) ) {
		$src = (string) $tags->get_attribute( 'src' );
		if ( null !== $tags->get_attribute( 'width' ) || ! ( str_starts_with( $src, $base ) || str_starts_with( $src, $root ) ) ) {
			continue;
		}
		$file = basename( (string) wp_parse_url( $src, PHP_URL_PATH ) );
		if ( ! array_key_exists( $file, $sizes ) ) {
			$path = get_theme_file_path( 'assets/images/' . $file );
			if ( ! is_readable( $path ) ) {
				$sizes[ $file ] = false;
			} elseif ( str_ends_with( $file, '.svg' ) ) {
				// An SVG has no pixel size for wp_getimagesize(); the drawings of the theme state theirs on the root element.
				$sizes[ $file ] = preg_match( '/<svg[^>]*?\swidth="(\d+)"[^>]*?\sheight="(\d+)"/', (string) file_get_contents( $path ), $size ) ? array( (int) $size[1], (int) $size[2] ) : false; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.
			} else {
				$sizes[ $file ] = wp_getimagesize( $path );
			}
		}
		if ( $sizes[ $file ] ) {
			$tags->set_attribute( 'width', (string) $sizes[ $file ][0] );
			$tags->set_attribute( 'height', (string) $sizes[ $file ][1] );
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', __NAMESPACE__ . '\theme_image_size' );
add_filter( 'render_block_core/cover', __NAMESPACE__ . '\theme_image_size' );

/**
 * An image block with a fixed height but no aspect ratio (common after a migration: width and height in pixels from the
 * old page) stretched its image: core sets the height inline, max-width shrinks the width on smaller screens, and
 * without object-fit the picture is squeezed. The height then comes from the image itself (height: auto), so it keeps
 * its proportions at every width. A height without a width is a choice (a logo at 1.5rem): the height stays, the
 * width follows from the aspect ratio of the file (width: auto, which also overrides the width attribute), and in a
 * column narrower than that the image shrinks inside its box instead of being squeezed (object-fit: contain). The
 * aspect ratio auto (Original in the editor, which Leitvia Studio also writes for a height alone) counts as none: core
 * would keep the width attribute of the file and stretch the image to it; with a height alone its inline aspect-ratio
 * goes, so the ratio of the width and height attributes holds for a lazy image too. With an aspect ratio of its own the block
 * crops (object-fit: cover) and stays as core renders it. Done on render, because a
 * stylesheet cannot beat the inline height without !important; the saved markup stays as it is, and Leitvia Studio
 * warns about such blocks when they are written (leitvia_image_fixed_height).
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function image_height_from_file( string $html, array $block ): string {
	if ( empty( $block['attrs']['height'] ) || ! in_array( $block['attrs']['aspectRatio'] ?? '', array( '', 'auto' ), true ) ) {
		return $html;
	}
	$tags = new \WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag( 'img' ) ) {
		$style = (string) $tags->get_attribute( 'style' );
		if ( empty( $block['attrs']['width'] ) ) {
			// Inline aspect-ratio auto hid the ratio of the width and height attributes. A lazy image with sizes="auto" is
			// size-contained until it loads (HTML rendering rules), so it had no ratio and took the width of its column.
			$style = (string) preg_replace( '/(^|;)\s*aspect-ratio\s*:\s*auto\s*(?=;|$)/i', '', $style );
			$tags->set_attribute( 'style', ltrim( rtrim( $style, '; ' ) . ';width:auto' . ( str_contains( $style, 'object-fit' ) ? '' : ';object-fit:contain' ), ';' ) );
		} else {
			$style = (string) preg_replace( '/(^|;)\s*height\s*:[^;]*/i', '$1height:auto', $style, -1, $count );
			if ( $count ) {
				$tags->set_attribute( 'style', $style );
			}
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', __NAMESPACE__ . '\image_height_from_file', 10, 2 );

/**
 * The image style arch draws a half circle over the top of the photo. A landscape ratio that suits a wide screen (16:9
 * at the stage) leaves only a flat bow above a thin strip on a phone. The ratio of the block therefore moves from the
 * inline style of the image into the custom property --leitvia-arch-ratio, which core--image.css uses from tablet
 * width on, while phones show an arch up to 4:3 as a portrait (4:5). A wider one (the ratio of the block, else of the
 * file) gets the class is-arch-wide and a square there, so a wide motif keeps more than its middle. Done on render,
 * because a stylesheet cannot beat the inline aspect-ratio without !important; the saved markup stays as it is.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function arch_ratio( string $html, array $block ): string {
	if ( ! str_contains( (string) ( $block['attrs']['className'] ?? '' ), 'is-style-arch' ) ) {
		return $html;
	}
	$ratio = (string) ( $block['attrs']['aspectRatio'] ?? '' );
	$tags  = new \WP_HTML_Tag_Processor( $html );
	if ( ! $tags->next_tag( 'img' ) ) {
		return $html;
	}
	if ( '' !== $ratio ) {
		$style = (string) preg_replace( '/(^|;)\s*aspect-ratio\s*:/i', '$1--leitvia-arch-ratio:', (string) $tags->get_attribute( 'style' ), 1, $count );
		if ( $count ) {
			$tags->set_attribute( 'style', $style );
		}
		$parts = array_map( 'floatval', explode( '/', $ratio ) ) + array( 1 => 1.0 );
		$width = $parts[0];
		$high  = $parts[1];
	} else {
		$width = (float) $tags->get_attribute( 'width' );
		$high  = (float) $tags->get_attribute( 'height' );
	}
	$html = $tags->get_updated_html();
	// 0.01 above 4:3, so 4/3 itself stays a portrait.
	if ( $width > 0 && $high > 0 && $width / $high > 4 / 3 + 0.01 ) {
		$tags = new \WP_HTML_Tag_Processor( $html );
		$tags->next_tag();
		$tags->add_class( 'is-arch-wide' );
		$html = $tags->get_updated_html();
	}
	return $html;
}
add_filter( 'render_block_core/image', __NAMESPACE__ . '\arch_ratio', 10, 2 );

/**
 * The lightbox of core ("Enlarge on click", theme.json settings.blocks.core/image.lightbox) is on for every image
 * that links nowhere. Core brings the dialog, focus handling, Escape, arrow keys and the previous and next buttons
 * inside a gallery. The theme adjusts these things here, the button text below:
 *
 * - Decorative images (empty alt, such as logos and ornaments) stay plain: there is nothing to look at more closely,
 *   and a button "Enlarge" for an image without a description would only be one more tab stop. So do images with a
 *   height and no width, the way a logo or lockup is set (image_height_from_file()), with an alt text too. A gallery
 *   decides for all its images, so they are left alone there, as is an image whose editor set the lightbox explicitly.
 * - Images inside a block of a plugin (a slider, a before and after comparison, an image with hotspots) stay plain
 *   too: that block has its own controls on the image, and a second button there would cover them.
 * - Outside galleries the lightbox is for articles: single posts and other single entries, not pages. Pages are
 *   composed of patterns whose images are part of the layout (overlaps, teasers, heroes); the trigger would change
 *   their stacking and add a tab stop to every card. An image on a page still opens when its editor switches
 *   "Enlarge on click" on.
 * - Gallery images open in full. Core sizes the lightbox like the thumbnail, so a cropped gallery (the default)
 *   showed the crop there too; "contain" makes core measure the uncropped image instead.
 *
 * @param array          $block        Parsed block.
 * @param array          $source       Unused.
 * @param \WP_Block|null $parent_block Parent block.
 */
function lightbox_image( array $block, array $source = array(), $parent_block = null ): array {
	if ( 'core/image' !== $block['blockName'] || isset( $block['attrs']['lightbox'] ) ) {
		return $block;
	}
	$parent = $parent_block instanceof \WP_Block ? (string) $parent_block->name : '';
	if ( 'core/gallery' === $parent ) {
		$block['attrs']['scale'] = 'contain';
	} elseif ( ! is_singular() || is_page() || ( '' !== $parent && ! str_starts_with( $parent, 'core/' ) ) || preg_match( '/<img\b[^>]*\balt=""/', (string) ( $block['innerHTML'] ?? '' ) ) || ( ! empty( $block['attrs']['height'] ) && empty( $block['attrs']['width'] ) ) ) {
		$block['attrs']['lightbox'] = array( 'enabled' => false );
	}
	return $block;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\lightbox_image', 10, 3 );

/**
 * The buttons of the lightbox show their text next to the icon ("Close", "Previous", "Next"), so they say what they do
 * without hovering. Core shows icons only; a gallery that saved its own choice of buttons keeps it.
 *
 * @param array          $context      Block context.
 * @param array          $block        Parsed block.
 * @param \WP_Block|null $parent_block Parent block.
 */
function lightbox_button_text( array $context, array $block, $parent_block = null ): array {
	if ( 'core/image' !== $block['blockName'] ) {
		return $context;
	}
	$chosen = $parent_block instanceof \WP_Block && 'core/gallery' === $parent_block->name && isset( $parent_block->parsed_block['attrs']['navigationButtonType'] );
	if ( ! $chosen ) {
		$context['navigationButtonType'] = 'both';
	}
	return $context;
}
add_filter( 'render_block_context', __NAMESPACE__ . '\lightbox_button_text', 10, 3 );

/**
 * The trigger button of core's lightbox gets its name ("Enlarge") only from the Interactivity API in the browser; the
 * server drops an aria-label written into the markup, because it cannot resolve the binding. Until hydration, without
 * JavaScript and in an accessibility check that runs on load, it was a button without a name (axe button-name, WCAG
 * 4.1.2). A visually hidden text gives it that name; once hydrated, the aria-label of core takes over with the same words.
 *
 * @param string $content Rendered block HTML, after core added the lightbox (priority 15).
 */
function lightbox_trigger_label( string $content ): string {
	return (string) preg_replace( '/<button\s+class="lightbox-trigger"[^>]*>/', '$0<span class="screen-reader-text">' . esc_html__( 'Enlarge', 'leitvia' ) . '</span>', $content, 1 );
}
add_filter( 'render_block_core/image', __NAMESPACE__ . '\lightbox_trigger_label', 20 );

/**
 * Pinch zoom in the lightbox of core images (WCAG 1.4.4, 1.4.10), for every lightbox of the site, the scroll gallery
 * of Leitvia Pro included. Core cancels every touchmove on the open overlay (actions.handleTouchMove calls
 * preventDefault), which also cancels the pinch of two fingers, so an enlarged image could not be zoomed on a phone.
 * The overlay is printed without that directive; core--image.css gives it touch-action: pinch-zoom instead, so one
 * finger still does not scroll the page behind it. Swipe to the next image (touchstart, touchend), Escape and the
 * close button stay as core made them.
 */
function lightbox_pinch_zoom(): void {
	if ( ! function_exists( 'block_core_image_print_lightbox_overlay' ) || ! has_action( 'wp_footer', 'block_core_image_print_lightbox_overlay' ) ) {
		return;
	}
	remove_action( 'wp_footer', 'block_core_image_print_lightbox_overlay' );
	ob_start();
	block_core_image_print_lightbox_overlay();
	echo str_replace( 'data-wp-on--touchmove="actions.handleTouchMove"', '', (string) ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup of core, escaped there.
}
add_action( 'wp_footer', __NAMESPACE__ . '\lightbox_pinch_zoom', 9 );
