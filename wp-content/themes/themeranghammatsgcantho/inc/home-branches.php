<?php
/**
 * Chi nhánh trang chủ: danh sách chọn riêng, không tự thêm và không dùng danh sách footer.
 *
 * @package themeranghammatsgcantho
 */

defined( 'ABSPATH' ) || exit;

function rhm_home_branches_default_title(): string {
	return __( 'Hệ thống chi nhánh', 'themeranghammatsgcantho' );
}

/** Dòng nhỏ phía trên tiêu đề (như section Đội ngũ bác sĩ); để trống trong Tùy biến → không in. */
function rhm_home_branches_default_eyebrow(): string {
	return __( 'Phòng khám gần bạn', 'themeranghammatsgcantho' );
}

/**
 * Field mỗi mục của danh sách: ô chọn chi nhánh (dùng chung với footer) + nhãn + ô tích "Ghim".
 * Chi nhánh được ghim hiện thành thẻ lớn ở đầu section (template-parts/home/branches.php) và ở vùng chi nhánh của footer.
 */
function rhm_home_branch_fields(): array {
	return rhm_footer_branch_fields() + array(
		'label'  => array( __( 'Nhãn (để trống = "Chi nhánh {số}")', 'themeranghammatsgcantho' ), 'text' ),
		'pinned' => array( __( 'Ghim (hiển thị nổi bật)', 'themeranghammatsgcantho' ), 'checkbox' ),
	);
}

/**
 * Các mục hợp lệ của danh sách "Chi nhánh (Trang chủ)" theo thứ tự đã sắp: bỏ ID trùng, chi nhánh không còn xuất bản / thiếu tên.
 * Số thứ tự đánh trên các mục còn lại → cùng 1 chi nhánh có cùng số ở trang chủ và footer.
 * Nhãn = chữ nhập ở ô "Nhãn", trống thì "Chi nhánh {số}".
 *
 * @return array<int, array{number:int, label:string, pinned:bool}> khóa = ID chi nhánh, chưa escape.
 */
function rhm_home_branch_entries(): array {
	static $entries = null;
	if ( null !== $entries ) {
		return $entries;
	}

	$entries  = array();
	$branches = array_column( rhm_get_branches(), null, 'id' );
	foreach ( rhm_get_list( 'rhm_home_branch_ids' ) as $item ) {
		$id = absint( $item['branch'] ?? 0 );
		if ( ! isset( $branches[ $id ] ) || isset( $entries[ $id ] ) || '' === trim( (string) $branches[ $id ]['name'] ) ) {
			continue;
		}
		$number         = count( $entries ) + 1;
		$label          = trim( (string) ( $item['label'] ?? '' ) );
		$entries[ $id ] = array(
			'number' => $number,
			/* translators: %d: số thứ tự chi nhánh. */
			'label'  => '' !== $label ? $label : sprintf( __( 'Chi nhánh %d', 'themeranghammatsgcantho' ), $number ),
			'pinned' => '1' === ( $item['pinned'] ?? '' ),
		);
	}
	return $entries;
}

/** Chi nhánh đủ tên, địa chỉ và ảnh, theo thứ tự đã chọn; bỏ ID trùng. Mỗi mục có thêm 'number', 'label', 'pinned' (bool). */
function rhm_get_home_branches(): array {
	$entries = rhm_home_branch_entries();
	if ( ! $entries ) {
		return array();
	}
	$branches = array_column( rhm_get_branches(), null, 'id' );
	_prime_post_caches( array_filter( array_column( $branches, 'image' ) ) );
	$items = array();
	foreach ( $entries as $id => $entry ) {
		$branch = $branches[ $id ];
		if ( '' === trim( $branch['address'] ) || ! wp_attachment_is_image( $branch['image'] ) || ! wp_get_attachment_image_src( $branch['image'], 'full' ) ) {
			continue;
		}
		$items[] = $branch + $entry;
	}
	return $items;
}

function rhm_customize_home_branches( WP_Customize_Manager $wp_customize ): void {
	$wp_customize->add_section(
		'rhm_home_branches',
		array(
			'title'       => __( 'Chi nhánh (Trang chủ)', 'themeranghammatsgcantho' ),
			'description' => __( 'Chọn chi nhánh đã xuất bản, có tên, địa chỉ và ảnh đại diện. Danh sách độc lập với chân trang; để trống sẽ ẩn section.', 'themeranghammatsgcantho' ),
			'priority'    => 34,
		)
	);
	rhm_customize_fields(
		$wp_customize,
		'rhm_home_branches',
		array(
			'rhm_home_branches_eyebrow' => array( __( 'Dòng nhỏ trên tiêu đề (để trống = ẩn)', 'themeranghammatsgcantho' ), 'text', 'sanitize_text_field', array( 'default' => rhm_home_branches_default_eyebrow() ) ),
			'rhm_home_branches_title'   => array( __( 'Tiêu đề', 'themeranghammatsgcantho' ), 'text', 'sanitize_text_field', array( 'default' => rhm_home_branches_default_title() ) ),
		)
	);
	rhm_customize_list(
		$wp_customize,
		'rhm_home_branches',
		'rhm_home_branch_ids',
		__( 'Chi nhánh hiển thị', 'themeranghammatsgcantho' ),
		__( 'Chi nhánh', 'themeranghammatsgcantho' ),
		rhm_home_branch_fields(),
		__( 'Thêm mới để chọn chi nhánh, dùng ↑ ↓ để sắp xếp hoặc xóa mục để bỏ chọn. Chi nhánh mới không tự xuất hiện trên trang chủ. Tích "Ghim" để chi nhánh hiện thành thẻ lớn ở đầu section (và ở vùng chi nhánh của chân trang), các chi nhánh còn lại hiện dạng slider bên dưới. Ô "Nhãn" hiện trên ảnh thẻ chi nhánh và trước tên chi nhánh ở chân trang; để trống = "Chi nhánh {số}" (số theo thứ tự danh sách). Không ghim chi nhánh nào: có 1–2 chi nhánh thì cả hai hiện thẻ lớn, từ 3 chi nhánh trở lên hiện slider.', 'themeranghammatsgcantho' )
	);
}
add_action( 'customize_register', 'rhm_customize_home_branches' );
