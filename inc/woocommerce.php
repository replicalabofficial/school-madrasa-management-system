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

/* ---------- Product page: title, reviews, price, sizes + size guide, Add to cart, badges, details ---------- */
add_action(
	'wp',
	function () {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );
		remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
		remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
	}
);

// Rating summary under the title links to the reviews section.
add_filter(
	'woocommerce_product_review_comment_form_args',
	function ( $a ) {
		$a['title_reply'] = __( 'Write a review', 'gulnum-luxe' );
		return $a;
	}
);

function gl_size_guide_link() {
	echo '<button type="button" class="gl-size-link" data-gl-open="gl-size-guide">' . esc_html__( 'Size Chart & Guide', 'gulnum-luxe' ) . '</button>';
}
add_action( 'woocommerce_before_single_variation', 'gl_size_guide_link', 5 );

// Size guide modal (product pages only).
add_action(
	'wp_footer',
	function () {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}
		?>
		<dialog id="gl-size-guide" class="gl-modal" aria-labelledby="gl-sg-title">
			<div class="gl-modal-in">
				<button type="button" class="gl-modal-x" data-gl-close aria-label="<?php esc_attr_e( 'Close', 'gulnum-luxe' ); ?>">×</button>
				<h2 id="gl-sg-title"><?php esc_html_e( 'Size Chart & Guide', 'gulnum-luxe' ); ?></h2>
				<p><?php esc_html_e( 'Our Frocks and Cord Sets come in three sizes. If you are between two sizes, choose the larger one for an easy fit.', 'gulnum-luxe' ); ?></p>
				<table class="gl-sg-table">
					<thead><tr><th><?php esc_html_e( 'Size', 'gulnum-luxe' ); ?></th><th><?php esc_html_e( 'Usually fits', 'gulnum-luxe' ); ?></th></tr></thead>
					<tbody>
						<tr><td>S</td><td><?php esc_html_e( 'Small', 'gulnum-luxe' ); ?></td></tr>
						<tr><td>M</td><td><?php esc_html_e( 'Medium', 'gulnum-luxe' ); ?></td></tr>
						<tr><td>L</td><td><?php esc_html_e( 'Large', 'gulnum-luxe' ); ?></td></tr>
					</tbody>
				</table>
				<p class="gl-sg-help"><?php esc_html_e( 'Not sure? Send us your height and usual size on WhatsApp and we will suggest the right one.', 'gulnum-luxe' ); ?></p>
				<a class="gl-btn" href="<?php echo esc_url( gl_wa_url( __( 'Hi Gulnum, please help me choose a size.', 'gulnum-luxe' ) ) ); ?>" target="_blank" rel="noopener"><?php echo gl_icon( 'wa', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Ask on WhatsApp', 'gulnum-luxe' ); ?></a>
			</div>
		</dialog>
		<?php
	}
);

// Title and price on one row, then tag chips (product tags, or the category when there are none).
add_action(
	'wp',
	function () {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
	},
	20
);
add_action(
	'woocommerce_single_product_summary',
	function () {
		global $product;
		echo '<div class="gl-pdp-head"><h1 class="product_title entry-title">' . esc_html( get_the_title() ) . '</h1><p class="price">' . wp_kses_post( $product->get_price_html() ) . '</p></div>';
		$terms = get_the_terms( $product->get_id(), 'product_tag' );
		if ( ! $terms || is_wp_error( $terms ) ) {
			$terms = array_filter(
				(array) get_the_terms( $product->get_id(), 'product_cat' ),
				function ( $t ) {
					return $t && ! in_array( $t->slug, array( 'activewear', 'uncategorized' ), true );
				}
			);
		}
		if ( $terms ) {
			echo '<ul class="gl-pdp-chips">';
			foreach ( array_slice( $terms, 0, 5 ) as $t ) {
				echo '<li>' . esc_html( $t->name ) . '</li>';
			}
			echo '</ul>';
		}
	},
	5
);

