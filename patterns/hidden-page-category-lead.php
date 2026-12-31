<?php
/**
 * Title: Category lead
 * Slug: leitvia/hidden-page-category-lead
 * Categories: posts
 * Description: The lead post of a category page as one large card above the list: featured image beside category, title, excerpt, date and a Continue reading hint, stacked on phones. The title is the one link and covers the whole card. Shows the latest post of the category with the term the site sets for it, on the first page only; renders nothing without one.
 * Keywords: category, lead story, featured, topic, query
 * Inserter: no
 *
 * @package Leitvia
 */

// post_details(), also where the theme functions are not loaded.
require_once dirname( __DIR__ ) . '/inc/post-details.php';

// Excerpt, date and the hint show unless post_details() hides them, as in hidden-page-post-card.php.
$leitvia_card = Leitvia\post_details();

?>
<!-- wp:query {"queryId":140,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false},"namespace":"leitvia/category-lead","metadata":{"name":"Category lead"},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide">
	<!-- wp:post-template {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|m"}}}} -->
		<!-- wp:group {"className":"leitvia-post-card","layout":{"type":"default"}} -->
		<div class="wp-block-group leitvia-post-card">
			<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|s","left":"var:preset|spacing|l"}}}} -->
			<div class="wp-block-columns are-vertically-aligned-center">
				<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
				<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">
					<!-- wp:post-featured-image {"aspectRatio":"16/9","sizeSlug":"large"} /-->
				</div>
				<!-- /wp:column -->
				<!-- wp:column {"verticalAlignment":"center","width":"40%","style":{"spacing":{"blockGap":"var:preset|spacing|xs"}}} -->
				<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
					<!-- wp:post-terms {"term":"category","className":"leitvia-primary-term","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.08em"}}} /-->
					<!-- wp:post-title {"isLink":true,"fontSize":"heading-m"} /-->
<?php if ( 'hidden' !== $leitvia_card['card_excerpt'] ) : ?>
					<!-- wp:post-excerpt {"excerptLength":40} /-->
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
				<!-- /wp:column -->
			</div>
			<!-- /wp:columns -->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
