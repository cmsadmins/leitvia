<?php
/**
 * Block core/table: scroll region and columns of figures. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * Makes the outer element of a block keyboard focusable, so wide content can be scrolled with the arrow keys
 * in every browser (WCAG 2.1.1). An existing tabindex is kept.
 *
 * @param string $html       Block HTML.
 * @param string $tag        Outer tag name.
 * @param string $class_name Outer class name.
 */
function add_scroll_region( string $html, string $tag, string $class_name ): string {
	$tags = new \WP_HTML_Tag_Processor( $html );
	if ( ! $tags->next_tag(
		array(
			'tag_name'   => $tag,
			'class_name' => $class_name,
		)
	) ) {
		return $html;
	}
	if ( null === $tags->get_attribute( 'tabindex' ) ) {
		$tags->set_attribute( 'tabindex', '0' );
	}
	return $tags->get_updated_html();
}

/**
 * Table blocks scroll sideways when their columns do not fit, see core--table.css. A captioned figure is named by
 * its figcaption already; role="region" is not allowed on a figure with a caption (ARIA in HTML), so none is added.
 *
 * @param string $html Block HTML.
 */
function table_scroll_region( string $html ): string {
	return add_scroll_region( $html, 'figure', 'wp-block-table' );
}
add_filter( 'render_block_core/table', __NAMESPACE__ . '\table_scroll_region' );

/**
 * Comparison tables align figures to the end, text to the start: a column after the first whose body cells (not the
 * footer) are all numbers or prices (a short word before, a currency, percent or short unit after, "/ month" and the
 * like; empty cells and dashes do not count) gets the class is-figure on each of its cells, head and footer too, see
 * core--table.css.
 * Columns with words ("Up to 5", "Unlimited") stay at the start. A table with merged cells is left as it is.
 *
 * @param string $html Block HTML.
 */
function table_figure_columns( string $html ): string {
	if ( ! str_contains( $html, 'is-style-comparison' ) || str_contains( $html, 'colspan' ) ) {
		return $html;
	}
	$figures = array();
	// The body decides; the footer may sum up in words ("On request") and follows the column.
	preg_match_all( '#<tbody\b.*?</tbody>#is', $html, $sections );
	foreach ( $sections[0] as $section ) {
		preg_match_all( '#<tr\b[^>]*>(.*?)</tr>#is', $section, $rows );
		foreach ( $rows[1] as $row ) {
			preg_match_all( '#<t[hd]\b[^>]*>(.*?)</t[hd]>#is', $row, $cells );
			foreach ( $cells[1] as $column => $cell ) {
				$text = trim( (string) preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $cell ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
				if ( 0 === $column || preg_match( '/^[\-\x{2013}\x{2014}]?$/u', $text ) ) {
					continue;
				}
				$figure             = 1 === preg_match( '/^(?:\p{L}{1,4}\.? )?[+\-\x{2212}~<>\p{Sc}]* ?\d[\d.,\x{2009}\x{202F} ]*(?: ?(?:\p{Sc}|%|\p{L}{1,4}\.?))?(?: ?\/ ?\p{L}{1,8}\.?)?$/u', $text );
				$figures[ $column ] = ( $figures[ $column ] ?? true ) && $figure;
			}
		}
	}
	$figures = array_filter( $figures );
	if ( ! $figures ) {
		return $html;
	}
	$tags   = new \WP_HTML_Tag_Processor( $html );
	$column = -1;
	while ( $tags->next_tag() ) {
		$name = $tags->get_tag();
		if ( 'TR' === $name && ! $tags->is_tag_closer() ) {
			$column = -1;
		} elseif ( in_array( $name, array( 'TH', 'TD' ), true ) && ! $tags->is_tag_closer() ) {
			++$column;
			if ( isset( $figures[ $column ] ) ) {
				$tags->add_class( 'is-figure' );
			}
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/table', __NAMESPACE__ . '\table_figure_columns' );
