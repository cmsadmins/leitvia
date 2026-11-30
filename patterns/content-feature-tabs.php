<?php
/**
 * Title: Features as tabs with screenshots
 * Slug: leitvia/content-feature-tabs
 * Categories: text, media
 * Description: Heading and a short lead above four tabs; each tab holds a heading, two sentences and a link next to a screenshot in the frame of a browser window. Use to show what a product does screen by screen. Without JavaScript the panels show one below the other.
 * Keywords: tabs, features, screenshots, product, admin, app
 * Viewport Width: 1400
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Features as tabs"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:heading {"align":"wide","fontSize":"heading-l"} -->
	<h2 class="wp-block-heading alignwide has-heading-l-font-size"><?php esc_html_e( 'Everything your site needs, screen by screen.', 'leitvia' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"align":"wide","textColor":"ink-muted","fontSize":"lead"} -->
	<p class="alignwide has-ink-muted-color has-text-color has-lead-font-size"><?php esc_html_e( 'Four steps from the first colour to the live site. Pick one to see the screen behind it.', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:tabs {"align":"wide"} -->
	<div class="wp-block-tabs alignwide"><!-- wp:tab-list -->
	<div role="tablist" class="wp-block-tab-list"><button type="button" role="tab"><?php esc_html_e( 'Design', 'leitvia' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Content', 'leitvia' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Review', 'leitvia' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Publish', 'leitvia' ); ?></button></div>
	<!-- /wp:tab-list -->

	<!-- wp:tab-panels -->
	<div class="wp-block-tab-panels"><!-- wp:tab-panel {"label":"<?php echo esc_attr__( 'Design', 'leitvia' ); ?>"} -->
	<section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|l","left":"var:preset|spacing|xl"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"36%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:36%"><!-- wp:heading {"level":3,"fontSize":"heading-m"} -->
	<h3 class="wp-block-heading has-heading-m-font-size"><?php esc_html_e( 'Colours, fonts and spacing in one place', 'leitvia' ); ?></h3>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"ink-muted"} -->
	<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Change a value once and every page follows. Contrast is checked before anything is saved.', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}}} -->
	<p style="font-weight:600"><a><?php esc_html_e( 'See how design works', 'leitvia' ); ?></a></p>
	<!-- /wp:paragraph --></div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"center","width":"64%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:64%"><!-- wp:image {"aspectRatio":"16/10","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"is-style-screen"} -->
	<figure class="wp-block-image size-full is-style-screen"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/landscape.webp' ) ); ?>" alt="<?php esc_attr_e( 'Screenshot of the design settings with colour fields and a preview', 'leitvia' ); ?>" style="aspect-ratio:16/10;object-fit:cover"/></figure>
	<!-- /wp:image --></div>
	<!-- /wp:column --></div>
	<!-- /wp:columns --></section>
	<!-- /wp:tab-panel -->

	<!-- wp:tab-panel {"label":"<?php echo esc_attr__( 'Content', 'leitvia' ); ?>"} -->
	<section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|l","left":"var:preset|spacing|xl"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"36%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:36%"><!-- wp:heading {"level":3,"fontSize":"heading-m"} -->
	<h3 class="wp-block-heading has-heading-m-font-size"><?php esc_html_e( 'Pages from sections you already trust', 'leitvia' ); ?></h3>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"ink-muted"} -->
	<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Pick a section, fill in your words, publish. Every section works on phones and with a keyboard.', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}}} -->
	<p style="font-weight:600"><a><?php esc_html_e( 'See how content works', 'leitvia' ); ?></a></p>
	<!-- /wp:paragraph --></div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"center","width":"64%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:64%"><!-- wp:image {"aspectRatio":"16/10","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"is-style-screen"} -->
	<figure class="wp-block-image size-full is-style-screen"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/landscape.webp' ) ); ?>" alt="<?php esc_attr_e( 'Screenshot of the editor with a list of sections to insert', 'leitvia' ); ?>" style="aspect-ratio:16/10;object-fit:cover"/></figure>
	<!-- /wp:image --></div>
	<!-- /wp:column --></div>
	<!-- /wp:columns --></section>
	<!-- /wp:tab-panel -->

	<!-- wp:tab-panel {"label":"<?php echo esc_attr__( 'Review', 'leitvia' ); ?>"} -->
	<section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|l","left":"var:preset|spacing|xl"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"36%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:36%"><!-- wp:heading {"level":3,"fontSize":"heading-m"} -->
	<h3 class="wp-block-heading has-heading-m-font-size"><?php esc_html_e( 'Changes wait for a second look', 'leitvia' ); ?></h3>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"ink-muted"} -->
	<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Drafts collect in one inbox. Compare them with the live page, then approve or send them back.', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}}} -->
	<p style="font-weight:600"><a><?php esc_html_e( 'See how review works', 'leitvia' ); ?></a></p>
	<!-- /wp:paragraph --></div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"center","width":"64%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:64%"><!-- wp:image {"aspectRatio":"16/10","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"is-style-screen"} -->
	<figure class="wp-block-image size-full is-style-screen"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/landscape.webp' ) ); ?>" alt="<?php esc_attr_e( 'Screenshot of an inbox with changes waiting for approval', 'leitvia' ); ?>" style="aspect-ratio:16/10;object-fit:cover"/></figure>
	<!-- /wp:image --></div>
	<!-- /wp:column --></div>
	<!-- /wp:columns --></section>
	<!-- /wp:tab-panel -->

	<!-- wp:tab-panel {"label":"<?php echo esc_attr__( 'Publish', 'leitvia' ); ?>"} -->
	<section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|l","left":"var:preset|spacing|xl"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"36%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:36%"><!-- wp:heading {"level":3,"fontSize":"heading-m"} -->
	<h3 class="wp-block-heading has-heading-m-font-size"><?php esc_html_e( 'One release for every site', 'leitvia' ); ?></h3>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"ink-muted"} -->
	<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Release a change once and the sites that follow it update themselves, with a way back.', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}}} -->
	<p style="font-weight:600"><a><?php esc_html_e( 'See how publishing works', 'leitvia' ); ?></a></p>
	<!-- /wp:paragraph --></div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"center","width":"64%"} -->
	<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:64%"><!-- wp:image {"aspectRatio":"16/10","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"is-style-screen"} -->
	<figure class="wp-block-image size-full is-style-screen"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/landscape.webp' ) ); ?>" alt="<?php esc_attr_e( 'Screenshot of a list of sites with their version and status', 'leitvia' ); ?>" style="aspect-ratio:16/10;object-fit:cover"/></figure>
	<!-- /wp:image --></div>
	<!-- /wp:column --></div>
	<!-- /wp:columns --></section>
	<!-- /wp:tab-panel --></div>
	<!-- /wp:tab-panels --></div>
	<!-- /wp:tabs -->
</div>
<!-- /wp:group -->
