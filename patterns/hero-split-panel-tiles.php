<?php
/**
 * Title: Hero split with a panel of tiles
 * Slug: leitvia/hero-split-panel-tiles
 * Categories: banner
 * Description: Two-column page intro with large heading, lead text, two buttons and a row of check marks next to a dark panel with a title line, sixteen small tiles four across, a few of them in the accent color, and a footnote. Use when a product has many parts or checks and the panel shows them all at a glance.
 * Keywords: hero, intro, split, dark panel, tiles, grid, features, checks, product
 * Viewport Width: 1400
 *
 * No eyebrow: the h1 opens the section. The tiles are paragraphs in a grid with the class leitvia-tiles
 * (variants/core--group.leitvia-tiles.css); a tile with the accent background (on-accent text) is marked, such as the
 * checks that ran last. Keep a label to two or three words, so the panel stays lower than the text beside it.
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Hero with tile panel"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|l","left":"var:preset|spacing|xl"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%">
			<!-- wp:heading {"level":1,"fontSize":"display"} -->
			<h1 class="wp-block-heading has-display-font-size"><?php esc_html_e( 'Keep every site you run safe and up to date.', 'leitvia' ); ?></h1>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"lead"} -->
			<p class="has-ink-muted-color has-text-color has-lead-font-size"><?php esc_html_e( 'Updates, backups and checks run on their own and report in one place. You step in only when something needs a person.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Start for free', 'leitvia' ); ?></a></div>
				<!-- /wp:button -->
				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'View pricing', 'leitvia' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
			<!-- wp:list {"className":"is-style-checklist-row","textColor":"ink-muted","fontSize":"meta"} -->
			<ul class="wp-block-list is-style-checklist-row has-ink-muted-color has-text-color has-meta-font-size">
				<!-- wp:list-item -->
				<li><?php esc_html_e( 'Free plan for one site', 'leitvia' ); ?></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><?php esc_html_e( 'No card needed', 'leitvia' ); ?></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><?php esc_html_e( 'Hosted in the EU', 'leitvia' ); ?></li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%">
			<!-- wp:group {"className":"is-style-inverse","style":{"spacing":{"padding":{"top":"var:preset|spacing|m","bottom":"var:preset|spacing|m","left":"var:preset|spacing|m","right":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|s"}}} -->
			<div class="wp-block-group is-style-inverse" style="padding-top:var(--wp--preset--spacing--m);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--m);padding-left:var(--wp--preset--spacing--m)">
				<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|s"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"className":"is-style-label","fontSize":"meta"} -->
					<p class="is-style-label has-meta-font-size"><?php esc_html_e( 'Sixteen checks, each with its own switch', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"meta"} -->
					<p class="has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( '3 ran in the last hour', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"className":"leitvia-tiles","style":{"spacing":{"blockGap":"var:preset|spacing|xxs"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"6rem"}} -->
				<div class="wp-block-group leitvia-tiles">
					<!-- wp:paragraph {"backgroundColor":"accent","textColor":"on-accent"} -->
					<p class="has-on-accent-color has-accent-background-color has-text-color has-background"><?php esc_html_e( 'Backups', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"backgroundColor":"accent","textColor":"on-accent"} -->
					<p class="has-on-accent-color has-accent-background-color has-text-color has-background"><?php esc_html_e( 'Updates', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph -->
					<p><?php esc_html_e( 'Uptime', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph -->
					<p><?php esc_html_e( 'Certificates', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph -->
					<p><?php esc_html_e( 'Broken links', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph -->
					<p><?php esc_html_e( 'Page speed', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph -->
					<p><?php esc_html_e( 'Forms', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph -->
					<p><?php esc_html_e( 'Comments', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"backgroundColor":"accent","textColor":"on-accent"} -->
					<p class="has-on-accent-color has-accent-background-color has-text-color has-background"><?php esc_html_e( 'Logins', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph -->
					<p><?php esc_html_e( 'File changes', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph -->
					<p><?php esc_html_e( 'Database', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph -->
					<p><?php esc_html_e( 'Search index', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph -->
					<p><?php esc_html_e( 'Accessibility', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph -->
					<p><?php esc_html_e( 'Cookies', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph -->
					<p><?php esc_html_e( 'Redirects', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph -->
					<p><?php esc_html_e( 'Disk space', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"meta"} -->
				<p class="has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'All checks run on the free plan.', 'leitvia' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