// Store promises as a strip that scrolls on its own, then tabs: Description, Returns & Exchange, Care Instructions.
add_action(
	'woocommerce_single_product_summary',
	function () {
		global $product;
		$badges = array(
			array( 'swap', __( 'Easy Exchange', 'gulnum-luxe' ) ),
			array( 'check', __( 'Quality Checked', 'gulnum-luxe' ) ),
			array( 'star', __( 'Premium Fabric', 'gulnum-luxe' ) ),
			array( 'cash', __( 'Cash on Delivery', 'gulnum-luxe' ) ),
			array( 'truck', __( 'Ships across Pakistan', 'gulnum-luxe' ) ),
		);
		echo '<div class="gl-pdp-strip" aria-label="' . esc_attr__( 'Why shop with us', 'gulnum-luxe' ) . '"><div class="gl-pdp-strip-track">';
		for ( $k = 0; $k < 2; $k++ ) {
			foreach ( $badges as $bd ) {
				echo '<span class="gl-pdp-strip-item"' . ( $k ? ' aria-hidden="true"' : '' ) . '>' . gl_icon( $bd[0], 18 ) . esc_html( $bd[1] ) . '</span>'; // phpcs:ignore
			}
		}
		echo '</div></div>';

		$desc = $product ? $product->get_description() : '';
		if ( '' === trim( wp_strip_all_tags( $desc ) ) && $product ) {
			$desc = $product->get_short_description();
		}
		$ret  = get_page_by_path( 'returns-exchange' );
		$tabs = array(
			'desc' => array( __( 'Description', 'gulnum-luxe' ), '' !== trim( wp_strip_all_tags( $desc ) ) ? wp_kses_post( wpautop( gl_strip_codes( $desc ) ) ) : '<p>' . esc_html__( 'Soft, breathable fabric, finished with neat stitching and delivered ready to wear.', 'gulnum-luxe' ) . '</p>' ),
			'ret'  => array( __( 'Returns & Exchange', 'gulnum-luxe' ), '<p>' . esc_html__( 'If the size is not right, you can exchange it within 30 days of delivery. Items must be unworn, unwashed and with their tags attached. Message us on WhatsApp to start an exchange.', 'gulnum-luxe' ) . '</p>' . ( $ret ? '<p><a href="' . esc_url( get_permalink( $ret ) ) . '">' . esc_html__( 'Read the full policy', 'gulnum-luxe' ) . '</a></p>' : '' ) ),
			'care' => array( __( 'Care Instructions', 'gulnum-luxe' ), '<ul><li>' . esc_html__( 'Wash gently in cold water, with similar colours.', 'gulnum-luxe' ) . '</li><li>' . esc_html__( 'Do not bleach. Dry in the shade.', 'gulnum-luxe' ) . '</li><li>' . esc_html__( 'Iron on the reverse side at medium heat.', 'gulnum-luxe' ) . '</li></ul>' ),
		);
		echo '<div class="gl-tabs" data-gl-tabs><div class="gl-tabs-nav" role="tablist">';
		$i = 0;
		foreach ( $tabs as $id => $t ) {
			echo '<button type="button" role="tab" id="gl-tab-' . esc_attr( $id ) . '" aria-controls="gl-panel-' . esc_attr( $id ) . '" aria-selected="' . ( 0 === $i ? 'true' : 'false' ) . '" tabindex="' . ( 0 === $i ? '0' : '-1' ) . '">' . esc_html( $t[0] ) . '</button>';
			$i++;
		}
		echo '</div>';
		$i = 0;
		foreach ( $tabs as $id => $t ) {
			echo '<div class="gl-tabs-panel' . ( 'desc' === $id ? ' gl-clamp' : '' ) . '" role="tabpanel" id="gl-panel-' . esc_attr( $id ) . '" aria-labelledby="gl-tab-' . esc_attr( $id ) . '"' . ( 0 === $i ? '' : ' hidden' ) . '><div class="gl-tabs-body">' . $t[1] . '</div>'; // phpcs:ignore -- built from escaped parts above
			if ( 'desc' === $id ) {
				echo '<button type="button" class="gl-more" hidden>' . esc_html__( 'Show more', 'gulnum-luxe' ) . '</button>';
			}
			echo '</div>';
			$i++;
		}
		echo '</div>';

	},
	35
);

