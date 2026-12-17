<?php
/**
 * Template Name: Contact Us — Atelier Concierge
 *
 * Layout: page title, then "Get in touch with us" form on the left and
 * "Information about us" + "Contact us" details on the right.
 * Contact details come from Appearance → Customize → Gulnum.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="gl-main gl-contact2">
	<header class="gl-c2-head">
		<div class="gl-wrap">
			<nav class="gl-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'gulnum-luxe' ); ?>"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'gulnum-luxe' ); ?></a><span class="sep" aria-hidden="true">/</span><?php the_title(); ?></nav>
			<h1 class="gl-c2-title"><?php the_title(); ?></h1>
		</div>
	</header>

	<section class="gl-section gl-c2">
		<div class="gl-wrap gl-c2-grid">
			<div class="gl-c2-form">
				<h2 class="gl-c2-h"><?php esc_html_e( 'Get in touch with us', 'gulnum-luxe' ); ?></h2>
				<p class="gl-c2-intro"><?php esc_html_e( 'Have a question about sizing, an order or an exchange? Send us a message and our team will reply within one working day.', 'gulnum-luxe' ); ?></p>
				<?php gl_contact_form(); ?>
			</div>

			<aside class="gl-c2-info">
				<div class="gl-c2-block">
					<h2 class="gl-c2-h"><?php esc_html_e( 'Information about us', 'gulnum-luxe' ); ?></h2>
					<p><?php esc_html_e( 'Gulnum is a Pakistani women\'s clothing label for everyday eastern wear. We design printed Frocks and Coat Sets in soft, breathable fabrics, finished with neat stitching and delivered ready to wear.', 'gulnum-luxe' ); ?></p>
					<p><?php esc_html_e( 'Every order is checked by hand before it is packed. If the size is not right, we exchange it within 30 days of delivery.', 'gulnum-luxe' ); ?></p>
				</div>

				<div class="gl-c2-block">
					<h2 class="gl-c2-h"><?php esc_html_e( 'Contact us', 'gulnum-luxe' ); ?></h2>
					<ul class="gl-c2-list">
						<li><?php echo gl_icon( 'wa', 18 ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'WhatsApp:', 'gulnum-luxe' ); ?></strong> <a href="<?php echo esc_url( gl_wa_url( __( 'Hi Gulnum, I have a question.', 'gulnum-luxe' ) ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( gl( 'phone' ) ); ?></a></span></li>
						<li><?php echo gl_icon( 'mail', 18 ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Email support:', 'gulnum-luxe' ); ?></strong> <a href="mailto:<?php echo esc_attr( gl( 'email' ) ); ?>"><?php echo esc_html( gl( 'email' ) ); ?></a></span></li>
						<li><?php echo gl_icon( 'truck', 18 ); // phpcs:ignore ?><span><?php esc_html_e( 'Delivery to every city in Pakistan, with cash on delivery.', 'gulnum-luxe' ); ?></span></li>
						<li><?php echo gl_icon( 'swap', 18 ); // phpcs:ignore ?><span><?php esc_html_e( 'Easy size exchange within 30 days of delivery.', 'gulnum-luxe' ); ?></span></li>
					</ul>
				</div>

				<div class="gl-c2-block">
					<h2 class="gl-c2-h"><?php esc_html_e( 'Follow us', 'gulnum-luxe' ); ?></h2>
					<div class="gl-c2-social">
						<a href="<?php echo esc_url( gl( 'instagram' ) ); ?>" target="_blank" rel="noopener" aria-label="Instagram"><?php echo gl_icon( 'insta', 20 ); // phpcs:ignore ?></a>
						<?php if ( gl( 'facebook' ) ) : ?><a href="<?php echo esc_url( gl( 'facebook' ) ); ?>" target="_blank" rel="noopener" aria-label="Facebook"><?php echo gl_icon( 'fb', 20 ); // phpcs:ignore ?></a><?php endif; ?>
						<a href="<?php echo esc_url( gl_wa_url() ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php echo gl_icon( 'wa', 20 ); // phpcs:ignore ?></a>
					</div>
				</div>
			</aside>
		</div>
	</section>
</main>
<?php
get_footer();
