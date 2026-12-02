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
		__( 'Delivery to your doorstep', 'gulnum-luxe' ),
		__( 'Cash on delivery across Pakistan', 'gulnum-luxe' ),
		__( '30-day size exchange', 'gulnum-luxe' ),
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
		<?php if ( 0 === $ri ) : ?>
			<section class="gl-section gl-duo" aria-label="<?php esc_attr_e( 'Shop by style', 'gulnum-luxe' ); ?>">
				<div class="gl-wrap gl-duo-grid">
					<?php
					$duo = array(
						array( __( 'Printed frocks', 'gulnum-luxe' ), __( 'Flowing, tiered and easy to wear', 'gulnum-luxe' ), 'frock_mustard_hd_1794854282136.jpg', 'Frocks' ),
						array( __( 'Cordsets', 'gulnum-luxe' ), __( 'Matching sets, ready to go', 'gulnum-luxe' ), 'product_olive_coat_set_1794830487495.jpg', 'Cordsets' ),
					);
					foreach ( $duo as $d ) :
						$term = get_term_by( 'name', $d[3], 'product_cat' );
						$u    = ( $term && ! is_wp_error( $term ) ) ? get_term_link( $term ) : $shop_url;
						?>
						<a class="gl-duo-item" href="<?php echo esc_url( is_wp_error( $u ) ? $shop_url : $u ); ?>">
							<img src="<?php echo esc_url( GL_IMG . $d[2] ); ?>" alt="" loading="lazy">
							<span class="gl-duo-copy">
								<span class="gl-duo-title"><?php echo esc_html( $d[0] ); ?></span>
								<span class="gl-duo-sub"><?php echo esc_html( $d[1] ); ?></span>
								<span class="gl-duo-link"><?php esc_html_e( 'Shop now', 'gulnum-luxe' ); ?></span>
							</span>
						</a>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>
	<?php endforeach; ?>

	<section class="gl-section gl-story" aria-labelledby="gl-story-title">
		<div class="gl-wrap gl-story-in">
			<div class="gl-story-media">
				<img class="gl-story-a" src="<?php echo esc_url( GL_IMG . 'frock_beige_hd_1794854283629.jpg' ); ?>" alt="" loading="lazy">
				<img class="gl-story-b" src="<?php echo esc_url( GL_IMG . 'frock_magenta_hd_1794854283744.jpg' ); ?>" alt="" loading="lazy">
			</div>
			<div class="gl-story-copy">
				<h2 id="gl-story-title" class="gl-story-h"><?php esc_html_e( 'Made for the way you dress every day', 'gulnum-luxe' ); ?></h2>
				<p><?php esc_html_e( 'Every Gulnum piece starts with a soft, breathable fabric and a print we choose by hand. We cut for comfort, finish the seams neatly and stitch it ready to wear, so it arrives at your door and goes straight into your wardrobe.', 'gulnum-luxe' ); ?></p>
				<ul class="gl-story-points">
					<li><strong><?php esc_html_e( 'Ready to wear', 'gulnum-luxe' ); ?></strong><span><?php esc_html_e( 'Fully stitched, sizes XS to XL', 'gulnum-luxe' ); ?></span></li>
					<li><strong><?php esc_html_e( 'Soft fabrics', 'gulnum-luxe' ); ?></strong><span><?php esc_html_e( 'Lawn, cotton and linen blends', 'gulnum-luxe' ); ?></span></li>
					<li><strong><?php esc_html_e( 'Size help', 'gulnum-luxe' ); ?></strong><span><?php esc_html_e( 'Ask us on WhatsApp before you order', 'gulnum-luxe' ); ?></span></li>
				</ul>
				<?php $about = get_page_by_path( 'about-us' ); ?>
				<a class="gl-btn gl-btn-ghost" href="<?php echo esc_url( $about ? get_permalink( $about ) : $shop_url ); ?>"><?php esc_html_e( 'Our story', 'gulnum-luxe' ); ?></a>
			</div>
		</div>
	</section>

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

	<section class="gl-look" aria-labelledby="gl-look-title">
		<div class="gl-wrap gl-look-head">
			<h2 id="gl-look-title" class="gl-title"><?php esc_html_e( 'Follow us on Instagram', 'gulnum-luxe' ); ?></h2>
			<a class="gl-seeall" href="<?php echo esc_url( gl( 'instagram' ) ); ?>" target="_blank" rel="noopener">@gulnumwear</a>
		</div>
		<div class="gl-look-grid">
			<?php
			$look = array( 'hero_slide_festive_courtyard_1794849787685.jpg', 'frock_earthtone_hd_1794854282369.jpg', 'product_pearl_arrival_1794830488187.jpg', 'frock_magenta_hd_1794854283744.jpg', 'product_charcoal_coat_1794830488605.jpg', 'product_maroon_frock_1794830486385.jpg' );
			foreach ( $look as $l ) :
				?>
				<a class="gl-look-item" href="<?php echo esc_url( gl( 'instagram' ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Open Gulnum on Instagram', 'gulnum-luxe' ); ?>">
					<img src="<?php echo esc_url( GL_IMG . $l ); ?>" alt="" loading="lazy">
					<span class="gl-look-ic"><?php echo gl_icon( 'insta', 26 ); // phpcs:ignore ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="gl-drops" aria-labelledby="gl-drops-title">
		<div class="gl-wrap gl-drops-in">
			<div>
				<h2 id="gl-drops-title" class="gl-drops-h"><?php esc_html_e( 'Be first to see new arrivals', 'gulnum-luxe' ); ?></h2>
				<p><?php esc_html_e( 'Join our WhatsApp list and we will send you new styles and sale dates before anyone else.', 'gulnum-luxe' ); ?></p>
			</div>
			<a class="gl-btn gl-btn-light" href="<?php echo esc_url( gl_wa_url( __( 'Hi Gulnum, please add me to your new arrivals list.', 'gulnum-luxe' ) ) ); ?>" target="_blank" rel="noopener"><?php echo gl_icon( 'wa', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Join on WhatsApp', 'gulnum-luxe' ); ?></a>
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

	<section class="gl-section gl-visit" aria-labelledby="gl-visit-title">
		<div class="gl-wrap gl-visit-in">
			<div>
				<h2 id="gl-visit-title" class="gl-title"><?php esc_html_e( 'Need help choosing?', 'gulnum-luxe' ); ?></h2>
				<p><?php esc_html_e( 'Send us your height and usual size on WhatsApp and we will suggest the right fit. You can also place your order with us directly.', 'gulnum-luxe' ); ?></p>
			</div>
			<dl class="gl-visit-facts">
				<div><dt><?php esc_html_e( 'Call', 'gulnum-luxe' ); ?></dt><dd><a href="tel:+<?php echo esc_attr( gl( 'whatsapp' ) ); ?>"><?php echo esc_html( gl( 'phone' ) ); ?></a></dd></div>
				<div><dt><?php esc_html_e( 'WhatsApp', 'gulnum-luxe' ); ?></dt><dd><a href="<?php echo esc_url( gl_wa_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Message us', 'gulnum-luxe' ); ?></a></dd></div>
				<div><dt><?php esc_html_e( 'Email', 'gulnum-luxe' ); ?></dt><dd><a href="mailto:<?php echo esc_attr( gl( 'email' ) ); ?>"><?php echo esc_html( gl( 'email' ) ); ?></a></dd></div>
			</dl>
			<a class="gl-btn" href="<?php echo esc_url( gl_wa_url( __( 'Hi Gulnum, can you help me choose a size?', 'gulnum-luxe' ) ) ); ?>" target="_blank" rel="noopener"><?php echo gl_icon( 'wa', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Chat on WhatsApp', 'gulnum-luxe' ); ?></a>
		</div>
	</section>

</main>
<?php
get_footer();
