<?php
/**
 * Title: Team with bios
 * Slug: leitvia/proof-team-bio
 * Categories: team, about
 * Description: Heading and intro above three people, each with portrait, name, role, two sentences about their work, a phone number and an email link. Use on about, contact or practice pages where visitors pick the person they want to talk to.
 * Keywords: team, people, bio, contact person, phone, staff
 * Viewport Width: 1400
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Team with bios"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"},"blockGap":"var:preset|spacing|xl"}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"44rem","justifyContent":"left"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:heading {"fontSize":"heading-l"} -->
		<h2 class="wp-block-heading has-heading-l-font-size"><?php esc_html_e( 'Talk to the person who does the work.', 'leitvia' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"textColor":"ink-muted"} -->
		<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Each of us has a direct line. Call in the mornings, or write and expect an answer the same working day.', 'leitvia' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"leitviaAnimation":"stagger","align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|l"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}}} -->
		<div class="wp-block-group">
			<!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"full","linkDestination":"none","metadata":{"leitviaDecorative":true},"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|xs"}}}} -->
			<figure class="wp-block-image size-full" style="margin-bottom:var(--wp--preset--spacing--xs)"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/portrait.webp' ) ); ?>" alt="" style="aspect-ratio:1;object-fit:cover"/></figure>
			<!-- /wp:image -->
			<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
			<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Lea Marwitz', 'leitvia' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"meta"} -->
			<p class="has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Founder and strategy lead', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Lea runs the first workshop of every project and keeps the scope honest. Before the studio she planned content for a public broadcaster for nine years.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"meta"} -->
			<p class="has-meta-font-size"><?php esc_html_e( 'Phone', 'leitvia' ); ?> <a href="tel:<?php echo esc_attr__( '+442079460321', 'leitvia' ); ?>"><?php echo esc_html__( '+44 20 7946 0321', 'leitvia' ); ?></a></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"meta"} -->
			<p class="has-meta-font-size"><a href="mailto:<?php echo esc_attr__( 'lea@example.com', 'leitvia' ); ?>"><?php esc_html_e( 'Write to Lea', 'leitvia' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}}} -->
		<div class="wp-block-group">
			<!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"full","linkDestination":"none","metadata":{"leitviaDecorative":true},"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|xs"}}}} -->
			<figure class="wp-block-image size-full" style="margin-bottom:var(--wp--preset--spacing--xs)"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/portrait.webp' ) ); ?>" alt="" style="aspect-ratio:1;object-fit:cover"/></figure>
			<!-- /wp:image -->
			<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
			<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Daniel Okafor', 'leitvia' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"meta"} -->
			<p class="has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Lead engineer', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Daniel builds the sites and answers the calls when something breaks. He cares about pages that load fast on an old phone.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"meta"} -->
			<p class="has-meta-font-size"><?php esc_html_e( 'Phone', 'leitvia' ); ?> <a href="tel:<?php echo esc_attr__( '+442079460322', 'leitvia' ); ?>"><?php echo esc_html__( '+44 20 7946 0322', 'leitvia' ); ?></a></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"meta"} -->
			<p class="has-meta-font-size"><a href="mailto:<?php echo esc_attr__( 'daniel@example.com', 'leitvia' ); ?>"><?php esc_html_e( 'Write to Daniel', 'leitvia' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}}} -->
		<div class="wp-block-group">
			<!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"full","linkDestination":"none","metadata":{"leitviaDecorative":true},"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|xs"}}}} -->
			<figure class="wp-block-image size-full" style="margin-bottom:var(--wp--preset--spacing--xs)"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/portrait.webp' ) ); ?>" alt="" style="aspect-ratio:1;object-fit:cover"/></figure>
			<!-- /wp:image -->
			<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
			<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Sofie Brandauer', 'leitvia' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"meta"} -->
			<p class="has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'Editorial designer', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Sofie turns long texts into pages people finish reading. She also trains client teams to keep the layouts tidy after launch.', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"meta"} -->
			<p class="has-meta-font-size"><?php esc_html_e( 'Phone', 'leitvia' ); ?> <a href="tel:<?php echo esc_attr__( '+442079460323', 'leitvia' ); ?>"><?php echo esc_html__( '+44 20 7946 0323', 'leitvia' ); ?></a></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"meta"} -->
			<p class="has-meta-font-size"><a href="mailto:<?php echo esc_attr__( 'sofie@example.com', 'leitvia' ); ?>"><?php esc_html_e( 'Write to Sofie', 'leitvia' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
