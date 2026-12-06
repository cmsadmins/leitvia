<?php
/**
 * Title: Hero coming soon
 * Slug: leitvia/hero-centered-soon
 * Categories: banner, featured
 * Description: Centered page intro for something that is not open yet: the date as a label, large heading, lead text, a button to the waiting list and a short note on what people will receive. Use as the first section of a page before a launch or an opening.
 * Keywords: coming soon, launch, opening, waiting list, date, hero
 * Viewport Width: 1400
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Hero coming soon"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl"}}},"backgroundColor":"surface","layout":{"type":"constrained","contentSize":"48rem","justifyContent":"center"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--xxl);padding-bottom:var(--wp--preset--spacing--xxl)">
	<!-- wp:paragraph {"className":"is-style-label","style":{"typography":{"textAlign":"center"}},"textColor":"ink-muted","fontSize":"meta"} -->
	<p class="has-text-align-center is-style-label has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Opening on 6 March 2027', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"level":1,"style":{"typography":{"textAlign":"center"}},"fontSize":"display"} -->
	<h1 class="wp-block-heading has-text-align-center has-display-font-size"><?php esc_html_e( 'Bread, coffee and a long table on Mill Street.', 'leitvia' ); ?></h1>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"ink-muted","fontSize":"lead"} -->
	<p class="has-text-align-center has-ink-muted-color has-text-color has-lead-font-size"><?php esc_html_e( 'The oven is being built right now. Put your name on the list and we will send you the opening hours and an invitation to the tasting the evening before.', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Join the waiting list', 'leitvia' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
	<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"ink-muted","fontSize":"meta"} -->
	<p class="has-text-align-center has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Two emails in total: one with the date of the tasting, one on opening day.', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
