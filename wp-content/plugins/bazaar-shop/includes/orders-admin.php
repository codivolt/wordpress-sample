<?php
/**
 * مدیریت سفارش‌ها در پیشخوان + فاکتور
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'bshop_order_details', 'جزئیات سفارش', 'bshop_order_box', 'bshop_order', 'normal', 'high' );
	add_meta_box( 'bshop_order_sidebar', 'وضعیت و پرداخت', 'bshop_order_sidebar_box', 'bshop_order', 'side', 'high' );
} );

function bshop_order_box( $post ) {
	$order_id = $post->ID;
	$customer = get_post_meta( $order_id, '_customer', true );
	$items    = get_post_meta( $order_id, '_items', true );
	$items    = is_array( $items ) ? $items : array();
	$note     = get_post_meta( $order_id, '_note', true );
	$key      = get_post_meta( $order_id, '_order_key', true );
	?>
	<div class="bshop-order-wrap">
		<div class="bshop-order-head">
			<div>
				<strong>سفارش #<?php echo bshop_fa_digits( $order_id ); ?></strong>
				<span class="bshop-muted"><?php echo esc_html( bshop_date( get_post_timestamp( $order_id ), true ) ); ?></span>
			</div>
			<div class="bshop-order-actions">
				<a class="button" target="_blank" href="<?php echo esc_url( add_query_arg( array( 'page' => 'bshop-invoice', 'order' => $order_id, 'print' => 1 ), admin_url( 'admin.php' ) ) ); ?>">چاپ فاکتور</a>
			</div>
		</div>

		<div class="bshop-two-col">
			<div class="bshop-panel">
				<h3>مشتری</h3>
				<?php if ( is_array( $customer ) ) : ?>
					<p><strong><?php echo esc_html( $customer['name'] ?? '' ); ?></strong></p>
					<p dir="ltr" style="text-align:right"><?php echo esc_html( $customer['phone'] ?? '' ); ?></p>
					<?php if ( ! empty( $customer['email'] ) ) : ?>
						<p dir="ltr" style="text-align:right"><?php echo esc_html( $customer['email'] ); ?></p>
					<?php endif; ?>
					<p><?php echo esc_html( ( $customer['province'] ?? '' ) . ' — ' . ( $customer['city'] ?? '' ) ); ?></p>
					<p><?php echo esc_html( $customer['address'] ?? '' ); ?></p>
					<p>کد پستی: <?php echo esc_html( bshop_fa_digits( $customer['postal'] ?? '' ) ); ?></p>
				<?php endif; ?>
			</div>

			<div class="bshop-panel">
				<h3>اطلاعات پرداخت</h3>
				<?php
				$methods = bshop_payment_methods();
				$method  = get_post_meta( $order_id, '_payment_method', true );
				$state   = bshop_order_payment_state( $order_id );
				?>
				<p>روش: <?php echo esc_html( $methods[ $method ]['label'] ?? $method ); ?></p>
				<p>وضعیت: <span class="bshop-status" style="--c:<?php echo esc_attr( $state['color'] ); ?>"><?php echo esc_html( $state['label'] ); ?></span></p>
				<p>پرداخت‌شده: <strong><?php echo bshop_price( bshop_order_paid( $order_id ) ); ?></strong></p>
				<p>مانده: <strong><?php echo bshop_price( max( 0, bshop_order_total( $order_id ) - bshop_order_paid( $order_id ) ) ); ?></strong></p>
				<?php $tracking = get_post_meta( $order_id, '_tracking_code', true ); ?>
				<p>کد رهگیری پستی: <code dir="ltr"><?php echo esc_html( $tracking ? $tracking : '—' ); ?></code></p>
				<p class="bshop-muted">لینک پیگیری مشتری:<br><code style="word-break:break-all" dir="ltr"><?php echo esc_html( add_query_arg( array( 'order' => $order_id, 'key' => $key ), bshop_url( 'checkout' ) ) ); ?></code></p>
			</div>
		</div>

		<h3>اقلام سفارش</h3>
		<table class="widefat bshop-table">
			<thead>
				<tr><th>محصول</th><th>قیمت واحد</th><th>تعداد</th><th>جمع</th></tr>
			</thead>
			<tbody>
				<?php foreach ( $items as $item ) : ?>
					<tr>
						<td>
							<?php if ( ! empty( $item['product_id'] ) ) : ?>
								<a href="<?php echo esc_url( get_edit_post_link( $item['product_id'] ) ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
							<?php else : ?>
								<?php echo esc_html( $item['title'] ); ?>
							<?php endif; ?>
						</td>
						<td><?php echo bshop_price( $item['price'] ); ?></td>
						<td><?php echo bshop_fa_digits( $item['qty'] ); ?></td>
						<td><?php echo bshop_price( $item['subtotal'] ); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
			<tfoot>
				<tr><td colspan="3" style="text-align:left">جمع کالاها</td><td><?php echo bshop_price( (float) get_post_meta( $order_id, '_subtotal', true ) ); ?></td></tr>
				<?php if ( (float) get_post_meta( $order_id, '_discount', true ) > 0 ) : ?>
					<tr><td colspan="3" style="text-align:left">تخفیف<?php echo get_post_meta( $order_id, '_coupon', true ) ? ' (' . esc_html( get_post_meta( $order_id, '_coupon', true ) ) . ')' : ''; ?></td><td>− <?php echo bshop_price( (float) get_post_meta( $order_id, '_discount', true ) ); ?></td></tr>
				<?php endif; ?>
				<tr><td colspan="3" style="text-align:left">هزینه ارسال</td><td><?php echo bshop_price( (float) get_post_meta( $order_id, '_shipping', true ) ); ?></td></tr>
				<tr><td colspan="3" style="text-align:left">مالیات</td><td><?php echo bshop_price( (float) get_post_meta( $order_id, '_tax', true ) ); ?></td></tr>
				<tr><td colspan="3" style="text-align:left"><strong>مبلغ نهایی</strong></td><td><strong><?php echo bshop_price( (float) get_post_meta( $order_id, '_total', true ) ); ?></strong></td></tr>
			</tfoot>
		</table>

		<?php if ( $note ) : ?>
			<h3>یادداشت مشتری</h3>
			<p class="bshop-note"><?php echo esc_html( $note ); ?></p>
		<?php endif; ?>

		<h3>تراکنش‌ها</h3>
		<?php
		$payments = get_post_meta( $order_id, '_payments', true );
		if ( is_array( $payments ) && $payments ) :
			?>
			<table class="widefat bshop-table">
				<thead><tr><th>تاریخ</th><th>مبلغ</th><th>روش</th><th>مرجع</th><th>توضیح</th></tr></thead>
				<tbody>
				<?php foreach ( $payments as $p ) : ?>
					<tr>
						<td><?php echo esc_html( bshop_date( strtotime( $p['date'] ), true ) ); ?></td>
						<td><?php echo bshop_price( $p['amount'] ); ?></td>
						<td><?php echo esc_html( $p['method'] ); ?></td>
						<td dir="ltr"><?php echo esc_html( $p['ref'] ); ?></td>
						<td><?php echo esc_html( $p['note'] ); ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		<?php else : ?>
			<p class="bshop-muted">تراکنشی ثبت نشده است.</p>
		<?php endif; ?>
	</div>
	<?php
}

function bshop_order_sidebar_box( $post ) {
	$order_id = $post->ID;
	$status   = get_post_status( $order_id );
	$tracking = get_post_meta( $order_id, '_tracking_code', true );
	$total    = bshop_order_total( $order_id );
	$remaining = max( 0, $total - bshop_order_paid( $order_id ) );
	?>
	<p><label><strong>وضعیت سفارش</strong></label></p>
	<select name="bshop_order_status" class="widefat">
		<option value="pending" <?php selected( $status, 'pending' ); ?>>در انتظار پرداخت</option>
		<?php foreach ( bshop_order_statuses() as $slug => $data ) : ?>
			<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $status, $slug ); ?>><?php echo esc_html( $data['label'] ); ?></option>
		<?php endforeach; ?>
	</select>

	<p style="margin-top:14px"><label><strong>کد رهگیری پستی</strong></label>
		<input type="text" class="widefat" name="bshop_tracking" value="<?php echo esc_attr( $tracking ); ?>">
	</p>

	<hr>

	<p><strong>ثبت پرداخت جدید</strong></p>
	<p><label>مبلغ (خالی = مانده <?php echo esc_html( bshop_price( $remaining ) ); ?>)</label>
		<input type="number" min="0" step="1" class="widefat" name="bshop_payment_amount" value="">
	</p>
	<p><label>روش</label>
		<select name="bshop_payment_method" class="widefat">
			<option value="cod">نقدی / در محل</option>
			<option value="bank">کارت به کارت</option>
			<option value="online">درگاه آنلاین</option>
			<option value="pos">کارتخوان</option>
		</select>
	</p>
	<p><label>شماره مرجع</label>
		<input type="text" class="widefat" name="bshop_payment_ref" value="">
	</p>
	<p class="bshop-muted">پس از ثبت، سفارش به وضعیت «در حال پردازش» منتقل می‌شود.</p>
	<?php
}

/**
 * ذخیره تغییرات سفارش از صفحه ویرایش.
 */
