<?php
/**
 * Title: Answer and key facts in framed cells
 * Slug: leitvia/content-answer-facts-cards
 * Categories: text, featured
 * Description: A question as heading, the answer in one or two sentences and four facts in framed cells of a grid with lines between them, each with an image above its label and value, four across or two by two, with a line for the date the facts were checked. Use for fixed dates, partners or offers that are shown with a photo or a logo.
 * Keywords: answer, facts, cards, grid, lines, partners, logos, images
 * Viewport Width: 1400
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Answer and key facts in framed cells"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"44rem","justifyContent":"left"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:heading {"fontSize":"heading-m"} -->
		<h2 class="wp-block-heading has-heading-m-font-size"><?php esc_html_e( 'What does a new website cost?', 'leitvia' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"fontSize":"lead"} -->
		<p class="has-lead-font-size"><?php esc_html_e( 'A site of five to ten pages costs a fixed price that we name after a first call, and it goes live within four to six weeks.', 'leitvia' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"align":"wide","className":"leitvia-grid-lines","style":{"spacing":{"margin":{"top":"var:preset|spacing|l"},"blockGap":"0"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"14rem"}} -->
	<div class="wp-block-group alignwide leitvia-grid-lines" style="margin-top:var(--wp--preset--spacing--l)">
		<!-- wp:group {"style":{"border":{"width":"0.0625rem"},"spacing":{"padding":{"top":"var:preset|spacing|m","right":"var:preset|spacing|m","bottom":"var:preset|spacing|m","left":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|xs"}},"borderColor":"stroke"} -->
		<div class="wp-block-group has-border-color has-stroke-border-color" style="border-width:0.0625rem;padding-top:var(--wp--preset--spacing--m);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--m);padding-left:var(--wp--preset--spacing--m)">
			<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|xs"}}}} -->
			<figure class="wp-block-image size-full" style="margin-bottom:var(--wp--preset--spacing--xs)"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/detail.webp' ) ); ?>" alt="<?php esc_attr_e( 'Overlapping green, terracotta and grey rectangles on a fine paper grid', 'leitvia' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
			<!-- /wp:image -->
			<!-- wp:paragraph {"className":"is-style-label","textColor":"ink-muted","fontSize":"meta"} -->
			<p class="is-style-label has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Price', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"lead"} -->
			<p class="has-lead-font-size"><?php esc_html_e( 'Fixed price after the first call', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"border":{"width":"0.0625rem"},"spacing":{"padding":{"top":"var:preset|spacing|m","right":"var:preset|spacing|m","bottom":"var:preset|spacing|m","left":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|xs"}},"borderColor":"stroke"} -->
		<div class="wp-block-group has-border-color has-stroke-border-color" style="border-width:0.0625rem;padding-top:var(--wp--preset--spacing--m);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--m);padding-left:var(--wp--preset--spacing--m)">
			<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|xs"}}}} -->
			<figure class="wp-block-image size-full" style="margin-bottom:var(--wp--preset--spacing--xs)"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/landscape.webp' ) ); ?>" alt="<?php esc_attr_e( 'Illustration of layered green hills below a terracotta sun', 'leitvia' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
			<!-- /wp:image -->
			<!-- wp:paragraph {"className":"is-style-label","textColor":"ink-muted","fontSize":"meta"} -->
			<p class="is-style-label has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Duration', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"lead"} -->
			<p class="has-lead-font-size"><?php esc_html_e( 'Four to six weeks', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"border":{"width":"0.0625rem"},"spacing":{"padding":{"top":"var:preset|spacing|m","right":"var:preset|spacing|m","bottom":"var:preset|spacing|m","left":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|xs"}},"borderColor":"stroke"} -->
		<div class="wp-block-group has-border-color has-stroke-border-color" style="border-width:0.0625rem;padding-top:var(--wp--preset--spacing--m);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--m);padding-left:var(--wp--preset--spacing--m)">
			<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|xs"}}}} -->
			<figure class="wp-block-image size-full" style="margin-bottom:var(--wp--preset--spacing--xs)"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/square.webp' ) ); ?>" alt="<?php esc_attr_e( 'Still life of a green block, a terracotta circle and a grey triangle on a shelf', 'leitvia' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
			<!-- /wp:image -->
			<!-- wp:paragraph {"className":"is-style-label","textColor":"ink-muted","fontSize":"meta"} -->
			<p class="is-style-label has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Scope', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"lead"} -->
			<p class="has-lead-font-size"><?php esc_html_e( 'Five to ten pages', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"border":{"width":"0.0625rem"},"spacing":{"padding":{"top":"var:preset|spacing|m","right":"var:preset|spacing|m","bottom":"var:preset|spacing|m","left":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|xs"}},"borderColor":"stroke"} -->
		<div class="wp-block-group has-border-color has-stroke-border-color" style="border-width:0.0625rem;padding-top:var(--wp--preset--spacing--m);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--m);padding-left:var(--wp--preset--spacing--m)">
			<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|xs"}}}} -->
			<figure class="wp-block-image size-full" style="margin-bottom:var(--wp--preset--spacing--xs)"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/portrait.webp' ) ); ?>" alt="<?php esc_attr_e( 'Illustration of a green arched doorway beneath a terracotta sun', 'leitvia' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
			<!-- /wp:image -->
			<!-- wp:paragraph {"className":"is-style-label","textColor":"ink-muted","fontSize":"meta"} -->
			<p class="is-style-label has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Afterwards', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"lead"} -->
			<p class="has-lead-font-size"><?php esc_html_e( 'Care and updates by the month', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
	<!-- wp:paragraph {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|m"}}},"textColor":"ink-muted","fontSize":"meta"} -->
	<p class="alignwide has-ink-muted-color has-text-color has-meta-font-size" style="margin-top:var(--wp--preset--spacing--m)"><?php esc_html_e( 'As of January 2026', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
