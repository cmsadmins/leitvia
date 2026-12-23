<?php
/**
 * Title: Footer mega
 * Slug: leitvia/footer-mega
 * Categories: footer
 * Description: Dark footer with a brand column of site logo, pitch and contact details, five columns of plain links (the last a list of product logos), a row of trust facts with check marks beside the copyright line, legal links, social links, a slot for a language switcher and a back to top link.
 * Keywords: footer, mega footer, sitemap, contact, legal, social
 * Block Types: core/template-part/footer
 * Viewport Width: 1400
 *
 * The link columns share one grid of up to five even columns (columnCount 5, at least 7rem each): brand column and
 * five link columns stand in one row from 1280 px, fewer columns per row on tablets and two on phones. The links are
 * plain lists without lines (nav lists in core--list.css). The last column lists
 * product logos with the block style Logo row in a vertical stack: one height for all, drawn in the text color of the
 * dark band; link each image to its product and keep the product name as alt, which names the link. Without product
 * logos remove that column or turn it into a list of links like the others. All logos of the column share one height,
 * as high as the widest fits, at most 2em and at least 1.375em of the meta size (with Leitvia Studio, which measures
 * the logos): the link columns then wrap as a row from 6rem each, and the logo column takes the width that height
 * needs, beside the links where it fits and in a row of its own below them where not. Leave the height of the image
 * empty. A logo file made for dark grounds takes the image style Light, so it keeps its colors instead of turning white.
 *
 * The site logo on top follows the logo of the site and is drawn in white (style On dark band). A two-colored logo
 * with its own light file goes in as an Image block in its place. The site title shows only while the site has no
 * logo (style Only without a logo).
 *
 * Render-time by design. wp_date() writes the year of the copyright line when the pattern is inserted, and the
 * binding to leitvia/site-meta (key copyright) shows the current year on every view, also after the footer is saved.
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Footer"},"align":"full","className":"is-style-inverse","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"},"blockGap":"var:preset|spacing|xl"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-inverse" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|xl","left":"var:preset|spacing|xl"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"26%","style":{"spacing":{"blockGap":"var:preset|spacing|m"}}} -->
		<div class="wp-block-column" style="flex-basis:26%">
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|s"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group">
				<!-- wp:site-logo {"width":40,"className":"is-style-on-dark"} /-->
				<!-- wp:site-title {"level":0,"isLink":false,"className":"is-style-without-logo","fontSize":"heading-m","fontFamily":"heading"} /-->
			</div>
			<!-- /wp:group -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'We build and run websites for product teams that need them fast, accessible and easy to change. Independent since 2014 and still owned by the people who do the work.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"className":"is-style-eyebrow"} -->
				<h2 class="wp-block-heading is-style-eyebrow"><?php esc_html_e( 'Contact', 'leitvia' ); ?></h2>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"fontSize":"meta"} -->
				<p class="has-meta-font-size"><?php esc_html_e( '14 Fernhill Yard, London E8 3QD, United Kingdom', 'leitvia' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"meta"} -->
				<p class="has-meta-font-size"><?php esc_html_e( 'New projects:', 'leitvia' ); ?> <a href="mailto:<?php echo esc_attr__( 'hello@example.com', 'leitvia' ); ?>"><?php echo esc_html__( 'hello@example.com', 'leitvia' ); ?></a><br><?php esc_html_e( 'Support:', 'leitvia' ); ?> <a href="mailto:<?php echo esc_attr__( 'support@example.com', 'leitvia' ); ?>"><?php echo esc_html__( 'support@example.com', 'leitvia' ); ?></a><br><?php esc_html_e( 'Phone:', 'leitvia' ); ?> <a href="tel:<?php echo esc_attr__( '+442079460958', 'leitvia' ); ?>"><?php echo esc_html__( '+44 20 7946 0958', 'leitvia' ); ?></a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"width":"74%"} -->
		<div class="wp-block-column" style="flex-basis:74%">
			<!-- wp:group {"tagName":"nav","style":{"spacing":{"blockGap":"var:preset|spacing|m"}},"layout":{"type":"grid","columnCount":5,"minimumColumnWidth":"7rem"},"ariaLabel":"<?php echo esc_attr__( 'Footer', 'leitvia' ); ?>"} -->
			<nav aria-label="<?php echo esc_attr__( 'Footer', 'leitvia' ); ?>" class="wp-block-group">
				<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|s"}}} -->
				<div class="wp-block-group">
					<!-- wp:heading {"className":"is-style-eyebrow"} -->
					<h2 class="wp-block-heading is-style-eyebrow"><?php esc_html_e( 'Product', 'leitvia' ); ?></h2>
					<!-- /wp:heading -->
					<!-- wp:list {"fontSize":"meta"} -->
					<ul class="wp-block-list has-meta-font-size">
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'Overview', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'Features', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'Pricing', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'Integrations', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'Changelog', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'System status', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
					</ul>
					<!-- /wp:list -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|s"}}} -->
				<div class="wp-block-group">
					<!-- wp:heading {"className":"is-style-eyebrow"} -->
					<h2 class="wp-block-heading is-style-eyebrow"><?php esc_html_e( 'Solutions', 'leitvia' ); ?></h2>
					<!-- /wp:heading -->
					<!-- wp:list {"fontSize":"meta"} -->
					<ul class="wp-block-list has-meta-font-size">
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'For agencies', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'For publishers', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'For online shops', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'For the public sector', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
					</ul>
					<!-- /wp:list -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|s"}}} -->
				<div class="wp-block-group">
					<!-- wp:heading {"className":"is-style-eyebrow"} -->
					<h2 class="wp-block-heading is-style-eyebrow"><?php esc_html_e( 'Resources', 'leitvia' ); ?></h2>
					<!-- /wp:heading -->
					<!-- wp:list {"fontSize":"meta"} -->
					<ul class="wp-block-list has-meta-font-size">
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'Documentation', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'Guides', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'Blog', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'Webinars', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'Help center', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
					</ul>
					<!-- /wp:list -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|s"}}} -->
				<div class="wp-block-group">
					<!-- wp:heading {"className":"is-style-eyebrow"} -->
					<h2 class="wp-block-heading is-style-eyebrow"><?php esc_html_e( 'Company', 'leitvia' ); ?></h2>
					<!-- /wp:heading -->
					<!-- wp:list {"fontSize":"meta"} -->
					<ul class="wp-block-list has-meta-font-size">
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'About us', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'Careers', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'Press', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'Partners', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li><a><?php esc_html_e( 'Contact', 'leitvia' ); ?></a></li>
						<!-- /wp:list-item -->
					</ul>
					<!-- /wp:list -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|s"}}} -->
				<div class="wp-block-group">
					<!-- wp:heading {"className":"is-style-eyebrow"} -->
					<h2 class="wp-block-heading is-style-eyebrow"><?php esc_html_e( 'Apps', 'leitvia' ); ?></h2>
					<!-- /wp:heading -->
					<!-- wp:group {"className":"is-style-logos","style":{"spacing":{"blockGap":"var:preset|spacing|s"}},"fontSize":"meta","layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} -->
					<div class="wp-block-group is-style-logos has-meta-font-size">
						<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
						<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-1.svg' ) ); ?>" alt="<?php echo esc_attr__( 'Tervane', 'leitvia' ); ?>"/></figure>
						<!-- /wp:image -->
						<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
						<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-2.svg' ) ); ?>" alt="<?php echo esc_attr__( 'Kolmar Works', 'leitvia' ); ?>"/></figure>
						<!-- /wp:image -->
						<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
						<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-3.svg' ) ); ?>" alt="<?php echo esc_attr__( 'Brinnel and Co', 'leitvia' ); ?>"/></figure>
						<!-- /wp:image -->
						<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
						<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-4.svg' ) ); ?>" alt="<?php echo esc_attr__( 'Halvera', 'leitvia' ); ?>"/></figure>
						<!-- /wp:image -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->
			</nav>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|m"},"blockGap":"var:preset|spacing|m"}}} -->
	<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--m)">
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|m"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
		<div class="wp-block-group">
			<!-- wp:list {"className":"is-style-checklist-row","fontSize":"meta"} -->
			<ul class="wp-block-list is-style-checklist-row has-meta-font-size">
				<!-- wp:list-item -->
				<li><?php esc_html_e( 'Hosted on servers in the EU', 'leitvia' ); ?></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><?php esc_html_e( '99.95% uptime over the last twelve months', 'leitvia' ); ?></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><?php esc_html_e( 'Support from the engineers who build it', 'leitvia' ); ?></li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"leitvia/site-meta","args":{"key":"copyright"}}}},"fontSize":"meta"} -->
				<p class="has-meta-font-size">© <?php echo esc_html( wp_date( 'Y' ) ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:site-title {"level":0,"isLink":false,"fontSize":"meta"} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|m"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
		<div class="wp-block-group">
			<!-- wp:navigation {"overlayMenu":"never","style":{"spacing":{"blockGap":"var:preset|spacing|m"}},"fontSize":"meta","ariaLabel":"<?php echo esc_attr__( 'Legal', 'leitvia' ); ?>"} -->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Imprint', 'leitvia' ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Privacy policy', 'leitvia' ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Terms of service', 'leitvia' ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Cancellation policy', 'leitvia' ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Data processing agreement', 'leitvia' ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Cookie settings', 'leitvia' ); ?>","url":"#leitvia-consent","kind":"custom","className":"leitvia-consent-link"} /-->
			<!-- /wp:navigation -->
			<!-- wp:social-links {"showLabels":true,"className":"is-style-logos-only","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|m"}}}} -->
			<ul class="wp-block-social-links has-visible-labels is-style-logos-only">
				<!-- wp:social-link {"service":"linkedin"} /-->
				<!-- wp:social-link {"service":"mastodon"} /-->
				<!-- wp:social-link {"service":"bluesky"} /-->
			</ul>
			<!-- /wp:social-links -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|m"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
		<div class="wp-block-group">
			<!-- wp:group {"metadata":{"name":"Language switcher"},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group"></div>
			<!-- /wp:group -->
			<!-- wp:paragraph {"fontSize":"meta"} -->
			<p class="has-meta-font-size"><a href="#main"><?php esc_html_e( 'Back to top', 'leitvia' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
