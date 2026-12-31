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

/**
 * With breadcrumb_title hidden in post_details() the trail of a post ends at the step above it, a link like the others:
 * the title goes, linked or not, and with it the number of a later page of the post or its comments.
 *
 * @param array $items Breadcrumb items, each with label and url.
 */
function breadcrumbs_without_title( array $items ): array {
	if ( ! is_singular( 'post' ) || 'hidden' !== post_details()['breadcrumb_title'] ) {
		return $items;
	}
	$here = get_permalink( get_queried_object_id() );
	return array_values( array_filter( $items, static fn( $item ): bool => ! empty( $item['url'] ) && $here !== $item['url'] ) );
}
add_filter( 'block_core_breadcrumbs_items', __NAMESPACE__ . '\breadcrumbs_without_title', 30 );

/**
 * Core marks every crumb without a link as the current page. A step without a page of its own (the group of a page in
 * Leitvia Studio) is plain text between the links: only the last crumb keeps aria-current.
 *
 * @param string $html Rendered block.
 */
function one_current_crumb( string $html ): string {
	$count = substr_count( $html, 'aria-current=' );
	$tags  = new \WP_HTML_Tag_Processor( $html );
	while ( $count > 1 && $tags->next_tag( 'span' ) ) {
		if ( null !== $tags->get_attribute( 'aria-current' ) ) {
			$tags->remove_attribute( 'aria-current' );
			--$count;
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/breadcrumbs', __NAMESPACE__ . '\one_current_crumb' );

/**
 * A page that holds a Breadcrumbs block in its content (inside the first section, on the ground of its hero) shows that
 * trail alone: the block of the template, outside the content, renders nothing there.
 *
 * @param string|null $pre   Markup an earlier filter returned, null to render the block.
 * @param array       $block Parsed block.
 * @return string|null
 */
function content_breadcrumbs_first( $pre, array $block ) {
	if ( null !== $pre || 'core/breadcrumbs' !== ( $block['blockName'] ?? '' ) || ! is_singular() || doing_filter( 'the_content' ) ) {
		return $pre;
	}
	return has_block( 'core/breadcrumbs', get_queried_object() ) ? '' : null;
}
add_filter( 'pre_render_block', __NAMESPACE__ . '\content_breadcrumbs_first', 10, 2 );
