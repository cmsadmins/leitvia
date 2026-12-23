<?php
/**
 * Title: Steps with labels
 * Slug: leitvia/content-steps-labels
 * Categories: text, services
 * Description: Heading above four steps in one row, each with a small Step label in the accent color, a title and a short description under a fine line; the line of the first step is in the accent color. Two by two on narrower screens, never three and one. Use for a short setup or how a service works, when big numbers would be too loud.
 * Keywords: steps, process, how it works, setup, onboarding, labels
 * Viewport Width: 1400
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Steps with labels"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:heading {"align":"wide","fontSize":"heading-l"} -->
	<h2 class="wp-block-heading alignwide has-heading-l-font-size"><?php esc_html_e( 'How it works', 'leitvia' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:group {"leitviaAnimation":"stagger","align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|l"},"blockGap":"var:preset|spacing|l"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"13rem"}} -->
	<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--l)">
		<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|accent","width":"0.125rem"}},"spacing":{"padding":{"top":"var:preset|spacing|s"},"blockGap":"var:preset|spacing|xs"}}} -->
		<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--accent);border-top-width:0.125rem;padding-top:var(--wp--preset--spacing--s)">
			<!-- wp:paragraph {"className":"is-style-label","textColor":"accent","fontSize":"meta"} -->
			<p class="is-style-label has-accent-color has-text-color has-meta-font-size"><?php echo esc_html( sprintf( /* translators: %d: number of the step */ __( 'Step %d', 'leitvia' ), 1 ) ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
			<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Sign up', 'leitvia' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Create an account with your email address; no card needed for the free plan.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.125rem"}},"spacing":{"padding":{"top":"var:preset|spacing|s"},"blockGap":"var:preset|spacing|xs"}}} -->
		<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.125rem;padding-top:var(--wp--preset--spacing--s)">
			<!-- wp:paragraph {"className":"is-style-label","textColor":"accent","fontSize":"meta"} -->
			<p class="is-style-label has-accent-color has-text-color has-meta-font-size"><?php echo esc_html( sprintf( /* translators: %d: number of the step */ __( 'Step %d', 'leitvia' ), 2 ) ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
			<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Connect', 'leitvia' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Add your site with the plugin or one line of code, whichever suits you.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.125rem"}},"spacing":{"padding":{"top":"var:preset|spacing|s"},"blockGap":"var:preset|spacing|xs"}}} -->
		<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.125rem;padding-top:var(--wp--preset--spacing--s)">
			<!-- wp:paragraph {"className":"is-style-label","textColor":"accent","fontSize":"meta"} -->
			<p class="is-style-label has-accent-color has-text-color has-meta-font-size"><?php echo esc_html( sprintf( /* translators: %d: number of the step */ __( 'Step %d', 'leitvia' ), 3 ) ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
			<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Choose', 'leitvia' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Pick the checks you want and who gets a note when one finds something.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.125rem"}},"spacing":{"padding":{"top":"var:preset|spacing|s"},"blockGap":"var:preset|spacing|xs"}}} -->
		<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.125rem;padding-top:var(--wp--preset--spacing--s)">
			<!-- wp:paragraph {"className":"is-style-label","textColor":"accent","fontSize":"meta"} -->
			<p class="is-style-label has-accent-color has-text-color has-meta-font-size"><?php echo esc_html( sprintf( /* translators: %d: number of the step */ __( 'Step %d', 'leitvia' ), 4 ) ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
			<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Relax', 'leitvia' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Reports arrive once a week, and an alert only when something needs you.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