add_action( 'save_post_bshop_order', function ( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['bshop_order_status'] ) && '' !== $_POST['bshop_order_status'] ) {
		$new = sanitize_key( wp_unslash( $_POST['bshop_order_status'] ) );
		if ( in_array( $new, array_merge( array( 'pending' ), array_keys( bshop_order_statuses() ) ), true ) ) {
			remove_action( 'save_post_bshop_order', __FUNCTION__ );
			wp_update_post( array( 'ID' => $post_id, 'post_status' => $new ) );
		}
	}

	if ( isset( $_POST['bshop_tracking'] ) ) {
		update_post_meta( $post_id, '_tracking_code', sanitize_text_field( wp_unslash( $_POST['bshop_tracking'] ) ) );
	}

	$amount = isset( $_POST['bshop_payment_amount'] ) ? (float) $_POST['bshop_payment_amount'] : 0;
	if ( $amount > 0 ) {
		$remaining = max( 0, bshop_order_total( $post_id ) - bshop_order_paid( $post_id ) );
		if ( $amount > $remaining && $remaining > 0 ) {
			$amount = $remaining;
		}
		$method = sanitize_key( wp_unslash( $_POST['bshop_payment_method'] ?? 'cod' ) );
		$ref    = sanitize_text_field( wp_unslash( $_POST['bshop_payment_ref'] ?? '' ) );
		bshop_add_transaction( $post_id, $amount, $method, $ref, 'ثبت دستی از پیشخوان' );
	}
} );

