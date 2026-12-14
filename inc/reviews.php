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
