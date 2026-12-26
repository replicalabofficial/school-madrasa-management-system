<?php
/**
 * Small render helpers.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function gl_logo( $variant = 'dark' ) {
	$custom = has_custom_logo() ? wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'medium' ) : '';
	$src    = $custom ? $custom : GL_IMG . 'gulnum-logo.png';
	printf(
		'<a class="gl-logo gl-logo-%1$s%2$s" href="%3$s" rel="home"><span class="gl-logo-box"><img src="%4$s" alt="%5$s"></span></a>',
		esc_attr( 'light' === $variant ? 'light' : 'dark' ),
		$custom ? ' gl-logo-custom' : '',
		esc_url( home_url( '/' ) ),
		esc_url( $src ),
		esc_attr__( 'Gulnum', 'gulnum-luxe' )
	);
}

function gl_icon( $name, $size = 20 ) {
	$paths = array(
		'bag'    => '<path d="M5 8h14l-1.2 11.2a2 2 0 0 1-2 1.8H8.2a2 2 0 0 1-2-1.8z"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8"/>',
		'user'   => '<circle cx="12" cy="8" r="3.6"/><path d="M4.5 20.5a7.5 7.5 0 0 1 15 0"/>',
		'search' => '<circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/>',
		'menu'   => '<path d="M3.5 7h17M3.5 12h17M3.5 17h11"/>',
		'close'  => '<path d="M6 6l12 12M18 6 6 18"/>',
		'phone'  => '<path d="M21.5 16.6v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 1.6 3.9 2 2 0 0 1 3.6 1.7h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L7.5 9.5a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.9 2.2z"/>',
		'wa'     => '<path d="M20 11.6a8.4 8.4 0 0 1-12.4 7.4L3 20.5l1.6-4.5A8.4 8.4 0 1 1 20 11.6z"/><path d="M9 8.6c.2 2.6 2.7 5.1 5.4 5.4l1.1-1.2-1.6-.9-.8.6a4 4 0 0 1-2-2l.6-.8-.9-1.6z"/>',
		'truck'  => '<path d="M2.5 6.5h11v9h-11z"/><path d="M13.5 9.5h4l3 3v3h-7"/><circle cx="6.5" cy="17.5" r="1.7"/><circle cx="17" cy="17.5" r="1.7"/>',
		'swap'   => '<path d="M4 9h13l-3.5-3.5M20 15H7l3.5 3.5"/>',
		'cash'   => '<rect x="2.5" y="6" width="19" height="12" rx="2"/><circle cx="12" cy="12" r="2.6"/>',
		'star'   => '<path d="m12 3.2 2.7 5.5 6 .9-4.4 4.2 1 6-5.3-2.8-5.3 2.8 1-6-4.4-4.2 6-.9z"/>',
		'check'  => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
		'lock'   => '<rect x="5" y="10.5" width="14" height="10" rx="2"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5"/>',
		'insta'  => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".8"/>',
		'fb'     => '<path d="M14.5 8.5h2.5V5h-2.5a4 4 0 0 0-4 4v2H8v3.5h2.5V21H14v-6.5h2.6l.4-3.5h-3V9.3c0-.5.3-.8.5-.8z"/>',
		'arrow'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'mail'   => '<rect x="3" y="5" width="18" height="14" rx="1.5"/><path d="m3.5 6.5 8.5 6 8.5-6"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="gl-i" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

function gl_menu_fallback() {
	$items = array( array( __( 'Home', 'gulnum-luxe' ), home_url( '/' ) ), array( __( 'Shop all', 'gulnum-luxe' ), gl_shop_url() ) );
	foreach ( gl_shop_categories( 3 ) as $t ) {
		$items[] = array( $t['name'], $t['url'] );
	}
	$about = get_page_by_path( 'about-us' );
	if ( $about ) {
		$items[] = array( __( 'About', 'gulnum-luxe' ), get_permalink( $about ) );
	}
	echo '<ul class="gl-menu">';
	foreach ( $items as $it ) {
		echo '<li><a href="' . esc_url( $it[1] ) . '">' . esc_html( $it[0] ) . '</a></li>';
	}
	echo '</ul>';
}

function gl_nav( $location = 'primary' ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => 'gl-menu',
				'depth'          => 1,
			)
		);
	} else {
		gl_menu_fallback();
	}
}

/**
 * Product categories with a picture, skipping "Uncategorized".
 */
