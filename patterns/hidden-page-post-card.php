<?php
/**
 * Title: Post card
 * Slug: leitvia/hidden-page-post-card
 * Categories: posts
 * Description: One post in a post grid: 16:9 featured image, category, title, excerpt, date and a Continue reading hint at the foot. The title is the one link and covers the whole card; the category links stay their own targets.
 * Keywords: post card, teaser, grid, news, query
 * Inserter: no
 *
 * @package Leitvia
 */

// post_details(), also where the theme functions are not loaded.
require_once dirname( __DIR__ ) . '/inc/post-details.php';

// Excerpt, date and the hint show unless post_details() hides them.
$leitvia_card = Leitvia\post_details();

?>
<!-- wp:group {"className":"leitvia-post-card","layout":{"type":"default"}} -->
<div class="wp-block-group leitvia-post-card">
	<!-- wp:post-featured-image {"aspectRatio":"16/9","sizeSlug":"medium_large"} /-->
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group">
		<!-- wp:post-terms {"term":"category","className":"leitvia-primary-term","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.08em"}}} /-->
		<!-- wp:post-title {"isLink":true} /-->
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
