<?php
/**
 * WooCommerce integration: native shop, product, cart and checkout pages, styled by the theme.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Our own wrappers around WooCommerce content.
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
add_action( 'woocommerce_before_main_content', function () { echo '<main id="main" class="gl-main gl-wc"><div class="gl-wrap">'; }, 10 );
add_action( 'woocommerce_after_main_content', function () { echo '</div></main>'; }, 10 );

// Grid: 4 per row on desktop, 12 per page.
add_filter( 'loop_shop_columns', function () { return 4; } );
add_filter( 'loop_shop_per_page', function () { return 12; } );
add_filter(
	'woocommerce_output_related_products_args',
	function ( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	}
);

// Second photo on hover in product grids.
add_action(
	'woocommerce_before_shop_loop_item_title',
	function () {
		global $product;
		if ( ! $product ) {
			return;
		}
		$ids = $product->get_gallery_image_ids();
		if ( ! empty( $ids[0] ) ) {
			echo wp_get_attachment_image( $ids[0], 'woocommerce_thumbnail', false, array( 'class' => 'gl-alt-img', 'alt' => '', 'aria-hidden' => 'true', 'loading' => 'lazy' ) );
		}
	},
	11
);

// Wrap the product image so it can be framed and cropped consistently.
add_action( 'woocommerce_before_shop_loop_item_title', function () { echo '<span class="gl-card-media">'; }, 9 );
add_action( 'woocommerce_before_shop_loop_item_title', function () { echo '</span>'; }, 12 );

// Cart count in the header updates after "Add to cart".
add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $fragments ) {
		$count                           = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
		$fragments['span.gl-cart-count'] = '<span class="gl-cart-count" data-count="' . (int) $count . '">' . (int) $count . '</span>';
		return $fragments;
	}
);

function gl_cart_count() {
	return ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
}

// Store promises shown on the product page, under "Add to cart".
add_action(
	'woocommerce_single_product_summary',
	function () {
		echo '<ul class="gl-pdp-promises">';
		echo '<li>' . gl_icon( 'cash', 18 ) . esc_html__( 'Cash on delivery anywhere in Pakistan', 'gulnum-luxe' ) . '</li>';
		echo '<li>' . gl_icon( 'truck', 18 ) . esc_html( sprintf( __( 'Free delivery above %s', 'gulnum-luxe' ), gl_money( gl( 'free_ship' ) ) ) ) . '</li>';
		echo '<li>' . gl_icon( 'swap', 18 ) . esc_html__( 'Size exchange within 30 days', 'gulnum-luxe' ) . '</li>';
		echo '</ul>';
		$name = get_the_title();
		echo '<a class="gl-btn gl-btn-ghost gl-pdp-wa" href="' . esc_url( gl_wa_url( sprintf( __( 'Hi Gulnum, I have a question about "%s".', 'gulnum-luxe' ), $name ) ) ) . '" target="_blank" rel="noopener">' . gl_icon( 'wa', 18 ) . esc_html__( 'Ask about this on WhatsApp', 'gulnum-luxe' ) . '</a>';
	},
	35
);

// Remove the default WooCommerce breadcrumb spacing clutter on product pages; keep it on archives.
add_filter(
	'woocommerce_breadcrumb_defaults',
	function ( $d ) {
		$d['delimiter']   = '<span class="sep" aria-hidden="true">/</span>';
		$d['wrap_before'] = '<nav class="gl-crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'gulnum-luxe' ) . '">';
		$d['wrap_after']  = '</nav>';
		return $d;
	}
);

// "Sale!" → "Sale".
add_filter( 'woocommerce_sale_flash', function () { return '<span class="onsale">' . esc_html__( 'Sale', 'gulnum-luxe' ) . '</span>'; } );

function gl_cart_total() {
	return ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_subtotal() : '';
}

add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $fragments ) {
		$fragments['span.gl-cart-total'] = '<span class="gl-cart-total">' . wp_kses_post( gl_cart_total() ) . '</span>';
		return $fragments;
	}
);

/**
 * Product rows for the homepage: New in, then each style that has products, then Bestsellers.
 */
