<?php
/**
 * Gulnum Luxe theme bootstrap.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GL_VERSION', '2.5.0' );
define( 'GL_DIR', get_template_directory() );
define( 'GL_URI', get_template_directory_uri() );
// Brand photos already on the server (uploaded with the previous Gulnum theme).
define( 'GL_IMG', content_url( '/themes/gulnum/assets/images/' ) );

require GL_DIR . '/inc/setup.php';
require GL_DIR . '/inc/brand.php';
require GL_DIR . '/inc/template-tags.php';
require GL_DIR . '/inc/reviews.php';
require GL_DIR . '/inc/seo.php';
require GL_DIR . '/inc/policies.php';
require GL_DIR . '/inc/contact.php';

if ( class_exists( 'WooCommerce' ) ) {
	require GL_DIR . '/inc/woocommerce.php';
}
