<?php
/**
 * Title: Service tiles with drawing
 * Slug: leitvia/teaser-pictogram-tiles
 * Categories: text, featured
 * Description: Heading and a short intro above four tiles in a grid with lines between them, each with a drawing or pictogram on top, shown whole, and a centered title, one sentence and a link below it. Four across on wide screens, two on tablets, one on phones. Use for services, ways or topics that have a drawing and a page each.
 * Keywords: services, pictogram, drawing, tiles, grid, lines, icons, links
 * Viewport Width: 1400
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Service tiles with drawing"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"44rem","justifyContent":"left"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:heading {"fontSize":"heading-l"} -->
		<h2 class="wp-block-heading has-heading-l-font-size"><?php esc_html_e( 'What we do for you', 'leitvia' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"lead"} -->
		<p class="has-ink-muted-color has-text-color has-lead-font-size"><?php esc_html_e( 'Four services from one workshop, each with a page of its own.', 'leitvia' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"leitviaAnimation":"stagger","align":"wide","className":"leitvia-grid-lines","style":{"spacing":{"margin":{"top":"var:preset|spacing|l"},"blockGap":"0"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"14rem"}} -->
	<div class="wp-block-group alignwide leitvia-grid-lines" style="margin-top:var(--wp--preset--spacing--l)">
		<!-- wp:group {"style":{"border":{"width":"0.0625rem"},"spacing":{"padding":{"top":"var:preset|spacing|l","right":"var:preset|spacing|m","bottom":"var:preset|spacing|l","left":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|s"}},"borderColor":"stroke","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
		<div class="wp-block-group has-border-color has-stroke-border-color" style="border-width:0.0625rem;padding-top:var(--wp--preset--spacing--l);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--l);padding-left:var(--wp--preset--spacing--m)">
			<!-- wp:image {"width":"5rem","aspectRatio":"1","scale":"contain","sizeSlug":"full","linkDestination":"none","metadata":{"leitviaDecorative":true},"className":"is-style-illustration"} -->
			<figure class="wp-block-image size-full is-resized is-style-illustration"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/illustration.svg' ) ); ?>" alt="" style="aspect-ratio:1;object-fit:contain;width:5rem;height:auto"/></figure>
			<!-- /wp:image -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"level":3,"style":{"typography":{"textAlign":"center"}},"fontSize":"heading-s"} -->
				<h3 class="wp-block-heading has-text-align-center has-heading-s-font-size"><?php esc_html_e( 'Planning', 'leitvia' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"ink-muted"} -->
				<p class="has-text-align-center has-ink-muted-color has-text-color"><?php esc_html_e( 'A plan with every measure and a fixed price before any work starts.', 'leitvia' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"leitvia-card-cta","style":{"typography":{"textAlign":"center","fontWeight":"600"}}} -->
				<p class="has-text-align-center leitvia-card-cta" style="font-weight:600"><a><?php esc_html_e( 'Learn more about planning', 'leitvia' ); ?></a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"border":{"width":"0.0625rem"},"spacing":{"padding":{"top":"var:preset|spacing|l","right":"var:preset|spacing|m","bottom":"var:preset|spacing|l","left":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|s"}},"borderColor":"stroke","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
		<div class="wp-block-group has-border-color has-stroke-border-color" style="border-width:0.0625rem;padding-top:var(--wp--preset--spacing--l);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--l);padding-left:var(--wp--preset--spacing--m)">
			<!-- wp:image {"width":"5rem","aspectRatio":"1","scale":"contain","sizeSlug":"full","linkDestination":"none","metadata":{"leitviaDecorative":true},"className":"is-style-illustration"} -->
			<figure class="wp-block-image size-full is-resized is-style-illustration"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/illustration.svg' ) ); ?>" alt="" style="aspect-ratio:1;object-fit:contain;width:5rem;height:auto"/></figure>
			<!-- /wp:image -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"level":3,"style":{"typography":{"textAlign":"center"}},"fontSize":"heading-s"} -->
				<h3 class="wp-block-heading has-text-align-center has-heading-s-font-size"><?php esc_html_e( 'Building', 'leitvia' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"ink-muted"} -->
				<p class="has-text-align-center has-ink-muted-color has-text-color"><?php esc_html_e( 'Made in our own workshop and fitted by the people who built it.', 'leitvia' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"leitvia-card-cta","style":{"typography":{"textAlign":"center","fontWeight":"600"}}} -->
				<p class="has-text-align-center leitvia-card-cta" style="font-weight:600"><a><?php esc_html_e( 'Learn more about building', 'leitvia' ); ?></a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"border":{"width":"0.0625rem"},"spacing":{"padding":{"top":"var:preset|spacing|l","right":"var:preset|spacing|m","bottom":"var:preset|spacing|l","left":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|s"}},"borderColor":"stroke","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
		<div class="wp-block-group has-border-color has-stroke-border-color" style="border-width:0.0625rem;padding-top:var(--wp--preset--spacing--l);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--l);padding-left:var(--wp--preset--spacing--m)">
			<!-- wp:image {"width":"5rem","aspectRatio":"1","scale":"contain","sizeSlug":"full","linkDestination":"none","metadata":{"leitviaDecorative":true},"className":"is-style-illustration"} -->
			<figure class="wp-block-image size-full is-resized is-style-illustration"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/illustration.svg' ) ); ?>" alt="" style="aspect-ratio:1;object-fit:contain;width:5rem;height:auto"/></figure>
			<!-- /wp:image -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"level":3,"style":{"typography":{"textAlign":"center"}},"fontSize":"heading-s"} -->
				<h3 class="wp-block-heading has-text-align-center has-heading-s-font-size"><?php esc_html_e( 'Repair', 'leitvia' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"ink-muted"} -->
				<p class="has-text-align-center has-ink-muted-color has-text-color"><?php esc_html_e( 'Worn or damaged parts restored, so the piece stays in use.', 'leitvia' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"leitvia-card-cta","style":{"typography":{"textAlign":"center","fontWeight":"600"}}} -->
				<p class="has-text-align-center leitvia-card-cta" style="font-weight:600"><a><?php esc_html_e( 'Learn more about repairs', 'leitvia' ); ?></a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"border":{"width":"0.0625rem"},"spacing":{"padding":{"top":"var:preset|spacing|l","right":"var:preset|spacing|m","bottom":"var:preset|spacing|l","left":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|s"}},"borderColor":"stroke","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
		<div class="wp-block-group has-border-color has-stroke-border-color" style="border-width:0.0625rem;padding-top:var(--wp--preset--spacing--l);padding-right:var(--wp--preset--spacing--m);padding-bottom:var(--wp--preset--spacing--l);padding-left:var(--wp--preset--spacing--m)">
			<!-- wp:image {"width":"5rem","aspectRatio":"1","scale":"contain","sizeSlug":"full","linkDestination":"none","metadata":{"leitviaDecorative":true},"className":"is-style-illustration"} -->
			<figure class="wp-block-image size-full is-resized is-style-illustration"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/illustration.svg' ) ); ?>" alt="" style="aspect-ratio:1;object-fit:contain;width:5rem;height:auto"/></figure>
			<!-- /wp:image -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"level":3,"style":{"typography":{"textAlign":"center"}},"fontSize":"heading-s"} -->
				<h3 class="wp-block-heading has-text-align-center has-heading-s-font-size"><?php esc_html_e( 'Care', 'leitvia' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"ink-muted"} -->
				<p class="has-text-align-center has-ink-muted-color has-text-color"><?php esc_html_e( 'A yearly check that finds small faults before they grow.', 'leitvia' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"leitvia-card-cta","style":{"typography":{"textAlign":"center","fontWeight":"600"}}} -->
				<p class="has-text-align-center leitvia-card-cta" style="font-weight:600"><a><?php esc_html_e( 'Learn more about care', 'leitvia' ); ?></a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
