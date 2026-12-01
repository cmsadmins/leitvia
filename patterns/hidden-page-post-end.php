<?php
/**
 * Title: Post end
 * Slug: leitvia/hidden-page-post-end
 * Categories: text
 * Description: What plugins add at the end of a single post, above the author box, such as the service the post is about on small screens. Empty without such a plugin.
 * Keywords: post end, service, related
 * Inserter: no
 *
 * @package Leitvia
 */

/**
 * Filters the block markup plugins add at the end of a single post, above the author box. The sidebar
 * (hidden-page-post-aside) has its own filters.
 *
 * @param string $html Block markup, '' by default.
 */
echo apply_filters( 'leitvia_post_end', '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup of plugins, escaped by them.
