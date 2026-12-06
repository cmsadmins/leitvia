<?php
/**
 * Title: Programme as tabs
 * Slug: leitvia/content-feature-tabs-program
 * Categories: text
 * Description: Heading and a short lead above one tab per day; each tab lists the sessions of that day with time, title and the people who lead them. Use for the programme of a festival, a conference or a course week. Without JavaScript the days show one below the other.
 * Keywords: programme, schedule, agenda, tabs, event, sessions, timetable
 * Viewport Width: 1400
 *
 * @package Leitvia
 */

?>
<!-- wp:group {"metadata":{"name":"Programme as tabs"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:heading {"align":"wide","fontSize":"heading-l"} -->
	<h2 class="wp-block-heading alignwide has-heading-l-font-size"><?php esc_html_e( 'Three days of talks, workshops and walks', 'leitvia' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"align":"wide","textColor":"ink-muted","fontSize":"lead"} -->
	<p class="alignwide has-ink-muted-color has-text-color has-lead-font-size"><?php esc_html_e( 'All sessions take place in the old print hall unless the session says otherwise. Pick a day to see its programme.', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:tabs {"align":"wide"} -->
	<div class="wp-block-tabs alignwide"><!-- wp:tab-list -->
	<div role="tablist" class="wp-block-tab-list"><button type="button" role="tab"><?php esc_html_e( 'Thursday 4 June', 'leitvia' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Friday 5 June', 'leitvia' ); ?></button><button type="button" role="tab"><?php esc_html_e( 'Saturday 6 June', 'leitvia' ); ?></button></div>
	<!-- /wp:tab-list -->

	<!-- wp:tab-panels -->
	<div class="wp-block-tab-panels"><!-- wp:tab-panel {"label":"<?php echo esc_attr__( 'Thursday 4 June', 'leitvia' ); ?>"} -->
	<section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|s","bottom":"var:preset|spacing|s"},"blockGap":"var:preset|spacing|xxs"}}} -->
	<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--s);padding-bottom:var(--wp--preset--spacing--s)"><!-- wp:paragraph {"className":"is-style-label","textColor":"accent","fontSize":"meta"} -->
	<p class="is-style-label has-accent-color has-text-color has-meta-font-size"><?php esc_html_e( '9:30', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
	<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Opening: what changed in a year of small newsrooms', 'leitvia' ); ?></h3>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"ink-muted"} -->
	<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Mira Castell, festival director', 'leitvia' ); ?></p>
	<!-- /wp:paragraph --></div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|s","bottom":"var:preset|spacing|s"},"blockGap":"var:preset|spacing|xxs"}}} -->
	<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--s);padding-bottom:var(--wp--preset--spacing--s)"><!-- wp:paragraph {"className":"is-style-label","textColor":"accent","fontSize":"meta"} -->
	<p class="is-style-label has-accent-color has-text-color has-meta-font-size"><?php esc_html_e( '11:00', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
	<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Workshop: fact-checking with public records', 'leitvia' ); ?></h3>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"ink-muted"} -->
	<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Jonas Weidt, data reporter', 'leitvia' ); ?></p>
	<!-- /wp:paragraph --></div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|s","bottom":"var:preset|spacing|s"},"blockGap":"var:preset|spacing|xxs"}}} -->
	<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--s);padding-bottom:var(--wp--preset--spacing--s)"><!-- wp:paragraph {"className":"is-style-label","textColor":"accent","fontSize":"meta"} -->
	<p class="is-style-label has-accent-color has-text-color has-meta-font-size"><?php esc_html_e( '14:30', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
	<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Panel: paying for local news without a paywall', 'leitvia' ); ?></h3>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"ink-muted"} -->
	<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Ana Ribeiro, Tom Hale and Yusuf Demir', 'leitvia' ); ?></p>
	<!-- /wp:paragraph --></div>
	<!-- /wp:group --></section>
	<!-- /wp:tab-panel -->

	<!-- wp:tab-panel {"label":"<?php echo esc_attr__( 'Friday 5 June', 'leitvia' ); ?>"} -->
	<section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|s","bottom":"var:preset|spacing|s"},"blockGap":"var:preset|spacing|xxs"}}} -->
	<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--s);padding-bottom:var(--wp--preset--spacing--s)"><!-- wp:paragraph {"className":"is-style-label","textColor":"accent","fontSize":"meta"} -->
	<p class="is-style-label has-accent-color has-text-color has-meta-font-size"><?php esc_html_e( '9:30', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
	<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Talk: newsletters that people open on Monday', 'leitvia' ); ?></h3>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"ink-muted"} -->
	<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Clara Nyberg, editor', 'leitvia' ); ?></p>
	<!-- /wp:paragraph --></div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|s","bottom":"var:preset|spacing|s"},"blockGap":"var:preset|spacing|xxs"}}} -->
	<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--s);padding-bottom:var(--wp--preset--spacing--s)"><!-- wp:paragraph {"className":"is-style-label","textColor":"accent","fontSize":"meta"} -->
	<p class="is-style-label has-accent-color has-text-color has-meta-font-size"><?php esc_html_e( '11:00', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
	<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Workshop: audio stories on a phone budget', 'leitvia' ); ?></h3>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"ink-muted"} -->
	<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Felix Brandt, producer', 'leitvia' ); ?></p>
	<!-- /wp:paragraph --></div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|s","bottom":"var:preset|spacing|s"},"blockGap":"var:preset|spacing|xxs"}}} -->
	<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--s);padding-bottom:var(--wp--preset--spacing--s)"><!-- wp:paragraph {"className":"is-style-label","textColor":"accent","fontSize":"meta"} -->
	<p class="is-style-label has-accent-color has-text-color has-meta-font-size"><?php esc_html_e( '16:00', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
	<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Readers ask, editors answer', 'leitvia' ); ?></h3>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"ink-muted"} -->
	<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Open session with the editors of four local papers', 'leitvia' ); ?></p>
	<!-- /wp:paragraph --></div>
	<!-- /wp:group --></section>
	<!-- /wp:tab-panel -->

	<!-- wp:tab-panel {"label":"<?php echo esc_attr__( 'Saturday 6 June', 'leitvia' ); ?>"} -->
	<section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|s","bottom":"var:preset|spacing|s"},"blockGap":"var:preset|spacing|xxs"}}} -->
	<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--s);padding-bottom:var(--wp--preset--spacing--s)"><!-- wp:paragraph {"className":"is-style-label","textColor":"accent","fontSize":"meta"} -->
	<p class="is-style-label has-accent-color has-text-color has-meta-font-size"><?php esc_html_e( '10:00', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
	<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Walk: the river district with its reporters', 'leitvia' ); ?></h3>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"ink-muted"} -->
	<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Meeting point at the main entrance', 'leitvia' ); ?></p>
	<!-- /wp:paragraph --></div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|s","bottom":"var:preset|spacing|s"},"blockGap":"var:preset|spacing|xxs"}}} -->
	<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--s);padding-bottom:var(--wp--preset--spacing--s)"><!-- wp:paragraph {"className":"is-style-label","textColor":"accent","fontSize":"meta"} -->
	<p class="is-style-label has-accent-color has-text-color has-meta-font-size"><?php esc_html_e( '13:00', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
	<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Talk: covering the council without the jargon', 'leitvia' ); ?></h3>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"ink-muted"} -->
	<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Priya Lal, political reporter', 'leitvia' ); ?></p>
	<!-- /wp:paragraph --></div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|stroke","width":"0.0625rem"}},"spacing":{"padding":{"top":"var:preset|spacing|s","bottom":"var:preset|spacing|s"},"blockGap":"var:preset|spacing|xxs"}}} -->
	<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--stroke);border-top-width:0.0625rem;padding-top:var(--wp--preset--spacing--s);padding-bottom:var(--wp--preset--spacing--s)"><!-- wp:paragraph {"className":"is-style-label","textColor":"accent","fontSize":"meta"} -->
	<p class="is-style-label has-accent-color has-text-color has-meta-font-size"><?php esc_html_e( '15:30', 'leitvia' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":3,"fontSize":"heading-s"} -->
	<h3 class="wp-block-heading has-heading-s-font-size"><?php esc_html_e( 'Closing and awards', 'leitvia' ); ?></h3>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"ink-muted"} -->
	<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Mira Castell and the jury', 'leitvia' ); ?></p>
	<!-- /wp:paragraph --></div>
	<!-- /wp:group --></section>
	<!-- /wp:tab-panel --></div>
	<!-- /wp:tab-panels --></div>
	<!-- /wp:tabs -->
</div>
<!-- /wp:group -->
