<?php
/**
 * Pages (also cart, checkout, account).
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$is_shop_page = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
?>
<main id="main" class="gl-main">
	<div class="gl-wrap gl-page<?php echo $is_shop_page ? ' gl-page-wc' : ' gl-page-text'; ?>">
		<?php while ( have_posts() ) : the_post(); ?>
			<header class="gl-page-head"><h1 class="gl-h1"><?php the_title(); ?></h1></header>
			<div class="gl-content"><?php the_content(); ?></div>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
