<?php
/**
 * Title: Hero split with a status table
 * Slug: leitvia/hero-split-panel-table
 * Categories: banner
 * Description: Two-column page intro with large heading, lead text, two buttons and a row of check marks next to a dark panel with a title line, a short table of events with time, source, address, event and status, and a footnote. Use when a product shows what it does as a few logged events instead of a photo.
 * Keywords: hero, intro, split, dark panel, table, log, status, events, product
 * Viewport Width: 1400
 *
 * No eyebrow: the h1 opens the section. The table has the block style Log (variants/core--table.is-style-log.css):
 * time in the mono face, the address as inline code, a muted second line in the event cell and the status at the end,
 * marked in the accent color where it matters. Four or five rows keep the panel lower than the text beside it. Where
 * the panel is narrower than 26rem only time, event and status show (the first column and the last two), so keep the
 * columns in that order.
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Hero with status table"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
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
					<p class="is-style-label has-meta-font-size"><?php esc_html_e( 'How one event travels', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"meta"} -->
					<p class="has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Example, documentation addresses', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:table {"className":"is-style-log"} -->
				<figure class="wp-block-table is-style-log"><table class="has-fixed-layout"><thead><tr><th><?php esc_html_e( 'Time', 'leitvia' ); ?></th><th><?php esc_html_e( 'Source', 'leitvia' ); ?></th><th><?php esc_html_e( 'Address', 'leitvia' ); ?></th><th><?php esc_html_e( 'Event', 'leitvia' ); ?></th><th><?php esc_html_e( 'Status', 'leitvia' ); ?></th></tr></thead><tbody><tr><td>09:41</td><td><?php esc_html_e( 'Web', 'leitvia' ); ?></td><td><code>shop.example.com</code></td><td><?php esc_html_e( 'Backup finished', 'leitvia' ); ?><br><mark style="background-color:transparent" class="has-inline-color has-ink-muted-color"><?php esc_html_e( '2.1 GB, kept for 30 days', 'leitvia' ); ?></mark></td><td><?php esc_html_e( 'Done', 'leitvia' ); ?></td></tr><tr><td>09:38</td><td><?php esc_html_e( 'Web', 'leitvia' ); ?></td><td><code>blog.example.com</code></td><td><?php esc_html_e( 'Plugin updated', 'leitvia' ); ?><br><mark style="background-color:transparent" class="has-inline-color has-ink-muted-color"><?php esc_html_e( 'Tried on a copy first', 'leitvia' ); ?></mark></td><td><?php esc_html_e( 'Done', 'leitvia' ); ?></td></tr><tr><td>09:30</td><td><?php esc_html_e( 'Server', 'leitvia' ); ?></td><td><code>198.51.100.7</code></td><td><?php esc_html_e( 'Login blocked', 'leitvia' ); ?><br><mark style="background-color:transparent" class="has-inline-color has-ink-muted-color"><?php esc_html_e( 'Unknown network', 'leitvia' ); ?></mark></td><td><mark style="background-color:transparent" class="has-inline-color has-accent-color"><?php esc_html_e( 'Blocked', 'leitvia' ); ?></mark></td></tr><tr><td>09:12</td><td><?php esc_html_e( 'Web', 'leitvia' ); ?></td><td><code>shop.example.com</code></td><td><?php esc_html_e( 'Certificate renewed', 'leitvia' ); ?><br><mark style="background-color:transparent" class="has-inline-color has-ink-muted-color"><?php esc_html_e( 'Valid for 90 days', 'leitvia' ); ?></mark></td><td><?php esc_html_e( 'Done', 'leitvia' ); ?></td></tr></tbody></table></figure>
				<!-- /wp:table -->
				<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"meta"} -->
				<p class="has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Each event reaches the report within a minute.', 'leitvia' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
