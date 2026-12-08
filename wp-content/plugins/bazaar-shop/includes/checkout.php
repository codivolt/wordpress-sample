<?php
/**
 * تسویه حساب و ثبت سفارش
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ثبت سفارش از فرم تسویه حساب.
 */
add_action( 'template_redirect', 'bshop_handle_place_order' );

function bshop_handle_place_order() {
	if ( empty( $_POST['bshop_place_order'] ) ) {
		return;
	}
	if ( empty( $_POST['bshop_checkout_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bshop_checkout_nonce'] ) ), 'bshop_place_order' ) ) {
		bshop_flash( 'نشست شما منقضی شده است، دوباره تلاش کنید.', 'error' );
		wp_safe_redirect( bshop_url( 'checkout' ) );
		exit;
	}

	$items = bshop_cart_items();
	if ( ! $items ) {
		bshop_flash( 'سبد خرید شما خالی است.', 'error' );
		wp_safe_redirect( bshop_url( 'cart' ) );
		exit;
	}

	$fields = array();
	foreach ( array( 'first_name', 'last_name', 'phone', 'email', 'province', 'city', 'address', 'postal', 'note' ) as $key ) {
		$fields[ $key ] = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
	}

	$errors = array();
	if ( '' === $fields['first_name'] ) {
		$errors[] = 'نام را وارد کنید.';
	}
	if ( '' === $fields['last_name'] ) {
		$errors[] = 'نام خانوادگی را وارد کنید.';
	}
	if ( ! preg_match( '/^0?9[0-9]{9}$/', preg_replace( '/[^0-9]/', '', $fields['phone'] ) ) ) {
		$errors[] = 'شماره موبایل معتبر وارد کنید (مثلاً ۰۹۱۲۱۲۳۴۵۶۷).';
	}
	if ( '' === $fields['city'] ) {
		$errors[] = 'شهر را وارد کنید.';
	}
	if ( strlen( trim( $fields['address'] ) ) < 10 ) {
		$errors[] = 'نشانی کامل را وارد کنید.';
	}
	if ( '' === $fields['postal'] || ! preg_match( '/^[0-9]{10}$/', preg_replace( '/[^0-9]/', '', $fields['postal'] ) ) ) {
		$errors[] = 'کد پستی ۱۰ رقمی را وارد کنید.';
	}

	$methods = bshop_payment_methods();
	$method  = isset( $_POST['payment_method'] ) ? sanitize_key( wp_unslash( $_POST['payment_method'] ) ) : '';
	if ( ! isset( $methods[ $method ] ) ) {
		$errors[] = 'روش پرداخت را انتخاب کنید.';
	}

	if ( $errors ) {
		bshop_flash( implode( ' ', $errors ), 'error' );
		wp_safe_redirect( bshop_url( 'checkout' ) );
		exit;
	}

	$totals = bshop_cart_totals();

	// بررسی موجودی نهایی
	foreach ( $items as $item ) {
		if ( null !== $item['stock'] && $item['qty'] > $item['stock'] ) {
			bshop_flash( 'موجودی «' . $item['title'] . '» کافی نیست.', 'error' );
			wp_safe_redirect( bshop_url( 'cart' ) );
			exit;
		}
	}

	$customer = array(
		'name'     => $fields['first_name'] . ' ' . $fields['last_name'],
		'phone'    => preg_replace( '/[^0-9]/', '', $fields['phone'] ),
		'email'    => $fields['email'],
		'province' => $fields['province'],
		'city'     => $fields['city'],
		'address'  => $fields['address'],
		'postal'   => preg_replace( '/[^0-9]/', '', $fields['postal'] ),
	);

	$order_items = array();
	foreach ( $items as $item ) {
		$order_items[] = array(
			'product_id' => $item['id'],
			'title'      => $item['title'],
			'price'      => $item['price'],
			'qty'        => $item['qty'],
			'subtotal'   => $item['subtotal'],
		);
	}

	$order_id = wp_insert_post(
		array(
			'post_type'   => 'bshop_order',
			'post_title'  => $customer['name'],
			'post_status' => 'pending',
			'post_author' => is_user_logged_in() ? get_current_user_id() : 1,
			'meta_input'  => array(
				'_customer'       => $customer,
				'_items'          => $order_items,
				'_subtotal'       => $totals['subtotal'],
				'_discount'       => $totals['discount'],
				'_coupon'         => $totals['coupon']['valid'] ? strtoupper( $totals['coupon_code'] ) : '',
				'_shipping'       => $totals['shipping'],
				'_tax'            => $totals['tax'],
				'_total'          => $totals['total'],
				'_payment_method' => $method,
				'_note'           => $fields['note'],
				'_user_id'        => get_current_user_id(),
				'_order_key'      => wp_generate_password( 20, false ),
			),
		)
	);

	if ( is_wp_error( $order_id ) ) {
		bshop_flash( 'ثبت سفارش با خطا مواجه شد.', 'error' );
		wp_safe_redirect( bshop_url( 'checkout' ) );
		exit;
	}

	// کاهش موجودی و افزایش شمارنده فروش
	foreach ( $items as $item ) {
		$stock = bshop_stock( $item['id'] );
		if ( null !== $stock ) {
			update_post_meta( $item['id'], '_stock', max( 0, $stock - $item['qty'] ) );
		}
		$sales = (int) get_post_meta( $item['id'], '_sales', true );
		update_post_meta( $item['id'], '_sales', $sales + $item['qty'] );
	}

	// مصرف کوپن
	if ( ! empty( $order_items ) && $totals['coupon']['valid'] && ! empty( $totals['coupon']['coupon'] ) ) {
		$coupon_id = $totals['coupon']['coupon']->ID;
		update_post_meta( $coupon_id, '_used', (int) get_post_meta( $coupon_id, '_used', true ) + 1 );
	}

	// ایجاد حساب کاربری در صورت درخواست
	if ( ! is_user_logged_in() && ! empty( $_POST['create_account'] ) && is_email( $customer['email'] ) && ! email_exists( $customer['email'] ) ) {
		$username = sanitize_user( current( explode( '@', $customer['email'] ) ) );
		$suffix   = 1;
		$base     = $username;
		while ( username_exists( $username ) ) {
			$username = $base . $suffix++;
		}
		$password = wp_generate_password( 10 );
		$user_id  = wp_insert_user(
			array(
				'user_login'   => $username,
				'user_email'   => $customer['email'],
				'user_pass'    => $password,
				'display_name' => $customer['name'],
				'first_name'   => $fields['first_name'],
				'last_name'    => $fields['last_name'],
				'role'         => 'customer',
			)
		);
		if ( ! is_wp_error( $user_id ) ) {
			update_user_meta( $user_id, 'billing_phone', $customer['phone'] );
			update_user_meta( $user_id, 'billing_address', $customer['address'] );
			update_user_meta( $user_id, 'billing_city', $customer['city'] );
			update_user_meta( $user_id, 'billing_postal', $customer['postal'] );
			wp_update_post( array( 'ID' => $order_id, 'post_author' => $user_id ) );
			update_post_meta( $order_id, '_user_id', $user_id );
			wp_new_user_notification( $user_id, null, 'user' );
		}
	}

	// پرداخت آنلاین (شبیه‌سازی درگاه)
	if ( 'online' === $method ) {
		$ref = 'DEMO-' . strtoupper( wp_generate_password( 8, false ) );
		bshop_add_transaction( $order_id, $totals['total'], 'online', $ref, 'پرداخت موفق در درگاه آزمایشی' );
		wp_update_post( array( 'ID' => $order_id, 'post_status' => 'processing' ) );
	}

	// تراکنش کارت به کارت: ثبت به‌عنوان در انتظار تأیید
	if ( 'bank' === $method ) {
		update_post_meta( $order_id, '_payment_state', 'awaiting_review' );
	}

	$key = get_post_meta( $order_id, '_order_key', true );
	bshop_cart_clear();

	// ایمیل تأیید (در صورت پیکربندی SMTP)
	$subject = 'سفارش شما در بازار ثبت شد — #' . $order_id;
	$body    = "سلام {$customer['name']},\n\nسفارش شما با شماره {$order_id} ثبت شد.\nمبلغ کل: " . bshop_price( $totals['total'] ) . "\n\nبا تشکر، بازار";
	if ( is_email( $customer['email'] ) ) {
		wp_mail( $customer['email'], $subject, $body );
	}

	wp_safe_redirect( add_query_arg( array( 'order' => $order_id, 'key' => $key ), bshop_url( 'checkout' ) ) );
	exit;
}

