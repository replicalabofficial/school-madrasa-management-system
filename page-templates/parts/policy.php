<?php
/**
 * Policy page layout: page text if the page has any, otherwise the store policy text.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$slug = isset( $args['slug'] ) ? $args['slug'] : '';
get_header();
?>
<main id="main" class="gl-main">
	<div class="gl-page-hero"><div class="gl-wrap"><h1 class="gl-h1"><?php the_title(); ?></h1></div></div>
	<div class="gl-wrap gl-page gl-page-text">
		<div class="gl-content">
			<?php
			while ( have_posts() ) :
				the_post();
				$own = trim( wp_strip_all_tags( get_the_content() ) );
				if ( '' !== $own ) {
					the_content();
				} else {
					echo gl_render_policy( $slug ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside
				}
			endwhile;
			?>
			<p class="gl-policy-help"><?php esc_html_e( 'Still have a question?', 'gulnum-luxe' ); ?> <a href="<?php echo esc_url( gl_wa_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( sprintf( __( 'WhatsApp us at %s', 'gulnum-luxe' ), gl( 'phone' ) ) ); ?></a></p>
		</div>
	</div>
</main>
<?php
get_footer();
