<?php
/**
 * Title: Post sidebar
 * Slug: leitvia/hidden-page-post-aside
 * Categories: text
 * Description: Sidebar of a single post, beside the text on large screens and sticky while it scrolls: what plugins add (such as a table of contents), the author with labelled publish and update dates and the category, then what plugins add at the end (such as the service the post is about).
 * Keywords: sidebar, aside, author, date, category, table of contents
 * Inserter: no
 *
 * @package Leitvia
 */

// post_details(), also where the theme functions are not loaded.
require_once dirname( __DIR__ ) . '/inc/post-details.php';

/*
 * Plugins hand in block markup through two filters: leitvia_post_aside before the details of the post and
 * leitvia_post_aside_end after them; the template part post-aside holds the blocks of the site at the end (a fact box,
 * an ad slot), empty by default. The template puts this sidebar before the text, so a table of contents in it renders
 * first; on large screens the stylesheet moves it to the right (core--group.css). The details repeat the byline under
 * the title, so they show on large screens only and the byline on small ones (leitvia-wide-only, leitvia-narrow-only).
 * The labels (post_details() of functions.php, filter leitvia_post_details) go into the date formats as in the byline;
 * the author and the update date show unless post_details() hides them, the photo of the author when it shows it. With
 * byline title the line under the title shows at every width (byline_under_title()) and the details are left out here.
 * PHP tags of a choice start at the first column, so they leave no space in the markup.
 */
$leitvia_aside_date_format = static function ( string $label ): string {
	$parts = array_map(
		static fn( string $part ): string => addcslashes( $part, 'A..Za..z\\' ),
		explode( '%s', $label )
	);
	// Encoded as core encodes block attributes, so a date format with -- or > cannot end the block comment.
	return substr( serialize_block_attributes( array( implode( get_option( 'date_format' ), $parts ) ) ), 1, -1 );
};

?>
<!-- wp:group {"tagName":"aside","metadata":{"name":"Post sidebar"},"className":"leitvia-post-aside","style":{"spacing":{"blockGap":"var:preset|spacing|l"}},"layout":{"type":"default"},"ariaLabel":"<?php echo esc_attr__( 'About this post', 'leitvia' ); ?>"} -->
<aside aria-label="<?php echo esc_attr__( 'About this post', 'leitvia' ); ?>" class="wp-block-group leitvia-post-aside">
	<?php
	/**
	 * Filters the block markup plugins add at the top of the post sidebar, such as a table of contents.
	 *
	 * @param string $html Block markup, '' by default.
	 */
	echo apply_filters( 'leitvia_post_aside', '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup of plugins, escaped by them.
	?>
<?php if ( 'title' !== Leitvia\post_details()['byline'] ) : ?>
	<!-- wp:group {"metadata":{"name":"Post details"},"className":"leitvia-wide-only","style":{"spacing":{"blockGap":"var:preset|spacing|xxs"}},"textColor":"ink-muted","fontSize":"meta","layout":{"type":"default"}} -->
	<div class="wp-block-group leitvia-wide-only has-ink-muted-color has-text-color has-meta-font-size">
		<?php if ( 'hidden' !== Leitvia\post_details()['author'] ) : ?>
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
		<div class="wp-block-group">
<?php if ( 'shown' === Leitvia\post_details()['author_photo'] ) : // phpcs:ignore Generic.WhiteSpace.ScopeIndent.Incorrect -- An indented tag leaves its tabs in the markup. ?>
			<!-- wp:avatar {"size":24,"isLink":true,"className":"leitvia-author-photo","style":{"border":{"radius":"var:preset|border-radius|pill"}}} /-->
<?php endif; ?>
			<!-- wp:paragraph -->
			<p><?php echo esc_html_x( 'By', 'post author', 'leitvia' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:post-author-name {"isLink":true} /-->
		</div>
		<!-- /wp:group -->
		<?php endif; ?>
		<!-- wp:post-date {"format":<?php echo $leitvia_aside_date_format( Leitvia\post_details()['published_label'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for the block comment. ?>,"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}}} /-->
<?php if ( 'hidden' !== Leitvia\post_details()['updated'] ) : // phpcs:ignore Generic.WhiteSpace.ScopeIndent.Incorrect -- An indented tag leaves its tabs in the markup. ?>
		<!-- wp:post-date {"format":<?php echo $leitvia_aside_date_format( Leitvia\post_details()['updated_label'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for the block comment. ?>,"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"modified"}}}}} /-->
<?php endif; ?>
		<!-- wp:post-terms {"term":"category","prefix":"<?php echo esc_attr__( 'Category:', 'leitvia' ); ?> "} /-->
	</div>
	<!-- /wp:group -->
<?php endif; ?>
	<!-- wp:template-part {"slug":"post-aside"} /-->
	<?php
	/**
	 * Filters the block markup plugins add at the end of the post sidebar, such as the service the post is about.
	 *
	 * @param string $html Block markup, '' by default.
	 */
	echo apply_filters( 'leitvia_post_aside_end', '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup of plugins, escaped by them.
	?>
</aside>
<!-- /wp:group -->
