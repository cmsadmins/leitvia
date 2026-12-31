<?php
/**
 * Title: Search results
 * Slug: leitvia/hidden-page-search-results
 * Categories: posts
 * Description: Results of the search: a list with date, title, excerpt and a link to the post, or by the setting of the site the post cards of the archives in their grid.
 * Keywords: search results, list, cards, query
 * Block Types: core/query
 * Inserter: no
 *
 * @package Leitvia
 */

// post_details(), also where the theme functions are not loaded.
require_once dirname( __DIR__ ) . '/inc/post-details.php';

$leitvia_cards = 'cards' === Leitvia\post_details()['search_results'];

?>
<!-- wp:query {"queryId":139,"query":{"inherit":true},<?php echo $leitvia_cards ? '"align":"wide",' : ''; ?>"layout":{"type":"default"}} -->
	<div class="wp-block-query<?php echo $leitvia_cards ? ' alignwide' : ''; ?>">
<?php if ( $leitvia_cards ) : ?>
		<!-- wp:post-template {"className":"leitvia-post-grid","style":{"spacing":{"blockGap":"var:preset|spacing|l"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
			<!-- wp:pattern {"slug":"leitvia/hidden-page-post-card"} /-->
		<!-- /wp:post-template -->
<?php else : ?>
		<!-- wp:post-template -->
			<!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}}} /-->
			<!-- wp:post-title {"isLink":true} /-->
			<!-- wp:post-excerpt /-->
			<!-- wp:pattern {"slug":"leitvia/hidden-page-read-more"} /-->
		<!-- /wp:post-template -->
<?php endif; ?>
		<!-- wp:query-pagination {"paginationArrow":"arrow"<?php echo $leitvia_cards ? ',"layout":{"type":"flex","justifyContent":"center"}' : ''; ?>} -->
			<!-- wp:query-pagination-previous /-->
			<!-- wp:query-pagination-numbers /-->
			<!-- wp:query-pagination-next /-->
		<!-- /wp:query-pagination -->
		<!-- wp:query-no-results -->
			<!-- wp:pattern {"slug":"leitvia/hidden-page-no-results"} /-->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query --><?php // No line break at the end: the list renders as it did inside the template. ?>
