<?php
/**
 * Layout "Dải điểm nổi bật": tiêu đề H2 + mô tả TinyMCE (tùy chọn, 2026-11-26) + các ô icon nét + nhãn ngắn (vd ngay dưới banner).
 * Hiển thị: template-parts/landing/highlights.php.
 *
 * @package themeranghammatsgcantho
 */

defined( 'ABSPATH' ) || exit;

function rhm_landing_layout_highlights_fields( string $prefix ): array {
	$item = $prefix . '_items';
	return array(
		rhm_landing_field( $prefix, 'title', __( 'Tiêu đề (H2, tùy chọn)', 'themeranghammatsgcantho' ), 'text', array( 'instructions' => __( 'Để trống: chỉ hiện dải ô. Có tiêu đề / mô tả thì dải không đè lên mép banner.', 'themeranghammatsgcantho' ) ) ),
		rhm_landing_rich_field( $prefix, 'description', __( 'Mô tả (tùy chọn)', 'themeranghammatsgcantho' ), array( 'instructions' => __( 'Hiện canh giữa dưới tiêu đề.', 'themeranghammatsgcantho' ) ) ),
		rhm_landing_field(
			$prefix,
			'items',
			__( 'Điểm nổi bật', 'themeranghammatsgcantho' ),
			'repeater',
			array(
				'max'          => 6,
				'layout'       => 'table',
				'button_label' => __( 'Thêm ô', 'themeranghammatsgcantho' ),
				'instructions' => __( 'Nên 4 ô, nhãn ngắn (≤ 25 ký tự). Ô thiếu nhãn sẽ bị bỏ qua. Đặt ngay sau Banner: dải này nổi lên đè mép dưới banner.', 'themeranghammatsgcantho' ),
				'sub_fields'   => array(
					rhm_landing_icon_field( $item, 'icon', array( 'wrapper' => array( 'width' => 35 ), 'instructions' => '' ) ),
					rhm_landing_field( $item, 'label', __( 'Nhãn', 'themeranghammatsgcantho' ), 'text', array( 'placeholder' => __( 'Đội ngũ bác sĩ giỏi', 'themeranghammatsgcantho' ) ) ),
				),
			)
		),
	);
}