/* -------------------------------------------------------------------------
 * فاکتور قابل چاپ
 * ---------------------------------------------------------------------- */

add_action( 'admin_menu', function () {
	add_submenu_page( null, 'فاکتور سفارش', 'فاکتور', 'manage_options', 'bshop-invoice', 'bshop_render_invoice' );
} );

function bshop_render_invoice() {
	$order_id = isset( $_GET['order'] ) ? (int) $_GET['order'] : 0;
	if ( ! $order_id || 'bshop_order' !== get_post_type( $order_id ) ) {
		wp_die( 'سفارش یافت نشد.' );
	}
	bshop_invoice_html( $order_id, true );
	exit;
}

/**
 * خروجی HTML فاکتور.
 */
function bshop_invoice_html( $order_id, $admin = false ) {
	$customer = get_post_meta( $order_id, '_customer', true );
	$items    = get_post_meta( $order_id, '_items', true );
	$items    = is_array( $items ) ? $items : array();
	$print    = ! empty( $_GET['print'] );
	?>
	<!DOCTYPE html>
	<html lang="fa" dir="rtl">
	<head>
		<meta charset="utf-8">
		<title>فاکتور سفارش #<?php echo (int) $order_id; ?></title>
		<style>
			* { box-sizing: border-box; }
			body { font-family: Tahoma, "Iranian Sans", sans-serif; background: #f5f6f8; margin: 0; padding: 30px; color: #1f2430; }
			.invoice { max-width: 800px; margin: 0 auto; background: #fff; border-radius: 14px; padding: 34px; box-shadow: 0 10px 40px rgba(15,23,42,.08); }
			.head { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #eef0f4; padding-bottom: 18px; margin-bottom: 24px; }
			.logo { font-size: 24px; font-weight: 800; letter-spacing: -.5px; color: #4f46e5; }
			.logo small { display: block; font-size: 12px; font-weight: 400; color: #7a8496; margin-top: 4px; }
			.meta { text-align: left; font-size: 13px; line-height: 1.9; color: #4b5563; }
			.badge { display: inline-block; padding: 3px 10px; border-radius: 20px; background: #eef2ff; color: #4338ca; font-size: 12px; }
			.grid { display: flex; gap: 24px; margin-bottom: 24px; }
			.box { flex: 1; background: #f8f9fc; border-radius: 10px; padding: 14px 18px; font-size: 13px; line-height: 2; }
			.box h4 { margin: 0 0 6px; font-size: 13px; color: #6b7280; font-weight: 600; }
			table { width: 100%; border-collapse: collapse; font-size: 13px; }
			th { background: #f3f4f8; text-align: right; padding: 10px; font-weight: 600; color: #4b5563; }
			td { padding: 10px; border-bottom: 1px solid #eef0f4; }
			tfoot td { border: none; padding: 6px 10px; }
			tfoot tr.total td { border-top: 2px solid #eef0f4; padding-top: 12px; font-size: 15px; font-weight: 800; }
			.footer { margin-top: 28px; font-size: 12px; color: #8b93a5; text-align: center; }
			.toolbar { max-width: 800px; margin: 0 auto 16px; text-align: left; }
			.btn { background: #4f46e5; color: #fff; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-size: 14px; }
			@media print { body { background: #fff; padding: 0; } .invoice { box-shadow: none; } .toolbar { display: none; } }
		</style>
	</head>
	<body>
		<?php if ( $print ) : ?>
			<div class="toolbar"><button class="btn" onclick="window.print()">چاپ فاکتور</button></div>
		<?php endif; ?>
		<div class="invoice">
			<div class="head">
				<div class="logo">بازار <small>فروشگاه آنلاین کالای دیجیتال</small></div>
				<div class="meta">
					<div>فاکتور فروش <strong>#<?php echo bshop_fa_digits( $order_id ); ?></strong></div>
					<div><?php echo esc_html( bshop_date( get_post_timestamp( $order_id ) ) ); ?></div>
					<div class="badge"><?php echo esc_html( bshop_status_label( get_post_status( $order_id ) ) ); ?></div>
				</div>
			</div>
			<div class="grid">
				<div class="box">
					<h4>خریدار</h4>
					<?php echo esc_html( $customer['name'] ?? '' ); ?><br>
					<?php echo esc_html( $customer['phone'] ?? '' ); ?><br>
					<?php echo esc_html( ( $customer['city'] ?? '' ) . '، ' . ( $customer['address'] ?? '' ) ); ?><br>
					کد پستی: <?php echo esc_html( bshop_fa_digits( $customer['postal'] ?? '' ) ); ?>
				</div>
				<div class="box">
					<h4>فروشنده</h4>
					<?php echo esc_html( bshop_setting( 'store_address' ) ); ?><br>
					تلفن: <?php echo esc_html( bshop_setting( 'store_phone' ) ); ?><br>
					ایمیل: <?php echo esc_html( bshop_setting( 'store_email' ) ); ?>
				</div>
			</div>
			<table>
				<thead>
					<tr><th>#</th><th>نام کالا</th><th>تعداد</th><th>قیمت واحد</th><th>جمع</th></tr>
				</thead>
				<tbody>
					<?php foreach ( $items as $i => $item ) : ?>
						<tr>
							<td><?php echo bshop_fa_digits( $i + 1 ); ?></td>
							<td><?php echo esc_html( $item['title'] ); ?></td>
							<td><?php echo bshop_fa_digits( $item['qty'] ); ?></td>
							<td><?php echo bshop_price( $item['price'] ); ?></td>
							<td><?php echo bshop_price( $item['subtotal'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
				<tfoot>
					<tr><td colspan="4" style="text-align:left">جمع کالاها</td><td><?php echo bshop_price( (float) get_post_meta( $order_id, '_subtotal', true ) ); ?></td></tr>
					<?php if ( (float) get_post_meta( $order_id, '_discount', true ) > 0 ) : ?>
						<tr><td colspan="4" style="text-align:left">تخفیف</td><td>− <?php echo bshop_price( (float) get_post_meta( $order_id, '_discount', true ) ); ?></td></tr>
					<?php endif; ?>
					<tr><td colspan="4" style="text-align:left">هزینه ارسال</td><td><?php echo bshop_price( (float) get_post_meta( $order_id, '_shipping', true ) ); ?></td></tr>
					<tr><td colspan="4" style="text-align:left">مالیات بر ارزش افزوده</td><td><?php echo bshop_price( (float) get_post_meta( $order_id, '_tax', true ) ); ?></td></tr>
					<tr class="total"><td colspan="4" style="text-align:left">مبلغ قابل پرداخت</td><td><?php echo bshop_price( (float) get_post_meta( $order_id, '_total', true ) ); ?></td></tr>
				</tfoot>
			</table>
			<div class="footer">این فاکتور به صورت خودکار توسط سامانه بازار صادر شده است.</div>
		</div>
	</body>
	</html>
	<?php
}
