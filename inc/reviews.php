<?php
/**
 * Customer reviews: keeps the "gulnum_review" post type from the previous theme so existing
 * reviews stay editable in WP Admin and show on the homepage.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'init',
	function () {
		if ( post_type_exists( 'gulnum_review' ) ) {
			return;
		}
		register_post_type(
			'gulnum_review',
			array(
				'labels'       => array(
					'name'          => __( 'Reviews', 'gulnum-luxe' ),
					'singular_name' => __( 'Review', 'gulnum-luxe' ),
					'add_new_item'  => __( 'Add review', 'gulnum-luxe' ),
				),
				'public'       => false,
				'show_ui'      => true,
				'menu_icon'    => 'dashicons-star-filled',
				'supports'     => array( 'title', 'editor', 'thumbnail' ),
				'show_in_rest' => false,
			)
		);
	}
);

add_action(
	'add_meta_boxes',
	function () {
		add_meta_box(
			'gl_review',
			__( 'Review details', 'gulnum-luxe' ),
			function ( $post ) {
				wp_nonce_field( 'gl_review', 'gl_review_nonce' );
				$r = (int) get_post_meta( $post->ID, '_gulnum_review_rating', true );
				$c = get_post_meta( $post->ID, '_gulnum_review_city', true );
				$i = get_post_meta( $post->ID, '_gulnum_review_item', true );
				echo '<p><label>' . esc_html__( 'Stars (1–5)', 'gulnum-luxe' ) . '<br><input type="number" min="1" max="5" name="gl_rating" value="' . esc_attr( $r ? $r : 5 ) . '"></label></p>';
				echo '<p><label>' . esc_html__( 'City', 'gulnum-luxe' ) . '<br><input type="text" name="gl_city" value="' . esc_attr( $c ) . '"></label></p>';
				echo '<p><label>' . esc_html__( 'What they bought', 'gulnum-luxe' ) . '<br><input type="text" name="gl_item" value="' . esc_attr( $i ) . '"></label></p>';
				echo '<p class="description">' . esc_html__( 'Title = customer name. Main text = the review. Publish to show it on the homepage.', 'gulnum-luxe' ) . '</p>';
			},
			'gulnum_review',
			'side'
		);
	}
);

add_action(
	'save_post_gulnum_review',
	function ( $post_id ) {
		if ( ! isset( $_POST['gl_review_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gl_review_nonce'] ) ), 'gl_review' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		update_post_meta( $post_id, '_gulnum_review_rating', max( 1, min( 5, absint( $_POST['gl_rating'] ?? 5 ) ) ) );
		update_post_meta( $post_id, '_gulnum_review_city', sanitize_text_field( wp_unslash( $_POST['gl_city'] ?? '' ) ) );
		update_post_meta( $post_id, '_gulnum_review_item', sanitize_text_field( wp_unslash( $_POST['gl_item'] ?? '' ) ) );
	}
);

function gl_get_reviews( $limit = 6 ) {
	$posts = get_posts(
		array(
			'post_type'      => 'gulnum_review',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
	$out = array();
	foreach ( $posts as $p ) {
		$text = trim( wp_strip_all_tags( $p->post_content ) );
		if ( '' === $text ) {
			continue;
		}
		$out[] = array(
			'name'   => get_the_title( $p ),
			'text'   => $text,
			'rating' => max( 1, min( 5, (int) get_post_meta( $p->ID, '_gulnum_review_rating', true ) ?: 5 ) ),
			'city'   => get_post_meta( $p->ID, '_gulnum_review_city', true ),
			'item'   => get_post_meta( $p->ID, '_gulnum_review_item', true ),
		);
	}
	// Also use approved product reviews that customers leave on product pages.
	if ( count( $out ) < $limit && function_exists( 'wc_get_product' ) ) {
		$cs = get_comments( array( 'post_type' => 'product', 'status' => 'approve', 'type' => 'review', 'number' => $limit - count( $out ) ) );
		foreach ( $cs as $c ) {
			$text = trim( wp_strip_all_tags( $c->comment_content ) );
			if ( '' === $text ) {
				continue;
			}
			$r     = (int) get_comment_meta( $c->comment_ID, 'rating', true );
			$out[] = array(
				'name'   => $c->comment_author,
				'text'   => $text,
				'rating' => $r ? max( 1, min( 5, $r ) ) : 5,
				'city'   => '',
				'item'   => get_the_title( $c->comment_post_ID ),
			);
		}
	}
	return $out;
}

/* ---------- Reviews written by customers on the homepage ---------- */

