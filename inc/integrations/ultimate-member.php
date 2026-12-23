<?php
/**
 * Ultimate Member in the theme. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * Ultimate Member in the tokens of the theme (assets/css/blocks/um-block--um-forms.css). The block um-block/um-forms
 * loads the stylesheet through register_block_styles(); every form of the plugin, from a shortcode or from its blocks
 * for account and password reset, which render the shortcodes, passes do_shortcode_tag and loads it here (a block
 * theme renders the content before wp_head, so it lands in the head). The current tab of the account and the profile
 * gets aria-current, which the plugin marks by a class only. Without Ultimate Member the shortcodes never render.
 *
 * @param mixed  $output Output of the shortcode; another filter may have returned something else.
 * @param string $tag    Shortcode name.
 * @return mixed
 */
function ultimate_member_styles( $output, $tag ) {
	$tags = array( 'ultimatemember', 'ultimatemember_login', 'ultimatemember_register', 'ultimatemember_password', 'ultimatemember_account', 'ultimatemember_profile' );
	if ( ! in_array( $tag, $tags, true ) || ! is_string( $output ) ) {
		return $output;
	}
	$file = 'assets/css/blocks/um-block--um-forms.css';
	wp_enqueue_style( 'leitvia-um-block--um-forms', get_theme_file_uri( $file ), array(), wp_get_theme()->get( 'Version' ) );
	wp_style_add_data( 'leitvia-um-block--um-forms', 'path', get_theme_file_path( $file ) );
	$html   = new \WP_HTML_Tag_Processor( $output );
	$active = false;
	while ( $html->next_tag() ) {
		// The links of a profile tab (one for phones, one for wider screens) hold no div, so the next div ends the tab.
		if ( 'DIV' === $html->get_tag() ) {
			$active = $html->has_class( 'um-profile-nav-item' ) && $html->has_class( 'active' );
		} elseif ( 'A' === $html->get_tag() && ( $active || ( $html->has_class( 'um-account-link' ) && $html->has_class( 'current' ) ) ) ) {
			$html->set_attribute( 'aria-current', 'page' );
		}
	}
	return $html->get_updated_html();
}
add_filter( 'do_shortcode_tag', __NAMESPACE__ . '\ultimate_member_styles', 10, 2 );
