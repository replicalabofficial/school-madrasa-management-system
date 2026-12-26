<?php
/**
 * Theme supports, menus, assets.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'gulnum-luxe', GL_DIR . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'custom-logo', array( 'height' => 120, 'width' => 300, 'flex-height' => true, 'flex-width' => true ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'woocommerce', array( 'thumbnail_image_width' => 600, 'single_image_width' => 900 ) );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
		register_nav_menus(
			array(
				'primary' => __( 'Main menu', 'gulnum-luxe' ),
				'footer'  => __( 'Footer menu', 'gulnum-luxe' ),
			)
		);
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'gl-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@300;400;500;600&display=swap', array(), null );
		wp_enqueue_style( 'gl-site', GL_URI . '/assets/css/site.css', array(), GL_VERSION );
		$deps = array();
		if ( class_exists( 'WooCommerce' ) ) {
			// Keeps the header count and the cart drawer up to date on every page.
			wp_enqueue_script( 'wc-cart-fragments' );
			$deps = array( 'jquery', 'wc-cart-fragments' );
		}
		wp_enqueue_script( 'gl-site', GL_URI . '/assets/js/site.js', $deps, GL_VERSION, true );
		wp_localize_script(
			'gl-site',
			'GL',
			array(
				'added' => __( 'Added to bag', 'gulnum-luxe' ),
				'cart'  => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ),
				'view'  => __( 'View bag', 'gulnum-luxe' ),
				'pick'  => __( 'Select a size', 'gulnum-luxe' ),
				'ajax'  => class_exists( 'WC_AJAX' ) ? WC_AJAX::get_endpoint( 'gl_cart_qty' ) : '',
				'add'   => __( 'Add to cart', 'gulnum-luxe' ),
				'top'   => __( 'Back to top', 'gulnum-luxe' ),
			)
		);
	}
);

add_filter(
	'wp_resource_hints',
	function ( $urls, $type ) {
		if ( 'preconnect' === $type ) {
			$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		}
		return $urls;
	},
	10,
	2
);

add_filter( 'excerpt_length', function () { return 24; } );
