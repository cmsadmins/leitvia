<?php
/**
 * Title: Logos in tiers
 * Slug: leitvia/proof-logos-tiers
 * Categories: featured
 * Description: Heading above two rows of logos, each led by its own subheading: main partners with larger logos, then partners with smaller ones. Use for sponsors, funders or partners of an event, a club or a project that differ in their level of support.
 * Keywords: logos, sponsors, partners, funders, tiers, supporters
 * Viewport Width: 1400
 *
 * The logos are Icon blocks from the leitvia collection (functions.php), as in proof-logos. Each row has the block
 * style Logo row and its own font size, which is the step of its logos: heading-s for the main partners, meta for the
 * others. An Image block in place of an icon takes the height of its row.
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Logos in tiers"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"},"blockGap":"var:preset|spacing|l"}},"backgroundColor":"surface-alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-alt-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:heading {"align":"wide","fontSize":"heading-m"} -->
	<h2 class="wp-block-heading alignwide has-heading-m-font-size"><?php esc_html_e( 'This season is made possible by', 'leitvia' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|m"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--m)">
		<!-- wp:heading {"level":3,"className":"is-style-eyebrow","textColor":"ink-muted"} -->
		<h3 class="wp-block-heading is-style-eyebrow has-ink-muted-color has-text-color"><?php esc_html_e( 'Main partners', 'leitvia' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:group {"className":"is-style-logos","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|m","left":"var:preset|spacing|xl"}}},"textColor":"ink","fontSize":"heading-s","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
		<div class="wp-block-group is-style-logos has-ink-color has-text-color has-heading-s-font-size">
			<!-- wp:icon {"icon":"leitvia/logo-2","style":{"dimensions":{"width":"13.359375rem"}},"ariaLabel":"<?php echo esc_attr__( 'Kolmar Works', 'leitvia' ); ?>"} /-->
			<!-- wp:icon {"icon":"leitvia/logo-3","style":{"dimensions":{"width":"13.7109375rem"}},"ariaLabel":"<?php echo esc_attr__( 'Brinnel and Co', 'leitvia' ); ?>"} /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|m"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--m)">
		<!-- wp:heading {"level":3,"className":"is-style-eyebrow","textColor":"ink-muted"} -->
		<h3 class="wp-block-heading is-style-eyebrow has-ink-muted-color has-text-color"><?php esc_html_e( 'Partners', 'leitvia' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:group {"className":"is-style-logos","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|m","left":"var:preset|spacing|l"}}},"textColor":"ink-muted","fontSize":"meta","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
		<div class="wp-block-group is-style-logos has-ink-muted-color has-text-color has-meta-font-size">
			<!-- wp:icon {"icon":"leitvia/logo-1","style":{"dimensions":{"width":"5.5546875rem"}},"ariaLabel":"<?php echo esc_attr__( 'Tervane', 'leitvia' ); ?>"} /-->
			<!-- wp:icon {"icon":"leitvia/logo-4","style":{"dimensions":{"width":"5.5546875rem"}},"ariaLabel":"<?php echo esc_attr__( 'Halvera', 'leitvia' ); ?>"} /-->
			<!-- wp:icon {"icon":"leitvia/logo-5","style":{"dimensions":{"width":"7.59375rem"}},"ariaLabel":"<?php echo esc_attr__( 'Marlow Fenn', 'leitvia' ); ?>"} /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
