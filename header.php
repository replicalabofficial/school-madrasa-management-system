<?php
/**
 * Site header.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$cart_url    = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' );
$account_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
$count       = function_exists( 'gl_cart_count' ) ? gl_cart_count() : 0;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#FBFAF7">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="gl-skip" href="#main"><?php esc_html_e( 'Skip to content', 'gulnum-luxe' ); ?></a>

<div class="gl-topbar">
	<div class="gl-wrap gl-topbar-in">
		<a class="gl-topbar-phone" href="tel:+<?php echo esc_attr( gl( 'whatsapp' ) ); ?>"><?php echo gl_icon( 'phone', 14 ); // phpcs:ignore ?><span><?php echo esc_html( gl( 'phone' ) ); ?></span></a>
		<p class="gl-topbar-msg"><?php echo esc_html( sprintf( __( 'Free delivery above %s · Cash on delivery', 'gulnum-luxe' ), gl_money( gl( 'free_ship' ) ) ) ); ?></p>
		<a class="gl-topbar-wa" href="<?php echo esc_url( gl_wa_url() ); ?>" target="_blank" rel="noopener"><?php echo gl_icon( 'wa', 14 ); // phpcs:ignore ?><span><?php esc_html_e( 'WhatsApp us', 'gulnum-luxe' ); ?></span></a>
	</div>
</div>

<header class="gl-header" id="gl-header">
	<div class="gl-wrap gl-header-in">
		<button class="gl-iconbtn gl-menu-btn" type="button" aria-controls="gl-drawer" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'gulnum-luxe' ); ?>"><?php echo gl_icon( 'menu', 22 ); // phpcs:ignore ?></button>
		<?php gl_logo(); ?>
		<nav class="gl-nav" aria-label="<?php esc_attr_e( 'Main', 'gulnum-luxe' ); ?>"><?php gl_nav( 'primary' ); ?></nav>
		<div class="gl-actions">
			<button class="gl-iconbtn gl-search-btn" type="button" aria-controls="gl-search" aria-expanded="false" aria-label="<?php esc_attr_e( 'Search', 'gulnum-luxe' ); ?>"><?php echo gl_icon( 'search', 21 ); // phpcs:ignore ?></button>
			<a class="gl-iconbtn gl-account" href="<?php echo esc_url( $account_url ); ?>" aria-label="<?php esc_attr_e( 'My account', 'gulnum-luxe' ); ?>"><?php echo gl_icon( 'user', 21 ); // phpcs:ignore ?></a>
			<a class="gl-iconbtn gl-cart" href="<?php echo esc_url( $cart_url ); ?>" aria-label="<?php esc_attr_e( 'Shopping bag', 'gulnum-luxe' ); ?>"><?php echo gl_icon( 'bag', 21 ); // phpcs:ignore ?><span class="gl-cart-count" data-count="<?php echo (int) $count; ?>"><?php echo (int) $count; ?></span></a>
		</div>
	</div>
	<div class="gl-search" id="gl-search" hidden>
		<form class="gl-wrap gl-search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="gl-s"><?php esc_html_e( 'Search the shop', 'gulnum-luxe' ); ?></label>
			<input id="gl-s" type="search" name="s" placeholder="<?php esc_attr_e( 'Search frocks, cordsets, colours…', 'gulnum-luxe' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
			<?php if ( class_exists( 'WooCommerce' ) ) : ?><input type="hidden" name="post_type" value="product"><?php endif; ?>
			<button class="gl-btn" type="submit"><?php esc_html_e( 'Search', 'gulnum-luxe' ); ?></button>
		</form>
	</div>
</header>

<div class="gl-drawer" id="gl-drawer" hidden>
	<div class="gl-drawer-panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'gulnum-luxe' ); ?>">
		<div class="gl-drawer-head">
			<?php gl_logo(); ?>
			<button class="gl-iconbtn gl-drawer-close" type="button" aria-label="<?php esc_attr_e( 'Close menu', 'gulnum-luxe' ); ?>"><?php echo gl_icon( 'close', 22 ); // phpcs:ignore ?></button>
		</div>
		<nav aria-label="<?php esc_attr_e( 'Mobile', 'gulnum-luxe' ); ?>"><?php gl_nav( 'primary' ); ?></nav>
		<div class="gl-drawer-foot">
			<a href="tel:+<?php echo esc_attr( gl( 'whatsapp' ) ); ?>"><?php echo gl_icon( 'phone', 16 ); // phpcs:ignore ?><?php echo esc_html( gl( 'phone' ) ); ?></a>
			<a href="<?php echo esc_url( gl_wa_url() ); ?>" target="_blank" rel="noopener"><?php echo gl_icon( 'wa', 16 ); // phpcs:ignore ?><?php esc_html_e( 'WhatsApp us', 'gulnum-luxe' ); ?></a>
			<p><?php echo esc_html( gl( 'hours' ) ); ?></p>
		</div>
	</div>
	<button class="gl-drawer-scrim" type="button" tabindex="-1" aria-label="<?php esc_attr_e( 'Close menu', 'gulnum-luxe' ); ?>"></button>
</div>
