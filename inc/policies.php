<?php
/**
 * Store policies (shipping, returns & exchange, privacy, FAQs), carried over from the previous
 * Gulnum theme. Shown on pages with these slugs when the page itself has no text, and on the
 * page templates. {phone} {email} {hours} {fee} {free} are filled from Customize → Gulnum.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function gl_policies() {
	$p = array(
		'shipping-policy' => array(
			'title'    => 'Shipping Policy',
			'summary'  => 'Reliable nationwide dispatch across Pakistan with insured courier delivery and Cash on Delivery support.',
			'sections' => array(
				array( 'Domestic Delivery Timelines', 'Orders placed before 2:00 PM PKT are dispatched the same business day. Delivery takes 2–3 working days in major cities and 3–5 working days nationwide.' ),
				array( 'Shipping Rates', 'Standard nationwide shipping is {fee}. Orders totaling {free} or more qualify automatically for complimentary doorstep delivery.' ),
				array( 'Cash on Delivery', 'Cash on Delivery (COD) is available on all orders across Pakistan. Please keep the exact amount ready for the rider.' ),
				array( 'Order Confirmation & Tracking', 'After you place an order, our team may call or WhatsApp you to confirm it before dispatch. Once shipped, you will receive your courier tracking details. For any delivery question, message us on WhatsApp at {phone} ({hours}).' ),
				array( 'Incorrect Address or Failed Delivery', 'Please make sure your address and phone number are complete and correct. If the courier cannot reach you, we will contact you to arrange delivery again.' ),
			),
		),
		'returns-exchange' => array(
			'title'    => 'Return & Exchange Policy',
			'summary'  => 'We strive to provide you with a seamless shopping experience every time you shop with us. However, if you are not 100% satisfied with your purchase, we have made the exchange process easy for you.',
			'sections' => array(
				array( 'Exchange Policy', 'All products purchased from www.gulnum.com can be exchanged within 30 days of the delivery date. Customers must notify us of their exchange request within 3 days of delivery by filling out the exchange request form. Customers must provide the original sales invoice slip. Items must be returned in their original packaging or box, unworn, unwashed, undamaged, and unaltered, with all brand and product labels/tags attached. The return and exchange policy does not apply to discounted products.' ),
				array( 'Order Cancellation', 'Customers may cancel their orders at any time before the order has been processed. Gulnum reserves the right to cancel orders for reasons including: items being out of stock, pricing errors, products found defective during quality control, or credit/debit card payment being declined by the issuing financial institution.' ),
				array( 'Customer Support', 'For further assistance regarding returns, exchanges, or order cancellations, customers can contact us through Email: {email} or WhatsApp: {phone}.' ),
			),
		),
		'privacy-policy' => array(
			'title'    => 'Privacy Policy',
			'summary'  => 'Your personal and delivery information is safeguarded exclusively for order fulfillment and requested studio updates.',
			'sections' => array(
				array( 'Information Usage', 'Contact details, shipping addresses, and phone numbers are used solely to process your orders and coordinate courier delivery.' ),
				array( 'What We Collect', 'When you place an order, contact us or leave a review, we collect your name, phone number, email address, delivery address and order details. Reviews may also include your city, Instagram handle and a photo if you choose to share them.' ),
				array( 'Who We Share It With', 'We share your delivery details only with our courier partners to deliver your order, and with payment providers when you pay online. We never sell or rent your personal information to anyone.' ),
				array( 'Cookies', 'Our website uses essential cookies to keep your shopping cart and account working. We may also use basic analytics to understand how visitors use the site so we can improve it.' ),
				array( 'Newsletter & Messages', 'If you join our newsletter, we will send you updates about new collections. You can unsubscribe at any time by replying to any message or contacting us.' ),
				array( 'Your Choices', 'You can ask us to view, correct or delete your personal information at any time. Email {email} or WhatsApp {phone}.' ),
			),
		),
		'faqs' => array(
			'title'    => 'Frequently Asked Questions',
			'summary'  => 'Answers to common questions regarding garment sizing, fabric care, shipping, and online orders.',
			'sections' => array(
				array( 'How do I choose the right size?', 'Our frock sets and coat sets are tailored in S (Small), M (Medium), L (Large), and XL (Extra Large). Each product page includes fabric details and an interactive Size Guide with garment measurements in inches.' ),
				array( 'How does shipping and delivery work?', 'Standard nationwide shipping is {fee} across Pakistan, with complimentary doorstep delivery automatically applied on orders totaling {free} or more.' ),
				array( 'Do you offer Cash on Delivery?', 'Yes. Cash on Delivery is available on all orders across Pakistan.' ),
				array( 'How long does delivery take?', 'Delivery usually takes 2–3 working days in major cities and 3–5 working days in other areas of Pakistan.' ),
				array( 'Can I exchange my order?', 'Yes. Unworn, unwashed items with all tags attached can be exchanged within 30 days of delivery. Please tell us within 3 days of delivery. Discounted items cannot be exchanged. See our Returns & Exchange policy for details.' ),
				array( 'How can I contact you?', 'WhatsApp us at {phone} or email {email}. We usually reply within a few hours.' ),
			),
		),
	);
	$map = array( '{phone}' => gl( 'phone' ), '{email}' => gl( 'email' ), '{hours}' => gl( 'hours' ), '{fee}' => gl_money( gl( 'ship_fee' ) ), '{free}' => gl_money( gl( 'free_ship' ) ) );
	array_walk_recursive( $p, function ( &$v ) use ( $map ) { $v = strtr( $v, $map ); } );
	return $p;
}

function gl_render_policy( $slug ) {
	$all = gl_policies();
	if ( empty( $all[ $slug ] ) ) {
		return '';
	}
	$p   = $all[ $slug ];
	$out = '<p class="gl-policy-lead">' . esc_html( $p['summary'] ) . '</p>';
	foreach ( $p['sections'] as $s ) {
		$out .= ( 'faqs' === $slug ) ? '<details class="gl-faq"><summary>' . esc_html( $s[0] ) . '</summary><p>' . esc_html( $s[1] ) . '</p></details>' : '<h2>' . esc_html( $s[0] ) . '</h2><p>' . esc_html( $s[1] ) . '</p>';
	}
	return $out;
}

/**
 * Empty policy pages get the policy text, so they are never blank.
 */
add_filter(
	'the_content',
	function ( $content ) {
		if ( is_admin() || ! is_page() || ! in_the_loop() || '' !== trim( wp_strip_all_tags( (string) $content ) ) ) {
			return $content;
		}
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		$alias = array( 'returns-and-exchange-policy' => 'returns-exchange', 'shipping' => 'shipping-policy', 'privacy' => 'privacy-policy', 'faq' => 'faqs' );
		if ( isset( $alias[ $slug ] ) ) {
			$slug = $alias[ $slug ];
		}
		$html = gl_render_policy( $slug );
		return $html ? $html : $content;
	},
	9
);
