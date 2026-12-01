<?php
/**
 * Fallback template: blog, archives, search.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="gl-main">
	<div class="gl-wrap gl-page">
		<header class="gl-page-head">
			<h1 class="gl-h1">
				<?php
				if ( is_search() ) {
					printf( esc_html__( 'Results for “%s”', 'gulnum-luxe' ), esc_html( get_search_query() ) );
				} elseif ( is_archive() ) {
					echo esc_html( wp_strip_all_tags( get_the_archive_title() ) );
				} else {
					esc_html_e( 'Journal', 'gulnum-luxe' );
				}
				?>
			</h1>
		</header>
		<?php if ( have_posts() ) : ?>
			<div class="gl-posts">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'gl-post' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?><a class="gl-post-img" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large' ); ?></a><?php endif; ?>
						<h2 class="gl-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<div class="gl-post-excerpt"><?php the_excerpt(); ?></div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
		<?php else : ?>
			<div class="gl-empty">
				<p><?php esc_html_e( 'Nothing matched that search. Try a colour or a style, such as “mustard” or “frock”.', 'gulnum-luxe' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
