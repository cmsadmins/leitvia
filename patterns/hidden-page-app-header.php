<?php
/**
 * Title: App header
 * Slug: leitvia/hidden-page-app-header
 * Categories: header
 * Description: Slim header of logged-in app pages over the full width: site logo with an optional context label on the left, small text links, a slot for a language switcher and the login or logout link on the right, no main navigation.
 * Keywords: app, dashboard, portal, account, header, slim
 * Inserter: no
 *
 * For the template part header-app of the template page-app, where a plugin renders its own shell with a sidebar.
 * The context label names the area (Dashboard, Account); remove it when the logo says enough. The links lead out of
 * the app (documentation, the public website): Documentation only when the site has a documentation, the archive of
 * a post type docs or a published page docs or documentation, so a fresh site shows no link without a target.
 * On phones the links go into the menu button, which opens the overlay of the header (part navigation-overlay) with
 * the same links. A language switcher goes into the empty group named Language switcher. The account area is the
 * Login/out block; a plugin with an account menu of its own replaces it there.
 *
 * @package Leitvia
 */

$leitvia_docs = (string) get_post_type_archive_link( 'docs' );
$leitvia_page = '' === $leitvia_docs ? ( get_page_by_path( 'docs' ) ?? get_page_by_path( 'documentation' ) ) : null;
$leitvia_docs = $leitvia_page && 'publish' === $leitvia_page->post_status ? (string) get_permalink( $leitvia_page ) : $leitvia_docs;

?>
<!-- wp:group {"metadata":{"name":"App header"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|s","bottom":"var:preset|spacing|s","left":"var:preset|spacing|m","right":"var:preset|spacing|m"},"blockGap":{"top":"var:preset|spacing|xs","left":"var:preset|spacing|m"}},"border":{"bottom":{"color":"var:preset|color|stroke","width":"0.0625rem"}}},"backgroundColor":"surface","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="border-bottom-color:var(--wp--preset--color--stroke);border-bottom-width:0.0625rem;padding-top:var(--wp--preset--spacing--s);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--s);padding-left:var(--wp--preset--spacing--m)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|m"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group">
		<!-- wp:site-logo {"width":32} /-->
		<!-- wp:site-title {"level":0,"className":"is-style-without-logo","fontSize":"body","fontFamily":"heading"} /-->
		<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"meta","fontFamily":"ui"} -->
		<p class="has-ink-muted-color has-text-color has-ui-font-family has-meta-font-size"><?php esc_html_e( 'Dashboard', 'leitvia' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|m"}},"fontSize":"meta","fontFamily":"ui","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"right"}} -->
	<div class="wp-block-group has-ui-font-family has-meta-font-size">
		<!-- wp:navigation {"overlay":"navigation-overlay","style":{"spacing":{"blockGap":"var:preset|spacing|m"}},"fontSize":"meta","ariaLabel":"<?php echo esc_attr__( 'Help', 'leitvia' ); ?>"} -->
			<?php if ( '' !== $leitvia_docs ) : ?>
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Documentation', 'leitvia' ); ?>","url":"<?php echo esc_url( $leitvia_docs ); ?>","kind":"custom"} /-->
			<?php endif; ?>
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Website', 'leitvia' ); ?>","url":"<?php echo esc_url( home_url( '/' ) ); ?>","kind":"custom"} /-->
		<!-- /wp:navigation -->
		<!-- wp:group {"metadata":{"name":"Language switcher"},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group"></div>
		<!-- /wp:group -->
		<!-- wp:loginout /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
