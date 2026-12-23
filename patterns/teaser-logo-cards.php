<?php
/**
 * Title: Logo cards
 * Slug: leitvia/teaser-logo-cards
 * Categories: featured, text
 * Description: Heading with a text link at the end of its row above six framed cards, three across over the wide width, each with a product or brand logo, one sentence and a link. Use for a family of products or brands that each have a logo and a page.
 * Keywords: logos, products, brands, cards, family, lockup, grid
 * Viewport Width: 1400
 *
 * Each logo sits in a small group with the block style Logo row: an Image block in place of the demo icon takes
 * the height of that group, 2em of its font size (meta here), so every logo shows at one height. Leave the height of
 * the image empty; a light logo file on a dark band takes the image style Light. A logo alone in its group may take the
 * width of the card: a lockup of 12:1 to 16:1 keeps that height where the card is wide enough. Where it is not, all
 * logos of the grid stand at the height at which the widest fits the card (Leitvia Studio names it on the grid), about
 * 18 px at 16:1 three across at 1440 px; for the full height set the grid to two columns (columns 2).
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Logo cards"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"backgroundColor":"surface-alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-alt-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|s"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:heading {"fontSize":"heading-l"} -->
		<h2 class="wp-block-heading has-heading-l-font-size"><?php esc_html_e( 'One account, six tools', 'leitvia' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}}} -->
		<p style="font-weight:600"><a><?php esc_html_e( 'Compare all tools', 'leitvia' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"leitviaAnimation":"stagger","align":"wide","className":"leitvia-grid-lines","style":{"spacing":{"margin":{"top":"var:preset|spacing|l"},"blockGap":"0"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"18rem"}} -->
	<div class="wp-block-group alignwide leitvia-grid-lines" style="margin-top:var(--wp--preset--spacing--l)">
		<!-- wp:group {"style":{"border":{"width":"0.0625rem"},"spacing":{"padding":{"top":"var:preset|spacing|l","right":"var:preset|spacing|l","bottom":"var:preset|spacing|l","left":"var:preset|spacing|l"},"blockGap":"var:preset|spacing|s"}},"backgroundColor":"surface","borderColor":"stroke","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group has-border-color has-stroke-border-color has-surface-background-color has-background" style="border-width:0.0625rem;padding-top:var(--wp--preset--spacing--l);padding-right:var(--wp--preset--spacing--l);padding-bottom:var(--wp--preset--spacing--l);padding-left:var(--wp--preset--spacing--l)">
			<!-- wp:group {"className":"is-style-logos","textColor":"ink","fontSize":"meta","layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group is-style-logos has-ink-color has-text-color has-meta-font-size">
				<!-- wp:icon {"icon":"leitvia/logo-1","style":{"dimensions":{"width":"7.40625rem"}},"ariaLabel":"<?php echo esc_attr__( 'Tervane', 'leitvia' ); ?>"} /-->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Plans the week of a small team on one shared board.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"leitvia-card-cta","style":{"typography":{"fontWeight":"600"}}} -->
			<p class="leitvia-card-cta" style="font-weight:600"><a><?php esc_html_e( 'Learn more about Tervane', 'leitvia' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"border":{"width":"0.0625rem"},"spacing":{"padding":{"top":"var:preset|spacing|l","right":"var:preset|spacing|l","bottom":"var:preset|spacing|l","left":"var:preset|spacing|l"},"blockGap":"var:preset|spacing|s"}},"backgroundColor":"surface","borderColor":"stroke","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group has-border-color has-stroke-border-color has-surface-background-color has-background" style="border-width:0.0625rem;padding-top:var(--wp--preset--spacing--l);padding-right:var(--wp--preset--spacing--l);padding-bottom:var(--wp--preset--spacing--l);padding-left:var(--wp--preset--spacing--l)">
			<!-- wp:group {"className":"is-style-logos","textColor":"ink","fontSize":"meta","layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group is-style-logos has-ink-color has-text-color has-meta-font-size">
				<!-- wp:icon {"icon":"leitvia/logo-2","style":{"dimensions":{"width":"10.6875rem"}},"ariaLabel":"<?php echo esc_attr__( 'Kolmar Works', 'leitvia' ); ?>"} /-->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Sends invoices and reminds clients when a payment is late.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"leitvia-card-cta","style":{"typography":{"fontWeight":"600"}}} -->
			<p class="leitvia-card-cta" style="font-weight:600"><a><?php esc_html_e( 'Learn more about Kolmar Works', 'leitvia' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"border":{"width":"0.0625rem"},"spacing":{"padding":{"top":"var:preset|spacing|l","right":"var:preset|spacing|l","bottom":"var:preset|spacing|l","left":"var:preset|spacing|l"},"blockGap":"var:preset|spacing|s"}},"backgroundColor":"surface","borderColor":"stroke","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group has-border-color has-stroke-border-color has-surface-background-color has-background" style="border-width:0.0625rem;padding-top:var(--wp--preset--spacing--l);padding-right:var(--wp--preset--spacing--l);padding-bottom:var(--wp--preset--spacing--l);padding-left:var(--wp--preset--spacing--l)">
			<!-- wp:group {"className":"is-style-logos","textColor":"ink","fontSize":"meta","layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group is-style-logos has-ink-color has-text-color has-meta-font-size">
				<!-- wp:icon {"icon":"leitvia/logo-3","style":{"dimensions":{"width":"10.96875rem"}},"ariaLabel":"<?php echo esc_attr__( 'Brinnel and Co', 'leitvia' ); ?>"} /-->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Keeps contracts, renewals and their deadlines in one list.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"leitvia-card-cta","style":{"typography":{"fontWeight":"600"}}} -->
			<p class="leitvia-card-cta" style="font-weight:600"><a><?php esc_html_e( 'Learn more about Brinnel and Co', 'leitvia' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"border":{"width":"0.0625rem"},"spacing":{"padding":{"top":"var:preset|spacing|l","right":"var:preset|spacing|l","bottom":"var:preset|spacing|l","left":"var:preset|spacing|l"},"blockGap":"var:preset|spacing|s"}},"backgroundColor":"surface","borderColor":"stroke","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group has-border-color has-stroke-border-color has-surface-background-color has-background" style="border-width:0.0625rem;padding-top:var(--wp--preset--spacing--l);padding-right:var(--wp--preset--spacing--l);padding-bottom:var(--wp--preset--spacing--l);padding-left:var(--wp--preset--spacing--l)">
			<!-- wp:group {"className":"is-style-logos","textColor":"ink","fontSize":"meta","layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group is-style-logos has-ink-color has-text-color has-meta-font-size">
				<!-- wp:icon {"icon":"leitvia/logo-4","style":{"dimensions":{"width":"7.40625rem"}},"ariaLabel":"<?php echo esc_attr__( 'Halvera', 'leitvia' ); ?>"} /-->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Books rooms and desks for the people in your office.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"leitvia-card-cta","style":{"typography":{"fontWeight":"600"}}} -->
			<p class="leitvia-card-cta" style="font-weight:600"><a><?php esc_html_e( 'Learn more about Halvera', 'leitvia' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"border":{"width":"0.0625rem"},"spacing":{"padding":{"top":"var:preset|spacing|l","right":"var:preset|spacing|l","bottom":"var:preset|spacing|l","left":"var:preset|spacing|l"},"blockGap":"var:preset|spacing|s"}},"backgroundColor":"surface","borderColor":"stroke","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group has-border-color has-stroke-border-color has-surface-background-color has-background" style="border-width:0.0625rem;padding-top:var(--wp--preset--spacing--l);padding-right:var(--wp--preset--spacing--l);padding-bottom:var(--wp--preset--spacing--l);padding-left:var(--wp--preset--spacing--l)">
			<!-- wp:group {"className":"is-style-logos","textColor":"ink","fontSize":"meta","layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group is-style-logos has-ink-color has-text-color has-meta-font-size">
				<!-- wp:icon {"icon":"leitvia/logo-5","style":{"dimensions":{"width":"10.125rem"}},"ariaLabel":"<?php echo esc_attr__( 'Marlow Fenn', 'leitvia' ); ?>"} /-->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Collects feedback from clients after every finished job.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"leitvia-card-cta","style":{"typography":{"fontWeight":"600"}}} -->
			<p class="leitvia-card-cta" style="font-weight:600"><a><?php esc_html_e( 'Learn more about Marlow Fenn', 'leitvia' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"border":{"width":"0.0625rem"},"spacing":{"padding":{"top":"var:preset|spacing|l","right":"var:preset|spacing|l","bottom":"var:preset|spacing|l","left":"var:preset|spacing|l"},"blockGap":"var:preset|spacing|s"}},"backgroundColor":"surface","borderColor":"stroke","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group has-border-color has-stroke-border-color has-surface-background-color has-background" style="border-width:0.0625rem;padding-top:var(--wp--preset--spacing--l);padding-right:var(--wp--preset--spacing--l);padding-bottom:var(--wp--preset--spacing--l);padding-left:var(--wp--preset--spacing--l)">
			<!-- wp:group {"className":"is-style-logos","textColor":"ink","fontSize":"meta","layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group is-style-logos has-ink-color has-text-color has-meta-font-size">
				<!-- wp:icon {"icon":"leitvia/logo-1","style":{"dimensions":{"width":"7.40625rem"}},"ariaLabel":"<?php echo esc_attr__( 'Tervane', 'leitvia' ); ?>"} /-->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Shows the hours of each project beside its budget.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"leitvia-card-cta","style":{"typography":{"fontWeight":"600"}}} -->
			<p class="leitvia-card-cta" style="font-weight:600"><a><?php esc_html_e( 'Learn more about time tracking', 'leitvia' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
