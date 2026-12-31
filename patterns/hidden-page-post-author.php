<?php
/**
 * Title: About the author
 * Slug: leitvia/hidden-page-post-author
 * Categories: text
 * Description: Author box below a single post, a calm tinted panel with the medium radius: a heading, the linked name of the author, the biographical info of the profile and, when a plugin names one, a link to how the site works. The photo of the author from the media library stands beside the name where the site shows it, never one from Gravatar.
 * Keywords: author, biography, about the author, byline
 * Inserter: no
 *
 * @package Leitvia
 */

// post_details(), also where the theme functions are not loaded.
require_once dirname( __DIR__ ) . '/inc/post-details.php';

// The author box shows unless post_details() hides it, such as on posts that are the dates of a shop. With author_photo
// shown the photo stands beside the name at every width, the text below both; PHP tags of that choice start at the first
// column, so they leave no space in the markup.
if ( 'hidden' === Leitvia\post_details()['author_box'] ) {
	return;
}

/**
 * Filters the URL of a page on how the site works (editorial standards, corrections, sources); the author box then
 * links to it. Without a plugin that names one the link is left out.
 *
 * @param string $url URL of the page, '' for none.
 */
$leitvia_editorial_url = (string) apply_filters( 'leitvia_editorial_url', '' );

?>
<!-- wp:group {"tagName":"aside","metadata":{"name":"About the author"},"style":{"border":{"radius":"var:preset|border-radius|m"},"spacing":{"padding":{"top":"var:preset|spacing|l","right":"var:preset|spacing|l","bottom":"var:preset|spacing|l","left":"var:preset|spacing|l"},"blockGap":"var:preset|spacing|xs"}},"backgroundColor":"surface-alt","layout":{"type":"default"},"ariaLabel":"<?php echo esc_attr__( 'About the author', 'leitvia' ); ?>"} -->
<aside aria-label="<?php echo esc_attr__( 'About the author', 'leitvia' ); ?>" class="wp-block-group has-surface-alt-background-color has-background" style="border-radius:var(--wp--preset--border-radius--m);padding-top:var(--wp--preset--spacing--l);padding-right:var(--wp--preset--spacing--l);padding-bottom:var(--wp--preset--spacing--l);padding-left:var(--wp--preset--spacing--l)">
	<!-- wp:heading {"fontSize":"heading-s"} -->
	<h2 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'About the author', 'leitvia' ); ?></h2>
	<!-- /wp:heading -->
<?php if ( 'shown' === Leitvia\post_details()['author_photo'] ) : ?>
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|s"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group">
		<!-- wp:avatar {"size":64,"isLink":true,"className":"leitvia-author-photo","style":{"border":{"radius":"var:preset|border-radius|pill"}}} /-->
		<!-- wp:post-author-name {"isLink":true,"style":{"typography":{"fontWeight":"600"}}} /-->
	</div>
	<!-- /wp:group -->
<?php else : ?>
	<!-- wp:post-author-name {"isLink":true,"style":{"typography":{"fontWeight":"600"}}} /-->
<?php endif; ?>
	<!-- wp:post-author-biography {"textColor":"ink-muted"} /-->
	<?php if ( '' !== $leitvia_editorial_url ) : ?>
	<!-- wp:paragraph -->
	<p><a href="<?php echo esc_url( $leitvia_editorial_url ); ?>"><?php esc_html_e( 'How we work', 'leitvia' ); ?></a></p>
	<!-- /wp:paragraph -->
	<?php endif; ?>
</aside>
<!-- /wp:group -->
