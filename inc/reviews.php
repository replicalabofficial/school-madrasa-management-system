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

function gl_review_form() {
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
				<p class="gl-span"><label for="gl_rv_item"><?php esc_html_e( 'What did you buy?', 'gulnum-luxe' ); ?></label><input id="gl_rv_item" name="gl_rv_item" type="text" maxlength="80" list="gl-rv-products"></p>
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
