<?php
/**
 * Title: Row list with icons
 * Slug: leitvia/content-row-list
 * Categories: text, featured
 * Description: Heading above four rows over the full width, each with an icon, a title, one sentence and a link at its end, fine lines between the rows. Use for the ways into an offer, such as where different visitors start, when each way has a page of its own.
 * Keywords: rows, list, paths, ways, icons, links, start here, audiences
 * Viewport Width: 1400
 *
 * The rows are a group with the class leitvia-rows (variants/core--group.leitvia-rows.css): title, sentence and link
 * share three columns, the icon adds one in front; without the icon block a row keeps three columns.
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Row list"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:heading {"align":"wide","fontSize":"heading-l"} -->
	<h2 class="wp-block-heading alignwide has-heading-l-font-size"><?php esc_html_e( 'Start where you are', 'leitvia' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:group {"leitviaAnimation":"stagger","align":"wide","className":"leitvia-rows","style":{"spacing":{"margin":{"top":"var:preset|spacing|l"}}},"layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide leitvia-rows" style="margin-top:var(--wp--preset--spacing--l)">
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:icon {"icon":"core/home","style":{"dimensions":{"width":"1.5rem"}},"textColor":"accent"} /-->
			<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
			<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'I run a small shop', 'leitvia' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Set up the catalogue, payments and shipping in one afternoon, with help at every step.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"leitvia-card-cta","style":{"typography":{"fontWeight":"600"}}} -->
			<p class="leitvia-card-cta" style="font-weight:600"><a><?php esc_html_e( 'See the shop setup', 'leitvia' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:icon {"icon":"core/people","style":{"dimensions":{"width":"1.5rem"}},"textColor":"accent"} /-->
			<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
			<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'I work in a team', 'leitvia' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Shared projects, roles for every member and one bill for the whole team.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"leitvia-card-cta","style":{"typography":{"fontWeight":"600"}}} -->
			<p class="leitvia-card-cta" style="font-weight:600"><a><?php esc_html_e( 'See the team plans', 'leitvia' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:icon {"icon":"core/map-marker","style":{"dimensions":{"width":"1.5rem"}},"textColor":"accent"} /-->
			<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
			<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'I look after client sites', 'leitvia' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'One account for every client, with a report per site you can send as it is.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"leitvia-card-cta","style":{"typography":{"fontWeight":"600"}}} -->
			<p class="leitvia-card-cta" style="font-weight:600"><a><?php esc_html_e( 'See the agency setup', 'leitvia' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:icon {"icon":"core/envelope","style":{"dimensions":{"width":"1.5rem"}},"textColor":"accent"} /-->
			<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
			<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'I only need the data', 'leitvia' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'The same figures as a feed and an export, updated every hour, free up to a fair limit.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"leitvia-card-cta","style":{"typography":{"fontWeight":"600"}}} -->
			<p class="leitvia-card-cta" style="font-weight:600"><a><?php esc_html_e( 'Read the data guide', 'leitvia' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
