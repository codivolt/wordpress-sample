<?php
/**
 * حساب کاربری مشتری: ورود، ثبت‌نام، سفارش‌ها، آدرس‌ها، علاقه‌مندی
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', function () {
	if ( ! get_role( 'customer' ) ) {
		add_role(
			'customer',
			'مشتری',
			array(
				'read'         => true,
				'edit_posts'   => false,
				'upload_files' => false,
			)
		);
	}
} );

/**
 * هندل فرم‌های ورود/ثبت‌نام/ویرایش پروفایل.
 */
add_action( 'template_redirect', 'bshop_handle_account_actions' );

function bshop_handle_account_actions() {
	if ( empty( $_POST['bshop_account_action'] ) ) {
		return;
	}
	$action = sanitize_key( wp_unslash( $_POST['bshop_account_action'] ) );
	$nonce  = sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ?? '' ) );

	if ( ! wp_verify_nonce( $nonce, 'bshop_account_' . $action ) ) {
		bshop_flash( 'درخواست نامعتبر است.', 'error' );
		wp_safe_redirect( bshop_url( 'account' ) );
		exit;
	}

	$redirect = isset( $_POST['redirect'] ) ? esc_url_raw( wp_unslash( $_POST['redirect'] ) ) : bshop_url( 'account' );

	switch ( $action ) {
		case 'login':
			$creds = array(
				'user_login'    => sanitize_text_field( wp_unslash( $_POST['login'] ?? '' ) ),
				'user_password' => wp_unslash( $_POST['password'] ?? '' ),
				'remember'      => true,
			);
			$user = wp_signon( $creds, is_ssl() );
			if ( is_wp_error( $user ) ) {
				bshop_flash( 'نام کاربری یا گذرواژه اشتباه است.', 'error' );
				wp_safe_redirect( $redirect );
				exit;
			}
			wp_set_current_user( $user->ID );
			bshop_flash( 'خوش آمدید ' . $user->display_name . '!' );
			wp_safe_redirect( $redirect );
			exit;

		case 'register':
			$name  = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
			$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
			$phone = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
			$pass  = wp_unslash( $_POST['password'] ?? '' );

			$errors = array();
			if ( strlen( $name ) < 3 ) {
				$errors[] = 'نام را کامل وارد کنید.';
			}
			if ( ! is_email( $email ) ) {
				$errors[] = 'ایمیل معتبر نیست.';
			} elseif ( email_exists( $email ) ) {
				$errors[] = 'این ایمیل قبلاً ثبت شده است.';
			}
			if ( strlen( $pass ) < 6 ) {
				$errors[] = 'گذرواژه باید حداقل ۶ کاراکتر باشد.';
			}
			if ( $errors ) {
				bshop_flash( implode( ' ', $errors ), 'error' );
				wp_safe_redirect( add_query_arg( 'tab', 'register', $redirect ) );
				exit;
			}
			$username = sanitize_user( current( explode( '@', $email ) ), true );
			$base     = $username ? $username : 'user';
			$i        = 1;
			while ( username_exists( $username ) ) {
				$username = $base . $i++;
			}
			$user_id = wp_insert_user(
				array(
					'user_login'   => $username,
					'user_email'   => $email,
					'user_pass'    => $pass,
					'display_name' => $name,
					'role'         => 'customer',
				)
			);
			if ( is_wp_error( $user_id ) ) {
				bshop_flash( $user_id->get_error_message(), 'error' );
				wp_safe_redirect( $redirect );
				exit;
			}
			update_user_meta( $user_id, 'billing_phone', $phone );
			wp_set_current_user( $user_id );
			wp_set_auth_cookie( $user_id );
			bshop_flash( 'ثبت‌نام با موفقیت انجام شد. خوش آمدید!' );
			wp_safe_redirect( $redirect );
			exit;

		case 'profile':
			if ( ! is_user_logged_in() ) {
				wp_safe_redirect( bshop_url( 'account' ) );
				exit;
			}
			$uid  = get_current_user_id();
			$data = array(
				'ID'           => $uid,
				'display_name' => sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ),
			);
			$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
			if ( is_email( $email ) ) {
				$data['user_email'] = $email;
			}
			wp_update_user( $data );
			update_user_meta( $uid, 'billing_phone', sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ) );
			update_user_meta( $uid, 'billing_city', sanitize_text_field( wp_unslash( $_POST['city'] ?? '' ) ) );
			update_user_meta( $uid, 'billing_address', sanitize_text_field( wp_unslash( $_POST['address'] ?? '' ) ) );
			update_user_meta( $uid, 'billing_postal', sanitize_text_field( wp_unslash( $_POST['postal'] ?? '' ) ) );
			bshop_flash( 'اطلاعات حساب به‌روزرسانی شد.' );
			wp_safe_redirect( $redirect );
			exit;

		case 'logout':
			wp_logout();
			bshop_flash( 'از حساب خود خارج شدید.' );
			wp_safe_redirect( bshop_url( 'account' ) );
			exit;
	}
}

/**
 * دریافت سفارش‌های مشتری.
 */
function bshop_customer_orders( $user_id, $limit = 20 ) {
	return get_posts(
		array(
			'post_type'      => 'bshop_order',
			'posts_per_page' => $limit,
			'post_status'    => array_keys( bshop_order_statuses() ),
			'author'         => $user_id,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
}

function bshop_wishlist( $user_id = null ) {
	$user_id = $user_id ? $user_id : get_current_user_id();
	$list    = get_user_meta( $user_id, '_bshop_wishlist', true );
	return is_array( $list ) ? $list : array();
}
