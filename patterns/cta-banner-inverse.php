<?php
/**
 * Title: Call to action banner, dark
 * Slug: leitvia/cta-banner-inverse
 * Categories: call-to-action
 * Description: Full-width dark band (block style Inverse) with a large heading, a short note and one button in the button colors of bands. Use once near the end of a page to ask for the main action when the accent color should not fill a whole band.
 * Keywords: call to action, banner, dark, inverse, contact, enquiry, next step
 * Viewport Width: 1400
 *
 * The band takes the role band of the token set (ink without it), so the accent color stays for links and the
 * button: the eyebrow shows band-accent, the button band-button.
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Call to action"},"align":"full","className":"is-style-inverse","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-inverse" style="padding-top:var(--wp--preset--spacing--xxl);padding-bottom:var(--wp--preset--spacing--xxl)">
	<!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|l","left":"var:preset|spacing|xxl"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-bottom">
		<!-- wp:column {"verticalAlignment":"bottom","width":"64%"} -->
		<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:64%">
			<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
			<p class="is-style-eyebrow"><?php esc_html_e( 'Taking on two projects for spring', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"fontSize":"heading-l"} -->
			<h2 class="wp-block-heading has-heading-l-font-size"><?php esc_html_e( 'Make your next website the last big rebuild.', 'leitvia' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"bottom","width":"36%","style":{"spacing":{"blockGap":"var:preset|spacing|l"}}} -->
		<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:36%">
			<!-- wp:paragraph {"fontSize":"lead"} -->
			<p class="has-lead-font-size"><?php esc_html_e( 'Tell us where things stand today. We reply within two working days with honest questions and a first rough plan.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Book an introductory call', 'leitvia' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
