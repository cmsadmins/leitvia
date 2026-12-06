<?php
/**
 * WooCommerce and Germanized in the theme. Loaded by functions.php.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * The shop header starter pattern is offered in the inserter only while WooCommerce registers its mini cart block, so a
 * site without WooCommerce never gets a header with blocks it cannot render. It stays registered either way, because the
 * template part header-shop references it.
 */
function hide_shop_header_without_woocommerce(): void {
	$registry = \WP_Block_Patterns_Registry::get_instance();
	$pattern  = $registry->get_registered( 'leitvia/header-shop' );
	if ( ! $pattern || \WP_Block_Type_Registry::get_instance()->is_registered( 'woocommerce/mini-cart' ) ) {
		return;
	}
	$registry->unregister( 'leitvia/header-shop' );
	$registry->register( 'leitvia/header-shop', array_merge( $pattern, array( 'inserter' => false ) ) );
}
add_action( 'init', __NAMESPACE__ . '\hide_shop_header_without_woocommerce', 20 );

/**
 * Block names used anywhere in a list of parsed blocks.
 *
 * @param array $blocks Parsed blocks.
 * @return string[]
 */
function block_names( array $blocks ): array {
	$names = array();
	foreach ( $blocks as $block ) {
		if ( $block['blockName'] ) {
			$names[] = $block['blockName'];
		}
		$names = array_merge( $names, block_names( $block['innerBlocks'] ) );
	}
	return $names;
}

/**
 * The pattern category of the shop patterns, while WooCommerce runs. On init 9, before core registers the theme
 * patterns on init, so the category exists when a pattern names it.
 */
function register_pattern_categories(): void {
	if ( function_exists( 'WC' ) ) {
		register_block_pattern_category( 'leitvia-shop', array( 'label' => __( 'Shop', 'leitvia' ) ) );
	}
}
add_action( 'init', __NAMESPACE__ . '\register_pattern_categories', 9 );

/**
 * The shop patterns (leitvia/shop-*) exist only while WooCommerce runs and every block they use is registered, so the
 * inserter never offers a pattern with missing blocks. The legal information pattern also needs the blocks of Germanized;
 * without them it is gone and the product template, which references it, renders nothing in its place.
 */
function register_shop_patterns(): void {
	$registry = \WP_Block_Patterns_Registry::get_instance();
	$blocks   = \WP_Block_Type_Registry::get_instance();
	$woo      = function_exists( 'WC' );
	foreach ( (array) glob( get_theme_file_path( 'patterns/shop-*.php' ) ) as $file ) {
		$name = 'leitvia/' . basename( $file, '.php' );
		if ( ! $registry->is_registered( $name ) ) {
			continue;
		}
		$used = $woo ? block_names( parse_blocks( $registry->get_registered( $name )['content'] ) ) : array();
		if ( ! $woo || array_filter( $used, fn( string $block ): bool => ! $blocks->is_registered( $block ) ) ) {
			$registry->unregister( $name );
		}
	}
}
add_action( 'init', __NAMESPACE__ . '\register_shop_patterns', 20 );

/**
 * The shop templates are offered only while WooCommerce runs, like the shop patterns. Without it WordPress would list
 * them as custom templates named by their slug, and a template assigned from that list renders WooCommerce blocks that
 * are not registered (WordPress.org theme review, ticket #300777, recommendation 1).
 *
 * @param \WP_Block_Template[] $templates     Templates found.
 * @param array                $query         Query arguments.
 * @param string               $template_type wp_template or wp_template_part.
 * @return \WP_Block_Template[]
 */
function hide_shop_templates_without_woocommerce( array $templates, array $query, string $template_type ): array {
	if ( 'wp_template' !== $template_type || function_exists( 'WC' ) ) {
		return $templates;
	}
	$shop = array( 'archive-product', 'single-product', 'product-search-results', 'order-confirmation', 'page-cart', 'page-checkout' );
	return array_values( array_filter( $templates, fn( \WP_Block_Template $template ): bool => ! in_array( $template->slug, $shop, true ) ) );
}
add_filter( 'get_block_templates', __NAMESPACE__ . '\hide_shop_templates_without_woocommerce', 10, 3 );

/**
 * Upsells as a block: where the product template shows the upsells as a product collection (the pattern
 * leitvia/hidden-page-product-details or the collection woocommerce/product-collection/upsells itself), the classic
 * upsell list that WooCommerce's compatibility layer prints after the last product block leaves, so the upsells stand
 * once, in the grid of the related products. Other templates keep the classic list. Filter
 * woocommerce_blocks_hook_compatibility_additional_data.
 *
 * @param mixed  $data       Hooked functions the layer removes.
 * @param string $class_name Compatibility class asking.
 * @return mixed
 */