// One review system for the whole site: the same Customer Voice block on product pages as on the homepage.
add_filter( 'woocommerce_product_tabs', function ( $t ) { unset( $t['reviews'] ); return $t; }, 99 );
add_filter( 'comments_open', function ( $open, $id ) { return 'product' === get_post_type( $id ) ? false : $open; }, 20, 2 );
add_action(
	'woocommerce_after_single_product_summary',
	function () {
		if ( function_exists( 'gl_customer_voice' ) ) {
			gl_customer_voice( get_the_title() );
		}
	},
	12
);
// No "You might also like" products under the product.
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
add_action( 'wp', function () { remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 ); }, 30 );

// No quantity box on the product page; one piece per click, like most fashion stores.
add_filter(
	'woocommerce_quantity_input_args',
	function ( $args ) {
		if ( function_exists( 'is_product' ) && is_product() && ! is_cart() ) {
			// One piece per click; WooCommerce then prints a hidden field instead of the "1" box.
			$args['classes'][]   = 'gl-qty-hidden';
			$args['min_value']   = 1;
			$args['max_value']   = 1;
			$args['input_value'] = 1;
		}
		return $args;
	}
);
add_filter(
	'woocommerce_product_single_add_to_cart_text',
	function ( $text, $product = null ) {
		return ( $product && gl_needs_size( $product ) ) ? __( 'Select a size', 'gulnum-luxe' ) : __( 'Add to cart', 'gulnum-luxe' );
	},
	10,
	2
);

