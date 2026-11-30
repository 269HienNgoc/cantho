<?php
/**
 * Trang chủ: chứng nhận / đối tác (slider logo), nằm ngay dưới section chi nhánh. Dữ liệu: inc/certificates.php
 * (Tùy biến → "Chứng nhận (Trang chủ)": tiêu đề rhm_cert_title, màu tiêu đề rhm_cert_title_color, danh sách ảnh rhm_cert_items).
 * Không có ảnh → không in.
 *
 * Bố cục (theo mẫu "Đối tác bảo hiểm"): tiêu đề H2 in hoa canh giữa + vạch ngắn bên dưới (vạch theo màu tiêu đề)
 * → hàng nút ‹ | slider logo | nút ›. Logo không khung/viền, ô cao 72px (lg 88px), object-contain. Tiêu đề 20px (lg 24px).
 * Hook JS: .js-carousel > .swiper, .carousel-prev / .carousel-next (Swiper, slidesPerView 'auto', độ rộng slide bằng utility → CLS 0).
 * Số logo / khung: < 640px 2 | 640px 3 | 768px 4 | 1024px 5. carousel.js chỉ nạp khi ≥ 2 ảnh; ảnh lazy (section ở cuối trang).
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
$rhm_color    = rhm_certificates_title_color();

if ( $rhm_count > 1 && file_exists( RHM_THEME_DIR . '/dist/js/carousel.js' ) ) {
	wp_enqueue_script_module( 'rhm-carousel', RHM_THEME_URI . '/dist/js/carousel.js', array(), rhm_asset_version( 'dist/js/carousel.js' ) );
}

// Ít logo hơn số ô của khung → canh giữa từ breakpoint mà mọi logo đã vừa khung.
$rhm_center = match ( true ) {
	$rhm_count <= 2 => 'justify-center',
	3 === $rhm_count => 'sm:justify-center',
	4 === $rhm_count => 'md:justify-center',
	5 === $rhm_count => 'lg:justify-center',
	default          => '',
};

// Nút ‹ › giữ chỗ (invisible, không hidden → hàng không đổi bề rộng) khi mọi logo đã vừa khung.
$rhm_nav_hidden = match ( true ) {
	$rhm_count <= 2 => 'invisible',
	3 === $rhm_count => 'sm:invisible',
	4 === $rhm_count => 'md:invisible',
	5 === $rhm_count => 'lg:invisible',
	default          => '',
};

// Ảnh = slide − đệm 2 × 8px. Khung .swiper = khung nội dung (W) − 2 × (nút 40px + gap: 8px, lg 16px).
// ≥ 1280px: (1248 − 112) / 5 − 16 = 211px. 1024–1279px: (100vw − 32 − 112) / 5 − 16 = 20vw − 45px.
// 768–1023px: (100vw − 32 − 96) / 4 − 16 = 25vw − 48px. 640–767px: (100vw − 128) / 3 − 16 = 33.33vw − 59px. < 640px: 50vw − 80px.
$rhm_sizes = '(min-width: 1280px) 211px, (min-width: 1024px) calc(20vw - 45px), (min-width: 768px) calc(25vw - 48px), (min-width: 640px) calc(33.33vw - 59px), calc(50vw - 80px)';

$rhm_nav_class = 'size-10 shrink-0 cursor-pointer items-center justify-center rounded-full bg-dark/10 text-dark transition-colors hover:bg-primary hover:text-white disabled:cursor-default disabled:opacity-40 disabled:hover:bg-dark/10 disabled:hover:text-dark flex ' . $rhm_nav_hidden;
?>
<section id="<?php echo esc_attr( $rhm_id ); ?>" class="py-8 lg:py-10" aria-labelledby="<?php echo esc_attr( $rhm_title_id ); ?>">
	<div class="site-container">
		<div class="mb-6 text-center text-primary lg:mb-8"<?php echo '' !== $rhm_color ? ' style="color: ' . esc_attr( $rhm_color ) . '"' : ''; ?>>
			<h2 id="<?php echo esc_attr( $rhm_title_id ); ?>" class="text-xl leading-tight font-bold text-balance uppercase lg:text-2xl"><?php echo esc_html( $rhm_title ); ?></h2>
			<span class="mx-auto mt-3 block h-1 w-16 rounded-full bg-current" aria-hidden="true"></span>
		</div>

		<div class="js-carousel flex items-center gap-2 lg:gap-4">
			<?php if ( $rhm_count > 1 ) : ?>
				<button class="carousel-prev <?php echo esc_attr( $rhm_nav_class ); ?>" type="button" aria-label="<?php esc_attr_e( 'Chứng nhận trước', 'themeranghammatsgcantho' ); ?>" disabled>
					<?php echo rhm_get_icon( 'chevron', 'size-5 rotate-90' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
				</button>
			<?php endif; ?>

			<div class="swiper min-w-0 flex-1">
				<div class="swiper-wrapper items-center <?php echo esc_attr( $rhm_center ); ?>">
					<?php foreach ( $rhm_items as $rhm_item ) : ?>
						<div class="swiper-slide w-1/2 px-2 sm:w-1/3 md:w-1/4 lg:w-1/5">
							<div class="flex h-18 items-center justify-center lg:h-22">
								<?php
								echo wp_get_attachment_image(
									$rhm_item['image'],
									'full',
									false,
									array(
										'class'    => 'h-auto max-h-full w-full object-contain',
										'alt'      => $rhm_item['alt'],
										'sizes'    => $rhm_sizes,
										'loading'  => 'lazy',
										'decoding' => 'async',
									)
								);
								?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<?php if ( $rhm_count > 1 ) : ?>
				<button class="carousel-next <?php echo esc_attr( $rhm_nav_class ); ?>" type="button" aria-label="<?php esc_attr_e( 'Chứng nhận sau', 'themeranghammatsgcantho' ); ?>">
					<?php echo rhm_get_icon( 'chevron', 'size-5 -rotate-90' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
				</button>
			<?php endif; ?>
		</div>
	</div>
</section>
