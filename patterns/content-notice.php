<?php
/**
 * Title: Notice
 * Slug: leitvia/content-notice
 * Categories: text
 * Description: One short paragraph in a framed notice box in the content width, with the group style Note; Warning, Success or Tip set the tone. Use for a hint readers must not miss, such as changed opening hours, a closed entrance or a deadline; a link can go on a passage of the text.
 * Keywords: notice, note, hint, warning, tip, info, alert, callout, box
 * Viewport Width: 1400
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Notice"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|l","bottom":"var:preset|spacing|l"}}},"backgroundColor":"surface","layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--l);padding-bottom:var(--wp--preset--spacing--l)">
	<!-- wp:group {"className":"is-style-note","layout":{"type":"default"}} -->
	<div class="wp-block-group is-style-note">
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'The museum is closed from 24 to 26 December. Tickets bought for these days stay valid until the end of January.', 'leitvia' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
