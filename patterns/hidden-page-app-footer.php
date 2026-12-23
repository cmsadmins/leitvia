<?php
/**
 * Title: App footer
 * Slug: leitvia/hidden-page-app-footer
 * Categories: footer
 * Description: Quiet footer of logged-in app pages over the full width: the copyright line on the left, the privacy policy and the cookie settings on the right, nothing else.
 * Keywords: app, dashboard, portal, account, footer, legal
 * Inserter: no
 *
 * For the template part footer-app of the template page-app. Only links that lead somewhere: the privacy policy page
 * of the site when it is set. An imprint has no setting in WordPress and is added in the template part.
 * Render-time by design: the binding to leitvia/site-meta (key copyright) shows the current year on every view.
 *
 * @package Leitvia
 */

$leitvia_privacy = get_privacy_policy_url();

?>
<!-- wp:group {"metadata":{"name":"App footer"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|s","bottom":"var:preset|spacing|s","left":"var:preset|spacing|m","right":"var:preset|spacing|m"},"blockGap":{"top":"var:preset|spacing|xs","left":"var:preset|spacing|m"}},"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}}},"backgroundColor":"surface","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--s);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--s);padding-left:var(--wp--preset--spacing--m)">
	<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"leitvia/site-meta","args":{"key":"copyright"}}}},"textColor":"ink-muted","fontSize":"meta"} -->
	<p class="has-ink-muted-color has-text-color has-meta-font-size">© <?php echo esc_html( wp_date( 'Y' ) ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:navigation {"overlayMenu":"never","style":{"spacing":{"blockGap":"var:preset|spacing|m"}},"fontSize":"meta","ariaLabel":"<?php echo esc_attr__( 'Legal', 'leitvia' ); ?>"} -->
		<?php if ( $leitvia_privacy ) : ?>
		<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Privacy policy', 'leitvia' ); ?>","url":"<?php echo esc_url( $leitvia_privacy ); ?>","kind":"custom"} /-->
		<?php endif; ?>
		<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Cookie settings', 'leitvia' ); ?>","url":"#leitvia-consent","kind":"custom","className":"leitvia-consent-link"} /-->
	<!-- /wp:navigation -->
</div>
<!-- /wp:group -->
