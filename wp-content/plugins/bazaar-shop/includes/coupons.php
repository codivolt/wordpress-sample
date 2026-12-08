<?php
/**
 * کوپن‌های تخفیف
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bshop_find_coupon( $code ) {
	$code = strtoupper( trim( $code ) );
	if ( ! $code ) {
		return null;
	}
	$q = new WP_Query(
		array(
			'post_type'      => 'bshop_coupon',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'title'          => $code,
		)
	);
	return $q->have_posts() ? $q->posts[0] : null;
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'bshop_coupon_data', 'تنظیمات کوپن', 'bshop_coupon_box', 'bshop_coupon', 'normal', 'high' );
} );

function bshop_coupon_box( $post ) {
	wp_nonce_field( 'bshop_save_coupon', 'bshop_coupon_nonce' );
	$type    = get_post_meta( $post->ID, '_type', true );
	$amount  = get_post_meta( $post->ID, '_amount', true );
	$min     = get_post_meta( $post->ID, '_min_total', true );
	$limit   = get_post_meta( $post->ID, '_limit', true );
	$used    = get_post_meta( $post->ID, '_used', true );
	$expiry  = get_post_meta( $post->ID, '_expiry', true );
	?>
	<div class="bshop-grid-3">
		<p class="form-field">
			<label for="bshop_coupon_type">نوع تخفیف</label>
			<select name="bshop_coupon_type" id="bshop_coupon_type" class="widefat">
				<option value="percent" <?php selected( $type, 'percent' ); ?>>درصدی</option>
				<option value="fixed" <?php selected( $type, 'fixed' ); ?>>مبلغ ثابت</option>
			</select>
		</p>
		<p class="form-field">
			<label for="bshop_coupon_amount">مقدار (درصد یا مبلغ)</label>
			<input type="number" min="0" step="1" class="widefat" id="bshop_coupon_amount" name="bshop_coupon_amount" value="<?php echo esc_attr( $amount ); ?>">
		</p>
		<p class="form-field">
			<label for="bshop_coupon_min">حداقل مبلغ سفارش</label>
			<input type="number" min="0" step="1" class="widefat" id="bshop_coupon_min" name="bshop_coupon_min" value="<?php echo esc_attr( $min ); ?>">
		</p>
		<p class="form-field">
			<label for="bshop_coupon_limit">حداکثر تعداد استفاده (۰ = نامحدود)</label>
			<input type="number" min="0" step="1" class="widefat" id="bshop_coupon_limit" name="bshop_coupon_limit" value="<?php echo esc_attr( $limit ); ?>">
		</p>
		<p class="form-field">
			<label for="bshop_coupon_expiry">تاریخ انقضا</label>
			<input type="date" class="widefat" id="bshop_coupon_expiry" name="bshop_coupon_expiry" value="<?php echo esc_attr( $expiry ? gmdate( 'Y-m-d', strtotime( $expiry ) ) : '' ); ?>">
		</p>
		<p class="form-field">
			<label>تعداد استفاده تاکنون</label>
			<input type="text" class="widefat" value="<?php echo esc_attr( bshop_fa_digits( $used ) ); ?>" disabled>
		</p>
	</div>
	<p class="description">عنوان کوپن همان کدی است که کاربر وارد می‌کند (مثلاً BAZAAR10).</p>
	<?php
}

add_action( 'save_post_bshop_coupon', function ( $post_id ) {
	if ( ! isset( $_POST['bshop_coupon_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bshop_coupon_nonce'] ) ), 'bshop_save_coupon' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, '_type', sanitize_text_field( wp_unslash( $_POST['bshop_coupon_type'] ?? 'percent' ) ) );
	update_post_meta( $post_id, '_amount', (float) ( $_POST['bshop_coupon_amount'] ?? 0 ) );
	update_post_meta( $post_id, '_min_total', (float) ( $_POST['bshop_coupon_min'] ?? 0 ) );
	update_post_meta( $post_id, '_limit', (int) ( $_POST['bshop_coupon_limit'] ?? 0 ) );
	$expiry = sanitize_text_field( wp_unslash( $_POST['bshop_coupon_expiry'] ?? '' ) );
	update_post_meta( $post_id, '_expiry', $expiry );
} );

add_filter( 'manage_bshop_coupon_posts_columns', function ( $cols ) {
	return array(
		'cb'        => $cols['cb'],
		'title'     => 'کد کوپن',
		'ctype'     => 'نوع',
		'camount'   => 'مقدار',
		'cmin'      => 'حداقل خرید',
		'cused'     => 'استفاده',
		'cexpiry'   => 'انقضا',
		'date'      => 'تاریخ',
	);
} );

add_action( 'manage_bshop_coupon_posts_custom_column', function ( $col, $post_id ) {
	switch ( $col ) {
		case 'ctype':
			echo 'percent' === get_post_meta( $post_id, '_type', true ) ? 'درصدی' : 'مبلغ ثابت';
			break;
		case 'camount':
			$amount = (float) get_post_meta( $post_id, '_amount', true );
			echo 'percent' === get_post_meta( $post_id, '_type', true ) ? bshop_fa_digits( $amount ) . '٪' : bshop_price( $amount );
			break;
		case 'cmin':
			echo bshop_price( (float) get_post_meta( $post_id, '_min_total', true ) );
			break;
		case 'cused':
			$limit = (int) get_post_meta( $post_id, '_limit', true );
			echo bshop_fa_digits( (int) get_post_meta( $post_id, '_used', true ) ) . ( $limit ? ' / ' . bshop_fa_digits( $limit ) : '' );
			break;
		case 'cexpiry':
			$expiry = get_post_meta( $post_id, '_expiry', true );
			echo $expiry ? bshop_date_short( strtotime( $expiry ) ) : '—';
			break;
	}
}, 10, 2 );
