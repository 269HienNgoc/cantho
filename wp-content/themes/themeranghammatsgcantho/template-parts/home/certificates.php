<?php
/**
 * Trang chủ: chứng nhận (slider ảnh), nằm ngay dưới section chi nhánh. Dữ liệu: inc/certificates.php
 * (Tùy biến → "Chứng nhận (Trang chủ)": tiêu đề rhm_cert_title + danh sách ảnh rhm_cert_items). Không có ảnh → không in.
 *
 * Bố cục giống slider chi nhánh: tiêu đề H2 căn trái + nút ‹ › ở hàng tiêu đề; slide = thẻ trắng viền, ảnh 4:3 object-contain
 * (ảnh dọc / khác tỉ lệ vẫn hiện đủ). Hook JS: .js-carousel > .swiper, .carousel-prev / .carousel-next (Swiper, slidesPerView
 * 'auto', độ rộng slide bằng utility → CLS 0). < 640px 80% (hé ảnh kế) | 640px 2 | 768px 3 | 1024px 4 ảnh / khung.
 * carousel.js chỉ nạp khi ≥ 2 ảnh; ảnh lazy (section ở cuối trang).
 *
 * @package themeranghammatsgcantho
 */

defined( 'ABSPATH' ) || exit;

$rhm_items = rhm_get_certificates();
if ( ! $rhm_items ) {
	return;
}

$rhm_count    = count( $rhm_items );
$rhm_id       = 'home-certificates';
$rhm_title_id = $rhm_id . '-title';
$rhm_title    = trim( (string) get_theme_mod( 'rhm_cert_title', rhm_certificates_default_title() ) ) ?: rhm_certificates_default_title();

if ( $rhm_count > 1 && file_exists( RHM_THEME_DIR . '/dist/js/carousel.js' ) ) {
	wp_enqueue_script_module( 'rhm-carousel', RHM_THEME_URI . '/dist/js/carousel.js', array(), rhm_asset_version( 'dist/js/carousel.js' ) );
}

// Ít ảnh hơn số ô của khung → canh giữa từ breakpoint mà mọi ảnh đã vừa khung.
$rhm_center = match ( $rhm_count ) {
	1       => 'justify-center',
	2       => 'sm:justify-center',
	3       => 'md:justify-center',
	4       => 'lg:justify-center',
	default => '',
};

// Nút ‹ › giữ chỗ (invisible) khi mọi ảnh đã vừa khung (< 640px luôn hé ảnh kế → luôn cần nút).
$rhm_nav_hidden = match ( $rhm_count ) {
	2       => 'sm:invisible',
	3       => 'md:invisible',
	4       => 'lg:invisible',
	default => '',
};

// Ảnh = slide − đệm phải 24px − (đệm 8px + viền 1px) × 2 của thẻ. Khung .swiper = khung nội dung + lề âm phải 24px.
// ≥ 1280px: (1248 + 24) / 4 − 24 − 18 = 276px. 1024–1279px: 25vw − 44px. 768–1023px: 33.33vw − 45px. 640–767px: 50vw − 46px. < 640px: 80vw − 48px.
$rhm_sizes = '(min-width: 1280px) 276px, (min-width: 1024px) calc(25vw - 44px), (min-width: 768px) calc(33.33vw - 45px), (min-width: 640px) calc(50vw - 46px), calc(80vw - 48px)';
?>
<section id="<?php echo esc_attr( $rhm_id ); ?>" class="overflow-hidden py-8 lg:py-10" aria-labelledby="<?php echo esc_attr( $rhm_title_id ); ?>">
	<div class="site-container js-carousel">
		<div class="c-head">
			<h2 id="<?php echo esc_attr( $rhm_title_id ); ?>" class="c-h2 max-w-2xl"><?php echo esc_html( $rhm_title ); ?></h2>
			<?php if ( $rhm_count > 1 ) : ?>
				<div class="flex gap-2 <?php echo esc_attr( $rhm_nav_hidden ); ?>">
					<button class="carousel-prev c-nav" type="button" aria-label="<?php esc_attr_e( 'Chứng nhận trước', 'themeranghammatsgcantho' ); ?>" disabled>
						<?php echo rhm_get_icon( 'chevron', 'size-5 rotate-90' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					</button>
					<button class="carousel-next c-nav" type="button" aria-label="<?php esc_attr_e( 'Chứng nhận sau', 'themeranghammatsgcantho' ); ?>">
						<?php echo rhm_get_icon( 'chevron', 'size-5 -rotate-90' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					</button>
				</div>
			<?php endif; ?>
		</div>

		<div class="swiper -mr-6">
			<div class="swiper-wrapper <?php echo esc_attr( $rhm_center ); ?>">
				<?php foreach ( $rhm_items as $rhm_item ) : ?>
					<div class="swiper-slide h-auto w-[80%] pr-6 sm:w-1/2 md:w-1/3 lg:w-1/4">
						<figure class="rounded-lg border border-thread bg-white p-2">
							<?php
							echo wp_get_attachment_image(
								$rhm_item['image'],
								'full',
								false,
								array(
									'class'    => 'aspect-[4/3] h-auto w-full object-contain',
									'alt'      => $rhm_item['alt'],
									'sizes'    => $rhm_sizes,
									'loading'  => 'lazy',
									'decoding' => 'async',
								)
							);
							?>
						</figure>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
