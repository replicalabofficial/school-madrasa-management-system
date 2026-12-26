<?php
/**
 * Homepage: main banner (changes on its own), shop by category (Frock, Cord Set), New in, Best sellers, customer reviews.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$hero     = gl_hero_images();
$shop_url = gl_shop_url();
$tiles    = gl_category_tiles();
?>
<main id="main" class="gl-main">

	<section class="gl-banner" aria-label="<?php esc_attr_e( 'Featured', 'gulnum-luxe' ); ?>" data-slides>
		<?php foreach ( $hero as $i => $src ) : ?>
			<a class="gl-banner-slide<?php echo 0 === $i ? ' is-on' : ''; ?>" href="<?php echo esc_url( $shop_url ); ?>" <?php echo 0 === $i ? '' : 'aria-hidden="true" tabindex="-1"'; ?>>
				<img src="<?php echo esc_url( $src ); ?>" alt="<?php echo 0 === $i ? esc_attr__( 'Gulnum new collection', 'gulnum-luxe' ) : ''; ?>" <?php echo 0 === $i ? 'fetchpriority="high"' : 'loading="lazy"'; ?> width="1376" height="768">
			</a>
		<?php endforeach; ?>
		<h1 class="screen-reader-text"><?php echo esc_html( get_bloginfo( 'name' ) . ' – ' . get_bloginfo( 'description' ) ); ?></h1>
		<?php if ( count( $hero ) > 1 ) : ?>
			<div class="gl-banner-dots">
				<?php foreach ( $hero as $i => $src ) : ?>
					<button type="button" aria-label="<?php echo esc_attr( sprintf( __( 'Show banner %d', 'gulnum-luxe' ), $i + 1 ) ); ?>" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>"></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</section>

	<section class="gl-section gl-cats" aria-labelledby="gl-cats-title">
		<div class="gl-wrap">
			<div class="gl-sec-head">
				<h2 id="gl-cats-title" class="gl-title"><?php esc_html_e( 'Shop by Category', 'gulnum-luxe' ); ?></h2>
			</div>
			<div class="gl-tiles">
				<?php foreach ( $tiles as $t ) : ?>
					<a class="gl-tile" href="<?php echo esc_url( $t['url'] ); ?>">
						<span class="gl-tile-img"><img src="<?php echo esc_url( $t['img'] ); ?>" alt="" loading="lazy"></span>
						<span class="gl-tile-name"><?php echo esc_html( $t['name'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php
	$rows    = function_exists( 'gl_home_rows' ) ? gl_home_rows() : array();
	$reviews = gl_get_reviews( 8 );
	foreach ( $rows as $ri => $row ) :
		?>
		<section class="gl-section gl-row" aria-labelledby="gl-row-<?php echo (int) $ri; ?>">
			<div class="gl-wrap">
				<div class="gl-row-head">
					<div>
						<h2 id="gl-row-<?php echo (int) $ri; ?>" class="gl-title"><?php echo esc_html( $row['title'] ); ?></h2>
						<?php if ( ! empty( $row['sub'] ) ) : ?><p class="gl-sec-sub"><?php echo esc_html( $row['sub'] ); ?></p><?php endif; ?>
					</div>
					<div class="gl-row-tools">
						<a class="gl-seeall" href="<?php echo esc_url( $row['url'] ); ?>"><?php esc_html_e( 'See all', 'gulnum-luxe' ); ?></a>
						<button class="gl-arrow" type="button" data-dir="-1" aria-label="<?php esc_attr_e( 'Previous', 'gulnum-luxe' ); ?>">‹</button>
						<button class="gl-arrow" type="button" data-dir="1" aria-label="<?php esc_attr_e( 'Next', 'gulnum-luxe' ); ?>">›</button>
					</div>
				</div>
				<div class="gl-rail">
					<?php foreach ( $row['products'] as $p ) { gl_product_card( $p ); } ?>
				</div>
			</div>
		</section>
	<?php endforeach; ?>

	<section class="gl-section gl-reviews" aria-labelledby="gl-reviews-title">
		<div class="gl-wrap">
			<div class="gl-sec-head">
				<h2 id="gl-reviews-title" class="gl-title"><?php esc_html_e( 'Customer Voice', 'gulnum-luxe' ); ?></h2>
				<p class="gl-sec-sub"><?php esc_html_e( 'Customer Reviews', 'gulnum-luxe' ); ?></p>
			</div>
			<?php if ( $reviews ) : ?>
			<div class="gl-rail gl-rail-reviews">
				<?php foreach ( $reviews as $r ) : ?>
					<figure class="gl-review">
						<?php echo gl_stars( $r['rating'] ); // phpcs:ignore ?>
						<blockquote><p><?php echo esc_html( wp_trim_words( $r['text'], 40 ) ); ?></p></blockquote>
						<figcaption><strong><?php echo esc_html( $r['name'] ); ?></strong><?php if ( $r['city'] ) : ?>, <?php echo esc_html( $r['city'] ); ?><?php endif; ?><?php if ( ! empty( $r['item'] ) ) : ?><span class="gl-review-item"><?php echo esc_html( $r['item'] ); ?></span><?php endif; ?></figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
			<?php else : ?>
			<div class="gl-reviews-empty">
				<p class="gl-reviews-empty-stars" aria-hidden="true">★★★★★</p>
				<p><?php esc_html_e( 'Bought from Gulnum? We would love to hear how you liked it.', 'gulnum-luxe' ); ?></p>
				<a class="gl-btn" href="<?php echo esc_url( gl_wa_url( __( 'Hi Gulnum, I would like to share a review of my order.', 'gulnum-luxe' ) ) ); ?>" target="_blank" rel="noopener"><?php echo gl_icon( 'wa', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Share your review', 'gulnum-luxe' ); ?></a>
			</div>
			<?php endif; ?>
		</div>
	</section>
	<?php gl_trust_section(); ?>
</main>
<?php
get_footer();
