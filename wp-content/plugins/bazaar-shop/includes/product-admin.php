<?php
/**
 * مدیریت محصول در پیشخوان
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'add_meta_boxes', 'bshop_product_meta_boxes' );

function bshop_product_meta_boxes() {
	add_meta_box( 'bshop_product_data', 'اطلاعات کالا', 'bshop_product_pricing_box', 'bshop_product', 'normal', 'high' );
	add_meta_box( 'bshop_product_specs', 'مشخصات فنی', 'bshop_product_specs_box', 'bshop_product', 'normal', 'default' );
	add_meta_box( 'bshop_product_gallery', 'گالری تصاویر', 'bshop_product_gallery_box', 'bshop_product', 'side', 'default' );
	add_meta_box( 'bshop_product_flags', 'ویژگی‌ها', 'bshop_product_flags_box', 'bshop_product', 'side', 'default' );
}

function bshop_product_pricing_box( $post ) {
	wp_nonce_field( 'bshop_save_product', 'bshop_product_nonce' );
	$price     = get_post_meta( $post->ID, '_price', true );
	$sale      = get_post_meta( $post->ID, '_sale_price', true );
	$sale_end  = get_post_meta( $post->ID, '_sale_end', true );
	$stock     = get_post_meta( $post->ID, '_stock', true );
	$sku       = get_post_meta( $post->ID, '_sku', true );
	$min_qty   = get_post_meta( $post->ID, '_min_qty', true );
	$featured  = get_post_meta( $post->ID, '_featured', true );
	?>
	<div class="bshop-grid-3">
		<p class="form-field">
			<label for="bshop_price">قیمت (<?php echo esc_html( bshop_setting( 'currency', 'تومان' ) ); ?>)</label>
			<input type="number" step="1" min="0" class="widefat" id="bshop_price" name="bshop_price" value="<?php echo esc_attr( $price ); ?>" placeholder="0">
		</p>
		<p class="form-field">
			<label for="bshop_sale_price">قیمت با تخفیف</label>
			<input type="number" step="1" min="0" class="widefat" id="bshop_sale_price" name="bshop_sale_price" value="<?php echo esc_attr( $sale ); ?>" placeholder="خالی = بدون تخفیف">
		</p>
		<p class="form-field">
			<label for="bshop_sale_end">پایان تخفیف</label>
			<input type="datetime-local" class="widefat" id="bshop_sale_end" name="bshop_sale_end" value="<?php echo esc_attr( $sale_end ? gmdate( 'Y-m-d\TH:i', strtotime( $sale_end ) ) : '' ); ?>">
		</p>
		<p class="form-field">
			<label for="bshop_stock">موجودی انبار</label>
			<input type="number" step="1" class="widefat" id="bshop_stock" name="bshop_stock" value="<?php echo esc_attr( $stock ); ?>" placeholder="خالی = نامحدود">
		</p>
		<p class="form-field">
			<label for="bshop_sku">کد کالا (SKU)</label>
			<input type="text" class="widefat" id="bshop_sku" name="bshop_sku" value="<?php echo esc_attr( $sku ); ?>">
		</p>
		<p class="form-field">
			<label for="bshop_min_qty">حداقل سفارش</label>
			<input type="number" min="1" class="widefat" id="bshop_min_qty" name="bshop_min_qty" value="<?php echo esc_attr( $min_qty ? $min_qty : 1 ); ?>">
		</p>
	</div>
	<p class="description">اگر «قیمت با تخفیف» را پر کنید و از قیمت اصلی کمتر باشد، درصد تخفیف به‌صورت خودکار روی کارت محصول نمایش داده می‌شود.</p>
	<?php
}

function bshop_product_specs_box( $post ) {
	$rows = bshop_get_specs( $post->ID );
	?>
	<div id="bshop-specs-rows">
		<?php
		if ( ! $rows ) {
			$rows = array( array( 'label' => '', 'value' => '' ) );
		}
		foreach ( $rows as $row ) :
			?>
			<div class="bshop-spec-row">
				<input type="text" name="bshop_spec_label[]" value="<?php echo esc_attr( $row['label'] ?? '' ); ?>" placeholder="عنوان (مثلاً جنس)">
				<input type="text" name="bshop_spec_value[]" value="<?php echo esc_attr( $row['value'] ?? '' ); ?>" placeholder="مقدار (مثلاً چرم طبیعی)">
				<button type="button" class="button bshop-remove-spec">حذف</button>
			</div>
		<?php endforeach; ?>
	</div>
	<p><button type="button" class="button" id="bshop-add-spec">+ افزودن مشخصه</button></p>
	<?php
}

function bshop_product_gallery_box( $post ) {
	$gallery = get_post_meta( $post->ID, '_gallery', true );
	$ids     = $gallery ? array_filter( array_map( 'intval', explode( ',', $gallery ) ) ) : array();
	?>
	<div id="bshop-gallery-preview" class="bshop-gallery-preview">
		<?php foreach ( $ids as $id ) : ?>
			<div class="bshop-gallery-item" data-id="<?php echo (int) $id; ?>">
				<?php echo wp_get_attachment_image( $id, 'bshop-thumb' ); ?>
				<button type="button" class="bshop-gallery-remove">×</button>
			</div>
		<?php endforeach; ?>
	</div>
	<input type="hidden" id="bshop_gallery" name="bshop_gallery" value="<?php echo esc_attr( $gallery ); ?>">
	<p><button type="button" class="button" id="bshop-gallery-add">انتخاب تصاویر گالری</button></p>
	<p class="description">تصویر شاخص همان تصویر اصلی محصول است.</p>
	<?php
}

function bshop_product_flags_box( $post ) {
	$featured = get_post_meta( $post->ID, '_featured', true );
	$badge    = get_post_meta( $post->ID, '_badge', true );
	?>
	<p>
		<label><input type="checkbox" name="bshop_featured" value="1" <?php checked( $featured, '1' ); ?>> محصول ویژه (نمایش در صفحه اصلی)</label>
	</p>
	<p class="form-field">
		<label for="bshop_badge">برچسب دلخواه</label>
		<input type="text" class="widefat" id="bshop_badge" name="bshop_badge" value="<?php echo esc_attr( $badge ); ?>" placeholder="مثلاً پرفروش">
	</p>
	<p class="description">امتیاز محصول از دیدگاه‌های ثبت‌شده کاربران محاسبه می‌شود.</p>
	<?php
}

add_action( 'save_post_bshop_product', 'bshop_save_product' );

function bshop_save_product( $post_id ) {
	if ( ! isset( $_POST['bshop_product_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bshop_product_nonce'] ) ), 'bshop_save_product' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'_price'      => 'bshop_price',
		'_sale_price' => 'bshop_sale_price',
		'_stock'      => 'bshop_stock',
		'_sku'        => 'bshop_sku',
		'_min_qty'    => 'bshop_min_qty',
		'_badge'      => 'bshop_badge',
	);
	foreach ( $fields as $meta => $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			$value = wp_unslash( $_POST[ $field ] );
			if ( in_array( $field, array( 'bshop_price', 'bshop_sale_price', 'bshop_stock', 'bshop_min_qty' ), true ) ) {
				$value = '' === $value ? '' : (float) $value;
			} else {
				$value = sanitize_text_field( $value );
			}
			update_post_meta( $post_id, $meta, $value );
		}
	}

	$sale_end = isset( $_POST['bshop_sale_end'] ) ? sanitize_text_field( wp_unslash( $_POST['bshop_sale_end'] ) ) : '';
	update_post_meta( $post_id, '_sale_end', $sale_end ? gmdate( 'Y-m-d H:i:s', strtotime( $sale_end ) ) : '' );

	update_post_meta( $post_id, '_featured', isset( $_POST['bshop_featured'] ) ? '1' : '0' );

	$gallery = isset( $_POST['bshop_gallery'] ) ? sanitize_text_field( wp_unslash( $_POST['bshop_gallery'] ) ) : '';
	update_post_meta( $post_id, '_gallery', $gallery );

	$labels = isset( $_POST['bshop_spec_label'] ) ? (array) wp_unslash( $_POST['bshop_spec_label'] ) : array();
	$values = isset( $_POST['bshop_spec_value'] ) ? (array) wp_unslash( $_POST['bshop_spec_value'] ) : array();
	$specs  = array();
	foreach ( $labels as $i => $label ) {
		$label = sanitize_text_field( $label );
		$value = sanitize_text_field( $values[ $i ] ?? '' );
		if ( '' !== $label ) {
			$specs[] = array( 'label' => $label, 'value' => $value );
		}
	}
	update_post_meta( $post_id, '_specs', $specs );
}

/* فیلتر قیمت در لیست محصولات پیشخوان */
add_action(
	'restrict_manage_posts',
	function () {
		global $typenow;
		if ( 'bshop_product' !== $typenow ) {
			return;
		}
		$term_id = isset( $_GET['bshop_cat_filter'] ) ? (int) $_GET['bshop_cat_filter'] : 0;
		wp_dropdown_categories(
			array(
				'taxonomy'        => 'bshop_cat',
				'name'            => 'bshop_cat_filter',
				'show_option_all' => 'همه دسته‌ها',
				'hide_empty'      => false,
				'selected'        => $term_id,
				'value_field'     => 'term_id',
			)
		);
	}
);
