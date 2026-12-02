<?php
/**
 * Template Name: Contact Us — Atelier Concierge
 *
 * Same template name and path as the previous theme, so the existing Contact page keeps working.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="gl-main">
	<div class="gl-page-hero"><div class="gl-wrap"><h1 class="gl-h1"><?php the_title(); ?></h1><p><?php esc_html_e( 'Questions about sizing, an order or an exchange? Choose the easiest way to reach us.', 'gulnum-luxe' ); ?></p></div></div>
	<div class="gl-wrap gl-page">
		<div class="gl-contact-cards">
			<a class="gl-contact-card" href="<?php echo esc_url( gl_wa_url() ); ?>" target="_blank" rel="noopener"><?php echo gl_icon( 'wa', 26 ); // phpcs:ignore ?><span class="gl-cc-h"><?php esc_html_e( 'WhatsApp', 'gulnum-luxe' ); ?></span><span><?php echo esc_html( gl( 'phone' ) ); ?></span><span class="gl-cc-s"><?php esc_html_e( 'Fastest reply', 'gulnum-luxe' ); ?></span></a>
			<a class="gl-contact-card" href="tel:+<?php echo esc_attr( gl( 'whatsapp' ) ); ?>"><?php echo gl_icon( 'phone', 26 ); // phpcs:ignore ?><span class="gl-cc-h"><?php esc_html_e( 'Call us', 'gulnum-luxe' ); ?></span><span><?php echo esc_html( gl( 'phone' ) ); ?></span><span class="gl-cc-s"><?php esc_html_e( 'Talk to a real person', 'gulnum-luxe' ); ?></span></a>
			<a class="gl-contact-card" href="mailto:<?php echo esc_attr( gl( 'email' ) ); ?>"><?php echo gl_icon( 'mail', 26 ); // phpcs:ignore ?><span class="gl-cc-h"><?php esc_html_e( 'Email', 'gulnum-luxe' ); ?></span><span><?php echo esc_html( gl( 'email' ) ); ?></span><span class="gl-cc-s"><?php esc_html_e( 'Reply within 1 working day', 'gulnum-luxe' ); ?></span></a>
		</div>
		<div class="gl-contact-main">
			<div class="gl-content">
				<h2 class="gl-h2"><?php esc_html_e( 'Send us a message', 'gulnum-luxe' ); ?></h2>
				<?php
				while ( have_posts() ) :
					the_post();
					if ( '' !== trim( wp_strip_all_tags( get_the_content() ) ) ) {
						the_content();
					} else {
						echo '<p>' . esc_html__( 'Fill in the form and we will reply by email or phone within one working day. For order changes or size help, WhatsApp is the fastest way to reach us.', 'gulnum-luxe' ) . '</p>';
					}
				endwhile;
				?>
			</div>
			<?php gl_contact_form(); ?>
		</div>
	</div>
</main>
<?php
get_footer();
