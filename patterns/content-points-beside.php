<?php
/**
 * Title: Points beside heading
 * Slug: leitvia/content-points-beside
 * Categories: text, featured
 * Description: Heading and a short lead on the left third, four points two by two on the right, each with a title and one sentence below a fine line. One below the other on phones. Use for what one feature or plan covers, when each point needs a sentence but no figure, icon or link.
 * Keywords: points, details, covers, included, beside, split, two by two
 * Viewport Width: 1400
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Points beside heading"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|l","left":"var:preset|spacing|xl"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"33%","style":{"spacing":{"blockGap":"var:preset|spacing|s"}}} -->
		<div class="wp-block-column" style="flex-basis:33%">
			<!-- wp:heading {"fontSize":"heading-m"} -->
			<h2 class="wp-block-heading has-heading-m-font-size"><?php esc_html_e( 'What every plan includes', 'leitvia' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'The same care for a small site and a large one, with no extra charge for any of it.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"width":"67%"} -->
		<div class="wp-block-column" style="flex-basis:67%">
			<!-- wp:group {"leitviaAnimation":"stagger","style":{"spacing":{"blockGap":"var:preset|spacing|l"}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"14rem"}} -->
			<div class="wp-block-group">
				<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|s"},"blockGap":"var:preset|spacing|xs"}}} -->
				<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--s)">
					<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
					<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Nightly backups', 'leitvia' ); ?></h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph {"textColor":"ink-muted"} -->
					<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'A copy of the whole site every night, kept for thirty days.', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|s"},"blockGap":"var:preset|spacing|xs"}}} -->
				<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--s)">
					<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
					<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Updates tried first', 'leitvia' ); ?></h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph {"textColor":"ink-muted"} -->
					<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Each update runs on a copy before it reaches the live site.', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|s"},"blockGap":"var:preset|spacing|xs"}}} -->
				<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--s)">
					<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
					<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Checks every minute', 'leitvia' ); ?></h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph {"textColor":"ink-muted"} -->
					<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'When the site stops answering, you hear it from us first.', 'leitvia' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|s"},"blockGap":"var:preset|spacing|xs"}}} -->
				<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--s)">
					<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
					<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'One contact', 'leitvia' ); ?></h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph {"textColor":"ink-muted"} -->
					<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Questions go to the person who already knows your site.', 'leitvia' ); ?></p>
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
