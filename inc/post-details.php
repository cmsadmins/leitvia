<?php
/**
 * Texts and choices of the single post and the primary category of a post. Its own file, so the patterns of the single
 * post load it where the theme functions are not loaded, as in tests that render the patterns of the theme.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * The primary category of a post as Yoast SEO (_yoast_wpseo_primary_category) or Rank Math (rank_math_primary_category)
 * stores it, 0 without one or when the post is no longer in it.
 *
 * @param int $post_id Post ID.
 */
function primary_category( int $post_id ): int {
	foreach ( array( '_yoast_wpseo_primary_category', 'rank_math_primary_category' ) as $key ) {
		$primary = (int) get_post_meta( $post_id, $key, true );
		if ( $primary && has_term( $primary, 'category', $post_id ) ) {
			return $primary;
		}
	}
	return 0;
}

/**
 * Places of the featured image on the page of its own post, see post_details() and featured_image_place().
 */
const FEATURED_IMAGE_PLACES = array( 'top', 'after_first', 'hidden' );

/**
 * Where the featured image of a post stands on its own page: the choice of post_details() for its type (pages
 * page_featured_image, all other types featured_image), unless a plugin decides for the single post through the filter
 * leitvia_featured_image_place, as Leitvia Studio does with its meta per post.
 *
 * @param int $post_id Post ID.
 */
function featured_image_place( int $post_id ): string {
	$details = post_details();
	$place   = 'page' === get_post_type( $post_id ) ? $details['page_featured_image'] : $details['featured_image'];
	/**
	 * Filters where the featured image of one post stands on its page: top, after_first or hidden.
	 *
	 * @param string $place   Place from post_details().
	 * @param int    $post_id Post ID.
	 */
	$place = (string) apply_filters( 'leitvia_featured_image_place', $place, $post_id );
	return in_array( $place, FEATURED_IMAGE_PLACES, true ) ? $place : 'top';
}

/**
 * Choices of post_details() with a fixed list of values, the default first: whether the date of the last update
 * (updated), the photo of the author from the media library (author_photo), the number of comments, the own excerpt,
 * the title in the breadcrumbs, the tags and the links to the next posts show; where the byline stands (sidebar: beside
 * the text on large screens, title: under the title at every width); whether the table of contents starts closed where
 * it stands above the text (contents); which parts the shared post card has; whether the search lists cards; and
 * whether the chips of a category page name all categories or the children of the current one.
 */
const POST_DETAIL_CHOICES = array(
	'updated'          => array( 'shown', 'hidden' ),
	'byline'           => array( 'sidebar', 'title' ),
	'author_photo'     => array( 'hidden', 'shown' ),
	'comments_count'   => array( 'hidden', 'shown' ),
	'excerpt'          => array( 'shown', 'hidden' ),
	'breadcrumb_title' => array( 'shown', 'hidden' ),
	'tags'             => array( 'shown', 'hidden' ),
	'post_navigation'  => array( 'shown', 'hidden' ),
	'contents'         => array( 'auto', 'collapsed' ),
	'card_excerpt'     => array( 'shown', 'hidden' ),
	'card_date'        => array( 'shown', 'hidden' ),
	'card_read_more'   => array( 'shown', 'hidden' ),
	'search_results'   => array( 'list', 'cards' ),
	'category_chips'   => array( 'all', 'children' ),
);

/**
 * Texts and choices of the single post: the labels of the publish and update dates in byline and sidebar (%s is the
 * date), the heading of the related posts and where they come from (categories: all categories of the post, primary:
 * its primary category or else its first, tags: its tags), and the aspect ratio of the featured image above the text
 * (auto keeps the ratio of the image), and where the featured image of a post (featured_image) and of a page
 * (page_featured_image) stands: top (where the template has it), after_first (after the first block of the content,
 * such as the lead) or hidden, and whether the author (byline and sidebar), the reading time (byline) and the author box
 * show (shown or hidden), for posts that are no articles, such as the dates of a shop. POST_DETAIL_CHOICES lists the
 * other choices, the default first: the parts of a post, of the card in archives, of the search and of category pages.
 * contents_heading names the table of contents ('' for its own name), category_lead the term (taxonomy:slug) whose
 * latest post opens a category page ('' for none). A plugin changes them through the filter leitvia_post_details, as
 * Leitvia Studio does with its setting; a label without %s gets the date after it.
 *
 * @return array<string, string> Values by key.
 */
function post_details(): array {
	$defaults = array(
		/* translators: %s: publish date. */
		'published_label'     => __( 'Published %s', 'leitvia' ),
		/* translators: %s: date of the last update. */
		'updated_label'       => __( 'Updated %s', 'leitvia' ),
		'related_heading'     => __( 'Related articles', 'leitvia' ),
		'related_by'          => 'categories',
		'image_ratio'         => '16/9',
		'featured_image'      => 'top',
		'page_featured_image' => 'top',
		'author'              => 'shown',
		'reading_time'        => 'shown',
		'author_box'          => 'shown',
		'contents_heading'    => '',
		'category_lead'       => '',
	) + array_map( static fn( array $choices ): string => $choices[0], POST_DETAIL_CHOICES );
	/**
	 * Filters the texts and choices of the single post, see post_details().
	 *
	 * @param array<string, string> $details Values by key.
	 */
	$details = array_map( 'strval', array_intersect_key( array_filter( (array) apply_filters( 'leitvia_post_details', $defaults ), 'is_string' ) + $defaults, $defaults ) );
	foreach ( array( 'published_label', 'updated_label' ) as $key ) {
		$details[ $key ] = 1 === substr_count( $details[ $key ], '%s' ) ? $details[ $key ] : $defaults[ $key ];
	}
	$details['related_by']  = in_array( $details['related_by'], array( 'categories', 'primary', 'tags' ), true ) ? $details['related_by'] : 'categories';
	$details['image_ratio'] = in_array( $details['image_ratio'], array( 'auto', '1', '4/3', '3/2', '16/9', '21/9' ), true ) ? $details['image_ratio'] : '16/9';
	foreach ( array( 'featured_image', 'page_featured_image' ) as $key ) {
		$details[ $key ] = in_array( $details[ $key ], FEATURED_IMAGE_PLACES, true ) ? $details[ $key ] : 'top';
	}
	foreach ( array( 'author', 'reading_time', 'author_box' ) as $key ) {
		$details[ $key ] = 'hidden' === $details[ $key ] ? 'hidden' : 'shown';
	}
	foreach ( POST_DETAIL_CHOICES as $key => $choices ) {
		$details[ $key ] = in_array( $details[ $key ], $choices, true ) ? $details[ $key ] : $choices[0];
	}
	$details['category_lead'] = preg_match( '/^[a-z0-9_-]+:[^\s:]+$/', $details['category_lead'] ) ? $details['category_lead'] : '';
	return $details;
}
