<?php
/**
 * Site footer.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$help = array(
	'contact-us'       => __( 'Contact us', 'gulnum-luxe' ),
	'shipping-policy'  => __( 'Delivery', 'gulnum-luxe' ),
	'returns-exchange' => __( 'Returns & exchange', 'gulnum-luxe' ),
	'faqs'             => __( 'FAQs', 'gulnum-luxe' ),
	'privacy-policy'   => __( 'Privacy policy', 'gulnum-luxe' ),
);
$company = array(
	'about-us' => __( 'About Gulnum', 'gulnum-luxe' ),
);
$link = function ( $slug, $label ) {
	$p = get_page_by_path( $slug );
	if ( $p && 'publish' === $p->post_status ) {
		echo '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( $label ) . '</a></li>';
	}
};
$account_url = gl_account_url();
?>
<footer class="gl-footer">
	<div class="gl-wrap">
		<div class="gl-footer-top">
			<?php gl_logo(); ?>
			<div class="gl-footer-contact">
				<a href="tel:+<?php echo esc_attr( gl( 'whatsapp' ) ); ?>"><?php echo gl_icon( 'phone', 16 ); // phpcs:ignore ?><?php echo esc_html( gl( 'phone' ) ); ?></a>
				<a href="<?php echo esc_url( gl_wa_url() ); ?>" target="_blank" rel="noopener"><?php echo gl_icon( 'wa', 16 ); // phpcs:ignore ?><?php esc_html_e( 'WhatsApp us', 'gulnum-luxe' ); ?></a>
				<a href="mailto:<?php echo esc_attr( gl( 'email' ) ); ?>"><?php echo esc_html( gl( 'email' ) ); ?></a>
			</div>
		</div>
		<div class="gl-footer-grid">
			<div>
				<h2 class="gl-footer-h"><?php esc_html_e( 'Company', 'gulnum-luxe' ); ?></h2>
				<ul class="gl-menu">
					<?php foreach ( $company as $s => $l ) { $link( $s, $l ); } ?>
					<li><a href="<?php echo esc_url( gl_shop_url() ); ?>"><?php esc_html_e( 'Shop all', 'gulnum-luxe' ); ?></a></li>
				</ul>
			</div>
			<div>
				<h2 class="gl-footer-h"><?php esc_html_e( 'Customer support', 'gulnum-luxe' ); ?></h2>
				<ul class="gl-menu">
					<?php foreach ( $help as $s => $l ) { $link( $s, $l ); } ?>
					<li><a href="<?php echo esc_url( $account_url ); ?>"><?php esc_html_e( 'Track my order', 'gulnum-luxe' ); ?></a></li>
				</ul>
			</div>
			<div>
				<h2 class="gl-footer-h"><?php esc_html_e( 'Connect', 'gulnum-luxe' ); ?></h2>
				<ul class="gl-menu">
					<?php if ( gl( 'instagram' ) ) : ?><li><a href="<?php echo esc_url( gl( 'instagram' ) ); ?>" target="_blank" rel="noopener">Instagram</a></li><?php endif; ?>
					<?php if ( gl( 'facebook' ) ) : ?><li><a href="<?php echo esc_url( gl( 'facebook' ) ); ?>" target="_blank" rel="noopener">Facebook</a></li><?php endif; ?>
					<li><a href="<?php echo esc_url( gl_wa_url() ); ?>" target="_blank" rel="noopener">WhatsApp</a></li>
				</ul>
			</div>
			<div class="gl-footer-pay">
				<h2 class="gl-footer-h"><?php esc_html_e( 'We accept', 'gulnum-luxe' ); ?></h2>
				<ul class="gl-paylist">
					<li><?php esc_html_e( 'Cash on delivery', 'gulnum-luxe' ); ?></li>
					<li><?php esc_html_e( 'Bank transfer', 'gulnum-luxe' ); ?></li>
				</ul>
			</div>
		</div>
		<div class="gl-footer-base">
			<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Gulnum. <?php esc_html_e( 'All rights reserved.', 'gulnum-luxe' ); ?></p>
			<p class="gl-credit"><?php esc_html_e( 'Designed & developed by', 'gulnum-luxe' ); ?> <a href="https://replicalab.si" target="_blank" rel="noopener">Replica Lab</a></p>
		</div>
	</div>
</footer>

<a class="gl-wa-float" href="<?php echo esc_url( gl_wa_url() ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'gulnum-luxe' ); ?>"><?php echo gl_icon( 'wa', 26 ); // phpcs:ignore ?></a>
<?php wp_footer(); ?>
</body>
</html>
