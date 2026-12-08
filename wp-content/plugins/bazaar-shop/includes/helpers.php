<?php
/**
 * توابع کمکی فروشگاه
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * خواندن تنظیمات فروشگاه.
 */
function bshop_setting( $key, $default = '' ) {
	static $settings = null;
	if ( null === $settings ) {
		$settings = wp_parse_args(
			(array) get_option( 'bshop_settings', array() ),
			bshop_default_settings_array()
		);
	}
	return isset( $settings[ $key ] ) && '' !== $settings[ $key ] ? $settings[ $key ] : $default;
}

function bshop_default_settings_array() {
	return array(
		'currency'          => 'تومان',
		'shipping_cost'     => 59000,
		'free_shipping_min' => 2000000,
		'tax_rate'          => 9,
		'tax_enabled'       => 1,
		'low_stock'         => 3,
		'store_phone'       => '۰۲۱-۹۱۰۰۲۲۳۳',
		'store_email'       => 'info@bazaar.local',
		'store_address'     => 'تهران، خیابان ولیعصر، برج بازار، طبقه ۵',
		'store_hours'       => 'شنبه تا پنجشنبه ۹ تا ۱۸',
		'cod_enabled'       => 1,
		'bank_enabled'      => 1,
		'bank_card'         => '6037-9911-2233-4455',
		'bank_owner'        => 'شرکت بازار تجارت',
		'online_enabled'    => 1,
		'instagram'         => 'https://instagram.com',
		'telegram'          => 'https://telegram.org',
		'whatsapp'          => '',
		'vazirmatn_local'   => 0,
	);
}

function bshop_default_settings() {
	if ( ! get_option( 'bshop_settings' ) ) {
		update_option( 'bshop_settings', bshop_default_settings_array() );
	}
}

/**
 * آدرس صفحات فروشگاه.
 */
function bshop_url( $key ) {
	$id = (int) get_option( 'bshop_page_' . $key );
	if ( $id ) {
		return get_permalink( $id );
	}
	$fallback = array(
		'shop'     => home_url( '/shop/' ),
		'cart'     => home_url( '/cart/' ),
		'checkout' => home_url( '/checkout/' ),
		'account'  => home_url( '/account/' ),
		'compare'  => home_url( '/compare/' ),
	);
	return $fallback[ $key ] ?? home_url( '/' );
}

/**
 * تبدیل ارقام لاتین به فارسی.
 */
function bshop_fa_digits( $string ) {
	$en = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );
	$fa = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );
	return str_replace( $en, $fa, (string) $string );
}

/**
 * قالب‌بندی قیمت.
 */
function bshop_price( $amount, $with_currency = true ) {
	$amount = (float) $amount;
	$out    = bshop_fa_digits( number_format( $amount, 0, '.', '،' ) );
	if ( $with_currency ) {
		$out .= ' ' . bshop_setting( 'currency', 'تومان' );
	}
	return $out;
}

/**
 * تبدیل تاریخ میلادی به شمسی.
 */
function bshop_jalali_parts( $gy, $gm, $gd ) {
	$g_d_m = array( 0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334 );
	$jy    = ( $gy <= 1600 ) ? 0 : 979;
	$gy   -= ( $gy <= 1600 ) ? 621 : 1600;
	$gy2   = ( $gm > 2 ) ? ( $gy + 1 ) : $gy;
	$days  = ( 365 * $gy ) + (int) ( ( $gy2 + 3 ) / 4 ) - (int) ( ( $gy2 + 99 ) / 100 ) + (int) ( ( $gy2 + 399 ) / 400 ) - 80 + $gd + $g_d_m[ $gm - 1 ];
	$jy   += 33 * (int) ( $days / 12053 );
	$days  = $days % 12053;
	$jy   += 4 * (int) ( $days / 1461 );
	$days  = $days % 1461;
	if ( $days > 365 ) {
		$jy  += (int) ( ( $days - 1 ) / 365 );
		$days = ( $days - 1 ) % 365;
	}
	$jm = ( $days < 186 ) ? 1 + (int) ( $days / 31 ) : 7 + (int) ( ( $days - 186 ) / 30 );
	$jd = 1 + ( ( $days < 186 ) ? ( $days % 31 ) : ( ( $days - 186 ) % 30 ) );
	return array( $jy, $jm, $jd );
}

/**
 * تاریخ شمسی خوانا.
 */
