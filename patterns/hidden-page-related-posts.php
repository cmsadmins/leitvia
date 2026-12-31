<?php
/**
 * Title: Related posts
 * Slug: leitvia/hidden-page-related-posts
 * Categories: posts
 * Description: Up to three other posts from the categories of the current post (or its primary category or its tags, by the setting of the site) below a single post, as cards with featured image, category, title, excerpt, date and a Continue reading hint, the title a link that covers the card, in three columns from tablet width and one on phones. Renders nothing when there are none.
 * Keywords: related posts, more articles, same category, query
 * Block Types: core/query
 * Inserter: no
 *
 * @package Leitvia
 */

// post_details(), also where the theme functions are not loaded.
require_once dirname( __DIR__ ) . '/inc/post-details.php';

// Excerpt, date and the hint of the cards show unless post_details() hides them, as in hidden-page-post-card.php.
$leitvia_card = Leitvia\post_details();

?>
<!-- wp:query {"queryId":101,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false,"excludeCurrent":true},"namespace":"leitvia/related-posts","metadata":{"name":"Related posts"},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide">
	<!-- wp:heading {"fontSize":"heading-s"} -->
	<h2 class="wp-block-heading has-heading-s-font-size"><?php echo esc_html( $leitvia_card['related_heading'] ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:post-template {"className":"leitvia-post-grid","style":{"spacing":{"blockGap":"var:preset|spacing|l"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"12rem"}} -->
		<!-- wp:group {"className":"leitvia-post-card","layout":{"type":"default"}} -->
		<div class="wp-block-group leitvia-post-card">
			<!-- wp:post-featured-image {"aspectRatio":"16/9","sizeSlug":"medium_large"} /-->
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:post-terms {"term":"category","className":"leitvia-primary-term","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.08em"}}} /-->
				<!-- wp:post-title {"level":3,"isLink":true} /-->
<?php if ( 'hidden' !== $leitvia_card['card_excerpt'] ) : ?>
				<!-- wp:post-excerpt {"excerptLength":25} /-->
<?php endif; ?>
<?php if ( 'hidden' !== $leitvia_card['card_date'] ) : ?>
				<!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"textColor":"ink-muted","fontSize":"meta"} /-->
<?php endif; ?>
<?php if ( 'hidden' !== $leitvia_card['card_read_more'] ) : ?>
				<!-- wp:paragraph {"className":"leitvia-card-cta","style":{"typography":{"fontWeight":"600","textDecoration":"underline"}},"textColor":"accent"} -->
				<p class="leitvia-card-cta has-accent-color has-text-color" style="font-weight:600;text-decoration:underline"><?php esc_html_e( 'Continue reading', 'leitvia' ); ?></p>
				<!-- /wp:paragraph -->
<?php endif; ?>
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
