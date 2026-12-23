<?php
/**
 * Title: Mobile action bar
 * Slug: leitvia/cta-action-bar
 * Categories: call-to-action, contact
 * Description: A bar fixed to the bottom of phone screens with three links, each an icon above a word: call, directions and message. Wide screens and print do not show it.
 * Keywords: action bar, mobile, call, phone, directions, route, message, sticky, bottom
 * Viewport Width: 400
 *
 * Fixed below 48rem by the class leitvia-action-bar (assets/css/variants/core--group.leitvia-action-bar.css), which also
 * keeps room for it at the end of the page; in the editor it stands in the flow. Each link reaches over its whole cell.
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"tagName":"aside","metadata":{"name":"Mobile action bar"},"className":"leitvia-action-bar","style":{"spacing":{"padding":{"top":"var:preset|spacing|xs","bottom":"var:preset|spacing|xs"},"blockGap":"0"}},"backgroundColor":"surface","layout":{"type":"flex","flexWrap":"nowrap"},"ariaLabel":"<?php echo esc_attr__( 'Quick contact', 'leitvia' ); ?>"} -->
<aside aria-label="<?php echo esc_attr__( 'Quick contact', 'leitvia' ); ?>" class="wp-block-group leitvia-action-bar has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--xs);padding-bottom:var(--wp--preset--spacing--xs)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xxs"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
	<div class="wp-block-group">
		<!-- wp:icon {"icon":"core/mobile","style":{"dimensions":{"width":"1.5rem"}}} /-->
		<!-- wp:paragraph {"fontSize":"meta"} -->
		<p class="has-meta-font-size"><a href="tel:<?php echo esc_attr__( '+442079460958', 'leitvia' ); ?>"><?php esc_html_e( 'Call', 'leitvia' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xxs"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
	<div class="wp-block-group">
		<!-- wp:icon {"icon":"core/map-marker","style":{"dimensions":{"width":"1.5rem"}}} /-->
		<!-- wp:paragraph {"fontSize":"meta"} -->
		<p class="has-meta-font-size"><a href="https://www.openstreetmap.org/directions?to=51.5074%2C-0.1278"><?php esc_html_e( 'Directions', 'leitvia' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xxs"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
	<div class="wp-block-group">
		<!-- wp:icon {"icon":"core/envelope","style":{"dimensions":{"width":"1.5rem"}}} /-->
		<!-- wp:paragraph {"fontSize":"meta"} -->
		<p class="has-meta-font-size"><a href="mailto:<?php echo esc_attr__( 'hello@example.com', 'leitvia' ); ?>"><?php esc_html_e( 'Message', 'leitvia' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</aside>
<!-- /wp:group -->