function bshop_date( $timestamp = null, $with_time = false ) {
	$timestamp = $timestamp ? $timestamp : current_time( 'timestamp' );
	list( $jy, $jm, $jd ) = bshop_jalali_parts( (int) gmdate( 'Y', $timestamp ), (int) gmdate( 'n', $timestamp ), (int) gmdate( 'j', $timestamp ) );
	$months = array( '', 'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند' );
	$out    = bshop_fa_digits( $jd ) . ' ' . $months[ $jm ] . ' ' . bshop_fa_digits( $jy );
	if ( $with_time ) {
		$out .= ' - ' . bshop_fa_digits( gmdate( 'H:i', $timestamp ) );
	}
	return $out;
}

function bshop_date_short( $timestamp = null ) {
	$timestamp = $timestamp ? $timestamp : current_time( 'timestamp' );
	list( $jy, $jm, $jd ) = bshop_jalali_parts( (int) gmdate( 'Y', $timestamp ), (int) gmdate( 'n', $timestamp ), (int) gmdate( 'j', $timestamp ) );
	return bshop_fa_digits( sprintf( '%04d/%02d/%02d', $jy, $jm, $jd ) );
}

/**
 * قیمت محصول (قیمت اصلی، حراج، نهایی و درصد تخفیف).
 */
function bshop_product_prices( $product_id ) {
	$regular = (float) get_post_meta( $product_id, '_price', true );
	$sale    = (float) get_post_meta( $product_id, '_sale_price', true );
	$sale_to = get_post_meta( $product_id, '_sale_end', true );
	if ( $sale > 0 && $sale_to && strtotime( $sale_to ) < time() ) {
		$sale = 0;
	}
	$final = ( $sale > 0 && $sale < $regular ) ? $sale : $regular;
	$off   = ( $sale > 0 && $regular > 0 && $sale < $regular ) ? (int) round( ( ( $regular - $sale ) / $regular ) * 100 ) : 0;
	return array(
		'regular' => $regular,
		'sale'    => $sale,
		'final'   => $final,
		'off'     => $off,
		'on_sale' => $off > 0,
	);
}

function bshop_price_of( $product_id ) {
	$p = bshop_product_prices( $product_id );
	return $p['final'];
}

function bshop_stock( $product_id ) {
	$stock = get_post_meta( $product_id, '_stock', true );
	return '' === $stock ? null : (int) $stock;
}

function bshop_in_stock( $product_id ) {
	$stock = bshop_stock( $product_id );
	return null === $stock || $stock > 0;
}

/**
 * تصویر شاخص محصول.
 */
function bshop_image( $product_id, $size = 'bshop-card' ) {
	$thumb = get_post_thumbnail_id( $product_id );
	if ( $thumb ) {
		$img = wp_get_attachment_image( $thumb, $size, false, array( 'loading' => 'lazy', 'alt' => get_the_title( $product_id ) ) );
		if ( $img ) {
			return $img;
		}
	}
	return '<span class="bshop-noimg"><svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="9" cy="9" r="2"/><path d="m21 15-5-5L5 21"/></svg></span>';
}

function bshop_image_url( $product_id, $size = 'bshop-card' ) {
	$thumb = get_post_thumbnail_id( $product_id );
	if ( $thumb ) {
		$src = wp_get_attachment_image_src( $thumb, $size );
		if ( $src ) {
			return $src[0];
		}
	}
	return '';
}

/**
 * امتیاز محصول از دیدگاه‌ها.
 */
function bshop_rating( $product_id ) {
	$comments = get_comments(
		array(
			'post_id' => $product_id,
			'status'  => 'approve',
			'type'    => 'comment',
		)
	);
	$sum = 0;
	$n   = 0;
	foreach ( $comments as $c ) {
		$r = (int) get_comment_meta( $c->comment_ID, 'rating', true );
		if ( $r > 0 ) {
			$sum += $r;
			$n++;
		}
	}
	return array(
		'avg'   => $n ? round( $sum / $n, 1 ) : 0,
		'count' => $n,
	);
}

function bshop_stars( $rating, $size = 14 ) {
	$out = '<span class="bshop-stars" style="--size:' . (int) $size . 'px" aria-label="' . esc_attr( bshop_fa_digits( $rating ) ) . ' از ۵">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$cls = $i <= round( $rating ) ? 'is-full' : '';
		$out .= '<span class="bshop-star ' . $cls . '">★</span>';
	}
	$out .= '</span>';
	return $out;
}

