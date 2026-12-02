<?php
/**
 * Homepage: full-width banner, category tiles, product rows, banner, contact block.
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
$rows     = function_exists( 'gl_home_rows' ) ? gl_home_rows() : array();
$reviews  = gl_get_reviews( 8 );
?>
<main id="main" class="gl-main">

	<section class="gl-banner" aria-label="<?php esc_attr_e( 'Featured', 'gulnum-luxe' ); ?>" data-slides>
		<?php foreach ( $hero as $i => $src ) : ?>
			<a class="gl-banner-slide<?php echo 0 === $i ? ' is-on' : ''; ?>" href="<?php echo esc_url( $shop_url ); ?>" <?php echo 0 === $i ? '' : 'aria-hidden="true" tabindex="-1"'; ?>>
				<img src="<?php echo esc_url( $src ); ?>" alt="<?php echo 0 === $i ? esc_attr__( 'Gulnum new collection', 'gulnum-luxe' ) : ''; ?>" <?php echo 0 === $i ? 'fetchpriority="high"' : 'loading="lazy"'; ?> width="1376" height="768">
			</a>
		<?php endforeach; ?>
		<div class="gl-banner-copy">
			<h1 class="gl-banner-title gl-split"><?php echo gl_split_words( gl( 'hero_title' ) ); // phpcs:ignore -- escaped inside ?></h1>
			<a class="gl-btn gl-btn-light" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Shop now', 'gulnum-luxe' ); ?></a>
		</div>
		<?php if ( count( $hero ) > 1 ) : ?>
			<div class="gl-banner-dots">
				<?php foreach ( $hero as $i => $src ) : ?>
					<button type="button" aria-label="<?php echo esc_attr( sprintf( __( 'Show banner %d', 'gulnum-luxe' ), $i + 1 ) ); ?>" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>"></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</section>

	<?php
	$gl_tick = array(
		sprintf( __( 'Free delivery over %s', 'gulnum-luxe' ), gl_money( gl( 'free_ship' ) ) ),
		__( 'Cash on delivery across Pakistan', 'gulnum-luxe' ),
		__( '7-day easy exchange', 'gulnum-luxe' ),
		__( 'Order on WhatsApp', 'gulnum-luxe' ) . ' ' . gl( 'phone' ),
		__( 'New styles every season', 'gulnum-luxe' ),
	);
	?>
	<div class="gl-ticker" aria-label="<?php esc_attr_e( 'Store benefits', 'gulnum-luxe' ); ?>">
		<div class="gl-ticker-track">
			<?php for ( $k = 0; $k < 2; $k++ ) : ?>
				<ul class="gl-ticker-list" <?php echo $k ? 'aria-hidden="true"' : ''; ?>>
					<?php foreach ( $gl_tick as $t ) : ?><li><?php echo esc_html( $t ); ?></li><?php endforeach; ?>
				</ul>
			<?php endfor; ?>
		</div>
	</div>

	<section class="gl-section gl-cats" aria-labelledby="gl-cats-title">
		<div class="gl-wrap">
			<h2 id="gl-cats-title" class="gl-title"><?php esc_html_e( 'Shop by category', 'gulnum-luxe' ); ?></h2>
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

	<?php foreach ( $rows as $ri => $row ) : ?>
		<section class="gl-section gl-row" aria-labelledby="gl-row-<?php echo (int) $ri; ?>">
			<div class="gl-wrap">
				<div class="gl-row-head">
					<h2 id="gl-row-<?php echo (int) $ri; ?>" class="gl-title"><?php echo esc_html( $row['title'] ); ?></h2>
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
		<?php if ( 0 === $ri && isset( $hero[1] ) ) : ?>
			<section class="gl-feature" aria-label="<?php esc_attr_e( 'Collection', 'gulnum-luxe' ); ?>">
				<a class="gl-feature-in" href="<?php echo esc_url( $shop_url ); ?>">
					<img src="<?php echo esc_url( $hero[1] ); ?>" alt="" loading="lazy" width="1376" height="768">
					<span class="gl-feature-copy">
						<span class="gl-feature-title"><?php echo esc_html( gl( 'story_title' ) ); ?></span>
						<span class="gl-btn gl-btn-light"><?php esc_html_e( 'Explore the collection', 'gulnum-luxe' ); ?></span>
					</span>
				</a>
			</section>
		<?php endif; ?>
	<?php endforeach; ?>

	<?php if ( $reviews ) : ?>
	<section class="gl-section gl-reviews" aria-labelledby="gl-reviews-title">
		<div class="gl-wrap">
			<h2 id="gl-reviews-title" class="gl-title"><?php esc_html_e( 'Customer reviews', 'gulnum-luxe' ); ?></h2>
			<div class="gl-rail gl-rail-reviews">
				<?php foreach ( $reviews as $r ) : ?>
					<figure class="gl-review">
						<?php echo gl_stars( $r['rating'] ); // phpcs:ignore ?>
						<blockquote><p><?php echo esc_html( wp_trim_words( $r['text'], 40 ) ); ?></p></blockquote>
						<figcaption><strong><?php echo esc_html( $r['name'] ); ?></strong><?php if ( $r['city'] ) : ?>, <?php echo esc_html( $r['city'] ); ?><?php endif; ?></figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<section class="gl-section gl-visit" aria-labelledby="gl-visit-title">
		<div class="gl-wrap gl-visit-in">
			<div>
				<h2 id="gl-visit-title" class="gl-title"><?php esc_html_e( 'Need help choosing?', 'gulnum-luxe' ); ?></h2>
				<p><?php esc_html_e( 'Send us your height and usual size on WhatsApp and we will suggest the right fit. You can also place your order with us directly.', 'gulnum-luxe' ); ?></p>
			</div>
			<dl class="gl-visit-facts">
				<div><dt><?php esc_html_e( 'Call', 'gulnum-luxe' ); ?></dt><dd><a href="tel:+<?php echo esc_attr( gl( 'whatsapp' ) ); ?>"><?php echo esc_html( gl( 'phone' ) ); ?></a></dd></div>
				<div><dt><?php esc_html_e( 'Hours', 'gulnum-luxe' ); ?></dt><dd><?php echo esc_html( gl( 'hours' ) ); ?></dd></div>
				<div><dt><?php esc_html_e( 'Email', 'gulnum-luxe' ); ?></dt><dd><a href="mailto:<?php echo esc_attr( gl( 'email' ) ); ?>"><?php echo esc_html( gl( 'email' ) ); ?></a></dd></div>
			</dl>
			<a class="gl-btn" href="<?php echo esc_url( gl_wa_url( __( 'Hi Gulnum, can you help me choose a size?', 'gulnum-luxe' ) ) ); ?>" target="_blank" rel="noopener"><?php echo gl_icon( 'wa', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Chat on WhatsApp', 'gulnum-luxe' ); ?></a>
		</div>
	</section>

</main>
<?php
get_footer();
