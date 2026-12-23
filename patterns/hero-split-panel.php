<?php
/**
 * Title: Hero split with a dark panel
 * Slug: leitvia/hero-split-panel
 * Categories: banner
 * Description: Two-column page intro with eyebrow, large heading, lead text and two buttons next to a panel on the dark band that holds a short list, such as recent activity or a live log. Use when a product shows what it does in a few lines instead of a photo.
 * Keywords: hero, intro, split, dark panel, list, log, activity, product
 * Viewport Width: 1400
 *
 * The panel is a group with the block style Inverse (band role): any list, table or short text fits in it. Its
 * entries are static text; a feed that changes needs a block of its own. A light panel (a code example, a note, a
 * search) takes the block style Card instead (className is-style-card on the panel group p:0.0.1.0): the ground
 * surface-alt with a hairline, text in ink, no second dark ground on the page head.
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Hero with panel"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|l","left":"var:preset|spacing|xxl"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
			<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"accent"} -->
			<p class="is-style-eyebrow has-accent-color has-text-color"><?php esc_html_e( 'Website care', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":1,"fontSize":"display"} -->
			<h1 class="wp-block-heading has-display-font-size"><?php esc_html_e( 'See what happens on your site while you sleep.', 'leitvia' ); ?></h1>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"lead"} -->
			<p class="has-ink-muted-color has-text-color has-lead-font-size"><?php esc_html_e( 'Every update, backup and blocked attack lands in one log. You read it in the morning, we act on it at night.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Start the free trial', 'leitvia' ); ?></a></div>
				<!-- /wp:button -->
				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'See how it works', 'leitvia' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
			<!-- wp:group {"className":"is-style-inverse","style":{"spacing":{"padding":{"top":"var:preset|spacing|l","bottom":"var:preset|spacing|l","left":"var:preset|spacing|l","right":"var:preset|spacing|l"},"blockGap":"var:preset|spacing|s"}}} -->
			<div class="wp-block-group is-style-inverse" style="padding-top:var(--wp--preset--spacing--l);padding-right:var(--wp--preset--spacing--l);padding-bottom:var(--wp--preset--spacing--l);padding-left:var(--wp--preset--spacing--l)">
				<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
				<p class="is-style-eyebrow"><?php esc_html_e( 'Live log', 'leitvia' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:list {"className":"is-style-divided","fontSize":"meta","fontFamily":"mono"} -->
				<ul class="wp-block-list is-style-divided has-mono-font-family has-meta-font-size">
						<!-- wp:list-item -->
						<li><?php esc_html_e( '09:41 Backup finished, 2.1 GB', 'leitvia' ); ?></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><?php esc_html_e( '09:38 Plugin update installed', 'leitvia' ); ?></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><?php esc_html_e( '09:30 Login blocked from an unknown network', 'leitvia' ); ?></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><?php esc_html_e( '09:12 Certificate renewed', 'leitvia' ); ?></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><?php esc_html_e( '08:57 Uptime check passed', 'leitvia' ); ?></li>
						<!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
