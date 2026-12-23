<?php
/**
 * Title: Tool or plugin output
 * Slug: leitvia/content-tool
 * Categories: text
 * Description: Heading and short intro above the output of a plugin at wide width, such as a calculator, a form, a statistic or a map, and a short explanation of how to use it below. The placeholder in the middle gives way to the shortcode block or the block of the plugin.
 * Keywords: tool, plugin, shortcode, calculator, form, map, statistics, embed
 * Viewport Width: 1400
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Tool or plugin output"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"44rem","justifyContent":"left"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:heading {"fontSize":"heading-l"} -->
		<h2 class="wp-block-heading has-heading-l-font-size"><?php esc_html_e( 'Work out your monthly cost in a minute', 'leitvia' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"lead"} -->
		<p class="has-ink-muted-color has-text-color has-lead-font-size"><?php esc_html_e( 'Enter the size of your team and how often you need us. The result updates as you type and stays on this page.', 'leitvia' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"metadata":{"name":"Plugin output"},"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|l"}}},"layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--l)">
		<!-- wp:paragraph -->
		<p><?php esc_html_e( '[Shortcode or block of the plugin]', 'leitvia' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|l"}}},"layout":{"type":"constrained","contentSize":"44rem","justifyContent":"left"}} -->
	<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--l)">
		<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
		<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'How the result comes about', 'leitvia' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'The figures are an estimate from our current prices, without tax. Your offer may differ once we know the details; nothing you enter here is saved or sent.', 'leitvia' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
