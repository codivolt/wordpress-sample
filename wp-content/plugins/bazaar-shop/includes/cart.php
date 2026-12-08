<?php
/**
 * سبد خرید — ذخیره‌سازی در کوکی امضاشده
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BSHOP_CART_COOKIE = 'bshop_cart';
const BSHOP_COUPON_COOKIE = 'bshop_coupon';
const BSHOP_COOKIE_DAYS = 30;

function bshop_cookie_sign( $payload ) {
	return hash_hmac( 'sha256', $payload, wp_salt( 'auth' ) );
}

function bshop_cart_read() {
	if ( empty( $_COOKIE[ BSHOP_CART_COOKIE ] ) ) {
		return array();
	}
	$raw = wp_unslash( $_COOKIE[ BSHOP_CART_COOKIE ] );
	$raw = rawurldecode( $raw );
	$sep = strrpos( $raw, '|' );
	if ( false === $sep ) {
		return array();
	}
	$payload = substr( $raw, 0, $sep );
	$sig     = substr( $raw, $sep + 1 );
	if ( ! hash_equals( bshop_cookie_sign( $payload ), $sig ) ) {
		return array();
	}
	$data = json_decode( base64_decode( $payload ), true );
	return is_array( $data ) ? array_map( 'intval', $data ) : array();
}

function bshop_cart_write( $items ) {
	$items = array_filter( array_map( 'intval', $items ) );
	$items = array_filter(
		$items,
		function ( $qty ) {
			return $qty > 0;
		}
	);
	$payload = base64_encode( wp_json_encode( $items ) );
	$value   = $payload . '|' . bshop_cookie_sign( $payload );
	$expire  = time() + ( BSHOP_COOKIE_DAYS * DAY_IN_SECONDS );
	setcookie( BSHOP_CART_COOKIE, rawurlencode( $value ), $expire, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
	$_COOKIE[ BSHOP_CART_COOKIE ] = rawurlencode( $value );

	if ( is_user_logged_in() ) {
		update_user_meta( get_current_user_id(), '_bshop_cart', $items );
	}
	return $items;
}

function bshop_cart_add( $product_id, $qty = 1 ) {
	$product_id = (int) $product_id;
	if ( 'bshop_product' !== get_post_type( $product_id ) || 'publish' !== get_post_status( $product_id ) ) {
		return new WP_Error( 'invalid', 'محصول یافت نشد.' );
	}
	if ( ! bshop_in_stock( $product_id ) ) {
		return new WP_Error( 'stock', 'این محصول موجود نیست.' );
	}
	$items = bshop_cart_read();
	$qty   = max( 1, (int) $qty );
	$stock = bshop_stock( $product_id );
	$items[ $product_id ] = ( $items[ $product_id ] ?? 0 ) + $qty;
	if ( null !== $stock ) {
		$items[ $product_id ] = min( $items[ $product_id ], $stock );
	}
	bshop_cart_write( $items );
	return true;
}

function bshop_cart_update( $product_id, $qty ) {
	$items = bshop_cart_read();
	$qty   = (int) $qty;
	if ( $qty <= 0 ) {
		unset( $items[ $product_id ] );
	} else {
		$stock = bshop_stock( $product_id );
		if ( null !== $stock ) {
			$qty = min( $qty, $stock );
		}
		$items[ $product_id ] = $qty;
	}
	bshop_cart_write( $items );
	return true;
}

function bshop_cart_remove( $product_id ) {
	$items = bshop_cart_read();
	unset( $items[ $product_id ] );
	bshop_cart_write( $items );
	return true;
}

function bshop_cart_clear() {
	bshop_cart_write( array() );
	bshop_cart_set_coupon( '' );
}

/**
 * اقلام سبد خرید همراه اطلاعات محصول.
 */
