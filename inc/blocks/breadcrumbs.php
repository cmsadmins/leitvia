<?php
/**
 * Block core/breadcrumbs: translated home, plain and distinct items. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * Core starts the Breadcrumbs block with home_url( '/' ), the start page of the default language. On a page in another
 * language the first crumb leads to the start page of that language instead, as Polylang (pll_home_url) or WPML and
 * plugins that answer its filter wpml_home_url name it. Without such a plugin nothing changes.
 *
 * @param array $items Breadcrumb items, each with label and url.
 */
function translated_breadcrumb_home( array $items ): array {
	// Polylang filters home_url() for calls from theme files, so here it would already name the start page of the
	// current language. The item core built is the start page of the default language: compare with that one.
	if ( function_exists( 'pll_home_url' ) && function_exists( 'pll_default_language' ) ) {
		$default = pll_home_url( (string) pll_default_language() );
		$current = pll_home_url();
	} else {
		$default = home_url( '/' );
		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- the filter of WPML, answered by WPML and compatible plugins.
		$current = apply_filters( 'wpml_home_url', $default );
	}
	if ( ! empty( $items[0]['url'] ) && untrailingslashit( $items[0]['url'] ) === untrailingslashit( $default ) ) {
		$items[0]['url'] = $current;
	}
	return $items;
}
add_filter( 'block_core_breadcrumbs_items', __NAMESPACE__ . '\translated_breadcrumb_home' );

/**
 * Breadcrumb labels without soft hyphens, see without_soft_hyphens().
 *
 * @param array $items Breadcrumb items, each with label and url.
 */
function plain_breadcrumbs( array $items ): array {
	foreach ( $items as $index => $item ) {
		if ( is_array( $item ) && isset( $item['label'] ) ) {
			$items[ $index ]['label'] = without_soft_hyphens( $item['label'] );
		}
	}
	return $items;
}
add_filter( 'block_core_breadcrumbs_items', __NAMESPACE__ . '\plain_breadcrumbs' );

/**
 * A posts page named like the category of a post ("News" and the category News) gives two neighbouring crumbs with the
 * same label. One goes: the earlier one stays (it leads to the posts page), unless the later one is the current page.
 *
 * @param array $items Breadcrumb items, each with label and url.
 */
function distinct_breadcrumbs( array $items ): array {
	$last = count( $items ) - 1;
	for ( $i = $last; $i > 0; $i-- ) {
		if ( isset( $items[ $i ]['label'], $items[ $i - 1 ]['label'] ) && 0 === strcasecmp( trim( wp_strip_all_tags( $items[ $i ]['label'] ) ), trim( wp_strip_all_tags( $items[ $i - 1 ]['label'] ) ) ) ) {
			unset( $items[ $i === $last ? $i - 1 : $i ] );
		}
	}
	return array_values( $items );
}
add_filter( 'block_core_breadcrumbs_items', __NAMESPACE__ . '\distinct_breadcrumbs', 20 );
