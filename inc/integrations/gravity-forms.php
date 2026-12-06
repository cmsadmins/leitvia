<?php
/**
 * Gravity Forms in the theme. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * Gravity Forms in the tokens of the theme (assets/css/blocks/gravityforms--form.css). The block gravityforms/form
 * loads the stylesheet through register_block_styles(); a form of the shortcode loads it here. Runs on
 * gform_enqueue_scripts, which fires only while Gravity Forms is active and puts a form on the page. The theme needs
 * no form plugin; without Gravity Forms none of the five hooks below ever runs.
 */
function enqueue_gravity_forms_styles(): void {
	$file = 'assets/css/blocks/gravityforms--form.css';
	wp_enqueue_style( 'leitvia-gravityforms--form', get_theme_file_uri( $file ), array(), wp_get_theme()->get( 'Version' ) );
	wp_style_add_data( 'leitvia-gravityforms--form', 'path', get_theme_file_path( $file ) );
}
add_action( 'gform_enqueue_scripts', __NAMESPACE__ . '\enqueue_gravity_forms_styles', 10, 0 );

/**
 * Orbital prints the colors and sizes of each form in a style element with an id selector, which a rule of the
 * theme could only outweigh with !important. Without it Orbital falls back to the custom properties of its stylesheet,
 * which the theme sets from the tokens. Colors chosen in the form block of Gravity Forms then no longer apply; the
 * token set of the site decides. The same goes for the look of image choice fields picked in the block (card or no
 * card, square or round): Gravity Forms reads it from the styles of the form, so they keep its default, a square card.
 * Runs on gform_pre_render, before the form markup is built.
 *
 * @param mixed $form Form object of Gravity Forms.
 * @return mixed
 */
function gravity_forms_theme_styles( $form ) {
	if ( is_array( $form ) ) {
		$form['styles'] = false;
	}
	return $form;
}
add_filter( 'gform_pre_render', __NAMESPACE__ . '\gravity_forms_theme_styles' );

/**
 * The next, back and submit buttons of a form take the button of the theme (theme.json elements.button) in every style
 * variation: the Gravity Forms 2.5 theme gives them no colors. Back stays an outline (gravityforms--form.css). Orbital
 * keeps its own button rules and reads the tokens from its custom properties. An image button keeps its markup, it has
 * no text a button style could carry. Runs on gform_next_button, gform_previous_button and gform_submit_button.
 *
 * @param mixed $button Button markup of Gravity Forms; another filter may have returned something else.
 * @return mixed
 */
function gravity_forms_button( $button ) {
	if ( ! is_string( $button ) ) {
		return $button;
	}
	$tags = new \WP_HTML_Tag_Processor( $button );
	while ( $tags->next_tag() ) {
		if ( in_array( $tags->get_tag(), array( 'INPUT', 'BUTTON' ), true ) ) {
			// Gravity Forms 3 renders an image button as a button with an img inside, older versions as input type image.
			if ( 'image' === strtolower( (string) $tags->get_attribute( 'type' ) ) || $tags->has_class( 'gform_image_button' ) ) {
				return $button;
			}
			$tags->add_class( 'wp-element-button' );
			break;
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'gform_next_button', __NAMESPACE__ . '\gravity_forms_button' );
add_filter( 'gform_previous_button', __NAMESPACE__ . '\gravity_forms_button' );
add_filter( 'gform_submit_button', __NAMESPACE__ . '\gravity_forms_button' );