/* ---------- Cart drawer ("Your Cart") ---------- */
function gl_mini_cart_html() {
	ob_start();
	echo '<div class="gl-mini-cart">';
	$cart = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart : null;
	if ( ! $cart || $cart->is_empty() ) {
		echo '<div class="gl-cd-empty"><p>' . esc_html__( 'Your cart is empty.', 'gulnum-luxe' ) . '</p><a class="gl-btn" href="' . esc_url( gl_shop_url() ) . '">' . esc_html__( 'Continue shopping', 'gulnum-luxe' ) . '</a></div>';
	} else {
		$free = (float) gl( 'free_ship' );
		if ( $free > 0 ) {
			$sub  = (float) $cart->get_subtotal();
			$pct  = min( 100, round( $sub / $free * 100 ) );
			$left = max( 0, $free - $sub );
			echo '<div class="gl-cd-free' . ( $left <= 0 ? ' is-done' : '' ) . '"><p>' . ( $left <= 0 ? esc_html__( 'You got Free Delivery!', 'gulnum-luxe' ) : wp_kses_post( sprintf( __( 'Add %s more for Free Delivery', 'gulnum-luxe' ), '<strong>' . wc_price( $left ) . '</strong>' ) ) ) . '</p>';
			echo '<div class="gl-cd-bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="' . (int) $pct . '"><span style="width:' . (int) $pct . '%"></span><i style="left:' . (int) $pct . '%">' . gl_icon( 'truck', 16 ) . '</i></div></div>'; // phpcs:ignore
		}
		echo '<ul class="gl-cd-items">';
		foreach ( $cart->get_cart() as $key => $ci ) {
			$p = $ci['data'];
			if ( ! $p || ! $p->exists() || $ci['quantity'] < 1 ) {
				continue;
			}
			$link  = $p->is_visible() ? $p->get_permalink( $ci ) : '';
			$img   = $p->get_image( 'woocommerce_thumbnail', array( 'class' => 'gl-cd-img' ) );
			$meta  = array();
			if ( ! empty( $ci['variation'] ) ) {
				foreach ( $ci['variation'] as $v ) {
					if ( '' !== (string) $v ) {
						$meta[] = $v;
					}
				}
			}
			foreach ( (array) apply_filters( 'woocommerce_get_item_data', array(), $ci ) as $d ) {
				$meta[] = isset( $d['display'] ) && '' !== $d['display'] ? $d['display'] : ( isset( $d['value'] ) ? $d['value'] : '' );
			}
			$meta = array_filter( $meta );
			$qty   = (int) $ci['quantity'];
			$max   = $p->get_max_purchase_quantity();
			echo '<li class="gl-cd-item" data-key="' . esc_attr( $key ) . '">';
			echo '<span class="gl-cd-thumb">' . ( $link ? '<a href="' . esc_url( $link ) . '">' . $img . '</a>' : $img ) . '</span>'; // phpcs:ignore
			echo '<div class="gl-cd-info"><div class="gl-cd-top"><p class="gl-cd-name">' . ( $link ? '<a href="' . esc_url( $link ) . '">' . esc_html( $p->get_name() ) . '</a>' : esc_html( $p->get_name() ) ) . '</p>';
			echo '<p class="gl-cd-price">' . wp_kses_post( $cart->get_product_subtotal( $p, $qty ) ) . '</p></div>';
			if ( $meta ) {
				echo '<p class="gl-cd-meta">' . esc_html( implode( ' / ', array_map( 'wp_strip_all_tags', $meta ) ) ) . '</p>';
			}
			echo '<div class="gl-cd-bottom">';
			echo '<a class="gl-cd-del" href="' . esc_url( wc_get_cart_remove_url( $key ) ) . '" data-gl-qty="0" aria-label="' . esc_attr( sprintf( __( 'Remove %s', 'gulnum-luxe' ), $p->get_name() ) ) . '"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg></a>';
			echo '<div class="gl-cd-qty" role="group" aria-label="' . esc_attr__( 'Quantity', 'gulnum-luxe' ) . '">';
			echo '<button type="button" data-gl-qty="' . (int) ( $qty - 1 ) . '" aria-label="' . esc_attr__( 'One less', 'gulnum-luxe' ) . '"' . ( $qty <= 1 ? ' disabled' : '' ) . '>−</button>';
			echo '<span aria-live="polite">' . (int) $qty . '</span>';
			echo '<button type="button" data-gl-qty="' . (int) ( $qty + 1 ) . '" aria-label="' . esc_attr__( 'One more', 'gulnum-luxe' ) . '"' . ( ( $max > 0 && $qty >= $max ) ? ' disabled' : '' ) . '>+</button>';
			echo '</div></div></div></li>';
		}
		echo '</ul>';
		echo '<div class="gl-cd-foot"><p class="gl-cd-total"><span>' . esc_html__( 'Subtotal', 'gulnum-luxe' ) . '</span><strong>' . wp_kses_post( $cart->get_cart_subtotal() ) . '</strong></p>';
		echo '<p class="gl-cd-note">' . esc_html__( 'Delivery is calculated at checkout.', 'gulnum-luxe' ) . '</p>';
		echo '<a class="gl-btn gl-cd-checkout" href="' . esc_url( wc_get_checkout_url() ) . '">' . esc_html__( 'Checkout', 'gulnum-luxe' ) . '</a>';
		echo '<a class="gl-cd-view" href="' . esc_url( wc_get_cart_url() ) . '">' . esc_html__( 'View cart', 'gulnum-luxe' ) . '</a></div>';
	}
	echo '</div>';
	return ob_get_clean();
}

