<?php
/**
 * Title: Dark menu
 * Slug: leitvia/navigation-overlay-dark
 * Categories: navigation
 * Description: The open menu over the whole screen on ink with a close button, the menu items large in capitals and a small logo with one contact link at the bottom; with the ground set to accent and the text to on-accent it becomes the menu on the accent.
 * Keywords: menu, overlay, full screen, dark, navigation, contact
 * Block Types: core/template-part/navigation-overlay
 * Viewport Width: 1400
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Menu"},"className":"leitvia-overlay","style":{"spacing":{"padding":{"top":"var:preset|spacing|s","bottom":"var:preset|spacing|l","left":"var:preset|spacing|m","right":"var:preset|spacing|m"}}},"backgroundColor":"ink","textColor":"surface","layout":{"type":"default"}} -->
<div class="wp-block-group leitvia-overlay has-surface-color has-ink-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--s);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--l);padding-left:var(--wp--preset--spacing--m)">
	<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
	<div class="wp-block-group">
		<!-- wp:navigation-overlay-close /-->
	</div>
	<!-- /wp:group -->
	<!-- wp:navigation {"submenuVisibility":"always","overlayMenu":"never","fontFamily":"ui","layout":{"type":"flex","orientation":"vertical"},"ariaLabel":"<?php echo esc_attr__( 'Menu', 'leitvia' ); ?>"} /-->
	<!-- wp:group {"metadata":{"name":"Menu footer"},"style":{"spacing":{"blockGap":"var:preset|spacing|s"}},"fontSize":"meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
	<div class="wp-block-group has-meta-font-size">
		<!-- wp:site-logo {"width":32} /-->
		<!-- wp:paragraph -->
		<p><a><?php esc_html_e( 'Write to us', 'leitvia' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
