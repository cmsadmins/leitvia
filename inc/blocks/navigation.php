<?php
/**
 * Navigation: documentation section pages, page lists and submenus. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * The documentation sidebar marks its page list with this class, see patterns/hidden-page-docs-sidebar.php.
 */
const DOCS_PAGES_CLASS = 'leitvia-docs-pages';

/**
 * On the documentation template the sidebar's page list shows the current documentation section: the topmost
 * ancestor page first, then its child pages, instead of every page of the site. Other page lists and a parent page
 * set in the editor are left alone.
 *
 * @param string|null $html  Markup from an earlier filter, null to render normally.
 * @param array       $block Parsed block.
 */
function docs_section_pages( ?string $html, array $block ): ?string {
	if ( null !== $html
		|| 'core/page-list' !== $block['blockName']
		|| ! empty( $block['attrs']['parentPageID'] )
		|| ! in_array( DOCS_PAGES_CLASS, explode( ' ', $block['attrs']['className'] ?? '' ), true )
		|| ! is_page_template( 'page-docs' ) ) {
		return $html;
	}
	$page      = get_queried_object_id();
	$ancestors = get_post_ancestors( $page );
	$root      = $ancestors ? (int) end( $ancestors ) : $page;

	$block['attrs']['parentPageID'] = $root;
	$children                       = render_block( $block );

	$current = $root === $page;
	$item    = sprintf(
		'<li class="wp-block-pages-list__item%1$s"><a class="wp-block-pages-list__item__link" href="%2$s"%3$s>%4$s</a></li>',
		$current ? ' current-menu-item' : '',
		esc_url( get_permalink( $root ) ),
		$current ? ' aria-current="page"' : '',
		esc_html( get_the_title( $root ) )
	);
	if ( '' === trim( (string) $children ) ) {
		return '<ul class="wp-block-page-list ' . DOCS_PAGES_CLASS . '">' . $item . '</ul>';
	}
	return preg_replace_callback( '/<ul\b[^>]*>/', fn( array $ul ): string => $ul[0] . $item, $children, 1 );
}
add_filter( 'pre_render_block', __NAMESPACE__ . '\docs_section_pages', 10, 2 );

/**
 * A page list inside a navigation gives its pages to the list of the navigation. Core keeps its own <ul>, so the header
 * of a site without a menu, where core falls back to a page list, had a list directly in a list (WCAG 1.3.1).
 *
 * @param string    $html     Rendered block.
 * @param array     $block    Parsed block.
 * @param \WP_Block $instance Block instance; every child of a navigation has the context showSubmenuIcon.
 */
function page_list_items_in_navigation( string $html, array $block, \WP_Block $instance ): string {
	if ( ! array_key_exists( 'showSubmenuIcon', $instance->context ) ) {
		return $html;
	}
	return preg_replace( '#^\s*<ul\b[^>]*>(.*)</ul>\s*$#s', '$1', $html ) ?? $html;
}
add_filter( 'render_block_core/page-list', __NAMESPACE__ . '\page_list_items_in_navigation', 10, 3 );

/**
 * Entry that leads to the page of a submenu parent, see submenu_parent_link().
 *
 * @param string $url     Address of the parent.
 * @param string $label   Label of the parent, safe markup as core printed it.
 * @param bool   $current Whether the parent is the current page.
 */
function submenu_parent_item( string $url, string $label, bool $current ): string {
	return sprintf(
		'<li class="wp-block-navigation-item wp-block-navigation-link"><a class="wp-block-navigation-item__content" href="%s"%s><span class="wp-block-navigation-item__label">%s</span></a></li>',
		esc_url( $url ),
		$current ? ' aria-current="page"' : '',
		$label
	);
}

/**
 * Where submenus open on click (submenuVisibility click, as in the header patterns), core prints the parent as a button
 * and drops its link: the page of the parent could not be reached with pointer or keyboard. The page becomes the first
 * entry of its own submenu, under the label of the parent. It lies in the closed submenu, so the menu bar gains no tab
 * stop, and screen readers hear the button first and the link once the submenu is open. Parents without an address of
 * their own (none, or an anchor) stay as they are.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 */