// Change the quantity of a cart line from the cart drawer (0 removes it), then send fresh fragments.
function gl_cart_qty_ajax() {
	// No nonce: pages are cached, and changing the quantity of your own cart is harmless.
	$key = isset( $_POST['key'] ) ? wc_clean( wp_unslash( $_POST['key'] ) ) : '';
	$qty = isset( $_POST['qty'] ) ? max( 0, absint( $_POST['qty'] ) ) : 0;
	if ( $key && WC()->cart && WC()->cart->get_cart_item( $key ) ) {
		if ( 0 === $qty ) {
			WC()->cart->remove_cart_item( $key );
		} else {
			WC()->cart->set_quantity( $key, $qty, true );
		}
	}
	WC_AJAX::get_refreshed_fragments();
}
add_action( 'wc_ajax_gl_cart_qty', 'gl_cart_qty_ajax' );

add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $f ) {
		$f['div.gl-mini-cart'] = gl_mini_cart_html();
		return $f;
	}
);
add_action(
	'wp_footer',
	function () {
		if ( ! function_exists( 'WC' ) || ! WC()->cart || ( function_exists( 'is_checkout' ) && ( is_checkout() || is_cart() ) ) ) {
			return;
		}
		?>
		<div class="gl-cd-scrim" data-gl-cart-close hidden></div>
		<aside id="gl-cart-drawer" class="gl-cd" aria-label="<?php esc_attr_e( 'Your cart', 'gulnum-luxe' ); ?>" aria-hidden="true">
			<div class="gl-cd-head">
				<h2><?php esc_html_e( 'Cart', 'gulnum-luxe' ); ?> <span class="gl-cart-count" data-count="<?php echo (int) gl_cart_count(); ?>"><?php echo (int) gl_cart_count(); ?></span></h2>
				<button type="button" class="gl-cd-x" data-gl-cart-close aria-label="<?php esc_attr_e( 'Close cart', 'gulnum-luxe' ); ?>">×</button>
			</div>
			<?php echo gl_mini_cart_html(); // phpcs:ignore ?>
		</aside>
		<?php
	}
);
// Drawer buttons: "View cart" and "Checkout".
remove_action( 'woocommerce_widget_shopping_cart_buttons', 'woocommerce_widget_shopping_cart_button_view_cart', 10 );
remove_action( 'woocommerce_widget_shopping_cart_buttons', 'woocommerce_widget_shopping_cart_proceed_to_checkout', 20 );
add_action(
	'woocommerce_widget_shopping_cart_buttons',
	function () {
		echo '<a href="' . esc_url( wc_get_checkout_url() ) . '" class="gl-btn gl-cd-checkout">' . esc_html__( 'Checkout', 'gulnum-luxe' ) . '</a>';
		echo '<a href="' . esc_url( wc_get_cart_url() ) . '" class="gl-cd-view">' . esc_html__( 'View cart', 'gulnum-luxe' ) . '</a>';
	}
);
remove_action( 'woocommerce_widget_shopping_cart_total', 'woocommerce_widget_shopping_cart_subtotal', 10 );
add_action(
	'woocommerce_widget_shopping_cart_total',
	function () {
		echo '<span class="gl-cd-est">' . esc_html__( 'Estimated total', 'gulnum-luxe' ) . '</span> <span class="gl-cd-sum">' . wp_kses_post( WC()->cart ? WC()->cart->get_cart_subtotal() : '' ) . '</span><small class="gl-cd-note">' . esc_html__( 'Delivery is calculated at checkout.', 'gulnum-luxe' ) . '</small>';
	}
);