function upsells_as_block( $data, $class_name = '' ) {
	global $_wp_current_template_content;
	$template = is_string( $_wp_current_template_content ) ? $_wp_current_template_content : '';
	if ( 'SingleProductTemplateCompatibility' !== $class_name || ! is_array( $data ) || ! preg_match( '#leitvia/hidden-page-product-details|woocommerce/product-collection/upsells#', $template ) ) {
		return $data;
	}
	$data[] = array(
		'hook'     => 'woocommerce_after_single_product_summary',
		'function' => 'woocommerce_upsell_display',
		'priority' => 15,
	);
	return $data;
}
add_filter( 'woocommerce_blocks_hook_compatibility_additional_data', __NAMESPACE__ . '\upsells_as_block', 10, 2 );

/**
 * "Clear" next to the options of a variable product resets the form: an action, so a button instead of WooCommerce's
 * link to "#" (WCAG 4.1.2, a link would announce a page change and Space would not press it). WooCommerce finds it by
 * the class reset_variations; woocommerce--add-to-cart-form.css draws it as a text link. Replaces the markup of the
 * filter woocommerce_reset_variations_link.
 */
function reset_variations_button(): string {
	return '<button type="button" class="reset_variations" aria-label="' . esc_attr__( 'Clear options', 'leitvia' ) . '">' . esc_html__( 'Clear', 'leitvia' ) . '</button>';
}
add_filter( 'woocommerce_reset_variations_link', __NAMESPACE__ . '\reset_variations_button' );

/**
 * Workaround for WooCommerce 11.1 to 11.2.2 (woocommerce/woocommerce#68484, fixed in 11.3.0): on the cart and checkout
 * pages the mini cart renders only a hidden button, yet core still loads its script module woocommerce/mini-cart. Its
 * Interactivity state is missing there, so refreshCartItems() polls undefinedwc/store/v1/cart, a 404 page, again and
 * again with growing retries (404 errors in the console, load on the server). The mini cart is not interactive on these
 * pages, so the module leaves the queue. Remove this once the theme requires WooCommerce 11.3.0 or later; from that
 * version on it does nothing.
 *
 * @param string $html Rendered mini cart block.
 */
function mini_cart_module_off_cart( string $html ): string {
	if ( defined( 'WC_VERSION' ) && version_compare( WC_VERSION, '11.3.0', '<' ) && function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ) ) {
		wp_dequeue_script_module( 'woocommerce/mini-cart' );
	}
	return $html;
}
add_filter( 'render_block_woocommerce/mini-cart', __NAMESPACE__ . '\mini_cart_module_off_cart' );

/**
 * The name of a WooCommerce purchase button has to start with its visible text (WCAG 2.5.3, axe label-content-name-mismatch).
 * WooCommerce sets aria-label to the description of the product ("Add to cart: ...", in translations a sentence that does
 * not start with the button text, or "1 in cart" next to a label about adding). Runs over the blocks that render the
 * loop button (product button, which product collections use, and the product grids of handpicked, new, on sale and the
 * like). A button the block script updates in place loses the label, so its name follows the visible text. Where the
 * label of any other button does not start with the visible text it becomes "visible text: product name"; the name comes from
 * data-product_id or the block context and only for published products. Without a name it is the visible text alone, the
 * title link next to the button names the product. Same idea as the buy link of leitvia/product-compare.
 *
 * @param string         $content  Rendered block.
 * @param array          $block    Parsed block.
 * @param \WP_Block|null $instance Block instance, its context names the product.
 */
function purchase_button_label( string $content, array $block = array(), $instance = null ): string {
	$fallback = $instance instanceof \WP_Block ? (int) ( $instance->context['postId'] ?? 0 ) : 0;
	$html     = new \WP_HTML_Tag_Processor( $content );
	while ( $html->next_tag() ) {
		if ( ! in_array( $html->get_tag(), array( 'A', 'BUTTON' ), true ) || ! ( $html->has_class( 'wc-block-components-product-button__button' ) || $html->has_class( 'add_to_cart_button' ) ) ) {
			continue;
		}
		$label = $html->get_attribute( 'aria-label' );
		if ( ! is_string( $label ) ) {
			continue;
		}
		// The button of the product button block adds in place, and its script changes the text ("1 in cart") but not
		// the label: without a label its name is always the visible text.
		if ( null !== $html->get_attribute( 'data-wp-on--click' ) ) {
			$html->remove_attribute( 'aria-label' );
			continue;
		}
		$id = (int) $html->get_attribute( 'data-product_id' );
		$id = $id > 0 ? $id : $fallback;
		$html->set_bookmark( 'button' );
		$text = '';
		while ( $html->next_token() && ! ( $html->is_tag_closer() && in_array( $html->get_tag(), array( 'A', 'BUTTON' ), true ) ) ) {
			$text .= '#text' === $html->get_token_name() ? $html->get_modifiable_text() : '';
		}
		$html->seek( 'button' );
		$text = trim( (string) preg_replace( '~\s+~', ' ', $text ) );
		if ( '' === $text || str_starts_with( mb_strtolower( $label ), mb_strtolower( $text ) ) ) {
			continue;
		}
		$name = $id && 'publish' === get_post_status( $id ) ? wp_strip_all_tags( get_the_title( $id ) ) : '';
		$html->set_attribute( 'aria-label', '' !== $name ? $text . ': ' . $name : $text );
	}
	return $html->get_updated_html();
}
foreach ( array( 'woocommerce/product-button', 'woocommerce/handpicked-products', 'woocommerce/product-best-sellers', 'woocommerce/product-category', 'woocommerce/product-new', 'woocommerce/product-on-sale', 'woocommerce/product-tag', 'woocommerce/product-top-rated', 'woocommerce/products-by-attribute' ) as $leitvia_button_block ) {
	add_filter( 'render_block_' . $leitvia_button_block, __NAMESPACE__ . '\purchase_button_label', 10, 3 );
}
unset( $leitvia_button_block );