function gl_home_rows() {
	$shop = gl_shop_url();
	$rows = array();
	$new  = wc_get_products( array( 'limit' => 10, 'status' => 'publish', 'orderby' => 'date', 'order' => 'DESC', 'visibility' => 'catalog' ) );
	if ( $new ) {
		$rows[] = array( 'title' => __( 'New in', 'gulnum-luxe' ), 'url' => $shop, 'products' => $new );
	}
	foreach ( gl_shop_categories( 2 ) as $c ) {
		$t = get_term_by( 'name', $c['name'], 'product_cat' );
		if ( ! $t ) {
			continue;
		}
		$ps = wc_get_products( array( 'limit' => 10, 'status' => 'publish', 'category' => array( $t->slug ), 'visibility' => 'catalog' ) );
		if ( count( $ps ) >= 3 ) {
			$rows[] = array( 'title' => $c['name'], 'url' => $c['url'], 'products' => $ps );
		}
	}
	$best = wc_get_products( array( 'limit' => 10, 'status' => 'publish', 'orderby' => 'popularity', 'visibility' => 'catalog' ) );
	// Only worth a second row when the store has more products than the "New in" row shows.
	$total = (int) ( wp_count_posts( 'product' )->publish ?? 0 );
	if ( count( $best ) >= 4 && $total > 10 ) {
		$rows[] = array( 'title' => __( 'Bestsellers', 'gulnum-luxe' ), 'url' => add_query_arg( 'orderby', 'popularity', $shop ), 'products' => $best );
	}
	return $rows;
}

function gl_is_new( $product ) {
	$d = $product->get_date_created();
	return $d && ( time() - $d->getTimestamp() ) < 45 * DAY_IN_SECONDS;
}

function gl_product_card( $product ) {
	if ( ! $product ) {
		return;
	}
	$url = $product->get_permalink();
	$img = $product->get_image_id() ? wp_get_attachment_image( $product->get_image_id(), 'woocommerce_thumbnail', false, array( 'class' => 'gl-main-img', 'loading' => 'lazy' ) ) : wc_placeholder_img( 'woocommerce_thumbnail' );
	$ids = $product->get_gallery_image_ids();
	$alt = ! empty( $ids[0] ) ? wp_get_attachment_image( $ids[0], 'woocommerce_thumbnail', false, array( 'class' => 'gl-alt-img', 'alt' => '', 'aria-hidden' => 'true', 'loading' => 'lazy' ) ) : '';
	$simple = $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
	?>
	<article class="gl-card">
		<div class="gl-card-media">
			<a href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true"><?php echo $img . $alt; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup ?></a>
			<?php if ( ! $product->is_in_stock() ) : ?>
				<span class="gl-badge gl-badge-out"><?php esc_html_e( 'Sold out', 'gulnum-luxe' ); ?></span>
			<?php elseif ( $product->is_on_sale() ) : ?>
				<span class="gl-badge gl-badge-sale"><?php esc_html_e( 'Sale', 'gulnum-luxe' ); ?></span>
			<?php elseif ( gl_is_new( $product ) ) : ?>
				<span class="gl-badge"><?php esc_html_e( 'New in', 'gulnum-luxe' ); ?></span>
			<?php endif; ?>
			<?php if ( $simple ) : ?>
				<a class="gl-quick add_to_cart_button ajax_add_to_cart" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" data-product_id="<?php echo (int) $product->get_id(); ?>" data-quantity="1" rel="nofollow" aria-label="<?php echo esc_attr( sprintf( __( 'Add %s to bag', 'gulnum-luxe' ), $product->get_name() ) ); ?>"><?php esc_html_e( 'Add to bag', 'gulnum-luxe' ); ?></a>
			<?php elseif ( $product->is_in_stock() ) : ?>
				<a class="gl-quick" href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'Choose size', 'gulnum-luxe' ); ?></a>
			<?php endif; ?>
		</div>
		<div class="gl-card-body">
			<h3 class="gl-card-title"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
			<p class="gl-card-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
		</div>
	</article>
	<?php
}
