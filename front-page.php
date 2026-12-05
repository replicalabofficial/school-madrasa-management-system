<?php
/**
 * Homepage: main banner, shop by category (Frock Sets, Coat Sets), brand strip that scrolls on its own.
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

	<section class="gl-brand" aria-labelledby="gl-brand-title">
		<div class="gl-wrap gl-brand-head">
			<h2 id="gl-brand-title" class="gl-brand-name">Gulnum</h2>
			<p class="gl-brand-line"><?php esc_html_e( 'Frock sets and coat sets, made for every day', 'gulnum-luxe' ); ?></p>
		</div>
		<?php
		$frocks = array( 'frock_mustard_hd_1794854282136.jpg', 'frock_beige_hd_1794854283629.jpg', 'frock_magenta_hd_1794854283744.jpg', 'frock_earthtone_hd_1794854282369.jpg', 'product_maroon_frock_1794830486385.jpg' );
		$coats  = array( 'category_coat_set_1794830485775.jpg', 'product_olive_coat_set_1794830487495.jpg', 'product_charcoal_coat_1794830488605.jpg' );
		$mix    = array();
		for ( $i = 0; $i < 8; $i++ ) {
			$mix[] = array( $frocks[ $i % count( $frocks ) ], __( 'Frock Set', 'gulnum-luxe' ), $tiles[0]['url'] );
			$mix[] = array( $coats[ $i % count( $coats ) ], __( 'Coat Set', 'gulnum-luxe' ), $tiles[1]['url'] );
		}
		$rows_mix = array( array_slice( $mix, 0, 8 ), array_reverse( array_slice( $mix, 8, 8 ) ) );
		foreach ( $rows_mix as $ri => $row ) :
			?>
			<div class="gl-marquee<?php echo $ri ? ' is-rev' : ''; ?>">
				<div class="gl-marquee-track">
					<?php for ( $k = 0; $k < 2; $k++ ) : ?>
						<?php foreach ( $row as $m ) : ?>
							<a class="gl-marquee-item" href="<?php echo esc_url( $m[2] ); ?>" <?php echo $k ? 'aria-hidden="true" tabindex="-1"' : ''; ?>>
								<img src="<?php echo esc_url( GL_IMG . $m[0] ); ?>" alt="" loading="lazy">
								<span><?php echo esc_html( $m[1] ); ?></span>
							</a>
						<?php endforeach; ?>
					<?php endfor; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</section>
</main>
<?php
get_footer();