function bshop_cart_items() {
	$items = bshop_cart_read();
	$out   = array();
	foreach ( $items as $id => $qty ) {
		$product = get_post( $id );
		if ( ! $product || 'publish' !== $product->post_status ) {
			continue;
		}
		$prices = bshop_product_prices( $id );
		$out[]  = array(
			'id'       => $id,
			'title'    => get_the_title( $id ),
			'slug'     => get_permalink( $id ),
			'price'    => $prices['final'],
			'regular'  => $prices['regular'],
			'qty'      => (int) $qty,
			'subtotal' => $prices['final'] * (int) $qty,
			'image'    => bshop_image( $id, 'bshop-thumb' ),
			'stock'    => bshop_stock( $id ),
		);
	}
	return $out;
}

function bshop_cart_count() {
	$items = bshop_cart_read();
	return array_sum( $items );
}

function bshop_cart_subtotal() {
	$sum = 0;
	foreach ( bshop_cart_items() as $item ) {
		$sum += $item['subtotal'];
	}
	return $sum;
}

/* -------------------------------------------------------------------------
 * کوپن
 * ---------------------------------------------------------------------- */

function bshop_cart_coupon() {
	if ( empty( $_COOKIE[ BSHOP_COUPON_COOKIE ] ) ) {
		return '';
	}
	$code = sanitize_text_field( wp_unslash( $_COOKIE[ BSHOP_COUPON_COOKIE ] ) );
	return strtoupper( $code );
}