function gl_shop_categories( $limit = 3 ) {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => 12,
		)
	);
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	$skip = array( 'uncategorized', 'activewear' );
	$out  = array();
	foreach ( $terms as $t ) {
		if ( in_array( $t->slug, $skip, true ) ) {
			continue;
		}
		$img   = '';
		$thumb = (int) get_term_meta( $t->term_id, 'thumbnail_id', true );
		if ( $thumb ) {
			$img = wp_get_attachment_image_url( $thumb, 'large' );
		}
		if ( ! $img && function_exists( 'wc_get_products' ) ) {
			$p = wc_get_products( array( 'limit' => 1, 'category' => array( $t->slug ), 'status' => 'publish' ) );
			if ( $p && $p[0]->get_image_id() ) {
				$img = wp_get_attachment_image_url( $p[0]->get_image_id(), 'large' );
			}
		}
		$out[] = array(
			'name'  => $t->name,
			'url'   => get_term_link( $t ),
			'count' => (int) $t->count,
			'img'   => $img,
		);
		if ( count( $out ) >= $limit ) {
			break;
		}
	}
	return $out;
}

function gl_stars( $n ) {
	$n   = max( 0, min( 5, (int) $n ) );
	$out = '<span class="gl-stars" role="img" aria-label="' . esc_attr( sprintf( __( '%d out of 5 stars', 'gulnum-luxe' ), $n ) ) . '">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$out .= '<span class="' . ( $i <= $n ? 'on' : '' ) . '">' . gl_icon( 'star', 15 ) . '</span>';
	}
	return $out . '</span>';
}

/**
 * Main menu: Home, Frock, Cord Set, About Us, Contact Us.
 * Extra items added in Appearance → Menus → Main menu appear after these.
 */
function gl_menu_items() {
	$items = array(
		array( 'label' => __( 'Home', 'gulnum-luxe' ), 'url' => home_url( '/' ), 'children' => array() ),
	);
	foreach ( gl_category_tiles() as $t ) {
		$items[] = array( 'label' => $t['name'], 'url' => $t['url'], 'children' => array() );
	}
	foreach ( array( 'about-us' => __( 'About Us', 'gulnum-luxe' ), 'contact-us' => __( 'Contact Us', 'gulnum-luxe' ) ) as $slug => $label ) {
		$p = get_page_by_path( $slug );
		if ( $p && 'publish' === $p->post_status ) {
			$items[] = array( 'label' => $label, 'url' => get_permalink( $p ), 'children' => array() );
		}
	}
	if ( has_nav_menu( 'primary' ) ) {
		$skip = array( 'home', 'new in', 'new arrival', 'frocks', 'frock', 'frock sets', 'frock set', 'coat sets', 'coat set', 'cord sets', 'cord set', 'cordsets', 'cordset', 'co-ord sets', 'co-ord set', 'coord sets', 'shop', 'shop all', 'about', 'about us', 'contact', 'contact us' );
		$locs = get_nav_menu_locations();
		foreach ( (array) wp_get_nav_menu_items( $locs['primary'] ) as $m ) {
			if ( (int) $m->menu_item_parent || in_array( strtolower( trim( $m->title ) ), $skip, true ) ) {
				continue;
			}
			$items[] = array( 'label' => $m->title, 'url' => $m->url, 'children' => array() );
		}
	}
	return $items;
}

/**
 * Link for a style: the first product category found from $slugs, otherwise the shop page.
 */
function gl_find_url( $slugs ) {
	if ( taxonomy_exists( 'product_cat' ) ) {
		foreach ( (array) $slugs as $slug ) {
			$t = get_term_by( 'slug', $slug, 'product_cat' );
			if ( $t && ! is_wp_error( $t ) ) {
				$l = get_term_link( $t );
				if ( ! is_wp_error( $l ) ) {
					return $l;
				}
			}
		}
	}
	return gl_shop_url();
}

/**
 * The store's two styles: product categories "Frock" (slug frock) and "Cord Set" (slug cord-set).
 */
function gl_category_tiles() {
	return array(
		array( 'name' => __( 'Frock', 'gulnum-luxe' ), 'url' => gl_find_url( array( 'frock', 'frocks', 'frock-sets', 'frock-set' ) ), 'img' => GL_IMG . 'category_frock_1794830485631.jpg' ),
		array( 'name' => __( 'Cord Set', 'gulnum-luxe' ), 'url' => gl_find_url( array( 'cord-set', 'cord-sets', 'coat-set', 'coat-sets', 'co-ord-sets', 'co-ord-set', 'coord-sets', 'cordsets', 'cordset' ) ), 'img' => GL_IMG . 'category_coat_set_1794830485775.jpg' ),
	);
}

