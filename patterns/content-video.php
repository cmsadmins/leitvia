<?php
/**
 * Title: Video with transcript
 * Slug: leitvia/content-video
 * Categories: media, text
 * Description: Heading and a short lead above a video in the wide width with poster and caption, then a folded transcript and a small note for a label or the source in the reading width. Use for a video that stays accessible without sound; set the video to the text width for a small screen recording.
 * Keywords: video, wide, transcript, explainer, product tour, media, accessible
 * Viewport Width: 1400
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Video with transcript"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"backgroundColor":"surface","layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:heading {"fontSize":"heading-l"} -->
	<h2 class="wp-block-heading has-heading-l-font-size"><?php esc_html_e( 'See how it works in under a minute', 'leitvia' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"lead"} -->
	<p class="has-ink-muted-color has-text-color has-lead-font-size"><?php esc_html_e( 'A short video walks through the steps one by one. It has no sound, and the transcript below holds the text of every scene.', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:video {"align":"wide"} -->
	<figure class="wp-block-video alignwide"><figcaption class="wp-element-caption"><?php esc_html_e( 'The process in five steps. Upload the video file here and choose a still of it as the poster.', 'leitvia' ); ?></figcaption></figure>
	<!-- /wp:video -->
	<!-- wp:details -->
	<details class="wp-block-details"><summary><?php esc_html_e( 'Transcript of the video', 'leitvia' ); ?></summary><!-- wp:list {"ordered":true} -->
	<ol class="wp-block-list"><!-- wp:list-item -->
	<li><?php esc_html_e( 'The first scene: what the viewer sees and what the caption says.', 'leitvia' ); ?></li>
	<!-- /wp:list-item -->
	<!-- wp:list-item -->
	<li><?php esc_html_e( 'The next scene, in the same words as on screen.', 'leitvia' ); ?></li>
	<!-- /wp:list-item --></ol>
	<!-- /wp:list --></details>
	<!-- /wp:details -->
	<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"meta"} -->
	<p class="has-ink-muted-color has-text-color has-meta-font-size"><?php esc_html_e( 'A label or the source of the video, such as: AI-generated content, AI voice.', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