/**
 * برچسب‌های محصول (جدید / تخفیف / ناموجود).
 */
function bshop_badges( $product_id ) {
	$p   = bshop_product_prices( $product_id );
	$out = '';
	if ( ! bshop_in_stock( $product_id ) ) {
		$out = '<span class="bshop-badge is-out">ناموجود</span>';
	} else {
		if ( $p['on_sale'] ) {
			$out .= '<span class="bshop-badge is-sale">' . bshop_fa_digits( $p['off'] ) . '٪ تخفیف</span>';
		}
		$days = ( time() - strtotime( get_the_date( 'Y-m-d H:i:s', $product_id ) ) ) / DAY_IN_SECONDS;
		if ( $days < 14 && ! $p['on_sale'] ) {
			$out .= '<span class="bshop-badge is-new">جدید</span>';
		}
	}
	return $out;
}

/**
 * محصولات مرتبط بر اساس دسته.
 */
function bshop_related_products( $product_id, $limit = 4 ) {
	$terms = wp_get_post_terms( $product_id, 'bshop_cat', array( 'fields' => 'ids' ) );
	$args  = array(
		'post_type'      => 'bshop_product',
		'posts_per_page' => $limit,
		'post__not_in'   => array( $product_id ),
		'orderby'        => 'rand',
	);
	if ( ! is_wp_error( $terms ) && $terms ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'bshop_cat',
				'field'    => 'term_id',
				'terms'    => $terms,
			),
		);
	}
	return new WP_Query( $args );
}

/**
 * پیام‌های فلش (بعد از ریدایرکت).
 */
function bshop_flash( $message = null, $type = 'success' ) {
	if ( null === $message ) {
		$key = 'bshop_flash_' . bshop_customer_id_or_guest();
		$out = get_transient( $key );
		if ( $out ) {
			delete_transient( $key );
		}
		return $out;
	}
	set_transient( 'bshop_flash_' . bshop_customer_id_or_guest(), array( 'message' => $message, 'type' => $type ), 60 );
}

function bshop_customer_id_or_guest() {
	if ( is_user_logged_in() ) {
		return 'u' . get_current_user_id();
	}
	return 'g' . substr( md5( bshop_client_hash() ), 0, 10 );
}

function bshop_client_hash() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
	return $ip . '|' . $ua . '|' . ( defined( 'AUTH_SALT' ) ? AUTH_SALT : '' );
}

/**
 * وضعیت‌های سفارش.
 */
function bshop_order_statuses() {
	return array(
		'pending'    => array( 'label' => 'در انتظار پرداخت', 'color' => '#f59e0b' ),
		'paid'       => array( 'label' => 'پرداخت شده', 'color' => '#0ea5e9' ),
		'processing' => array( 'label' => 'در حال پردازش', 'color' => '#6366f1' ),
		'shipped'    => array( 'label' => 'ارسال شده', 'color' => '#8b5cf6' ),
		'completed'  => array( 'label' => 'تکمیل شده', 'color' => '#10b981' ),
		'cancelled'  => array( 'label' => 'لغو شده', 'color' => '#ef4444' ),
		'refunded'   => array( 'label' => 'مرجوع شده', 'color' => '#6b7280' ),
	);
}

function bshop_status_label( $status ) {
	$statuses = bshop_order_statuses();
	return $statuses[ $status ]['label'] ?? $status;
}

function bshop_status_badge( $status ) {
	$statuses = bshop_order_statuses();
	$label    = $statuses[ $status ]['label'] ?? $status;
	$color    = $statuses[ $status ]['color'] ?? '#6b7280';
	return '<span class="bshop-status" style="--c:' . esc_attr( $color ) . '">' . esc_html( $label ) . '</span>';
}

/**
 * روش‌های پرداخت فعال.
 */