/* ---------- Checkout ---------- */
add_filter(
	'woocommerce_checkout_fields',
	function ( $f ) {
		unset( $f['billing']['billing_company'], $f['order']['order_comments']['label'] );
		if ( isset( $f['order']['order_comments'] ) ) {
			$f['order']['order_comments']['placeholder'] = __( 'Notes about your order (optional)', 'gulnum-luxe' );
		}
		return $f;
	}
);
add_filter( 'woocommerce_order_button_text', function () { return __( 'Complete order', 'gulnum-luxe' ); } );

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
		$rows[] = array( 'title' => __( 'New Arrivals', 'gulnum-luxe' ), 'url' => $shop, 'products' => $new );
	}
	$best = wc_get_products( array( 'limit' => 10, 'status' => 'publish', 'orderby' => 'popularity', 'order' => 'DESC', 'visibility' => 'catalog' ) );
	if ( $best ) {
		$rows[] = array( 'title' => __( 'Best Sellers', 'gulnum-luxe' ), 'url' => add_query_arg( 'orderby', 'popularity', $shop ), 'products' => $best );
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
	$simple = ! gl_needs_size( $product ) && $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
	?>
	<article class="gl-card">
		<div class="gl-card-media">
			<a href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true" class="gl-card-link"><?php echo $img . $alt; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup ?></a>
			<?php if ( ! $product->is_in_stock() ) : ?>
				<span class="gl-badge gl-badge-out"><?php esc_html_e( 'Sold out', 'gulnum-luxe' ); ?></span>
			<?php elseif ( $product->is_on_sale() ) : ?>
				<span class="gl-badge gl-badge-sale"><?php esc_html_e( 'Sale', 'gulnum-luxe' ); ?></span>
			<?php elseif ( gl_is_new( $product ) ) : ?>
				<span class="gl-badge"><?php esc_html_e( 'New in', 'gulnum-luxe' ); ?></span>
			<?php endif; ?>
		</div>
		<div class="gl-card-body">
			<h3 class="gl-card-title"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
			<p class="gl-card-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
		</div>
	</article>
	<?php
}

/**
 * One-time setup: create the store's two categories, Frock and Cord Set, and move
 * products that were only in the leftover "Activewear" category into Frock.
 * The client can change categories later in WP Admin → Products.
 */
add_action(
	'init',
	function () {
		if ( ! taxonomy_exists( 'product_cat' ) || get_option( 'gl_cats_v1' ) ) {
			return;
		}
		$ids = array();
		foreach ( array( 'frock' => 'Frock', 'cord-set' => 'Cord Set' ) as $slug => $name ) {
			$t = get_term_by( 'slug', $slug, 'product_cat' );
			if ( ! $t ) {
				$r = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
				if ( is_wp_error( $r ) ) {
					return;
				}
				$ids[ $slug ] = (int) $r['term_id'];
			} else {
				$ids[ $slug ] = (int) $t->term_id;
			}
		}
		$old = get_term_by( 'slug', 'activewear', 'product_cat' );
		if ( $old ) {
			$posts = get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'tax_query' => array( array( 'taxonomy' => 'product_cat', 'terms' => $old->term_id ) ) ) );
			foreach ( $posts as $pid ) {
				wp_set_object_terms( $pid, $ids['frock'], 'product_cat', true );
				wp_remove_object_terms( $pid, (int) $old->term_id, 'product_cat' );
			}
		}
		update_option( 'gl_cats_v1', 1, false );
	},
	20
);

/**
 * Breadcrumbs never show "Activewear" or "Uncategorized"; a product page reads Home / Frock / product name.
 */
add_filter(
	'woocommerce_get_breadcrumb',
	function ( $crumbs ) {
		$out = array();
		foreach ( $crumbs as $c ) {
			$n = strtolower( wp_strip_all_tags( $c[0] ) );
			if ( in_array( $n, array( 'activewear', 'uncategorized' ), true ) ) {
				$f = get_term_by( 'slug', 'frock', 'product_cat' );
				if ( $f ) {
					$out[] = array( $f->name, get_term_link( $f ) );
				}
				continue;
			}
			$out[] = $c;
		}
		return $out;
	},
	20
);

