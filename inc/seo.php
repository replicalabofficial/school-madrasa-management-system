<?php
/**
 * Page titles. Meta descriptions and social tags are left to the SEO plugin (SureRank / Rank Math / Yoast).
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		if ( is_admin() || defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) ) {
			return $title;
		}
		$brand = 'Gulnum';
		if ( is_front_page() ) {
			return $brand . ' | ' . __( 'Pakistani frocks, cordsets and pret', 'gulnum-luxe' );
		}
		if ( is_search() ) {
			return sprintf( __( 'Search: %1$s | %2$s', 'gulnum-luxe' ), get_search_query(), $brand );
		}
		if ( is_404() ) {
			return __( 'Page not found', 'gulnum-luxe' ) . ' | ' . $brand;
		}
		$name = '';
		if ( function_exists( 'is_shop' ) && is_shop() ) {
			$name = __( 'Shop all', 'gulnum-luxe' );
		} elseif ( is_tax() || is_category() || is_tag() ) {
			$name = single_term_title( '', false );
		} elseif ( is_singular() ) {
			$name = single_post_title( '', false );
		}
		return $name ? wp_strip_all_tags( $name ) . ' | ' . $brand : $title;
	},
	999
);

// Hide internal supplier codes such as "Product Title: IPST-77858" from product text.
function gl_strip_codes( $html ) {
	if ( is_admin() ) {
		return $html;
	}
	$re = '(Product\s*Title|Article\s*(?:Code|No\.?)|Item\s*Code)\s*:\s*[A-Z]{2,6}-?\d{3,8}';
	$html = preg_replace( '/<p>\s*' . $re . '\s*<\/p>\s*/iu', '', (string) $html );
	return preg_replace( '/^\s*' . $re . '\s*$/imu', '', $html );
}
add_filter( 'the_content', 'gl_strip_codes', 20 );
add_filter( 'woocommerce_short_description', 'gl_strip_codes', 20 );
