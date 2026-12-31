<?php
/**
 * Block core/categories: category chips. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * The Chips style of the categories block (patterns/hidden-page-category-chips.php) starts with a link to all posts,
 * marked as the current page on the posts index; core marks the current category (current-cat, aria-current). With a
 * static front page and no posts page there is no index to link to, and the list starts with the categories.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 */
function category_chips_all( string $html, array $block ): string {
	if ( ! in_array( 'is-style-chips', explode( ' ', $block['attrs']['className'] ?? '' ), true ) ) {
		return $html;
	}
	// The block lists the terms of another taxonomy (patterns/content-term-chips.php): then "All" leads to the archive of
	// its post type, if that type has one.
	$taxonomy = (string) ( $block['attrs']['taxonomy'] ?? 'category' );
	if ( 'category' === $taxonomy ) {
		$page    = (int) get_option( 'page_for_posts' );
		$url     = $page ? get_permalink( $page ) : ( 'posts' === get_option( 'show_on_front' ) ? home_url( '/' ) : '' );
		$current = is_home();
	} else {
		$type    = (string) ( get_taxonomy( $taxonomy )->object_type[0] ?? '' );
		$url     = '' === $type ? '' : (string) get_post_type_archive_link( $type );
		$current = '' !== $type && is_post_type_archive( $type );
	}
	// By post_details() the chips of a category page name its direct children alone, without "All" and with nothing where
	// there are none. A child stays while a category below it has posts, even if it has none of its own.
	if ( 'category' === $taxonomy && is_category() && 'children' === post_details()['category_chips'] ) {
		$items = wp_list_categories(
			array(
				'echo'             => false,
				'title_li'         => '',
				'show_option_none' => '',
				'show_count'       => ! empty( $block['attrs']['showPostCounts'] ),
				'hide_empty'       => empty( $block['attrs']['showEmpty'] ),
				'child_of'         => get_queried_object_id(),
				'depth'            => 1,
			)
		);
		return $items ? (string) preg_replace_callback( '#(<ul\b[^>]*>).*(</ul>)#s', fn( array $ul ): string => $ul[1] . $items . $ul[2], $html, 1 ) : '';
	}
	$item = ! $url ? '' : sprintf(
		'<li class="cat-item"><a href="%1$s"%2$s>%3$s</a></li>',
		esc_url( $url ),
		$current ? ' aria-current="page"' : '',
		esc_html_x( 'All', 'all post categories', 'leitvia' )
	);
	// A site with dozens of categories would fill the screen with chips before the first post: from thirteen on, the
	// row keeps the twelve with the most posts and the current one, the rest stay reachable on the posts themselves.
	if ( substr_count( $html, '<li' ) > 12 && ! str_contains( $html, 'class="children"' ) ) {
		$terms = get_terms(
			array(
				'taxonomy' => $taxonomy,
				'orderby'  => 'count',
				'order'    => 'DESC',
				'number'   => 12,
				'fields'   => 'ids',
			)
		);
		$keep  = is_array( $terms ) ? array_map( 'intval', $terms ) : array();
		$html  = preg_replace_callback(
			'#<li class="cat-item cat-item-(\d+)(?: [^"]*)?">.*?</li>#s',
			fn( array $li ): string => in_array( (int) $li[1], $keep, true ) || str_contains( $li[0], 'current-cat' ) ? $li[0] : '',
			$html
		);
	}
	if ( '' === $item ) {
		return $html;
	}
	return preg_replace_callback( '/<ul\b[^>]*>/', fn( array $ul ): string => $ul[0] . $item, $html, 1 );
}
add_filter( 'render_block_core/categories', __NAMESPACE__ . '\category_chips_all', 10, 2 );

/**
 * Drops a navigation around nothing, such as the chips of a category without children (category_chips_all()), so no
 * empty landmark stays.
 *
 * @param string $html Block HTML.
 */
function drop_empty_navigation( string $html ): string {
	return preg_match( '#^<nav\b[^>]*>\s*</nav>$#', trim( $html ) ) ? '' : $html;
}
add_filter( 'render_block_core/group', __NAMESPACE__ . '\drop_empty_navigation' );