/**
 * Saves a review sent from the homepage form and shows it on the site straight away.
 * Spam guards: nonce, hidden honeypot field, one review per minute per visitor, no links.
 * The client can edit or delete any review in WP Admin → Reviews.
 */
function gl_review_submit() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'gl_review', $back );
	$go   = function ( $state ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'gl_review', $state, $back ) . '#gl-reviews-title' );
		exit;
	};
	if ( ! isset( $_POST['gl_rv_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gl_rv_nonce'] ) ), 'gl_review_form' ) ) {
		$go( 'error' );
	}
	if ( ! empty( $_POST['gl_rv_site'] ) ) { // honeypot
		$go( 'thanks' );
	}
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'gl_rv_' . md5( $ip );
	if ( $ip && get_transient( $key ) ) {
		$go( 'wait' );
	}
	$name   = sanitize_text_field( wp_unslash( $_POST['gl_rv_name'] ?? '' ) );
	$city   = sanitize_text_field( wp_unslash( $_POST['gl_rv_city'] ?? '' ) );
	$item   = sanitize_text_field( wp_unslash( $_POST['gl_rv_item'] ?? '' ) );
	$text   = sanitize_textarea_field( wp_unslash( $_POST['gl_rv_text'] ?? '' ) );
	$rating = max( 1, min( 5, absint( $_POST['gl_rv_rating'] ?? 5 ) ) );
	$len    = function ( $s ) { return function_exists( 'mb_strlen' ) ? mb_strlen( $s ) : strlen( $s ); };
	if ( $len( $name ) < 2 || $len( $name ) > 40 || $len( $text ) < 10 || $len( $text ) > 600 || $len( $city ) > 40 || $len( $item ) > 80 ) {
		$go( 'missing' );
	}
	if ( preg_match( '#(https?://|www\.|\.com\b|\.pk\b|<|>)#i', $name . ' ' . $text . ' ' . $city . ' ' . $item ) ) {
		$go( 'links' );
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'gulnum_review',
			'post_status'  => 'publish',
			'post_title'   => $name,
			'post_content' => $text,
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		$go( 'error' );
	}
	update_post_meta( $id, '_gulnum_review_rating', $rating );
	update_post_meta( $id, '_gulnum_review_city', $city );
	update_post_meta( $id, '_gulnum_review_item', $item );
	update_post_meta( $id, '_gulnum_review_source', 'website' );
	if ( $ip ) {
		set_transient( $key, 1, MINUTE_IN_SECONDS );
	}
	// Show it right away: clear the page cache.
	do_action( 'litespeed_purge_all' );
	if ( function_exists( 'gl' ) && is_email( gl( 'email' ) ) ) {
		wp_mail( gl( 'email' ), sprintf( 'New review from %s (gulnum.com)', $name ), sprintf( "%s stars\n%s%s\n\n%s\n\nEdit or delete: %s", $rating, $city ? $city . "\n" : '', $item, $text, admin_url( 'post.php?post=' . $id . '&action=edit' ) ) );
	}
	$go( 'thanks' );
}
add_action( 'admin_post_gl_review', 'gl_review_submit' );
add_action( 'admin_post_nopriv_gl_review', 'gl_review_submit' );