function submenu_parent_link( string $html, array $block ): string {
	$url = trim( (string) ( $block['attrs']['url'] ?? '' ) );
	if ( '' === $url || '#' === $url[0] || ! preg_match( '#^\s*<li\b[^>]*\bclass="([^"]*\bopen-on-click\b[^"]*)"#', $html, $item ) ) {
		return $html;
	}
	$entry = submenu_parent_item( $url, wp_kses_post( (string) ( $block['attrs']['label'] ?? '' ) ), str_contains( $item[1], 'current-menu-item' ) );
	return preg_replace_callback( '#<ul\b[^>]*\bwp-block-navigation__submenu-container\b[^>]*>#', static fn( array $open ): string => $open[0] . $entry, $html, 1 ) ?? $html;
}
add_filter( 'render_block_core/navigation-submenu', __NAMESPACE__ . '\submenu_parent_link', 10, 2 );

/**
 * The same for a page list in a navigation, the fallback of a site without a menu: a page with child pages is a button
 * there too. The markup of core names no ID, so the page is found by its title among the pages that have children.
 * ponytail: two parent pages with the same title stay without the entry; match by position if that ever matters.
 *
 * @param string $html Rendered block.
 */
function page_list_parent_links( string $html ): string {
	if ( ! str_contains( $html, 'open-on-click' ) ) {
		return $html;
	}
	$pages   = get_pages();
	$parents = array_flip( wp_list_pluck( $pages, 'post_parent' ) );
	$links   = array();
	foreach ( $pages as $page ) {
		if ( isset( $parents[ $page->ID ] ) ) {
			// The title as core prints it in the list: the stored one, without the filter the_title.
			$title           = wp_kses_post( $page->post_title );
			$links[ $title ] = isset( $links[ $title ] ) ? '' : (string) get_permalink( $page );
		}
	}
	return preg_replace_callback(
		'#<li class="wp-block-pages-list__item([^"]*)"[^>]*><button\b[^>]*>(.*?)</button><span\b[^>]*>.*?</span><ul class="wp-block-navigation__submenu-container">#s',
		static fn( array $item ): string => $item[0] . ( empty( $links[ $item[2] ] ) ? '' : submenu_parent_item( $links[ $item[2] ], $item[2], str_contains( $item[1], 'current-menu-item' ) ) ),
		$html
	) ?? $html;
}
add_filter( 'render_block_core/page-list', __NAMESPACE__ . '\page_list_parent_links' );

/**
 * Top-level pages a navigation without a menu shows, see navigation_fallback().
 */
const FALLBACK_PAGES = 5;

/**
 * A navigation without a menu falls back to the navigation core creates from a page list of every page, so a site with
 * fifty pages had a header of eight rows. That fallback, a single page list and nothing else, becomes links to the first
 * FALLBACK_PAGES top-level pages in menu order. A navigation menu a person built (with links, or a page list beside
 * other blocks or below a parent page) stays as it is.
 *
 * @param array $blocks Parsed blocks of the fallback.
 */
function navigation_fallback( array $blocks ): array {
	if ( 1 !== count( $blocks ) || 'core/page-list' !== ( $blocks[0]['blockName'] ?? '' ) || ! empty( $blocks[0]['attrs']['parentPageID'] ) ) {
		return $blocks;
	}
	$pages = get_pages(
		array(
			'parent'      => 0,
			'sort_column' => 'menu_order,post_title',
			'number'      => FALLBACK_PAGES,
		)
	);
	return array_map(
		static fn( \WP_Post $page ): array => array(
			'blockName'    => 'core/navigation-link',
			'attrs'        => array(
				'label' => $page->post_title,
				'type'  => 'page',
				'id'    => $page->ID,
				'url'   => get_permalink( $page ),
				'kind'  => 'post-type',
			),
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			'innerContent' => array(),
		),
		$pages
	);
}
add_filter( 'block_core_navigation_render_fallback', __NAMESPACE__ . '\navigation_fallback' );
