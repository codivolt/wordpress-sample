<?php
/**
 * درخواست‌های AJAX و فرم‌های عمومی
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * افزودن به سبد خرید.
 */
add_action( 'wp_ajax_bshop_add_to_cart', 'bshop_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_bshop_add_to_cart', 'bshop_ajax_add_to_cart' );

function bshop_ajax_add_to_cart() {
	check_ajax_referer( 'bshop_nonce', 'nonce' );

	$product_id = isset( $_POST['product_id'] ) ? (int) $_POST['product_id'] : 0;
	$qty        = isset( $_POST['qty'] ) ? max( 1, (int) $_POST['qty'] ) : 1;

	$result = bshop_cart_add( $product_id, $qty );
	if ( is_wp_error( $result ) ) {
		wp_send_json_error( array( 'message' => $result->get_error_message() ) );
	}

	$totals = bshop_cart_totals();
	wp_send_json_success(
		array(
			'count'    => bshop_cart_count(),
			'total'    => bshop_price( $totals['total'] ),
			'subtotal' => bshop_price( $totals['subtotal'] ),
			'message'  => '«' . get_the_title( $product_id ) . '» به سبد خرید اضافه شد.',
		)
	);
}

/**
 * حذف از سبد خرید.
 */
add_action( 'wp_ajax_bshop_remove_from_cart', 'bshop_ajax_remove_from_cart' );
add_action( 'wp_ajax_nopriv_bshop_remove_from_cart', 'bshop_ajax_remove_from_cart' );

function bshop_ajax_remove_from_cart() {
	check_ajax_referer( 'bshop_nonce', 'nonce' );
	$product_id = isset( $_POST['product_id'] ) ? (int) $_POST['product_id'] : 0;
	bshop_cart_remove( $product_id );
	$totals = bshop_cart_totals();
	wp_send_json_success(
		array(
			'count' => bshop_cart_count(),
			'total' => bshop_price( $totals['total'] ),
		)
	);
}

/**
 * علاقه‌مندی‌ها.
 */
add_action( 'wp_ajax_bshop_toggle_wishlist', 'bshop_ajax_toggle_wishlist' );
add_action( 'wp_ajax_nopriv_bshop_toggle_wishlist', 'bshop_ajax_toggle_wishlist' );

function bshop_ajax_toggle_wishlist() {
	check_ajax_referer( 'bshop_nonce', 'nonce' );

	if ( ! is_user_logged_in() ) {
		wp_send_json_error(
			array(
				'message' => 'برای ذخیره علاقه‌مندی‌ها وارد حساب خود شوید.',
				'login'   => bshop_url( 'account' ),
			)
		);
	}

	$product_id = isset( $_POST['product_id'] ) ? (int) $_POST['product_id'] : 0;
	$list       = bshop_wishlist();
	$exists     = in_array( $product_id, array_map( 'intval', $list ), true );

	if ( $exists ) {
		$list = array_values( array_diff( array_map( 'intval', $list ), array( $product_id ) ) );
	} else {
		$list[] = $product_id;
	}
	update_user_meta( get_current_user_id(), '_bshop_wishlist', $list );

	wp_send_json_success(
		array(
			'added'   => ! $exists,
			'count'   => count( $list ),
			'message' => $exists ? 'از علاقه‌مندی‌ها حذف شد.' : 'به علاقه‌مندی‌ها اضافه شد.',
		)
	);
}

/**
 * جستجوی زنده.
 */
add_action( 'wp_ajax_bshop_search', 'bshop_ajax_search' );
add_action( 'wp_ajax_nopriv_bshop_search', 'bshop_ajax_search' );

function bshop_ajax_search() {
	check_ajax_referer( 'bshop_nonce', 'nonce' );
	$term = isset( $_POST['term'] ) ? sanitize_text_field( wp_unslash( $_POST['term'] ) ) : '';
	if ( mb_strlen( $term ) < 2 ) {
		wp_send_json_success( array( 'results' => array() ) );
	}

	$q = new WP_Query(
		array(
			'post_type'      => 'bshop_product',
			'posts_per_page' => 6,
			's'              => $term,
		)
	);

	$results = array();
	while ( $q->have_posts() ) {
		$q->the_post();
		$prices    = bshop_product_prices( get_the_ID() );
		$results[] = array(
			'id'    => get_the_ID(),
			'title' => get_the_title(),
			'url'   => get_permalink(),
			'image' => bshop_image_url( get_the_ID(), 'bshop-thumb' ),
			'price' => bshop_price( $prices['final'] ),
		);
	}
	wp_reset_postdata();

	wp_send_json_success(
		array(
			'results' => $results,
			'more'    => add_query_arg( 's', $term, bshop_url( 'shop' ) ),
		)
	);
}

/**
 * فرم تماس.
 */
add_action( 'admin_post_bshop_contact', 'bshop_handle_contact' );
add_action( 'admin_post_nopriv_bshop_contact', 'bshop_handle_contact' );

function bshop_handle_contact() {
	if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'bshop_contact' ) ) {
		wp_die( 'درخواست نامعتبر است.' );
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$contact = sanitize_text_field( wp_unslash( $_POST['contact'] ?? '' ) );
	$subject = sanitize_text_field( wp_unslash( $_POST['subject'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

	if ( ! $name || ! $contact || ! $message ) {
		bshop_flash( 'همه فیلدهای ضروری را پر کنید.', 'error' );
		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : home_url( '/' ) );
		exit;
	}

	wp_insert_post(
		array(
			'post_type'    => 'bshop_message',
			'post_status'  => 'publish',
			'post_title'   => $subject . ' — ' . $name,
			'post_content' => $message . "\n\nراه تماس: " . $contact,
		)
	);

	wp_mail( bshop_setting( 'store_email' ), 'پیام جدید از سایت: ' . $subject, $message . "\n\n" . $name . ' — ' . $contact );

	bshop_flash( 'پیام شما ارسال شد. به‌زودی پاسخ می‌دهیم.' );
	wp_safe_redirect( wp_get_referer() ? wp_get_referer() : home_url( '/' ) );
	exit;
}

/**
 * عضویت در خبرنامه (ذخیره در آپشن).
 */
add_action( 'wp_ajax_bshop_newsletter', 'bshop_ajax_newsletter' );
add_action( 'wp_ajax_nopriv_bshop_newsletter', 'bshop_ajax_newsletter' );

function bshop_ajax_newsletter() {
	check_ajax_referer( 'bshop_nonce', 'nonce' );
	$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => 'ایمیل معتبر نیست.' ) );
	}
	$list = (array) get_option( 'bshop_newsletter', array() );
	if ( ! in_array( $email, $list, true ) ) {
		$list[] = $email;
		update_option( 'bshop_newsletter', $list );
	}
	wp_send_json_success( array( 'message' => 'عضویت شما ثبت شد. ممنون!' ) );
}