function gl_review_form( $item = '' ) {
	$state = isset( $_GET['gl_review'] ) ? sanitize_key( wp_unslash( $_GET['gl_review'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$msgs  = array(
		'thanks'  => array( 'ok', __( 'Thank you! Your review is now on the site.', 'gulnum-luxe' ) ),
		'missing' => array( 'err', __( 'Please add your name and a review of at least a few words.', 'gulnum-luxe' ) ),
		'links'   => array( 'err', __( 'Please write your review without links or website addresses.', 'gulnum-luxe' ) ),
		'wait'    => array( 'err', __( 'You just sent a review. Please wait a minute before sending another.', 'gulnum-luxe' ) ),
		'error'   => array( 'err', __( 'Something went wrong. Please try again.', 'gulnum-luxe' ) ),
	);
	$open = $state && 'thanks' !== $state;
	?>
	<?php if ( isset( $msgs[ $state ] ) ) : ?>
		<p class="gl-rv-note is-<?php echo esc_attr( $msgs[ $state ][0] ); ?>" role="status"><?php echo esc_html( $msgs[ $state ][1] ); ?></p>
	<?php endif; ?>
	<details class="gl-rv-box"<?php echo $open ? ' open' : ''; ?>>
		<summary class="gl-btn"><?php esc_html_e( 'Write a review', 'gulnum-luxe' ); ?></summary>
		<form class="gl-form gl-rv-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="gl_review">
			<?php wp_nonce_field( 'gl_review_form', 'gl_rv_nonce' ); ?>
			<p class="gl-hp" aria-hidden="true"><label>Website<input type="text" name="gl_rv_site" tabindex="-1" autocomplete="off"></label></p>
			<fieldset class="gl-rv-stars">
				<legend><?php esc_html_e( 'Your rating', 'gulnum-luxe' ); ?></legend>
				<div class="gl-rv-stars-in">
					<?php for ( $i = 5; $i >= 1; $i-- ) : ?>
						<input type="radio" id="gl-rv-<?php echo (int) $i; ?>" name="gl_rv_rating" value="<?php echo (int) $i; ?>"<?php checked( 5, $i ); ?>>
						<label for="gl-rv-<?php echo (int) $i; ?>" title="<?php echo esc_attr( sprintf( _n( '%d star', '%d stars', $i, 'gulnum-luxe' ), $i ) ); ?>">★</label>
					<?php endfor; ?>
				</div>
			</fieldset>
			<div class="gl-form-grid">
				<p><label for="gl_rv_name"><?php esc_html_e( 'Your name', 'gulnum-luxe' ); ?> *</label><input id="gl_rv_name" name="gl_rv_name" type="text" required maxlength="40" autocomplete="name"></p>
				<p><label for="gl_rv_city"><?php esc_html_e( 'City', 'gulnum-luxe' ); ?></label><input id="gl_rv_city" name="gl_rv_city" type="text" maxlength="40" placeholder="<?php esc_attr_e( 'Karachi, Lahore…', 'gulnum-luxe' ); ?>"></p>
				<p class="gl-span"><label for="gl_rv_item"><?php esc_html_e( 'What did you buy?', 'gulnum-luxe' ); ?></label><input id="gl_rv_item" name="gl_rv_item" type="text" maxlength="80" list="gl-rv-products" value="<?php echo esc_attr( $item ); ?>"></p>
				<p class="gl-span"><label for="gl_rv_text"><?php esc_html_e( 'Your review', 'gulnum-luxe' ); ?> *</label><textarea id="gl_rv_text" name="gl_rv_text" rows="4" required minlength="10" maxlength="600"></textarea></p>
			</div>
			<?php
			if ( function_exists( 'wc_get_products' ) ) {
				$names = wc_get_products( array( 'status' => 'publish', 'limit' => 30, 'return' => 'objects' ) );
				echo '<datalist id="gl-rv-products">';
				foreach ( $names as $pr ) {
					echo '<option value="' . esc_attr( $pr->get_name() ) . '">';
				}
				echo '</datalist>';
			}
			?>
			<button type="submit" class="gl-btn"><?php esc_html_e( 'Post review', 'gulnum-luxe' ); ?></button>
		</form>
	</details>
	<?php
}


/**
 * Customer Voice block: reviews wall plus "Write a review" form. Used on the homepage
 * and on every product page, so there is one review system for the whole site.
 */
function gl_customer_voice( $item = '' ) {
	$reviews = gl_get_reviews( 20 );
	?>
	<section class="gl-section gl-reviews" aria-labelledby="gl-reviews-title">
		<div class="gl-wrap">
			<div class="gl-sec-head">
				<h2 id="gl-reviews-title" class="gl-title"><?php esc_html_e( 'Customer Voice', 'gulnum-luxe' ); ?></h2>
				<p class="gl-sec-sub"><?php esc_html_e( 'Customer Reviews', 'gulnum-luxe' ); ?></p>
			</div>
			<?php if ( $reviews ) : ?>
				<?php $roll = count( $reviews ) > 3; ?>
				<div class="gl-rv-wall<?php echo $roll ? ' is-roll' : ''; ?>">
					<div class="gl-rv-track">
						<?php for ( $k = 0; $k < ( $roll ? 2 : 1 ); $k++ ) : ?>
							<?php foreach ( $reviews as $r ) : ?>
								<figure class="gl-review"<?php echo $k ? ' aria-hidden="true"' : ''; ?>>
									<?php echo gl_stars( $r['rating'] ); // phpcs:ignore ?>
									<blockquote><p><?php echo esc_html( wp_trim_words( $r['text'], 40 ) ); ?></p></blockquote>
									<figcaption><strong><?php echo esc_html( $r['name'] ); ?></strong><?php if ( $r['city'] ) : ?>, <?php echo esc_html( $r['city'] ); ?><?php endif; ?><?php if ( ! empty( $r['item'] ) ) : ?><span class="gl-review-item"><?php echo esc_html( $r['item'] ); ?></span><?php endif; ?></figcaption>
								</figure>
							<?php endforeach; ?>
						<?php endfor; ?>
					</div>
				</div>
			<?php else : ?>
				<p class="gl-reviews-empty-text"><?php esc_html_e( 'Bought from Gulnum? Be the first to share how you liked it.', 'gulnum-luxe' ); ?></p>
			<?php endif; ?>
			<div class="gl-rv-write"><?php gl_review_form( $item ); ?></div>
		</div>
	</section>
	<?php
}

/* ---------- WP Admin → Reviews: show / hide each review ---------- */
add_filter(
	'manage_gulnum_review_posts_columns',
	function ( $c ) {
		$new = array();
		foreach ( $c as $k => $v ) {
			$new[ $k ] = $v;
			if ( 'title' === $k ) {
				$new['gl_vis']   = __( 'On website', 'gulnum-luxe' );
				$new['gl_stars'] = __( 'Stars', 'gulnum-luxe' );
				$new['gl_item']  = __( 'Bought', 'gulnum-luxe' );
			}
		}
		return $new;
	}
);
add_action(
	'manage_gulnum_review_posts_custom_column',
	function ( $col, $id ) {
		if ( 'gl_vis' === $col ) {
			$on  = 'publish' === get_post_status( $id );
			$url = wp_nonce_url( admin_url( 'admin-post.php?action=gl_review_toggle&id=' . $id ), 'gl_rv_toggle_' . $id );
			echo $on ? '<strong style="color:#1d7a3a">' . esc_html__( 'Shown', 'gulnum-luxe' ) . '</strong>' : '<strong style="color:#a33">' . esc_html__( 'Hidden', 'gulnum-luxe' ) . '</strong>';
			echo '<br><a class="button button-small" style="margin-top:4px" href="' . esc_url( $url ) . '">' . ( $on ? esc_html__( 'Hide', 'gulnum-luxe' ) : esc_html__( 'Show', 'gulnum-luxe' ) ) . '</a>';
		} elseif ( 'gl_stars' === $col ) {
			$r = (int) get_post_meta( $id, '_gulnum_review_rating', true );
			echo esc_html( str_repeat( '★', max( 1, min( 5, $r ? $r : 5 ) ) ) );
		} elseif ( 'gl_item' === $col ) {
			echo esc_html( get_post_meta( $id, '_gulnum_review_item', true ) );
			$c = get_post_meta( $id, '_gulnum_review_city', true );
			echo $c ? '<br><span style="color:#777">' . esc_html( $c ) . '</span>' : '';
		}
	},
	10,
	2
);
function gl_review_set_visible( $id, $show ) {
	if ( 'gulnum_review' !== get_post_type( $id ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	wp_update_post( array( 'ID' => $id, 'post_status' => $show ? 'publish' : 'draft' ) );
}
add_action(
	'admin_post_gl_review_toggle',
	function () {
		$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
		check_admin_referer( 'gl_rv_toggle_' . $id );
		gl_review_set_visible( $id, 'publish' !== get_post_status( $id ) );
		do_action( 'litespeed_purge_all' );
		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url( 'edit.php?post_type=gulnum_review' ) );
		exit;
	}
);
add_filter(
	'bulk_actions-edit-gulnum_review',
	function ( $a ) {
		$a['gl_show'] = __( 'Show on website', 'gulnum-luxe' );
		$a['gl_hide'] = __( 'Hide from website', 'gulnum-luxe' );
		return $a;
	}
);
add_filter(
	'handle_bulk_actions-edit-gulnum_review',
	function ( $to, $action, $ids ) {
		if ( in_array( $action, array( 'gl_show', 'gl_hide' ), true ) ) {
			foreach ( $ids as $id ) {
				gl_review_set_visible( (int) $id, 'gl_show' === $action );
			}
			do_action( 'litespeed_purge_all' );
		}
		return $to;
	},
	10,
	3
);
// Purge the page cache whenever a review is changed in WP Admin, so the site updates at once.
add_action( 'save_post_gulnum_review', function () { do_action( 'litespeed_purge_all' ); }, 99 );
add_action( 'trashed_post', function ( $id ) { if ( 'gulnum_review' === get_post_type( $id ) ) { do_action( 'litespeed_purge_all' ); } } );
