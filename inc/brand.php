<?php
/**
 * Links of the theme in one place. Templates and admin pages read them from brand(); the theme header in
 * style.css keeps its own Theme URI and Author URI for WordPress.org.
 *
 * @package Leitvia
 */

declare( strict_types=1 );

namespace Leitvia;

defined( 'ABSPATH' ) || exit;

/**
 * Links of the theme, filtered by leitvia_brand.
 *
 * @return array{product_url: string}
 */
function brand(): array {
	$default = array(
		'product_url' => 'https://leitvia.com/',
	);

	/**
	 * Filters the links of the theme.
	 *
	 * @param array $brand {
	 *     @type string $product_url Website of the product, with trailing slash; doc and pricing paths follow it.
	 * }
	 */
	$brand = (array) apply_filters( 'leitvia_brand', $default );
	return array_map( static fn( $value ): string => is_string( $value ) ? $value : '', array_intersect_key( $brand + $default, $default ) );
}
