<?php
/**
 * Template Name: About Us — Gulnum Story
 *
 * A text page in the style of a brand "About us": intro, about Gulnum, vision,
 * what customers can count on, new arrivals on WhatsApp, purpose, contact.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$contact = get_page_by_path( 'contact-us' );
?>
<main id="main" class="gl-main gl-ab">
	<header class="gl-ab-head">
		<div class="gl-ab-wrap">
			<nav class="gl-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'gulnum-luxe' ); ?>"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'gulnum-luxe' ); ?></a><span class="sep" aria-hidden="true">/</span><?php the_title(); ?></nav>
			<h1 class="gl-ab-title"><?php the_title(); ?></h1>
			<p class="gl-ab-lead"><?php esc_html_e( 'Gulnum is a Pakistani women\'s clothing brand for everyday eastern wear. We design Frocks and Coat Sets that are vibrant, modest and comfortable, and we sell them online to customers in every city of Pakistan. Every piece is chosen for its fabric first, finished with neat stitching and delivered ready to wear, so that dressing well never has to take time.', 'gulnum-luxe' ); ?></p>
		</div>
	</header>

	<div class="gl-ab-wrap gl-ab-body">
		<section class="gl-ab-sec">
			<h2 class="gl-ab-label"><?php esc_html_e( 'About Gulnum', 'gulnum-luxe' ); ?></h2>
			<p><?php esc_html_e( 'Gulnum started with a simple belief: the clothes you reach for every morning should feel as good as the ones you save for special days. We work closely with the people who print, cut and stitch our clothes, and we check every order by hand before it leaves us.', 'gulnum-luxe' ); ?></p>
		</section>

		<section class="gl-ab-sec">
			<h2 class="gl-ab-label"><?php esc_html_e( 'Our Vision', 'gulnum-luxe' ); ?></h2>
			<p><?php esc_html_e( 'We want every woman to find eastern wear that suits her day, her taste and her budget. Our designs take their colours and prints from Pakistani tradition and shape them into cuts that are easy to wear today.', 'gulnum-luxe' ); ?></p>
			<p><?php esc_html_e( 'Comfort comes first. We choose soft, breathable fabrics that stay comfortable through a long day at home, at work or with family, and we keep our fits modest and relaxed.', 'gulnum-luxe' ); ?></p>
			<p><?php esc_html_e( 'Our range is focused on two styles. Our Frocks are flowing, tiered and printed. Our Coat Sets are matching pieces that look put together in minutes. Each new collection adds fresh prints and colours to both.', 'gulnum-luxe' ); ?></p>
			<p><?php esc_html_e( 'Quality is checked at every step, from the first print to the parcel at your door. If something is not right, we make it right.', 'gulnum-luxe' ); ?></p>
		</section>

		<section class="gl-ab-trust" aria-labelledby="gl-ab-trust-h">
			<p class="gl-ab-kicker"><?php esc_html_e( 'Trusted by women across Pakistan', 'gulnum-luxe' ); ?></p>
			<h2 id="gl-ab-trust-h" class="gl-ab-h2"><?php esc_html_e( 'Style that fits your every day', 'gulnum-luxe' ); ?></h2>
			<ul class="gl-ab-list">
				<li><?php echo gl_icon( 'swap', 20 ); // phpcs:ignore ?><?php esc_html_e( 'Easy 30-day size exchange', 'gulnum-luxe' ); ?></li>
				<li><?php echo gl_icon( 'cash', 20 ); // phpcs:ignore ?><?php esc_html_e( 'Cash on delivery available', 'gulnum-luxe' ); ?></li>
				<li><?php echo gl_icon( 'truck', 20 ); // phpcs:ignore ?><?php esc_html_e( 'Ships across Pakistan', 'gulnum-luxe' ); ?></li>
				<li><?php echo gl_icon( 'check', 20 ); // phpcs:ignore ?><?php esc_html_e( 'Every order checked by hand', 'gulnum-luxe' ); ?></li>
				<li><?php echo gl_icon( 'wa', 20 ); // phpcs:ignore ?><?php esc_html_e( 'Help on WhatsApp before and after you order', 'gulnum-luxe' ); ?></li>
			</ul>
		</section>

		<section class="gl-ab-join" aria-labelledby="gl-ab-join-h">
			<h2 id="gl-ab-join-h" class="gl-ab-label"><?php esc_html_e( 'Get the latest styles first', 'gulnum-luxe' ); ?></h2>
			<p><?php esc_html_e( 'Join our WhatsApp list and we will send you new arrivals and sale dates before anyone else.', 'gulnum-luxe' ); ?></p>
			<a class="gl-btn" href="<?php echo esc_url( gl_wa_url( __( 'Hi Gulnum, please add me to your new arrivals list.', 'gulnum-luxe' ) ) ); ?>" target="_blank" rel="noopener"><?php echo gl_icon( 'wa', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Join on WhatsApp', 'gulnum-luxe' ); ?></a>
		</section>

		<section class="gl-ab-sec">
			<h2 class="gl-ab-h2"><?php esc_html_e( 'Our Purpose: Comfort and Confidence for Every Woman', 'gulnum-luxe' ); ?></h2>
			<p><?php esc_html_e( 'We believe that what you wear should make your day easier, not harder. That is why we keep our designs simple to style, our prices fair and our service personal. We are honest about what we sell, we listen to our customers, and we take responsibility for every order. Our goal is to grow with the women who wear Gulnum, one comfortable, confident day at a time.', 'gulnum-luxe' ); ?></p>
		</section>

		<section class="gl-ab-contact" aria-labelledby="gl-ab-contact-h">
			<h2 id="gl-ab-contact-h" class="gl-ab-label"><?php esc_html_e( 'Contact us', 'gulnum-luxe' ); ?></h2>
			<ul>
				<li><strong><?php esc_html_e( 'Email:', 'gulnum-luxe' ); ?></strong> <a href="mailto:<?php echo esc_attr( gl( 'email' ) ); ?>"><?php echo esc_html( gl( 'email' ) ); ?></a></li>
				<li><strong><?php esc_html_e( 'WhatsApp:', 'gulnum-luxe' ); ?></strong> <a href="<?php echo esc_url( gl_wa_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( gl( 'phone' ) ); ?></a></li>
				<?php if ( $contact ) : ?><li><a href="<?php echo esc_url( get_permalink( $contact ) ); ?>"><?php esc_html_e( 'Send us a message', 'gulnum-luxe' ); ?></a></li><?php endif; ?>
			</ul>
		</section>
	</div>
</main>
<?php
get_footer();
