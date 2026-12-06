<?php
/**
 * Title: Term chips
 * Slug: leitvia/content-term-chips
 * Categories: posts, query
 * Description: The terms of one taxonomy that have entries, as a row of pill links in a named navigation, led by a link to all entries; the current one is marked. Use above a list of posts or of entries of a content type to let visitors jump to one topic.
 * Keywords: categories, tags, taxonomy, terms, filter, chips, topics, navigation
 * Viewport Width: 1400
 *
 * The categories block lists categories; with the attribute taxonomy (for example "course_level") it lists the terms of
 * any public taxonomy. The first link leads to all posts, or for another taxonomy to the archive of its post type, if
 * that type has one (functions.php, category_chips_all).
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Term chips"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|l","bottom":"var:preset|spacing|l"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--l);padding-bottom:var(--wp--preset--spacing--l)">
	<!-- wp:group {"tagName":"nav","metadata":{"name":"Topics"},"align":"wide","layout":{"type":"default"},"ariaLabel":"<?php echo esc_attr__( 'Topics', 'leitvia' ); ?>"} -->
	<nav class="wp-block-group alignwide" aria-label="<?php echo esc_attr__( 'Topics', 'leitvia' ); ?>">
		<!-- wp:categories {"className":"is-style-chips"} /-->
	</nav>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
