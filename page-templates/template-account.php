<?php
/**
 * Template Name: Customer Account & Order History
 *
 * Same template name and path as the previous theme, so the existing page keeps working.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="gl-main">
	<div class="gl-page-hero"><div class="gl-wrap"><h1 class="gl-h1"><?php the_title(); ?></h1></div></div>
	<div class="gl-wrap gl-page gl-page-wc">
		<div class="gl-content woocommerce">
			<?php echo class_exists( 'WooCommerce' ) ? do_shortcode( '[woocommerce_my_account]' ) : ''; // phpcs:ignore ?>
		</div>
	</div>
</main>
<?php
get_footer();