/**
 * The EU notice on the legal guarantee from Germanized as a disclosure from core blocks. Germanized opens it in a popover
 * from a link to the image file, closes it with a link to "#" inside a tooltip, and its full variant is a poster of
 * 1,654 px. Here a details block with a text summary holds the official label (the image of Germanized, served from the
 * site) at 20rem and a text link to the notice on europa.eu: keyboard and screen readers get a native disclosure, no
 * script, no link without a target. The full variant starts open. The note Germanized adds in a mixed cart stays as text,
 * before the disclosure or, in the link variant, as part of its summary. Germanized prints this filter's result in the
 * product block, the cart and checkout blocks, the shortcode [gzd_legal_guarantee] and its global locations; without
 * Germanized the filter never runs. Styles come from core/details and core/image, the theme CSS stays as it is.
 * Presentation only: this and the two functions below change how and where the notice of Germanized shows; they add
 * no shop function, store nothing and decide nothing legal. The text, image and link come from Germanized.
 *
 * @param string $html    Markup from Germanized.
 * @param string $variant full, preview or link.
 * @param string $lang    Language of the label, empty for the language of the request.
 */
function legal_guarantee_notice( $html, $variant = '', $lang = '' ): string {
	if ( ! function_exists( 'wc_gzd_get_legal_guarantee_image_url' ) || ! function_exists( 'wc_gzd_get_legal_guarantee_url' ) ) {
		return (string) $html;
	}
	$html    = (string) $html;
	$summary = __( 'Your legal guarantee rights', 'leitvia' );
	$note    = preg_match( '#class="wc-gzd-legal-guarantee-mixed-cart-notice">(.*?)</p>#s', $html, $match ) ? wp_strip_all_tags( $match[1] ) : '';
	if ( 'link' === $variant && preg_match( '#class="wc-gzd-popover-trigger"[^>]*>(.*?)</a>#s', $html, $match ) && '' !== trim( wp_strip_all_tags( $match[1] ) ) ) {
		$summary = trim( wp_strip_all_tags( $match[1] ) );
	}
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Germanized's filter, so a shop's own alt text applies here too.
	$alt   = apply_filters( 'woocommerce_gzd_legal_guarantee_alt_text', __( 'Your legal guarantee rights: Minimum two-year legal guarantee protection for goods sold in the European Union.', 'leitvia' ), $variant, $lang, '' );
	$open  = 'full' === $variant;
	$block = sprintf(
		'<!-- wp:details {"showContent":%1$s} --><details class="wp-block-details"%2$s><summary>%3$s</summary>'
		. '<!-- wp:image {"width":"20rem","sizeSlug":"full"} --><figure class="wp-block-image size-full is-resized"><img src="%4$s" alt="%5$s" width="1654" height="2339" loading="lazy" decoding="async" style="width:20rem"/></figure><!-- /wp:image -->'
		. '<!-- wp:paragraph --><p><a href="%6$s">%7$s</a></p><!-- /wp:paragraph --></details><!-- /wp:details -->',
		$open ? 'true' : 'false',
		$open ? ' open' : '',
		esc_html( $summary ),
		esc_url( wc_gzd_get_legal_guarantee_image_url( $lang ) ),
		esc_attr( (string) $alt ),
		esc_url( wc_gzd_get_legal_guarantee_url( $lang ) ),
		esc_html__( 'The legal guarantee in the EU, explained on europa.eu', 'leitvia' )
	);
	$note  = ( '' !== $note && 'link' !== $variant ) ? '<p class="wc-gzd-legal-guarantee-mixed-cart-notice">' . esc_html( $note ) . '</p>' : '';
	return '<div class="wc-gzd-legal-guarantee-label leitvia-legal-guarantee">' . $note . do_blocks( $block ) . '</div>';
}
add_filter( 'woocommerce_gzd_legal_guarantee_html', __NAMESPACE__ . '\legal_guarantee_notice', 10, 3 );

/**
 * Germanized prints its global notice for the location "footer" on wp_footer, after the footer of a block theme and so
 * outside every landmark. Its hook goes to leitvia_footer_end instead, which footer_end() fires inside the footer.
 *
 * @param array  $hook     Hook name and priority.
 * @param string $location Location of the notice.
 */
function legal_guarantee_footer_hook( $hook, $location = '' ): array {
	return 'footer' === $location ? array(
		'hook'     => 'leitvia_footer_end',
		'priority' => 10,
	) : (array) $hook;
}
add_filter( 'woocommerce_gzd_legal_guarantee_location_hook', __NAMESPACE__ . '\legal_guarantee_footer_hook', 10, 2 );
