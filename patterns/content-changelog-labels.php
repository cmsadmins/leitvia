<?php
/**
 * Title: Changelog with labels
 * Slug: leitvia/content-changelog-labels
 * Categories: text
 * Description: Heading and intro above three releases as expandable sections, each titled with version and date; every change starts with a label that says whether it is new, improved or fixed. The latest release is open. Use on product, download or documentation pages.
 * Keywords: changelog, releases, versions, release notes, new, fixed, improved
 * Viewport Width: 1400
 *
 * The labels are paragraphs with the block style Badge, written out as words, so the kind of change never depends on
 * color.
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Changelog with labels"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|l","bottom":"var:preset|spacing|l"}}},"backgroundColor":"surface","layout":{"type":"constrained","contentSize":"44rem","justifyContent":"left"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--l);padding-bottom:var(--wp--preset--spacing--l)">
	<!-- wp:heading {"fontSize":"heading-m"} -->
	<h2 class="wp-block-heading has-heading-m-font-size"><?php esc_html_e( 'What changed in the last three releases', 'leitvia' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"textColor":"ink-muted"} -->
	<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Every release is tested on the two latest WordPress versions before it ships. Updates install themselves unless you turn that off.', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:details {"showContent":true,"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|m","bottom":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|s"}},"fontSize":"body","fontFamily":"mono"} -->
	<details class="wp-block-details has-mono-font-family has-body-font-size" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--m)" open><summary><?php esc_html_e( 'Version 2.4.0, 8 October 2026', 'leitvia' ); ?></summary>
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|s"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"is-style-badge"} -->
			<p class="is-style-badge"><?php esc_html_e( 'New', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontFamily":"body"} -->
			<p class="has-body-font-family"><?php esc_html_e( 'Database load check for sites with more than 50,000 posts.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|s"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"is-style-badge"} -->
			<p class="is-style-badge"><?php esc_html_e( 'Improved', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontFamily":"body"} -->
			<p class="has-body-font-family"><?php esc_html_e( 'Weekly reports now group findings by page instead of by check.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|s"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"is-style-badge"} -->
			<p class="is-style-badge"><?php esc_html_e( 'Fixed', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontFamily":"body"} -->
			<p class="has-body-font-family"><?php esc_html_e( 'Certificate warnings for domains with an uppercase letter in the name.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</details>
	<!-- /wp:details -->
	<!-- wp:details {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|m","bottom":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|s"}},"fontSize":"body","fontFamily":"mono"} -->
	<details class="wp-block-details has-mono-font-family has-body-font-size" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--m)"><summary><?php esc_html_e( 'Version 2.3.2, 17 September 2026', 'leitvia' ); ?></summary>
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|s"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"is-style-badge"} -->
			<p class="is-style-badge"><?php esc_html_e( 'Fixed', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontFamily":"body"} -->
			<p class="has-body-font-family"><?php esc_html_e( 'Uptime alerts sent twice when two regions failed in the same minute.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|s"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"is-style-badge"} -->
			<p class="is-style-badge"><?php esc_html_e( 'Fixed', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontFamily":"body"} -->
			<p class="has-body-font-family"><?php esc_html_e( 'Report links that opened the dashboard of the wrong site in multisite networks.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</details>
	<!-- /wp:details -->
	<!-- wp:details {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|m","bottom":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|s"}},"fontSize":"body","fontFamily":"mono"} -->
	<details class="wp-block-details has-mono-font-family has-body-font-size" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--m)"><summary><?php esc_html_e( 'Version 2.3.0, 2 September 2026', 'leitvia' ); ?></summary>
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|s"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"is-style-badge"} -->
			<p class="is-style-badge"><?php esc_html_e( 'New', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontFamily":"body"} -->
			<p class="has-body-font-family"><?php esc_html_e( 'Reports with your own logo for the Agency plan.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|s"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"is-style-badge"} -->
			<p class="is-style-badge"><?php esc_html_e( 'New', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontFamily":"body"} -->
			<p class="has-body-font-family"><?php esc_html_e( 'A filter to leave staging domains out of every check.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|s"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"is-style-badge"} -->
			<p class="is-style-badge"><?php esc_html_e( 'Improved', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontFamily":"body"} -->
			<p class="has-body-font-family"><?php esc_html_e( 'The image weight check ignores images below 20 kilobytes.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</details>
	<!-- /wp:details -->
	<!-- wp:paragraph -->
	<p><a><?php esc_html_e( 'Read the full changelog', 'leitvia' ); ?></a></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
