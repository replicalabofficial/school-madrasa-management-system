<?php
/**
 * Page titles, site name, meta description, and clean-up of old duplicate pages for search engines.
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
			return $brand . ' | ' . __( "Women's Clothing", 'gulnum-luxe' );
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

/**
 * Site name shows as "Gulnum" and the tagline as "Women's Clothing" everywhere
 * (page titles, social previews, SEO plugin output), instead of "Gulnum-Women Clothing".
 */
function gl_site_name( $v ) {
	return ( is_string( $v ) && preg_match( '/^\s*gulnum\s*[-–|:]\s*women/i', $v ) ) ? 'Gulnum' : $v;
}
add_filter( 'option_blogname', 'gl_site_name' );
add_filter(
	'option_blogdescription',
	function ( $v ) {
		return ( '' === trim( (string) $v ) || preg_match( '/^\s*gulnum|just another/i', (string) $v ) ) ? "Women's Clothing" : $v;
	}
);

function gl_meta_description() {
	if ( is_front_page() ) {
		return __( 'Gulnum: printed frock sets and coat sets for women. Ready to wear, cash on delivery across Pakistan and easy size exchange.', 'gulnum-luxe' );
	}
	if ( function_exists( 'is_product' ) && is_product() ) {
		$p = wc_get_product( get_queried_object_id() );
		if ( $p ) {
			$t = wp_strip_all_tags( $p->get_short_description() ? $p->get_short_description() : $p->get_description() );
			$t = trim( preg_replace( '/\s+/', ' ', gl_strip_codes( $t ) ) );
			return $t ? wp_trim_words( $t, 28, '…' ) : sprintf( __( '%s by Gulnum. Cash on delivery across Pakistan.', 'gulnum-luxe' ), $p->get_name() );
		}
	}
	return '';
}

// Our own description only when no SEO plugin is printing one.
add_action(
	'wp_head',
	function () {
		if ( defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) ) {
			return;
		}
		$d = gl_meta_description();
		if ( $d ) {
			echo '<meta name="description" content="' . esc_attr( $d ) . '">' . "\n";
		}
	},
	1
);

/**
 * Old pages left over from earlier themes. They redirect to the right page and are
 * hidden from Google so search results show only the real pages.
 */
function gl_old_pages() {
	return array(
		'home-3'                      => home_url( '/' ),
		'cart-3'                      => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' ),
		'checkout-3'                  => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/' ),
		'newarrival'                  => gl_shop_url(),
		'journal'                     => home_url( '/' ),
		'returns-and-exchange-policy' => home_url( '/returns-exchange/' ),
	);
}
add_action(
	'template_redirect',
	function () {
		if ( ! is_page() || is_user_logged_in() ) {
			return;
		}
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		$map  = gl_old_pages();
		if ( isset( $map[ $slug ] ) ) {
			$to = $map[ $slug ];
			if ( untrailingslashit( $to ) !== untrailingslashit( get_permalink() ) ) {
				wp_safe_redirect( $to, 301 );
				exit;
			}
		}
	}
);
add_filter(
	'wp_robots',
	function ( $robots ) {
		$old = is_page() && array_key_exists( get_post_field( 'post_name', get_queried_object_id() ), gl_old_pages() );
		if ( $old || is_tag() || is_tax( 'product_tag' ) || is_search() ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}
);
add_filter(
	'wp_sitemaps_posts_query_args',
	function ( $args, $type ) {
		if ( 'page' === $type ) {
			$ids = array();
			foreach ( array_keys( gl_old_pages() ) as $slug ) {
				$p = get_page_by_path( $slug );
				if ( $p ) {
					$ids[] = $p->ID;
				}
			}
			$args['post__not_in'] = array_merge( isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array(), $ids );
		}
		return $args;
	},
	10,
	2
);
