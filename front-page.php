<?php
/**
 * Homepage.
 *
 * @package GulnumLuxe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$hero     = gl_hero_images();
$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$cats     = gl_shop_categories( 3 );
$products = function_exists( 'gl_new_products' ) ? gl_new_products( 8 ) : array();
$reviews  = gl_get_reviews( 6 );
?>
<main id="main" class="gl-main">

	<section class="gl-hero" aria-labelledby="gl-hero-title">
		<div class="gl-wrap gl-hero-in">
			<div class="gl-hero-copy">
				<h1 id="gl-hero-title" class="gl-hero-title"><?php echo esc_html( gl( 'hero_title' ) ); ?></h1>
				<p class="gl-hero-text"><?php echo esc_html( gl( 'hero_text' ) ); ?></p>
				<div class="gl-hero-cta">
					<a class="gl-btn" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Shop new arrivals', 'gulnum-luxe' ); ?></a>
					<a class="gl-btn gl-btn-ghost" href="<?php echo esc_url( gl_wa_url() ); ?>" target="_blank" rel="noopener"><?php echo gl_icon( 'wa', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Order on WhatsApp', 'gulnum-luxe' ); ?></a>
				</div>
				<ul class="gl-hero-promises">
					<li><?php echo gl_icon( 'cash', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Cash on delivery', 'gulnum-luxe' ); ?></li>
					<li><?php echo gl_icon( 'truck', 18 ); // phpcs:ignore ?><?php echo esc_html( sprintf( __( 'Free delivery above %s', 'gulnum-luxe' ), gl_money( gl( 'free_ship' ) ) ) ); ?></li>
					<li><?php echo gl_icon( 'swap', 18 ); // phpcs:ignore ?><?php esc_html_e( '30-day size exchange', 'gulnum-luxe' ); ?></li>
				</ul>
			</div>
			<div class="gl-hero-art">
				<p class="gl-urdu gl-hero-urdu" lang="ur" dir="rtl" aria-hidden="true">گلنم</p>
				<div class="gl-arch" data-slides>
					<?php foreach ( $hero as $i => $src ) : ?>
						<img class="<?php echo 0 === $i ? 'is-on' : ''; ?>" src="<?php echo esc_url( $src ); ?>" alt="<?php echo 0 === $i ? esc_attr__( 'Model wearing a Gulnum outfit', 'gulnum-luxe' ) : ''; ?>" <?php echo 0 === $i ? 'fetchpriority="high"' : 'loading="lazy"'; ?> width="800" height="1000">
					<?php endforeach; ?>
				</div>
				<?php if ( count( $hero ) > 1 ) : ?>
					<div class="gl-hero-dots" role="tablist" aria-label="<?php esc_attr_e( 'Photos', 'gulnum-luxe' ); ?>">
						<?php foreach ( $hero as $i => $src ) : ?>
							<button type="button" role="tab" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Photo %d', 'gulnum-luxe' ), $i + 1 ) ); ?>"></button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php if ( $cats ) : ?>
	<section class="gl-section gl-cats" aria-labelledby="gl-cats-title">
		<div class="gl-wrap">
			<div class="gl-head">
				<h2 id="gl-cats-title" class="gl-h2"><?php esc_html_e( 'Shop by style', 'gulnum-luxe' ); ?></h2>
				<a class="gl-link" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'See everything', 'gulnum-luxe' ); ?></a>
			</div>
			<div class="gl-cat-grid gl-cat-n<?php echo (int) count( $cats ); ?>">
				<?php foreach ( $cats as $c ) : ?>
					<a class="gl-cat" href="<?php echo esc_url( $c['url'] ); ?>">
						<span class="gl-cat-arch"><?php if ( $c['img'] ) : ?><img src="<?php echo esc_url( $c['img'] ); ?>" alt="" loading="lazy"><?php endif; ?></span>
						<span class="gl-cat-name"><?php echo esc_html( $c['name'] ); ?></span>
						<span class="gl-cat-count"><?php echo esc_html( sprintf( _n( '%d style', '%d styles', $c['count'], 'gulnum-luxe' ), $c['count'] ) ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $products ) : ?>
	<section class="gl-section gl-new" aria-labelledby="gl-new-title">
		<div class="gl-wrap">
			<div class="gl-head">
				<h2 id="gl-new-title" class="gl-h2"><?php esc_html_e( 'New this season', 'gulnum-luxe' ); ?></h2>
				<a class="gl-link" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Shop all', 'gulnum-luxe' ); ?></a>
			</div>
			<div class="gl-grid">
				<?php foreach ( $products as $p ) { gl_product_card( $p ); } ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<section class="gl-story" aria-labelledby="gl-story-title">
		<div class="gl-story-pattern" aria-hidden="true"></div>
		<div class="gl-wrap gl-story-in">
			<p class="gl-urdu gl-story-urdu" lang="ur" dir="rtl" aria-hidden="true">گل</p>
			<div>
				<h2 id="gl-story-title" class="gl-h2"><?php echo esc_html( gl( 'story_title' ) ); ?></h2>
				<p><?php echo esc_html( gl( 'story_text' ) ); ?></p>
				<dl class="gl-facts">
					<div><dt><?php esc_html_e( 'Delivery', 'gulnum-luxe' ); ?></dt><dd><?php esc_html_e( '2–5 working days, all of Pakistan', 'gulnum-luxe' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Payment', 'gulnum-luxe' ); ?></dt><dd><?php esc_html_e( 'Cash on delivery or bank transfer', 'gulnum-luxe' ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Exchange', 'gulnum-luxe' ); ?></dt><dd><?php esc_html_e( 'Unworn, with tags, within 30 days', 'gulnum-luxe' ); ?></dd></div>
				</dl>
				<a class="gl-btn gl-btn-light" href="<?php echo esc_url( gl_wa_url( __( 'Hi Gulnum, can you help me choose a size?', 'gulnum-luxe' ) ) ); ?>" target="_blank" rel="noopener"><?php echo gl_icon( 'wa', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Get size help on WhatsApp', 'gulnum-luxe' ); ?></a>
			</div>
		</div>
	</section>

	<?php if ( $reviews ) : ?>
	<section class="gl-section gl-reviews" aria-labelledby="gl-reviews-title">
		<div class="gl-wrap">
			<div class="gl-head">
				<h2 id="gl-reviews-title" class="gl-h2"><?php esc_html_e( 'What customers say', 'gulnum-luxe' ); ?></h2>
			</div>
			<div class="gl-review-row">
				<?php foreach ( $reviews as $r ) : ?>
					<figure class="gl-review">
						<?php echo gl_stars( $r['rating'] ); // phpcs:ignore ?>
						<blockquote><p><?php echo esc_html( wp_trim_words( $r['text'], 45 ) ); ?></p></blockquote>
						<figcaption><strong><?php echo esc_html( $r['name'] ); ?></strong><?php if ( $r['city'] ) : ?>, <?php echo esc_html( $r['city'] ); ?><?php endif; ?><?php if ( $r['item'] ) : ?><span><?php echo esc_html( $r['item'] ); ?></span><?php endif; ?></figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<section class="gl-section gl-help" aria-labelledby="gl-help-title">
		<div class="gl-wrap gl-help-in">
			<h2 id="gl-help-title" class="gl-h2"><?php esc_html_e( 'Not sure about the size?', 'gulnum-luxe' ); ?></h2>
			<p><?php echo esc_html( sprintf( __( 'Send us your height and usual size. We reply %s.', 'gulnum-luxe' ), gl( 'hours' ) ) ); ?></p>
			<div class="gl-hero-cta">
				<a class="gl-btn" href="<?php echo esc_url( gl_wa_url( __( 'Hi Gulnum, can you help me choose a size?', 'gulnum-luxe' ) ) ); ?>" target="_blank" rel="noopener"><?php echo gl_icon( 'wa', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Message us on WhatsApp', 'gulnum-luxe' ); ?></a>
				<a class="gl-btn gl-btn-ghost" href="tel:+<?php echo esc_attr( gl( 'whatsapp' ) ); ?>"><?php echo gl_icon( 'phone', 18 ); // phpcs:ignore ?><?php echo esc_html( sprintf( __( 'Call %s', 'gulnum-luxe' ), gl( 'phone' ) ) ); ?></a>
			</div>
		</div>
	</section>

</main>
<?php
get_footer();
