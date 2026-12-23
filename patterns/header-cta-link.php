<?php
/**
 * Title: Header with text link and button
 * Slug: leitvia/header-cta-link
 * Categories: header
 * Description: Site logo and title on the left, the main navigation, a plain text link such as Log in and one button for the main action on the right, above a fine line.
 * Keywords: header, navigation, login, sign in, text link, button, call to action, account, sign up
 * Block Types: core/template-part/header
 * Viewport Width: 1400
 *
 * The text link is a paragraph before the button, in the ink color and the ui font of the menu. Below 1024 px the menu
 * items go behind the menu button and link and button stay; below 600 px the button moves into the menu and the link
 * stays beside the menu button, which keeps the outer edge (core--navigation.css).
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Header"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|s","bottom":"var:preset|spacing|s"}},"border":{"bottom":{"color":"var:preset|color|stroke","width":"0.0625rem"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="border-bottom-color:var(--wp--preset--color--stroke);border-bottom-width:0.0625rem;padding-top:var(--wp--preset--spacing--s);padding-bottom:var(--wp--preset--spacing--s)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|m"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|s"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">
			<!-- wp:site-logo {"width":40} /-->
			<!-- wp:site-title {"level":0,"fontSize":"heading-s","fontFamily":"heading"} /-->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|l"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
		<div class="wp-block-group">
			<!-- wp:navigation {"submenuVisibility":"click","overlay":"navigation-overlay","overlayBackgroundColor":"surface","overlayTextColor":"ink","layout":{"type":"flex","justifyContent":"right"},"ariaLabel":"<?php echo esc_attr__( 'Main navigation', 'leitvia' ); ?>"} /-->
			<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|ink"},":hover":{"color":{"text":"var:preset|color|accent"}}}},"typography":{"fontWeight":"500"}},"fontFamily":"ui"} -->
			<p class="has-link-color has-ui-font-family" style="font-weight:500"><a><?php esc_html_e( 'Log in', 'leitvia' ); ?></a></p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons {"className":"is-style-header-action"} -->
			<div class="wp-block-buttons is-style-header-action">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Create a free account', 'leitvia' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
