<?php
/**
 * Title: Hero text with key figures
 * Slug: leitvia/hero-text-facts
 * Categories: banner, featured
 * Description: Page intro without an image at the wide left edge: eyebrow, large heading, lead text, two buttons and a row of four key figures below a fine line. Use at the top of a product or service page whose promise rests on numbers.
 * Keywords: hero, intro, headline, key figures, numbers, stats, text only
 * Viewport Width: 1400
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Hero with key figures"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"48rem","justifyContent":"left"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"accent"} -->
		<p class="is-style-eyebrow has-accent-color has-text-color"><?php esc_html_e( 'Managed hosting', 'leitvia' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":1,"fontSize":"display"} -->
		<h1 class="wp-block-heading has-display-font-size"><?php esc_html_e( 'Websites that stay fast, safe and up to date', 'leitvia' ); ?></h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"lead"} -->
		<p class="has-ink-muted-color has-text-color has-lead-font-size"><?php esc_html_e( 'We look after updates, backups and security, so your team can work on the content instead of the server.', 'leitvia' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'See the plans', 'leitvia' ); ?></a></div>
			<!-- /wp:button -->
			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Talk to an expert', 'leitvia' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"margin":{"top":"var:preset|spacing|l"},"padding":{"top":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|l"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"9rem"}} -->
	<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;margin-top:var(--wp--preset--spacing--l);padding-top:var(--wp--preset--spacing--m)">
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1"}},"textColor":"accent","fontSize":"heading-m","fontFamily":"heading"} -->
				<p class="has-accent-color has-text-color has-heading-font-family has-heading-m-font-size" style="line-height:1"><?php esc_html_e( '2,400', 'leitvia' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"meta"} -->
				<p class="has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Sites in our care', 'leitvia' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1"}},"textColor":"accent","fontSize":"heading-m","fontFamily":"heading"} -->
				<p class="has-accent-color has-text-color has-heading-font-family has-heading-m-font-size" style="line-height:1"><?php esc_html_e( '99.98%', 'leitvia' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"meta"} -->
				<p class="has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Uptime last year', 'leitvia' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1"}},"textColor":"accent","fontSize":"heading-m","fontFamily":"heading"} -->
				<p class="has-accent-color has-text-color has-heading-font-family has-heading-m-font-size" style="line-height:1"><?php esc_html_e( '15 min', 'leitvia' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"meta"} -->
				<p class="has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Average first reply', 'leitvia' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1"}},"textColor":"accent","fontSize":"heading-m","fontFamily":"heading"} -->
				<p class="has-accent-color has-text-color has-heading-font-family has-heading-m-font-size" style="line-height:1"><?php esc_html_e( 'Since 2012', 'leitvia' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"meta"} -->
				<p class="has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Run from our own servers', 'leitvia' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
