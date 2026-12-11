<?php
/**
 * Title: Hero centered with wide image
 * Slug: leitvia/hero-centered-image
 * Categories: banner, featured
 * Description: Centered page intro with eyebrow, large heading, lead text and two buttons above one wide image. Use at the top of a landing page whose message lives in one photo, such as a shop, a place or a product.
 * Keywords: hero, intro, headline, image, photo, landing, call to action
 * Viewport Width: 1400
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Hero"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl"}}},"backgroundColor":"surface","layout":{"type":"constrained","contentSize":"48rem","justifyContent":"center"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--xxl);padding-bottom:var(--wp--preset--spacing--xxl)">
	<!-- wp:paragraph {"className":"is-style-label","style":{"typography":{"textAlign":"center"}},"textColor":"ink-muted","fontSize":"meta"} -->
	<p class="has-text-align-center is-style-label has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Issue 14, Autumn', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"level":1,"style":{"typography":{"textAlign":"center"}},"fontSize":"display"} -->
	<h1 class="wp-block-heading has-text-align-center has-display-font-size"><?php esc_html_e( 'Good work needs time and a clear form.', 'leitvia' ); ?></h1>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"ink-muted","fontSize":"lead"} -->
	<p class="has-text-align-center has-ink-muted-color has-text-color has-lead-font-size"><?php esc_html_e( 'Essays, projects and notes on building things that last. Published every month.', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Read the latest essay', 'leitvia' ); ?></a></div>
		<!-- /wp:button -->
		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'About the studio', 'leitvia' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
	<!-- wp:image {"aspectRatio":"16/9","scale":"cover","sizeSlug":"full","linkDestination":"none","align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|xl"}}}} -->
	<figure class="wp-block-image alignwide size-full" style="margin-top:var(--wp--preset--spacing--xl)"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/landscape.webp' ) ); ?>" alt="<?php esc_attr_e( 'Illustration of layered green hills below a terracotta sun', 'leitvia' ); ?>" style="aspect-ratio:16/9;object-fit:cover"/></figure>
	<!-- /wp:image -->
</div>
<!-- /wp:group -->