function bshop_cart_set_coupon( $code ) {
	$code = strtoupper( sanitize_text_field( $code ) );
	if ( '' === $code ) {
		setcookie( BSHOP_COUPON_COOKIE, '', time() - 3600, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
		unset( $_COOKIE[ BSHOP_COUPON_COOKIE ] );
		return;
	}
	setcookie( BSHOP_COUPON_COOKIE, $code, time() + ( BSHOP_COOKIE_DAYS * DAY_IN_SECONDS ), COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
	$_COOKIE[ BSHOP_COUPON_COOKIE ] = $code;
}

/**
 * محاسبه تخفیف کوپن.
 */
function bshop_coupon_discount( $code, $subtotal ) {
	if ( ! $code ) {
		return array( 'valid' => false, 'discount' => 0, 'message' => '' );
	}
	$coupon = bshop_find_coupon( $code );
	if ( ! $coupon ) {
		return array( 'valid' => false, 'discount' => 0, 'message' => 'کد تخفیف معتبر نیست.' );
	}

	$expiry = get_post_meta( $coupon->ID, '_expiry', true );
	if ( $expiry && strtotime( $expiry ) < time() ) {
		return array( 'valid' => false, 'discount' => 0, 'message' => 'این کد تخفیف منقضی شده است.' );
	}
	$limit = (int) get_post_meta( $coupon->ID, '_limit', true );
	$used  = (int) get_post_meta( $coupon->ID, '_used', true );
	if ( $limit > 0 && $used >= $limit ) {
		return array( 'valid' => false, 'discount' => 0, 'message' => 'ظرفیت استفاده از این کد تکمیل شده است.' );
	}
	$min = (float) get_post_meta( $coupon->ID, '_min_total', true );
	if ( $min > 0 && $subtotal < $min ) {
		return array( 'valid' => false, 'discount' => 0, 'message' => 'حداقل مبلغ سفارش برای این کد ' . bshop_price( $min ) . ' است.' );
	}

	$type   = get_post_meta( $coupon->ID, '_type', true );
	$amount = (float) get_post_meta( $coupon->ID, '_amount', true );
	$discount = ( 'percent' === $type ) ? $subtotal * ( $amount / 100 ) : $amount;
	$discount = min( $discount, $subtotal );

	return array(
		'valid'    => true,
		'discount' => round( $discount ),
		'message'  => 'کد تخفیف اعمال شد.',
		'coupon'   => $coupon,
	);
}

/**
 * جمع‌بندی سبد خرید.
 */
function bshop_cart_totals() {
	$subtotal = bshop_cart_subtotal();
	$code     = bshop_cart_coupon();
	$coupon   = bshop_coupon_discount( $code, $subtotal );
	$discount = $coupon['valid'] ? $coupon['discount'] : 0;

	$tax_rate = (float) bshop_setting( 'tax_rate', 0 );
	$tax      = bshop_setting( 'tax_enabled' ) ? round( ( $subtotal - $discount ) * $tax_rate / 100 ) : 0;

	$shipping     = (float) bshop_setting( 'shipping_cost', 0 );
	$free_min     = (float) bshop_setting( 'free_shipping_min', 0 );
	$base         = $subtotal - $discount;
	if ( $subtotal <= 0 ) {
		$shipping = 0;
	} elseif ( $free_min > 0 && $base >= $free_min ) {
		$shipping = 0;
	}

	$total = $base + $shipping + $tax;

	return array(
		'subtotal'      => $subtotal,
		'discount'      => $discount,
		'shipping'      => $shipping,
		'tax'           => $tax,
		'tax_rate'      => $tax_rate,
		'total'         => round( $total ),
		'coupon'        => $coupon,
		'coupon_code'   => $code,
		'count'         => bshop_cart_count(),
		'free_remaining'=> ( $free_min > 0 && $base < $free_min ) ? $free_min - $base : 0,
		'free_min'      => $free_min,
	);
}

/* -------------------------------------------------------------------------
 * پاکسازی ستاره‌دار
 * ---------------------------------------------------------------------- */

add_action( 'template_redirect', 'bshop_handle_cart_actions' );

function bshop_handle_cart_actions() {
	if ( empty( $_GET['bshop_action'] ) ) {
		return;
	}
	$action = sanitize_key( wp_unslash( $_GET['bshop_action'] ) );

	if ( ! in_array( $action, array( 'add_to_cart', 'update_cart', 'remove_item', 'apply_coupon', 'remove_coupon' ), true ) ) {
		return;
	}

	if ( empty( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'bshop_action_' . $action ) ) {
		wp_die( 'درخواست نامعتبر است.', 'خطا', array( 'response' => 403 ) );
	}

	$redirect = wp_get_referer() ? wp_get_referer() : bshop_url( 'shop' );

	switch ( $action ) {
		case 'add_to_cart':
			$id  = isset( $_GET['product'] ) ? (int) $_GET['product'] : 0;
			$qty = isset( $_GET['qty'] ) ? (int) $_GET['qty'] : 1;
			$res = bshop_cart_add( $id, $qty );
			if ( is_wp_error( $res ) ) {
				bshop_flash( $res->get_error_message(), 'error' );
			} else {
				bshop_flash( 'محصول به سبد خرید اضافه شد.' );
				$redirect = add_query_arg( 'added', 1, $redirect );
			}
			break;
		case 'update_cart':
			if ( isset( $_GET['qty'] ) && is_array( $_GET['qty'] ) ) {
				foreach ( wp_unslash( $_GET['qty'] ) as $pid => $qty ) {
					bshop_cart_update( (int) $pid, (int) $qty );
				}
			}
			bshop_flash( 'سبد خرید به‌روزرسانی شد.' );
			break;
		case 'remove_item':
			bshop_cart_remove( isset( $_GET['product'] ) ? (int) $_GET['product'] : 0 );
			bshop_flash( 'محصول از سبد خرید حذف شد.' );
			break;
		case 'apply_coupon':
			$code = isset( $_GET['coupon'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_GET['coupon'] ) ) ) : '';
			$res  = bshop_coupon_discount( $code, bshop_cart_subtotal() );
			if ( $res['valid'] ) {
				bshop_cart_set_coupon( $code );
				bshop_flash( 'کد تخفیف با موفقیت اعمال شد.' );
			} else {
				bshop_flash( $res['message'], 'error' );
			}
			break;
		case 'remove_coupon':
			bshop_cart_set_coupon( '' );
			bshop_flash( 'کد تخفیف حذف شد.' );
			break;
	}

	wp_safe_redirect( $redirect );
	exit;
}
