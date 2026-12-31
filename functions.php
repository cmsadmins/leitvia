<?php
/**
 * Leitvia theme setup.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/inc/brand.php';
require_once __DIR__ . '/inc/post-details.php';
if ( is_admin() ) {
	require_once __DIR__ . '/inc/getting-started.php';
}
require_once __DIR__ . '/inc/setup.php';
require_once __DIR__ . '/inc/titles.php';
require_once __DIR__ . '/inc/headings.php';
require_once __DIR__ . '/inc/performance.php';
require_once __DIR__ . '/inc/styles.php';
require_once __DIR__ . '/inc/integrations/gravity-forms.php';
require_once __DIR__ . '/inc/integrations/fluent-booking.php';
require_once __DIR__ . '/inc/integrations/ultimate-member.php';
require_once __DIR__ . '/inc/login.php';
require_once __DIR__ . '/inc/bindings.php';
require_once __DIR__ . '/inc/blocks/table.php';
require_once __DIR__ . '/inc/blocks/code.php';
require_once __DIR__ . '/inc/blocks/heading.php';
require_once __DIR__ . '/inc/blocks/paragraph.php';
require_once __DIR__ . '/inc/blocks/search.php';
require_once __DIR__ . '/inc/blocks/post-featured-image.php';
require_once __DIR__ . '/inc/card-links.php';
require_once __DIR__ . '/inc/blocks/post-template.php';
require_once __DIR__ . '/inc/blocks/categories.php';
require_once __DIR__ . '/inc/blocks/post-terms.php';
require_once __DIR__ . '/inc/blocks/post-title.php';
require_once __DIR__ . '/inc/blocks/post-excerpt.php';
require_once __DIR__ . '/inc/related-posts.php';
require_once __DIR__ . '/inc/blocks/navigation-link.php';
require_once __DIR__ . '/inc/blocks/group.php';
require_once __DIR__ . '/inc/dark-page.php';
require_once __DIR__ . '/inc/blocks/query.php';
require_once __DIR__ . '/inc/blocks/navigation.php';
require_once __DIR__ . '/inc/blocks/template-part.php';
require_once __DIR__ . '/inc/blocks/breadcrumbs.php';
require_once __DIR__ . '/inc/blocks/image.php';
require_once __DIR__ . '/inc/blocks/columns.php';
require_once __DIR__ . '/inc/blocks/site-logo.php';
require_once __DIR__ . '/inc/integrations/woocommerce.php';
require_once __DIR__ . '/inc/post-parts.php';
require_once __DIR__ . '/inc/post-byline.php';