/**
 * Shop page link that works even when WooCommerce → Settings → Products → Shop page is not set.
 */
function gl_shop_url() {
	if ( function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'shop' ) > 0 && get_post_status( wc_get_page_id( 'shop' ) ) === 'publish' ) {
		return get_permalink( wc_get_page_id( 'shop' ) );
	}
	if ( post_type_exists( 'product' ) ) {
		return add_query_arg( 'post_type', 'product', home_url( '/' ) );
	}
	return home_url( '/' );
}

/**
 * My Account link that works even when WooCommerce → Settings → Advanced → My account page is not set.
 */
function gl_account_url() {
	if ( function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'myaccount' ) > 0 && get_post_status( wc_get_page_id( 'myaccount' ) ) === 'publish' ) {
		return get_permalink( wc_get_page_id( 'myaccount' ) );
	}
	foreach ( array( 'my-account', 'accounts', 'account' ) as $slug ) {
		$p = get_page_by_path( $slug );
		if ( $p && 'publish' === $p->post_status ) {
			return get_permalink( $p );
		}
	}
	return wp_login_url();
}

/**
 * Wrap each word in spans so the hero headline can rise in word by word.
 */
function gl_split_words( $text ) {
	$out = array();
	foreach ( preg_split( '/\s+/', trim( (string) $text ) ) as $i => $w ) {
		$out[] = '<span class="gl-w"><span style="--i:' . (int) $i . '">' . esc_html( $w ) . '</span></span>';
	}
	return implode( ' ', $out );
}

/**
 * "Trusted by Pakistan" band: heading, three highlight boxes, store promises.
 * Numbers are facts about the store's service, not invented sales figures.
 * They can be changed with the gl_trust_stats filter.
 */
function gl_trust_section() {
	$stats = apply_filters(
		'gl_trust_stats',
		array(
			array( '30', __( 'days', 'gulnum-luxe' ), __( 'to exchange your size', 'gulnum-luxe' ), __( 'from the day your order arrives', 'gulnum-luxe' ) ),
			array( '100', '%', __( 'orders checked by hand', 'gulnum-luxe' ), __( 'before every parcel leaves us', 'gulnum-luxe' ) ),
			array( '4', __( 'sizes', 'gulnum-luxe' ), __( 'S, M, L and XL', 'gulnum-luxe' ), __( 'with size help on WhatsApp', 'gulnum-luxe' ) ),
		)
	);
	?>
	<section class="gl-trust" aria-labelledby="gl-trust-h">
		<div class="gl-wrap gl-trust-in">
			<p class="gl-trust-pill"><span aria-hidden="true"></span><?php esc_html_e( 'Trusted by Pakistan', 'gulnum-luxe' ); ?></p>
			<h2 id="gl-trust-h" class="gl-trust-h"><?php esc_html_e( 'Style that moves with you', 'gulnum-luxe' ); ?></h2>
			<p class="gl-trust-sub"><?php esc_html_e( 'Women across Pakistan choose Gulnum for comfortable eastern wear, at prices that make sense.', 'gulnum-luxe' ); ?></p>
			<div class="gl-trust-stats">
				<?php foreach ( $stats as $s ) : ?>
					<div class="gl-trust-stat">
						<p class="gl-trust-num"><span class="gl-count" data-to="<?php echo esc_attr( $s[0] ); ?>"><?php echo esc_html( $s[0] ); ?></span><small><?php echo esc_html( $s[1] ); ?></small></p>
						<p class="gl-trust-lbl"><?php echo esc_html( $s[2] ); ?></p>
						<p class="gl-trust-note"><?php echo esc_html( $s[3] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
			<ul class="gl-trust-list">
				<li><?php echo gl_icon( 'check', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Easy 30-day exchange', 'gulnum-luxe' ); ?></li>
				<li><?php echo gl_icon( 'lock', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Secure checkout', 'gulnum-luxe' ); ?></li>
				<li><?php echo gl_icon( 'cash', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Cash on delivery available', 'gulnum-luxe' ); ?></li>
				<li><?php echo gl_icon( 'truck', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Ships across Pakistan', 'gulnum-luxe' ); ?></li>
			</ul>
			<p class="gl-trust-foot"><?php esc_html_e( 'Questions before you order? We reply on WhatsApp.', 'gulnum-luxe' ); ?> <a href="<?php echo esc_url( gl_wa_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( gl( 'phone' ) ); ?></a></p>
		</div>
	</section>
	<?php
}