// No "Pay in 3 installments" / buy-now-pay-later messages on product and cart pages.
add_filter( 'wcpay_payment_method_messaging_enabled', '__return_false' );
add_action(
	'wp',
	function () {
		foreach ( array( 'woocommerce_single_product_summary', 'woocommerce_proceed_to_checkout', 'woocommerce_cart_totals_after_order_total' ) as $hook ) {
			global $wp_filter;
			if ( empty( $wp_filter[ $hook ] ) ) {
				continue;
			}
			foreach ( $wp_filter[ $hook ]->callbacks as $prio => $cbs ) {
				foreach ( $cbs as $cb ) {
					$f = $cb['function'];
					$name = is_array( $f ) ? ( is_object( $f[0] ) ? get_class( $f[0] ) : (string) $f[0] ) . '::' . $f[1] : ( is_string( $f ) ? $f : '' );
					if ( $name && preg_match( '/bnpl|messaging|afterpay|klarna|affirm|installment/i', $name ) ) {
						remove_action( $hook, $f, $prio );
					}
				}
			}
		}
	},
	99
);

// No local pickup: remove pickup rates and the block checkout's "Pickup" choice.
add_filter(
	'woocommerce_package_rates',
	function ( $rates ) {
		foreach ( $rates as $k => $r ) {
			if ( in_array( $r->get_method_id(), array( 'local_pickup', 'pickup_location' ), true ) ) {
				unset( $rates[ $k ] );
			}
		}
		return $rates;
	},
	99
);
add_filter(
	'option_woocommerce_pickup_location_settings',
	function ( $v ) {
		if ( is_array( $v ) ) {
			$v['enabled'] = 'no';
		}
		return $v;
	}
);