function bshop_payment_methods() {
	$methods = array();
	if ( bshop_setting( 'cod_enabled' ) ) {
		$methods['cod'] = array(
			'label' => 'پرداخت در محل (هنگام تحویل)',
			'desc'  => 'هنگام دریافت سفارش، مبلغ را به پیک پرداخت می‌کنید.',
			'icon'  => '💵',
		);
	}
	if ( bshop_setting( 'bank_enabled' ) ) {
		$methods['bank'] = array(
			'label' => 'کارت به کارت / انتقال بانکی',
			'desc'  => 'شماره کارت: ' . bshop_setting( 'bank_card' ) . ' — ' . bshop_setting( 'bank_owner' ),
			'icon'  => '💳',
		);
	}
	if ( bshop_setting( 'online_enabled' ) ) {
		$methods['online'] = array(
			'label' => 'پرداخت آنلاین (درگاه بانکی)',
			'desc'  => 'انتقال به درگاه پرداخت امن بانکی.',
			'icon'  => '🏦',
		);
	}
	return $methods;
}

/**
 * وضعیت پرداخت سفارش بر اساس مبالغ ثبت‌شده.
 */
function bshop_order_paid( $order_id ) {
	$payments = get_post_meta( $order_id, '_payments', true );
	$paid     = 0;
	if ( is_array( $payments ) ) {
		foreach ( $payments as $p ) {
			$paid += (float) ( $p['amount'] ?? 0 );
		}
	}
	return $paid;
}

function bshop_order_total( $order_id ) {
	return (float) get_post_meta( $order_id, '_total', true );
}

function bshop_order_payment_state( $order_id ) {
	$total = bshop_order_total( $order_id );
	$paid  = bshop_order_paid( $order_id );
	if ( $paid <= 0 ) {
		return array( 'key' => 'unpaid', 'label' => 'پرداخت نشده', 'color' => '#ef4444' );
	}
	if ( $total > 0 && $paid + 0.5 >= $total ) {
		return array( 'key' => 'paid', 'label' => 'پرداخت کامل', 'color' => '#10b981' );
	}
	return array( 'key' => 'partial', 'label' => 'پرداخت جزئی', 'color' => '#f59e0b' );
}

/**
 * افزودن تراکنش به دفتر مالی.
 */
function bshop_add_transaction( $order_id, $amount, $method, $ref = '', $note = '' ) {
	$payments = get_post_meta( $order_id, '_payments', true );
	if ( ! is_array( $payments ) ) {
		$payments = array();
	}
	$payments[] = array(
		'amount' => (float) $amount,
		'method' => $method,
		'ref'    => $ref,
		'note'   => $note,
		'date'   => current_time( 'mysql' ),
		'by'     => get_current_user_id(),
	);
	update_post_meta( $order_id, '_payments', $payments );

	if ( 'cod' !== $method ) {
		$status = get_post_status( $order_id );
		if ( in_array( $status, array( 'pending', 'processing' ), true ) ) {
			wp_update_post( array( 'ID' => $order_id, 'post_status' => 'processing' ) );
		}
	}
	return true;
}

/**
 * URL امن برای عملیات.
 */
function bshop_action_url( $action, $args = array() ) {
	$args['bshop_action'] = $action;
	$args['_wpnonce']     = wp_create_nonce( 'bshop_action_' . $action );
	$base                 = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	return add_query_arg( $args, $base );
}

/**
 * کوتاه کردن متن.
 */
function bshop_excerpt( $text, $words = 14 ) {
	$text = wp_strip_all_tags( $text );
	$arr  = preg_split( '/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY );
	if ( count( $arr ) <= $words ) {
		return $text;
	}
	return implode( ' ', array_slice( $arr, 0, $words ) ) . '…';
}

/**
 * مشخصات فنی محصول به شکل یکسان (label/value).
 * هم آرایه‌های کلیددار و هم جفت‌های عددی را پشتیبانی می‌کند.
 */
function bshop_get_specs( $product_id ) {
	$raw = get_post_meta( $product_id, '_specs', true );
	if ( ! is_array( $raw ) ) {
		return array();
	}
	$out = array();
	foreach ( $raw as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$label = '';
		$value = '';
		if ( isset( $row['label'] ) ) {
			$label = (string) $row['label'];
			$value = (string) ( $row['value'] ?? '' );
		} elseif ( array_key_exists( 0, $row ) ) {
			$label = (string) $row[0];
			$value = (string) ( $row[1] ?? '' );
		}
		if ( '' === trim( $label ) ) {
			continue;
		}
		$out[] = array( 'label' => $label, 'value' => $value );
	}
	return $out;
}

/**
 * برند محصول.
 */
function bshop_brand( $product_id ) {
	$terms = get_the_terms( $product_id, 'bshop_brand' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return '';
}
