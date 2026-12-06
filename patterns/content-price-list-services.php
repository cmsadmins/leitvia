<?php
/**
 * Title: Price list of services
 * Slug: leitvia/content-price-list-services
 * Categories: text, services
 * Description: Heading and short explanation above services in groups, each group a subheading and a table of service, duration and starting price, with a dated note below. Use for salons, practices, workshops or repair shops whose prices start at an amount and depend on the job.
 * Keywords: price list, services, duration, from price, menu of services, rates
 * Viewport Width: 1400
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Price list of services"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|l","bottom":"var:preset|spacing|l"}}},"backgroundColor":"surface","layout":{"type":"constrained","contentSize":"56rem","justifyContent":"left"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--l);padding-bottom:var(--wp--preset--spacing--l)">
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|m","left":"var:preset|spacing|xl"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column {"width":"58%"} -->
		<div class="wp-block-column" style="flex-basis:58%">
			<!-- wp:heading {"fontSize":"heading-m"} -->
			<h2 class="wp-block-heading has-heading-m-font-size"><?php esc_html_e( 'Prices and how long each service takes', 'leitvia' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"bottom","width":"42%"} -->
		<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:42%">
			<!-- wp:paragraph {"textColor":"ink-muted"} -->
			<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Each price is where a service starts. Long or thick hair takes more time, and we tell you the final price before we begin.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"var:preset|spacing|l"}}},"fontSize":"heading-s"} -->
	<h3 class="wp-block-heading has-heading-s-font-size" style="margin-top:var(--wp--preset--spacing--l)"><?php esc_html_e( 'Cuts', 'leitvia' ); ?></h3>
	<!-- /wp:heading -->
	<!-- wp:table {"className":"is-style-comparison"} -->
	<figure class="wp-block-table is-style-comparison"><table class="has-fixed-layout"><thead><tr><th><?php esc_html_e( 'Service', 'leitvia' ); ?></th><th><?php esc_html_e( 'Duration', 'leitvia' ); ?></th><th><?php esc_html_e( 'Price', 'leitvia' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Wash, cut and blow-dry', 'leitvia' ); ?></td><td><?php esc_html_e( '60 min', 'leitvia' ); ?></td><td><?php esc_html_e( 'from €48', 'leitvia' ); ?></td></tr><tr><td><?php esc_html_e( 'Dry cut', 'leitvia' ); ?></td><td><?php esc_html_e( '30 min', 'leitvia' ); ?></td><td><?php esc_html_e( 'from €32', 'leitvia' ); ?></td></tr><tr><td><?php esc_html_e( 'Children up to 12', 'leitvia' ); ?></td><td><?php esc_html_e( '30 min', 'leitvia' ); ?></td><td><?php esc_html_e( 'from €22', 'leitvia' ); ?></td></tr></tbody></table><figcaption class="wp-element-caption"><?php esc_html_e( 'Cuts, prices including VAT', 'leitvia' ); ?></figcaption></figure>
	<!-- /wp:table -->
	<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"var:preset|spacing|l"}}},"fontSize":"heading-s"} -->
	<h3 class="wp-block-heading has-heading-s-font-size" style="margin-top:var(--wp--preset--spacing--l)"><?php esc_html_e( 'Colour', 'leitvia' ); ?></h3>
	<!-- /wp:heading -->
	<!-- wp:table {"className":"is-style-comparison"} -->
	<figure class="wp-block-table is-style-comparison"><table class="has-fixed-layout"><thead><tr><th><?php esc_html_e( 'Service', 'leitvia' ); ?></th><th><?php esc_html_e( 'Duration', 'leitvia' ); ?></th><th><?php esc_html_e( 'Price', 'leitvia' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Root colour', 'leitvia' ); ?></td><td><?php esc_html_e( '90 min', 'leitvia' ); ?></td><td><?php esc_html_e( 'from €65', 'leitvia' ); ?></td></tr><tr><td><?php esc_html_e( 'Full colour', 'leitvia' ); ?></td><td><?php esc_html_e( '120 min', 'leitvia' ); ?></td><td><?php esc_html_e( 'from €85', 'leitvia' ); ?></td></tr><tr><td><?php esc_html_e( 'Balayage with toner', 'leitvia' ); ?></td><td><?php esc_html_e( '180 min', 'leitvia' ); ?></td><td><?php esc_html_e( 'from €140', 'leitvia' ); ?></td></tr></tbody></table><figcaption class="wp-element-caption"><?php esc_html_e( 'Colour, prices including VAT', 'leitvia' ); ?></figcaption></figure>
	<!-- /wp:table -->
	<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"var:preset|spacing|l"}}},"fontSize":"heading-s"} -->
	<h3 class="wp-block-heading has-heading-s-font-size" style="margin-top:var(--wp--preset--spacing--l)"><?php esc_html_e( 'Care', 'leitvia' ); ?></h3>
	<!-- /wp:heading -->
	<!-- wp:table {"className":"is-style-comparison"} -->
	<figure class="wp-block-table is-style-comparison"><table class="has-fixed-layout"><thead><tr><th><?php esc_html_e( 'Service', 'leitvia' ); ?></th><th><?php esc_html_e( 'Duration', 'leitvia' ); ?></th><th><?php esc_html_e( 'Price', 'leitvia' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Gloss treatment', 'leitvia' ); ?></td><td><?php esc_html_e( '30 min', 'leitvia' ); ?></td><td><?php esc_html_e( 'from €25', 'leitvia' ); ?></td></tr><tr><td><?php esc_html_e( 'Scalp treatment with massage', 'leitvia' ); ?></td><td><?php esc_html_e( '45 min', 'leitvia' ); ?></td><td><?php esc_html_e( 'from €38', 'leitvia' ); ?></td></tr></tbody></table><figcaption class="wp-element-caption"><?php esc_html_e( 'Care, prices including VAT', 'leitvia' ); ?></figcaption></figure>
	<!-- /wp:table -->
	<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"meta"} -->
	<p class="has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Prices in euros including VAT, as of 1 November 2026. Appointments cancelled less than 24 hours ahead are charged at half the price.', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
