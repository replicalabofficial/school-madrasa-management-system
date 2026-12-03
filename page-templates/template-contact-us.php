<?php
/**
 * Template Name: Contact Us — Atelier Concierge
 *
 * Same template name and path as the previous theme, so the existing Contact page keeps working.
 * Contact details come from Appearance → Customize → Gulnum.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$faqs  = gl_policies();
$faqs  = isset( $faqs['faqs']['sections'] ) ? $faqs['faqs']['sections'] : array();
$pick  = array( 0, 2, 3, 4 ); // size, cash on delivery, delivery time, exchange.
$links = array(
	'returns-exchange' => __( 'Returns & exchange', 'gulnum-luxe' ),
	'shipping-policy'  => __( 'Delivery', 'gulnum-luxe' ),
	'faqs'             => __( 'All FAQs', 'gulnum-luxe' ),
);
?>
<main id="main" class="gl-main gl-contact">
	<section class="gl-contact-hero">
		<img src="<?php echo esc_url( GL_IMG . 'hero_slide_festive_courtyard_1794849787685.jpg' ); ?>" alt="" width="1376" height="768" fetchpriority="high">
		<div class="gl-contact-hero-copy">
			<h1 class="gl-banner-title"><?php the_title(); ?></h1>
			<p><?php esc_html_e( 'Sizing, an order or an exchange: we are here to help.', 'gulnum-luxe' ); ?></p>
		</div>
	</section>

	<section class="gl-wrap gl-contact-cards" aria-label="<?php esc_attr_e( 'Ways to reach us', 'gulnum-luxe' ); ?>">
		<a class="gl-contact-card gl-contact-card-main" href="<?php echo esc_url( gl_wa_url( __( 'Hi Gulnum, I have a question.', 'gulnum-luxe' ) ) ); ?>" target="_blank" rel="noopener">
			<?php echo gl_icon( 'wa', 28 ); // phpcs:ignore ?>
			<span class="gl-cc-h"><?php esc_html_e( 'WhatsApp', 'gulnum-luxe' ); ?></span>
			<span class="gl-cc-v"><?php echo esc_html( gl( 'phone' ) ); ?></span>
			<span class="gl-cc-s"><?php esc_html_e( 'Fastest reply for orders and size help', 'gulnum-luxe' ); ?></span>
			<span class="gl-cc-go"><?php esc_html_e( 'Start chat', 'gulnum-luxe' ); ?></span>
		</a>
		<a class="gl-contact-card" href="mailto:<?php echo esc_attr( gl( 'email' ) ); ?>">
			<?php echo gl_icon( 'mail', 28 ); // phpcs:ignore ?>
			<span class="gl-cc-h"><?php esc_html_e( 'Email', 'gulnum-luxe' ); ?></span>
			<span class="gl-cc-v"><?php echo esc_html( gl( 'email' ) ); ?></span>
			<span class="gl-cc-s"><?php esc_html_e( 'For complaints and order issues', 'gulnum-luxe' ); ?></span>
			<span class="gl-cc-go"><?php esc_html_e( 'Write to us', 'gulnum-luxe' ); ?></span>
		</a>
		<a class="gl-contact-card" href="<?php echo esc_url( gl( 'instagram' ) ); ?>" target="_blank" rel="noopener">
			<?php echo gl_icon( 'insta', 28 ); // phpcs:ignore ?>
			<span class="gl-cc-h"><?php esc_html_e( 'Instagram', 'gulnum-luxe' ); ?></span>
			<span class="gl-cc-v">@gulnumwear</span>
			<span class="gl-cc-s"><?php esc_html_e( 'New styles and behind the scenes', 'gulnum-luxe' ); ?></span>
			<span class="gl-cc-go"><?php esc_html_e( 'Follow us', 'gulnum-luxe' ); ?></span>
		</a>
	</section>

	<section class="gl-section gl-contact-main-wrap">
		<div class="gl-wrap gl-contact-main">
			<div class="gl-contact-side">
				<h2 class="gl-story-h"><?php esc_html_e( 'Send us a message', 'gulnum-luxe' ); ?></h2>
				<p><?php esc_html_e( 'Fill in the form and we will reply by email or phone within one working day.', 'gulnum-luxe' ); ?></p>
				<h3 class="gl-contact-sub"><?php esc_html_e( 'To help us reply faster', 'gulnum-luxe' ); ?></h3>
				<ul class="gl-contact-tips">
					<li><?php esc_html_e( 'Add your order number if you have one', 'gulnum-luxe' ); ?></li>
					<li><?php esc_html_e( 'For size help, tell us your height and usual size', 'gulnum-luxe' ); ?></li>
					<li><?php esc_html_e( 'For an exchange, send photos of the item on WhatsApp', 'gulnum-luxe' ); ?></li>
				</ul>
				<div class="gl-contact-photo"><img src="<?php echo esc_url( GL_IMG . 'frock_beige_hd_1794854283629.jpg' ); ?>" alt="" loading="lazy"></div>
			</div>
			<div class="gl-contact-formbox"><?php gl_contact_form(); ?></div>
		</div>
	</section>

	<?php if ( $faqs ) : ?>
	<section class="gl-section gl-contact-faq" aria-labelledby="gl-cfaq-title">
		<div class="gl-wrap gl-contact-faq-in">
			<div>
				<h2 id="gl-cfaq-title" class="gl-story-h"><?php esc_html_e( 'Quick answers', 'gulnum-luxe' ); ?></h2>
				<p><?php esc_html_e( 'Most questions are answered here. Still unsure? Message us.', 'gulnum-luxe' ); ?></p>
				<ul class="gl-contact-links">
					<?php
					foreach ( $links as $slug => $label ) :
						$pg = get_page_by_path( $slug );
						if ( ! $pg ) {
							continue;
						}
						?>
						<li><a href="<?php echo esc_url( get_permalink( $pg ) ); ?>"><?php echo esc_html( $label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div>
				<?php
				$map = array( '{phone}' => gl( 'phone' ), '{email}' => gl( 'email' ), '{fee}' => gl_money( gl( 'ship_fee' ) ) );
				foreach ( $pick as $i ) :
					if ( empty( $faqs[ $i ] ) ) {
						continue;
					}
					?>
					<details class="gl-faq"><summary><?php echo esc_html( $faqs[ $i ][0] ); ?></summary><p><?php echo esc_html( strtr( $faqs[ $i ][1], $map ) ); ?></p></details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<section class="gl-drops">
		<div class="gl-wrap gl-drops-in">
			<div>
				<h2 class="gl-drops-h"><?php esc_html_e( 'Prefer to chat?', 'gulnum-luxe' ); ?></h2>
				<p><?php esc_html_e( 'Message us on WhatsApp and a real person will help you choose, order or exchange.', 'gulnum-luxe' ); ?></p>
			</div>
			<a class="gl-btn gl-btn-light" href="<?php echo esc_url( gl_wa_url( __( 'Hi Gulnum, I need some help.', 'gulnum-luxe' ) ) ); ?>" target="_blank" rel="noopener"><?php echo gl_icon( 'wa', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Chat on WhatsApp', 'gulnum-luxe' ); ?></a>
		</div>
	</section>
</main>
<?php
get_footer();
