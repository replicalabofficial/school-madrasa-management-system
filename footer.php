<?php
/**
 * Site footer.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$pages = array(
	'shipping-policy'  => __( 'Shipping', 'gulnum-luxe' ),
	'returns-exchange' => __( 'Returns & exchange', 'gulnum-luxe' ),
	'privacy-policy'   => __( 'Privacy', 'gulnum-luxe' ),
	'faqs'             => __( 'FAQs', 'gulnum-luxe' ),
	'contact-us'       => __( 'Contact', 'gulnum-luxe' ),
);
?>
<footer class="gl-footer">
	<div class="gl-footer-pattern" aria-hidden="true"></div>
	<div class="gl-wrap gl-footer-grid">
		<div class="gl-footer-brand">
			<?php gl_logo( 'light' ); ?>
			<p><?php esc_html_e( 'Pakistani frocks, cordsets and everyday pret. Delivered with cash on delivery across Pakistan.', 'gulnum-luxe' ); ?></p>
			<p class="gl-urdu gl-footer-urdu" lang="ur" dir="rtl">گلنم</p>
		</div>
		<div>
			<h2 class="gl-footer-h"><?php esc_html_e( 'Shop', 'gulnum-luxe' ); ?></h2>
			<?php gl_nav( 'footer' ); ?>
		</div>
		<div>
			<h2 class="gl-footer-h"><?php esc_html_e( 'Help', 'gulnum-luxe' ); ?></h2>
			<ul class="gl-menu">
				<?php
				foreach ( $pages as $slug => $label ) {
					$p = get_page_by_path( $slug );
					if ( $p && 'publish' === $p->post_status ) {
						echo '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( $label ) . '</a></li>';
					}
				}
				?>
				<li><a href="<?php echo esc_url( gl_wa_url( __( 'Hi Gulnum, I need help with sizing.', 'gulnum-luxe' ) ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Size help on WhatsApp', 'gulnum-luxe' ); ?></a></li>
			</ul>
		</div>
		<div class="gl-footer-contact">
			<h2 class="gl-footer-h"><?php esc_html_e( 'Talk to us', 'gulnum-luxe' ); ?></h2>
			<a class="gl-footer-phone" href="tel:+<?php echo esc_attr( gl( 'whatsapp' ) ); ?>"><?php echo esc_html( gl( 'phone' ) ); ?></a>
			<p><?php echo esc_html( gl( 'hours' ) ); ?></p>
			<p><a href="mailto:<?php echo esc_attr( gl( 'email' ) ); ?>"><?php echo esc_html( gl( 'email' ) ); ?></a></p>
			<div class="gl-social">
				<?php if ( gl( 'instagram' ) ) : ?><a href="<?php echo esc_url( gl( 'instagram' ) ); ?>" target="_blank" rel="noopener" aria-label="Instagram"><?php echo gl_icon( 'insta', 20 ); // phpcs:ignore ?></a><?php endif; ?>
				<?php if ( gl( 'facebook' ) ) : ?><a href="<?php echo esc_url( gl( 'facebook' ) ); ?>" target="_blank" rel="noopener" aria-label="Facebook"><?php echo gl_icon( 'fb', 20 ); // phpcs:ignore ?></a><?php endif; ?>
				<a href="<?php echo esc_url( gl_wa_url() ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php echo gl_icon( 'wa', 20 ); // phpcs:ignore ?></a>
			</div>
		</div>
	</div>
	<div class="gl-wrap gl-footer-base">
		<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Gulnum. <?php esc_html_e( 'All rights reserved.', 'gulnum-luxe' ); ?></p>
		<p><?php esc_html_e( 'Cash on delivery · Bank transfer', 'gulnum-luxe' ); ?></p>
	</div>
</footer>

<a class="gl-wa-float" href="<?php echo esc_url( gl_wa_url() ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'gulnum-luxe' ); ?>"><?php echo gl_icon( 'wa', 26 ); // phpcs:ignore ?></a>
<?php wp_footer(); ?>
</body>
</html>