/* ---------- Size buttons (S, M, L) for products that have no size options of their own ---------- */
function gl_sizes() {
	return apply_filters( 'gl_sizes', array( 'S', 'M', 'L' ) );
}
function gl_needs_size( $product ) {
	return $product && $product->is_type( 'simple' );
}
add_action(
	'woocommerce_before_add_to_cart_button',
	function () {
		global $product;
		if ( ! gl_needs_size( $product ) ) {
			return;
		}
		echo '<fieldset class="gl-sizes"><div class="gl-size-row"><legend>' . esc_html__( 'Size:', 'gulnum-luxe' ) . ' <span class="gl-size-chosen" aria-live="polite"></span></legend>';
		gl_size_guide_link();
		echo '</div><div class="gl-size-opts">';
		foreach ( gl_sizes() as $sz ) {
			echo '<label class="gl-size-opt" tabindex="0" role="radio"><input type="radio" name="gl_size" value="' . esc_attr( $sz ) . '" tabindex="-1"><span>' . esc_html( $sz ) . '</span></label>';
		}
		echo '</div>';
		echo '</fieldset>';
	},
	5
);
add_filter(
	'woocommerce_add_to_cart_validation',
	function ( $ok, $product_id ) {
		$p = wc_get_product( $product_id );
		if ( gl_needs_size( $p ) ) {
			$sz = isset( $_REQUEST['gl_size'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['gl_size'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
			if ( ! in_array( $sz, gl_sizes(), true ) ) {
				wc_add_notice( __( 'Please choose a size.', 'gulnum-luxe' ), 'error' );
				return false;
			}
		}
		return $ok;
	},
	10,
	2
);
add_filter(
	'woocommerce_add_cart_item_data',
	function ( $data, $product_id ) {
		if ( isset( $_REQUEST['gl_size'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$sz = sanitize_text_field( wp_unslash( $_REQUEST['gl_size'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
			if ( in_array( $sz, gl_sizes(), true ) ) {
				$data['gl_size'] = $sz;
			}
		}
		return $data;
	},
	10,
	2
);
add_filter(
	'woocommerce_get_item_data',
	function ( $items, $cart_item ) {
		if ( ! empty( $cart_item['gl_size'] ) ) {
			$items[] = array( 'key' => __( 'Size', 'gulnum-luxe' ), 'value' => $cart_item['gl_size'] );
		}
		return $items;
	},
	10,
	2
);
add_action(
	'woocommerce_checkout_create_order_line_item',
	function ( $item, $key, $values ) {
		if ( ! empty( $values['gl_size'] ) ) {
			$item->add_meta_data( __( 'Size', 'gulnum-luxe' ), $values['gl_size'], true );
		}
	},
	10,
	3
);
// In product grids (Frock / Cord Set pages), no button under the picture: clicking the product opens its page to choose a size.
add_filter(
	'woocommerce_loop_add_to_cart_link',
	function ( $html, $product ) {
		if ( gl_needs_size( $product ) && $product->is_in_stock() ) {
			return ''; // No button under the picture; the picture and name open the product page.
		}
		return $html;
	},
	10,
	2
);

/**
 * One-time rename: the "Coat Set" category becomes "Cord Set" (slug cord-set).
 * Products in it stay where they are; old /coat-set/ links redirect.
 */
add_action(
	'init',
	function () {
		if ( ! taxonomy_exists( 'product_cat' ) || get_option( 'gl_cats_cord_v1' ) ) {
			return;
		}
		$old = get_term_by( 'slug', 'coat-set', 'product_cat' );
		$new = get_term_by( 'slug', 'cord-set', 'product_cat' );
		if ( $old && ! $new ) {
			wp_update_term( $old->term_id, 'product_cat', array( 'name' => 'Cord Set', 'slug' => 'cord-set' ) );
		} elseif ( ! $old && ! $new ) {
			wp_insert_term( 'Cord Set', 'product_cat', array( 'slug' => 'cord-set' ) );
		}
		update_option( 'gl_cats_cord_v1', 1, false );
	},
	21
);
add_action(
	'template_redirect',
	function () {
		$uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore
		if ( is_404() && preg_match( '#/product-category/coat-set/?#', $uri ) ) {
			$t = get_term_by( 'slug', 'cord-set', 'product_cat' );
			if ( $t ) {
				$l = get_term_link( $t );
				if ( ! is_wp_error( $l ) ) {
					wp_safe_redirect( $l, 301 );
					exit;
				}
			}
		}
	}
);

/* ---------- Product reviews: customers write with just their name (no email or website field) ---------- */
add_filter(
	'comment_form_default_fields',
	function ( $f ) {
		if ( 'product' !== get_post_type() ) {
			return $f;
		}
		unset( $f['email'], $f['url'], $f['cookies'] );
		if ( isset( $f['author'] ) ) {
			$f['author'] = '<p class="comment-form-author"><label for="author">' . esc_html__( 'Your name', 'gulnum-luxe' ) . ' <span class="required">*</span></label><input id="author" name="author" type="text" value="" size="30" maxlength="40" required autocomplete="name"></p>';
		}
		return $f;
	},
	20
);
add_filter(
	'woocommerce_product_review_comment_form_args',
	function ( $a ) {
		if ( isset( $a['fields'] ) ) {
			unset( $a['fields']['email'], $a['fields']['url'], $a['fields']['cookies'] );
			if ( isset( $a['fields']['author'] ) ) {
				$a['fields']['author'] = '<p class="comment-form-author"><label for="author">' . esc_html__( 'Your name', 'gulnum-luxe' ) . ' <span class="required">*</span></label><input id="author" name="author" type="text" value="" size="30" maxlength="40" required autocomplete="name"></p>';
			}
		}
		$a['comment_notes_before'] = '';
		$a['label_submit']         = __( 'Post review', 'gulnum-luxe' );
		return $a;
	},
	20
);
// Email is not required for reviews on products.
add_filter(
	'pre_option_require_name_email',
	function ( $v ) {
		return ( ! is_admin() && ( 'product' === get_post_type() || ( isset( $_POST['comment_post_ID'] ) && 'product' === get_post_type( absint( $_POST['comment_post_ID'] ) ) ) ) ) ? '0' : $v; // phpcs:ignore WordPress.Security.NonceVerification
	}
);
