<?php
/**
 * Not found.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>
<main id="main" class="gl-main">
	<div class="gl-wrap gl-page gl-404">
		<p class="gl-urdu gl-404-urdu" lang="ur" dir="rtl" aria-hidden="true">گل</p>
		<h1 class="gl-h1"><?php esc_html_e( 'This page has moved or no longer exists.', 'gulnum-luxe' ); ?></h1>
		<p><?php esc_html_e( 'The outfit may be sold out. You can browse what is in stock now, or search for it.', 'gulnum-luxe' ); ?></p>
		<div class="gl-hero-cta">
			<a class="gl-btn" href="<?php echo esc_url( $shop ); ?>"><?php esc_html_e( 'Browse the shop', 'gulnum-luxe' ); ?></a>
			<a class="gl-btn gl-btn-ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to homepage', 'gulnum-luxe' ); ?></a>
		</div>
	</div>
</main>
<?php
get_footer();
