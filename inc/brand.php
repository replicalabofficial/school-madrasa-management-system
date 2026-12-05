<?php
/**
 * Brand settings (Appearance → Customize → Gulnum).
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function gl_defaults() {
	return array(
		'phone'          => '0303 3102207',
		'whatsapp'       => '923033102207',
		'email'          => 'complaint@gulnum.com',
		'hours'          => 'Mon–Sat, 10 AM – 8 PM',
		'instagram'      => 'https://www.instagram.com/gulnumwear/',
		'facebook'       => 'https://www.facebook.com/people/Gulnum/61592781964746/',
		'free_ship'      => 30000,
		'ship_fee'       => 250,
		'hero_title'     => 'The new season edit',
		'hero_text'      => 'Frock sets and coat sets in prints and colours you will wear for years. Cash on delivery anywhere in Pakistan.',
		'story_title'    => 'Printed frock sets and coat sets for every day',
		'story_text'     => 'Every print is picked by our studio, and every piece is checked by hand before it is packed and sent to you. If the size is not right, we exchange it.',
	);
}

function gl( $key ) {
	$d = gl_defaults();
	$v = get_theme_mod( 'gl_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
	// Gulnum's WhatsApp Business number is 0303 3102207; other numbers saved earlier fall back to it.
	$old = array( 'phone' => array( '0322 3841218', '03223841218' ), 'whatsapp' => array( '923223841218' ), 'email' => array( 'gulnum2025@gmail.com' ) );
	if ( isset( $old[ $key ] ) && in_array( trim( (string) $v ), $old[ $key ], true ) ) {
		$v = $d[ $key ];
	}
	if ( 'phone' === $key ) {
		$digits = preg_replace( '/\D+/', '', (string) $v );
		if ( 11 === strlen( $digits ) && '03' === substr( $digits, 0, 2 ) ) {
			$v = substr( $digits, 0, 4 ) . ' ' . substr( $digits, 4 );
		}
	}
	if ( 'whatsapp' === $key ) {
		$v = preg_replace( '/\D+/', '', (string) $v );
	}
	return $v;
}

function gl_wa_url( $text = '' ) {
	$text = $text ? $text : __( 'Hi Gulnum, I have a question about an outfit.', 'gulnum-luxe' );
	return 'https://wa.me/' . gl( 'whatsapp' ) . '?text=' . rawurlencode( $text );
}

function gl_money( $n ) {
	return 'Rs ' . number_format( (float) $n );
}

add_action(
	'customize_register',
	function ( $wp ) {
		$wp->add_section( 'gl_brand', array( 'title' => __( 'Gulnum', 'gulnum-luxe' ), 'priority' => 25 ) );
		$fields = array(
			'phone'       => array( __( 'Phone number', 'gulnum-luxe' ), 'text' ),
			'whatsapp'    => array( __( 'WhatsApp number with country code (923…)', 'gulnum-luxe' ), 'text' ),
			'email'       => array( __( 'Email', 'gulnum-luxe' ), 'text' ),
			'hours'       => array( __( 'Opening hours', 'gulnum-luxe' ), 'text' ),
			'instagram'   => array( __( 'Instagram link', 'gulnum-luxe' ), 'url' ),
			'facebook'    => array( __( 'Facebook link', 'gulnum-luxe' ), 'url' ),
			'free_ship'   => array( __( 'Free shipping above (Rs)', 'gulnum-luxe' ), 'number' ),
			'ship_fee'    => array( __( 'Shipping fee (Rs)', 'gulnum-luxe' ), 'number' ),
			'hero_title'  => array( __( 'Homepage headline', 'gulnum-luxe' ), 'text' ),
			'hero_text'   => array( __( 'Homepage intro text', 'gulnum-luxe' ), 'textarea' ),
			'story_title' => array( __( 'Story headline', 'gulnum-luxe' ), 'text' ),
			'story_text'  => array( __( 'Story text', 'gulnum-luxe' ), 'textarea' ),
		);
		$d = gl_defaults();
		foreach ( $fields as $k => $f ) {
			$wp->add_setting(
				'gl_' . $k,
				array(
					'default'           => $d[ $k ],
					'sanitize_callback' => 'url' === $f[1] ? 'esc_url_raw' : ( 'textarea' === $f[1] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
				)
			);
			$wp->add_control( 'gl_' . $k, array( 'label' => $f[0], 'section' => 'gl_brand', 'type' => $f[1] ) );
		}
		foreach ( array( 1, 2, 3 ) as $i ) {
			$wp->add_setting( 'gl_hero_img_' . $i, array( 'sanitize_callback' => 'absint' ) );
			$wp->add_control(
				new WP_Customize_Media_Control(
					$wp,
					'gl_hero_img_' . $i,
					array( 'label' => sprintf( __( 'Homepage photo %d', 'gulnum-luxe' ), $i ), 'section' => 'gl_brand', 'mime_type' => 'image' )
				)
			);
		}
	}
);

function gl_hero_images() {
	$out = array();
	foreach ( array( 1, 2, 3 ) as $i ) {
		$id  = absint( get_theme_mod( 'gl_hero_img_' . $i ) );
		$url = $id ? wp_get_attachment_image_url( $id, 'large' ) : '';
		$files = array( 1 => 'hero_pakistani_couture_1794830485318.jpg', 2 => 'hero_slide_festive_courtyard_1794849787685.jpg', 3 => 'hero_slide_cordset_archway_1794849787829.jpg' );
		$out[] = $url ? $url : GL_IMG . $files[ $i ];
	}
	return $out;
}

/**
 * The Click to Chat plugin's floating WhatsApp button opens Gulnum's WhatsApp
 * Business number, the same one used everywhere else on the site.
 */
function gl_ctc_number( $opts ) {
	if ( is_array( $opts ) ) {
		$opts['number'] = gl( 'whatsapp' );
	}
	return $opts;
}
add_filter( 'option_ht_ctc_chat_options', 'gl_ctc_number', 99 );
