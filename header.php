<?php
/**
 * Site header: promo strip, utility row, main row (menu · centered logo · icons).
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$cart_url    = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' );
$account_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
$count       = function_exists( 'gl_cart_count' ) ? gl_cart_count() : 0;
$total       = function_exists( 'gl_cart_total' ) ? gl_cart_total() : '';
$menu        = gl_menu_items();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#000000">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="gl-skip" href="#main"><?php esc_html_e( 'Skip to content', 'gulnum-luxe' ); ?></a>

<div class="gl-promo">
	<div class="gl-promo-track">
		<p><?php echo esc_html( sprintf( __( 'Free delivery on orders above %s', 'gulnum-luxe' ), gl_money( gl( 'free_ship' ) ) ) ); ?></p>
		<p><?php esc_html_e( 'Cash on delivery all over Pakistan', 'gulnum-luxe' ); ?></p>
		<p><?php esc_html_e( '30-day size exchange', 'gulnum-luxe' ); ?></p>
	</div>
</div>

<div class="gl-utility">
	<div class="gl-wrap gl-utility-in">
		<a href="tel:+<?php echo esc_attr( gl( 'whatsapp' ) ); ?>"><?php echo gl_icon( 'phone', 13 ); // phpcs:ignore ?><span><?php echo esc_html( gl( 'phone' ) ); ?></span></a>
		<div class="gl-utility-right">
			<a href="<?php echo esc_url( gl_wa_url() ); ?>" target="_blank" rel="noopener"><?php echo gl_icon( 'wa', 13 ); // phpcs:ignore ?><span><?php esc_html_e( 'WhatsApp', 'gulnum-luxe' ); ?></span></a>
			<a href="<?php echo esc_url( $account_url ); ?>"><?php echo is_user_logged_in() ? esc_html__( 'My account', 'gulnum-luxe' ) : esc_html__( 'Sign in', 'gulnum-luxe' ); ?></a>
		</div>
	</div>
</div>

<header class="gl-header" id="gl-header">
	<div class="gl-wrap gl-header-in">
		<div class="gl-header-left">
			<button class="gl-iconbtn gl-menu-btn" type="button" aria-controls="gl-drawer" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'gulnum-luxe' ); ?>"><?php echo gl_icon( 'menu', 22 ); // phpcs:ignore ?></button>
			<nav class="gl-nav" aria-label="<?php esc_attr_e( 'Main', 'gulnum-luxe' ); ?>">
				<ul class="gl-menu">
					<?php foreach ( $menu as $item ) : ?>
						<li class="<?php echo ! empty( $item['children'] ) ? 'has-mega' : ''; ?>">
							<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
							<?php if ( ! empty( $item['children'] ) ) : ?>
								<div class="gl-mega">
									<div class="gl-wrap gl-mega-in">
										<ul class="gl-mega-links">
											<?php foreach ( $item['children'] as $c ) : ?>
												<li><a href="<?php echo esc_url( $c['url'] ); ?>"><?php echo esc_html( $c['label'] ); ?></a></li>
											<?php endforeach; ?>
										</ul>
										<div class="gl-mega-tiles">
											<?php foreach ( array_slice( gl_category_tiles(), 0, 3 ) as $t ) : ?>
												<a class="gl-mega-tile" href="<?php echo esc_url( $t['url'] ); ?>"><img src="<?php echo esc_url( $t['img'] ); ?>" alt="" loading="lazy"><span><?php echo esc_html( $t['name'] ); ?></span></a>
											<?php endforeach; ?>
										</div>
									</div>
								</div>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>
		</div>
		<?php gl_logo(); ?>
		<div class="gl-actions">
			<button class="gl-iconbtn gl-search-btn" type="button" aria-controls="gl-search" aria-expanded="false" aria-label="<?php esc_attr_e( 'Search', 'gulnum-luxe' ); ?>"><?php echo gl_icon( 'search', 21 ); // phpcs:ignore ?></button>
			<a class="gl-iconbtn gl-account" href="<?php echo esc_url( $account_url ); ?>" aria-label="<?php esc_attr_e( 'My account', 'gulnum-luxe' ); ?>"><?php echo gl_icon( 'user', 21 ); // phpcs:ignore ?></a>
			<a class="gl-bag" href="<?php echo esc_url( $cart_url ); ?>" aria-label="<?php esc_attr_e( 'Shopping bag', 'gulnum-luxe' ); ?>">
				<?php echo gl_icon( 'bag', 21 ); // phpcs:ignore ?>
				<span class="gl-cart-count" data-count="<?php echo (int) $count; ?>"><?php echo (int) $count; ?></span>
				<span class="gl-cart-total"><?php echo wp_kses_post( $total ); ?></span>
			</a>
		</div>
	</div>
	<div class="gl-search" id="gl-search" hidden>
		<form class="gl-wrap gl-search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="gl-s"><?php esc_html_e( 'Search the shop', 'gulnum-luxe' ); ?></label>
			<input id="gl-s" type="search" name="s" placeholder="<?php esc_attr_e( 'Search frocks, cordsets, colours', 'gulnum-luxe' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
			<?php if ( class_exists( 'WooCommerce' ) ) : ?><input type="hidden" name="post_type" value="product"><?php endif; ?>
			<button class="gl-btn" type="submit"><?php esc_html_e( 'Search', 'gulnum-luxe' ); ?></button>
		</form>
	</div>
</header>

<div class="gl-drawer" id="gl-drawer" hidden>
	<div class="gl-drawer-panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'gulnum-luxe' ); ?>">
		<div class="gl-drawer-head">
			<span class="gl-drawer-title"><?php esc_html_e( 'Menu', 'gulnum-luxe' ); ?></span>
			<button class="gl-iconbtn gl-drawer-close" type="button" aria-label="<?php esc_attr_e( 'Close menu', 'gulnum-luxe' ); ?>"><?php echo gl_icon( 'close', 22 ); // phpcs:ignore ?></button>
		</div>
		<ul class="gl-drawer-menu">
			<?php foreach ( $menu as $i => $item ) : ?>
				<li>
					<?php if ( ! empty( $item['children'] ) ) : ?>
						<button type="button" class="gl-acc" aria-expanded="false" aria-controls="gl-sub-<?php echo (int) $i; ?>"><?php echo esc_html( $item['label'] ); ?><span aria-hidden="true">+</span></button>
						<ul id="gl-sub-<?php echo (int) $i; ?>" hidden>
							<?php foreach ( $item['children'] as $c ) : ?>
								<li><a href="<?php echo esc_url( $c['url'] ); ?>"><?php echo esc_html( $c['label'] ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					<?php else : ?>
						<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="gl-drawer-foot">
			<a href="tel:+<?php echo esc_attr( gl( 'whatsapp' ) ); ?>"><?php echo gl_icon( 'phone', 16 ); // phpcs:ignore ?><?php echo esc_html( gl( 'phone' ) ); ?></a>
			<a href="<?php echo esc_url( gl_wa_url() ); ?>" target="_blank" rel="noopener"><?php echo gl_icon( 'wa', 16 ); // phpcs:ignore ?><?php esc_html_e( 'WhatsApp us', 'gulnum-luxe' ); ?></a>
			<a href="<?php echo esc_url( $account_url ); ?>"><?php echo gl_icon( 'user', 16 ); // phpcs:ignore ?><?php esc_html_e( 'My account', 'gulnum-luxe' ); ?></a>
		</div>
	</div>
	<button class="gl-drawer-scrim" type="button" tabindex="-1" aria-label="<?php esc_attr_e( 'Close menu', 'gulnum-luxe' ); ?>"></button>
</div>
