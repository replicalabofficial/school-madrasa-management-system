<?php
/**
 * Template Name: About Us — Gulnum Story
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$shop = gl_shop_url();
?>
<main id="main" class="gl-main">
	<section class="gl-about-hero">
		<img src="<?php echo esc_url( GL_IMG . 'hero_slide_cordset_archway_1794849787829.jpg' ); ?>" alt="" width="1376" height="768">
		<div class="gl-about-hero-copy"><h1 class="gl-banner-title"><?php the_title(); ?></h1></div>
	</section>
	<div class="gl-wrap gl-page gl-page-text">
		<div class="gl-content">
			<?php
			while ( have_posts() ) :
				the_post();
				if ( '' !== trim( wp_strip_all_tags( get_the_content() ) ) ) {
					the_content();
				} else {
					echo '<p>' . esc_html( gl( 'story_text' ) ) . '</p>';
				}
			endwhile;
			?>
		</div>
	</div>
	<section class="gl-section gl-promise-row">
		<div class="gl-wrap gl-promise-in">
			<div><?php echo gl_icon( 'cash', 26 ); // phpcs:ignore ?><h2><?php esc_html_e( 'Cash on delivery', 'gulnum-luxe' ); ?></h2><p><?php esc_html_e( 'Pay when your parcel arrives, anywhere in Pakistan.', 'gulnum-luxe' ); ?></p></div>
			<div><?php echo gl_icon( 'truck', 26 ); // phpcs:ignore ?><h2><?php esc_html_e( 'Nationwide delivery', 'gulnum-luxe' ); ?></h2><p><?php echo esc_html( sprintf( __( 'Free delivery on orders above %s.', 'gulnum-luxe' ), gl_money( gl( 'free_ship' ) ) ) ); ?></p></div>
			<div><?php echo gl_icon( 'swap', 26 ); // phpcs:ignore ?><h2><?php esc_html_e( 'Easy exchange', 'gulnum-luxe' ); ?></h2><p><?php esc_html_e( 'Unworn pieces with tags can be exchanged within 30 days.', 'gulnum-luxe' ); ?></p></div>
		</div>
		<div class="gl-hero-cta gl-about-cta"><a class="gl-btn" href="<?php echo esc_url( $shop ); ?>"><?php esc_html_e( 'Shop the collection', 'gulnum-luxe' ); ?></a></div>
	</section>
</main>
<?php
get_footer();
