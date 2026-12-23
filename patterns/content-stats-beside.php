<?php
/**
 * Title: Key figures beside heading
 * Slug: leitvia/content-stats-beside
 * Categories: text, featured
 * Description: Heading and a short lead on the left third, or the lead alone, four large static figures in one row on the right, each with a label below a fine line. Two by two on narrower screens. Use for a few figures that back up a claim, right after the hero.
 * Keywords: figures, stats, numbers, facts, key figures, beside, split
 * Viewport Width: 1400
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Key figures beside heading"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|l","left":"var:preset|spacing|xl"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"33%","style":{"spacing":{"blockGap":"var:preset|spacing|s"}}} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:33%">
			<!-- wp:heading {"fontSize":"heading-m"} -->
			<h2 class="wp-block-heading has-heading-m-font-size"><?php esc_html_e( 'Open figures, checked every month', 'leitvia' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Counted from our own records on the first of each month.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"67%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:67%">
			<!-- wp:group {"leitviaAnimation":"stagger","style":{"spacing":{"blockGap":"var:preset|spacing|m"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"8rem"}} -->
			<div class="wp-block-group">
				<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|xs"}}} -->
				<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--m)">
					<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1"}},"textColor":"accent","fontSize":"heading-l","fontFamily":"heading"} -->
					<p class="has-accent-color has-text-color has-heading-font-family has-heading-l-font-size" style="line-height:1"><?php esc_html_e( '12k', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"meta"} -->
					<p class="has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Sites in use', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|xs"}}} -->
				<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--m)">
					<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1"}},"textColor":"accent","fontSize":"heading-l","fontFamily":"heading"} -->
					<p class="has-accent-color has-text-color has-heading-font-family has-heading-l-font-size" style="line-height:1"><?php esc_html_e( '98%', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"meta"} -->
					<p class="has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Renew after a year', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|xs"}}} -->
				<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--m)">
					<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1"}},"textColor":"accent","fontSize":"heading-l","fontFamily":"heading"} -->
					<p class="has-accent-color has-text-color has-heading-font-family has-heading-l-font-size" style="line-height:1"><?php esc_html_e( '24', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"meta"} -->
					<p class="has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Countries', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|xs"}}} -->
				<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--m)">
					<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1"}},"textColor":"accent","fontSize":"heading-l","fontFamily":"heading"} -->
					<p class="has-accent-color has-text-color has-heading-font-family has-heading-l-font-size" style="line-height:1"><?php esc_html_e( '4 h', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"meta"} -->
					<p class="has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Average reply time', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
