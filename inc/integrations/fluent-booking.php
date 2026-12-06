<?php
/**
 * FluentBooking in the theme. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * Fluent Booking in the tokens of the theme (assets/css/blocks/fluent-booking--calendar.css). Every calendar of the
 * plugin, from the shortcode [fluent_booking] or from its block fluent-booking/calendar, which renders that shortcode,
 * passes do_shortcode_tag: the stylesheet loads here (a block theme renders the content before wp_head, so it lands in
 * the head), and the dark theme of the plugin becomes its light one. Its dark rules write fixed colors such as white
 * day numbers, which would sit on the surface of the card; the token set of the site decides light or dark instead.
 * Without Fluent Booking the shortcode never renders.
 *
 * @param mixed  $output Output of the shortcode; another filter may have returned something else.
 * @param string $tag    Shortcode name.
 * @return mixed
 */
function fluent_booking_calendar( $output, $tag ) {
	if ( 'fluent_booking' !== $tag ) {
		return $output;
	}
	remove_filter( 'fluent_booking/public_event_vars', __NAMESPACE__ . '\fluent_booking_title_tag' );
	if ( ! is_string( $output ) ) {
		return $output;
	}
	$file = 'assets/css/blocks/fluent-booking--calendar.css';
	wp_enqueue_style( 'leitvia-fluent-booking--calendar', get_theme_file_uri( $file ), array(), wp_get_theme()->get( 'Version' ) );
	wp_style_add_data( 'leitvia-fluent-booking--calendar', 'path', get_theme_file_path( $file ) );
	return str_replace( 'fcal-dark-mode', 'fcal-light-mode', $output );
}
add_filter( 'do_shortcode_tag', __NAMESPACE__ . '\fluent_booking_calendar', 10, 2 );

/**
 * The title of the event in a calendar of Fluent Booking on a page of the site is an h2, so the page keeps one h1, its
 * own title. The plugin takes the level from title_tag of the data it hands its script (h2, h3 or h4) and prints an h1
 * without it. Only while the shortcode renders (fluent_booking_title_level()): the booking pages of the plugin itself
 * have no other title and keep their h1.
 *
 * @param mixed $vars Data of the calendar script.
 * @return mixed
 */
function fluent_booking_title_tag( $vars ) {
	return is_array( $vars ) && empty( $vars['title_tag'] ) ? array( 'title_tag' => 'h2' ) + $vars : $vars;
}

/**
 * Hands the calendar of the shortcode [fluent_booking] the level of its title, see fluent_booking_title_tag();
 * fluent_booking_calendar() takes it back once the shortcode has rendered.
 *
 * @param mixed  $output Short-circuit value of the shortcode, false to render it.
 * @param string $tag    Shortcode name.
 * @return mixed
 */
function fluent_booking_title_level( $output, $tag ) {
	if ( 'fluent_booking' === $tag ) {
		add_filter( 'fluent_booking/public_event_vars', __NAMESPACE__ . '\fluent_booking_title_tag' );
	}
	return $output;
}
add_filter( 'pre_do_shortcode_tag', __NAMESPACE__ . '\fluent_booking_title_level', 10, 2 );
