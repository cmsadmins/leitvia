<?php
/**
 * Title: Row list with badges
 * Slug: leitvia/content-row-list-badges
 * Categories: text, featured
 * Description: Heading above four rows over the full width, each with a title, one sentence and a small badge at its end that names the plan or status, fine lines between the rows. Use for the problems a product solves or the features of a plan, when each row needs a mark instead of a link.
 * Keywords: rows, list, problems, features, badges, plan, status, included
 * Viewport Width: 1400
 *
 * The rows are a group with the class leitvia-rows (variants/core--group.leitvia-rows.css). The badge is a paragraph in
 * the block style Badge, sized to its label.
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Row list with badges"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:heading {"align":"wide","fontSize":"heading-l"} -->
	<h2 class="wp-block-heading alignwide has-heading-l-font-size"><?php esc_html_e( 'What it solves on your site', 'leitvia' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:group {"leitviaAnimation":"stagger","align":"wide","className":"leitvia-rows","style":{"spacing":{"margin":{"top":"var:preset|spacing|l"}}},"layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide leitvia-rows" style="margin-top:var(--wp--preset--spacing--l)">
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
			<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Forms that fill up with spam', 'leitvia' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Every form checks that a person sent it and drops throwaway addresses before they reach your inbox.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"is-style-badge"} -->
			<p class="is-style-badge"><?php esc_html_e( 'Included in Free', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
			<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Backups nobody has tested', 'leitvia' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'A restore runs every week on a copy of the site, and you get a note when one fails.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"is-style-badge"} -->
			<p class="is-style-badge"><?php esc_html_e( 'From Pro', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
			<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Updates that break the layout', 'leitvia' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Each update is tried on a copy first; the live site only changes when the copy looks the same.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"is-style-badge"} -->
			<p class="is-style-badge"><?php esc_html_e( 'Included in Free', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
			<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Slow pages at peak hours', 'leitvia' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Pages are cached at the edge for an hour and refresh as soon as you publish a change.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"is-style-badge"} -->
			<p class="is-style-badge"><?php esc_html_e( 'From Pro', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
