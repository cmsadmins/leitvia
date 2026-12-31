<?php
/**
 * Title: Post byline
 * Slug: leitvia/hidden-page-post-byline
 * Categories: text
 * Description: Byline for single posts with linked author, labelled publish and update dates and reading time, on one line where it fits, the parts set apart by space.
 * Keywords: byline, author, date, updated, reading time
 * Inserter: no
 *
 * @package Leitvia
 */

// post_details(), also where the theme functions are not loaded.
require_once dirname( __DIR__ ) . '/inc/post-details.php';

/*
 * The post date block has no label attribute. A separate "Updated" paragraph would stay visible on posts that were
 * never changed, because core then renders nothing for the modified date. So each label goes into the block's date
 * format as escaped characters and only appears together with its date. The site's date format fills the placeholder.
 * The labels come from post_details() of functions.php (filter leitvia_post_details), such as "As of %s"; author,
 * update date and reading time show unless post_details() hides them, the photo of the author and the number of comments
 * only when it shows them. Beside the photo a long name goes to the next line, so "By" keeps its width on a phone.
 * PHP tags of a choice start at the first column, so they leave no space in the markup.
 */
$leitvia_labelled_date_format = static function ( string $label ): string {
	$parts = array_map(
		static fn( string $part ): string => addcslashes( $part, 'A..Za..z\\' ),
		explode( '%s', $label )
	);
	// Encoded as core encodes block attributes, so a date format with -- or > cannot end the block comment.
	return substr( serialize_block_attributes( array( implode( get_option( 'date_format' ), $parts ) ) ), 1, -1 );
};

?>
<!-- wp:group {"metadata":{"name":"Byline"},"align":"wide","className":"leitvia-byline","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|xxs","left":"var:preset|spacing|xs"}}},"textColor":"ink-muted","fontSize":"meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide leitvia-byline has-ink-muted-color has-text-color has-meta-font-size">
	<?php if ( 'hidden' !== Leitvia\post_details()['author'] ) : ?>
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"flex","flexWrap":"<?php echo 'shown' === Leitvia\post_details()['author_photo'] ? 'wrap' : 'nowrap'; ?>"}} -->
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
	<!-- wp:post-date {"format":<?php echo $leitvia_labelled_date_format( Leitvia\post_details()['published_label'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for the block comment. ?>,"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}}} /-->
<?php if ( 'hidden' !== Leitvia\post_details()['updated'] ) : ?>
	<!-- wp:post-date {"format":<?php echo $leitvia_labelled_date_format( Leitvia\post_details()['updated_label'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for the block comment. ?>,"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"modified"}}}}} /-->
<?php endif; ?>
	<?php if ( 'hidden' !== Leitvia\post_details()['reading_time'] ) : ?>
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Reading time', 'leitvia' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:post-time-to-read {"displayAsRange":false} /-->
	</div>
	<!-- /wp:group -->
	<?php endif; ?>
<?php if ( 'shown' === Leitvia\post_details()['comments_count'] ) : ?>
	<!-- wp:post-comments-link /-->
<?php endif; ?>
</div>
<!-- /wp:group -->
