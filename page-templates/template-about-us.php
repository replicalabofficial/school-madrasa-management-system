<?php
/**
 * Template Name: About Us — Gulnum Story
 *
 * The text in the intro comes from the page editor in WP Admin, so the client can change it.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$shop    = gl_shop_url();
$contact = get_page_by_path( 'contact-us' );
?>
<main id="main" class="gl-main gl-about">
	<section class="gl-about-hero">
		<img src="<?php echo esc_url( GL_IMG . 'hero_slide_cordset_archway_1794849787829.jpg' ); ?>" alt="" width="1376" height="768" fetchpriority="high">
		<div class="gl-about-hero-copy">
			<h1 class="gl-banner-title"><?php the_title(); ?></h1>
			<p class="gl-about-hero-sub"><?php esc_html_e( 'Everyday frocks and cordsets, designed and stitched in Pakistan.', 'gulnum-luxe' ); ?></p>
		</div>
	</section>

	<section class="gl-section gl-about-intro">
		<div class="gl-wrap gl-about-intro-in">
			<p class="gl-about-lead"><?php esc_html_e( 'Gulnum began with a simple idea: clothes you reach for every morning should feel as good as the ones you save for special days.', 'gulnum-luxe' ); ?></p>
			<div class="gl-content gl-about-text">
				<?php
				while ( have_posts() ) :
					the_post();
					if ( '' !== trim( wp_strip_all_tags( get_the_content() ) ) ) {
						the_content();
					} else {
						echo '<p>' . esc_html__( 'We design printed frocks and coordinated sets for women who want to look put together without the fuss. Each style is chosen for its fabric first: soft, breathable and comfortable through a long day.', 'gulnum-luxe' ) . '</p>';
						echo '<p>' . esc_html__( 'Every piece arrives fully stitched and ready to wear. If the size is not right, we exchange it. If you are unsure, message us on WhatsApp and we will help you choose before you order.', 'gulnum-luxe' ) . '</p>';
					}
				endwhile;
				?>
			</div>
		</div>
	</section>

	<section class="gl-about-mosaic" aria-hidden="true">
		<img src="<?php echo esc_url( GL_IMG . 'frock_earthtone_hd_1794854282369.jpg' ); ?>" alt="" loading="lazy">
		<img src="<?php echo esc_url( GL_IMG . 'hero_slide_festive_courtyard_1794849787685.jpg' ); ?>" alt="" loading="lazy">
		<img src="<?php echo esc_url( GL_IMG . 'product_olive_coat_set_1794830487495.jpg' ); ?>" alt="" loading="lazy">
	</section>

	<section class="gl-section gl-process" aria-labelledby="gl-process-title">
		<div class="gl-wrap">
			<div class="gl-process-head">
				<h2 id="gl-process-title" class="gl-story-h"><?php esc_html_e( 'How a Gulnum piece comes together', 'gulnum-luxe' ); ?></h2>
				<p><?php esc_html_e( 'From the first print to the parcel at your door, every step is handled with care.', 'gulnum-luxe' ); ?></p>
			</div>
			<ol class="gl-process-list">
				<?php
				$steps = array(
					array( __( 'Choosing the print', 'gulnum-luxe' ), __( 'We pick colours and prints that work for daily wear and still feel special.', 'gulnum-luxe' ), 'frock_mustard_hd_1794854282136.jpg' ),
					array( __( 'Selecting the fabric', 'gulnum-luxe' ), __( 'Soft, breathable fabrics that are comfortable in every season.', 'gulnum-luxe' ), 'frock_beige_hd_1794854283629.jpg' ),
					array( __( 'Cutting and stitching', 'gulnum-luxe' ), __( 'Cut for an easy fit and finished with neat seams, ready to wear.', 'gulnum-luxe' ), 'frock_magenta_hd_1794854283744.jpg' ),
					array( __( 'Checked and packed', 'gulnum-luxe' ), __( 'Each order is checked, folded and sent to you anywhere in Pakistan.', 'gulnum-luxe' ), 'product_maroon_frock_1794830486385.jpg' ),
				);
				foreach ( $steps as $i => $st ) :
					?>
					<li class="gl-step">
						<span class="gl-step-img"><img src="<?php echo esc_url( GL_IMG . $st[2] ); ?>" alt="" loading="lazy"></span>
						<span class="gl-step-n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
						<h3><?php echo esc_html( $st[0] ); ?></h3>
						<p><?php echo esc_html( $st[1] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>

	<section class="gl-section gl-values" aria-labelledby="gl-values-title">
		<div class="gl-wrap gl-values-in">
			<div class="gl-values-media"><img src="<?php echo esc_url( GL_IMG . 'product_pearl_arrival_1794830488187.jpg' ); ?>" alt="" loading="lazy"></div>
			<div class="gl-values-copy">
				<h2 id="gl-values-title" class="gl-story-h"><?php esc_html_e( 'What we promise you', 'gulnum-luxe' ); ?></h2>
				<dl class="gl-values-list">
					<div><dt><?php esc_html_e( 'Honest pictures', 'gulnum-luxe' ); ?></dt><dd><?php esc_html_e( 'What you see on the site is what arrives. If something looks different, tell us and we will make it right.', 'gulnum-luxe' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Fair prices', 'gulnum-luxe' ); ?></dt><dd><?php esc_html_e( 'Good fabric and neat stitching at a price you can buy again and again.', 'gulnum-luxe' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Real people to talk to', 'gulnum-luxe' ); ?></dt><dd><?php echo esc_html( sprintf( __( 'Call or WhatsApp us on %s and a real person will help you.', 'gulnum-luxe' ), gl( 'phone' ) ) ); ?></dd></div>
				</dl>
			</div>
		</div>
	</section>

	<section class="gl-services" aria-label="<?php esc_attr_e( 'Why shop with us', 'gulnum-luxe' ); ?>">
		<div class="gl-wrap gl-services-in">
			<div><?php echo gl_icon( 'truck', 30 ); // phpcs:ignore ?><h3><?php esc_html_e( 'Nationwide delivery', 'gulnum-luxe' ); ?></h3><p><?php esc_html_e( 'To every city in Pakistan', 'gulnum-luxe' ); ?></p></div>
			<div><?php echo gl_icon( 'cash', 30 ); // phpcs:ignore ?><h3><?php esc_html_e( 'Cash on delivery', 'gulnum-luxe' ); ?></h3><p><?php esc_html_e( 'Pay when your order arrives', 'gulnum-luxe' ); ?></p></div>
			<div><?php echo gl_icon( 'swap', 30 ); // phpcs:ignore ?><h3><?php esc_html_e( 'Easy size exchange', 'gulnum-luxe' ); ?></h3><p><?php esc_html_e( 'Within 30 days of delivery', 'gulnum-luxe' ); ?></p></div>
			<div><?php echo gl_icon( 'wa', 30 ); // phpcs:ignore ?><h3><?php esc_html_e( 'Help on WhatsApp', 'gulnum-luxe' ); ?></h3><p><?php esc_html_e( 'Size and order help, quick replies', 'gulnum-luxe' ); ?></p></div>
		</div>
	</section>

	<section class="gl-about-cta-band">
		<img src="<?php echo esc_url( GL_IMG . 'hero_pakistani_couture_1794830485318.jpg' ); ?>" alt="" loading="lazy">
		<div class="gl-about-cta-copy">
			<h2 class="gl-feature-title"><?php esc_html_e( 'Find your next favourite', 'gulnum-luxe' ); ?></h2>
			<div class="gl-about-cta-btns">
				<a class="gl-btn gl-btn-light" href="<?php echo esc_url( $shop ); ?>"><?php esc_html_e( 'Shop the collection', 'gulnum-luxe' ); ?></a>
				<a class="gl-btn gl-btn-outline-light" href="<?php echo esc_url( $contact ? get_permalink( $contact ) : gl_wa_url() ); ?>"><?php esc_html_e( 'Contact us', 'gulnum-luxe' ); ?></a>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
