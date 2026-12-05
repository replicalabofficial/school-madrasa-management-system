<?php
/**
 * Search form.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form class="gl-search-form gl-search-inline" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="gl-s2"><?php esc_html_e( 'Search the shop', 'gulnum-luxe' ); ?></label>
	<input id="gl-s2" type="search" name="s" placeholder="<?php esc_attr_e( 'Search frock sets, coat sets, colours…', 'gulnum-luxe' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
	<?php if ( class_exists( 'WooCommerce' ) ) : ?><input type="hidden" name="post_type" value="product"><?php endif; ?>
	<button class="gl-btn" type="submit"><?php esc_html_e( 'Search', 'gulnum-luxe' ); ?></button>
</form>