/**
 * دریافت سفارش جاری از طریق پارامترهای URL برای صفحه تشکر.
 */
function bshop_get_order_from_request() {
	$order_id = isset( $_GET['order'] ) ? (int) $_GET['order'] : 0;
	$key      = isset( $_GET['key'] ) ? sanitize_text_field( wp_unslash( $_GET['key'] ) ) : '';
	if ( ! $order_id ) {
		return null;
	}
	$order = get_post( $order_id );
	if ( ! $order || 'bshop_order' !== $order->post_type ) {
		return null;
	}
	$stored = get_post_meta( $order_id, '_order_key', true );
	$is_owner = is_user_logged_in() && (int) $order->post_author === get_current_user_id();
	if ( $is_owner || ( $stored && hash_equals( $stored, $key ) ) || current_user_can( 'manage_options' ) ) {
		return $order;
	}
	return null;
}

/**
 * ثبت سفارش دستی از پیشخوان (اپراتور).
 */
function bshop_create_manual_order( $customer, $items, $method = 'cod' ) {
	$subtotal = 0;
	$lines    = array();
	foreach ( $items as $product_id => $qty ) {
		$qty = (int) $qty;
		if ( $qty <= 0 ) {
			continue;
		}
		$price    = bshop_price_of( $product_id );
		$subtotal += $price * $qty;
		$lines[]   = array(
			'product_id' => $product_id,
			'title'      => get_the_title( $product_id ),
			'price'      => $price,
			'qty'        => $qty,
			'subtotal'   => $price * $qty,
		);
	}
	$shipping = (float) bshop_setting( 'shipping_cost', 0 );
	$tax      = bshop_setting( 'tax_enabled' ) ? round( $subtotal * (float) bshop_setting( 'tax_rate', 0 ) / 100 ) : 0;
	$total    = $subtotal + $shipping + $tax;

	$order_id = wp_insert_post(
		array(
			'post_type'   => 'bshop_order',
			'post_title'  => $customer['name'],
			'post_status' => 'pending',
			'post_author' => is_user_logged_in() ? get_current_user_id() : 1,
			'meta_input'  => array(
				'_customer'       => $customer,
				'_items'          => $lines,
				'_subtotal'       => $subtotal,
				'_discount'       => 0,
				'_shipping'       => $shipping,
				'_tax'            => $tax,
				'_total'          => $total,
				'_payment_method' => $method,
				'_order_key'      => wp_generate_password( 20, false ),
				'_manual'         => 1,
			),
		)
	);
	return $order_id;
}
