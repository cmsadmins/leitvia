<?php
/**
 * The login page of WordPress (wp-login.php) in the look of the site. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * Loads assets/css/login.css with the custom properties of the global styles before it, since wp-login.php prints no
 * theme styles, and the logo of the site (the custom logo, which a block theme keeps in the option site_logo, else the
 * site icon) as the image of the logo link. Without either the link shows the name of the site as text
 * (login_logo_class()). All files come from this site. Runs on login_enqueue_scripts.
 */
function login_styles(): void {
	$file = 'assets/css/login.css';
	wp_enqueue_style( 'leitvia-login', get_theme_file_uri( $file ), array( 'login' ), wp_get_theme()->get( 'Version' ) );
	$css  = wp_get_global_stylesheet( array( 'variables' ) );
	$logo = login_logo_url();
	if ( '' !== $logo ) {
		$css .= sprintf( '.login #login h1 a{background-image:url("%s")}', esc_url( $logo ) );
	}
	wp_add_inline_style( 'leitvia-login', $css );
}
add_action( 'login_enqueue_scripts', __NAMESPACE__ . '\login_styles' );
// The font faces of theme.json, local files of the theme; core prints them in wp_head only.
add_action( 'login_head', 'wp_print_font_faces' );

/**
 * Address of the logo image for the login page: the custom logo, else the site icon, else ''.
 */
function login_logo_url(): string {
	$id  = (int) get_theme_mod( 'custom_logo' );
	$url = $id ? wp_get_attachment_image_url( $id, 'medium' ) : false;
	return is_string( $url ) ? $url : get_site_icon_url( 192 );
}

/**
 * The logo links to the home page of the site, not to WordPress.org. Runs on login_headerurl.
 */
function login_logo_link(): string {
	return home_url( '/' );
}
add_filter( 'login_headerurl', __NAMESPACE__ . '\login_logo_link' );

/**
 * The text of the logo link is the name of the site: the accessible name beside the logo image, the visible text
 * without one. Runs on login_headertext.
 */
function login_logo_text(): string {
	return get_bloginfo( 'name', 'display' );
}
add_filter( 'login_headertext', __NAMESPACE__ . '\login_logo_text' );

/**
 * Without a logo or icon the logo link shows its text (class leitvia-login-name in login.css). Runs on
 * login_body_class, which wp-login.php applies before it prints the link.
 *
 * @param array<int, string> $classes Classes of the body.
 * @return array<int, string>
 */
function login_logo_class( array $classes ): array {
	if ( '' === login_logo_url() ) {
		$classes[] = 'leitvia-login-name';
	}
	return $classes;
}
add_filter( 'login_body_class', __NAMESPACE__ . '\login_logo_class' );
