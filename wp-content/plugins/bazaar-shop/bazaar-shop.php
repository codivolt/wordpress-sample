<?php
/**
 * Plugin Name: بازار شاپ | موتور فروشگاه
 * Description: موتور کامل فروشگاه آنلاین برای وردپرس: محصولات، سبد خرید، پرداخت، سفارش‌ها، حسابداری، کوپن و گزارش‌ها.
 * Version: 1.0.0
 * Author: Bazaar
 * Text Domain: bazaar-shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BSHOP_VERSION', '1.0.0' );
define( 'BSHOP_FILE', __FILE__ );
define( 'BSHOP_DIR', plugin_dir_path( __FILE__ ) );
define( 'BSHOP_URL', plugin_dir_url( __FILE__ ) );

require_once BSHOP_DIR . 'includes/helpers.php';
require_once BSHOP_DIR . 'includes/post-types.php';
require_once BSHOP_DIR . 'includes/product-admin.php';
require_once BSHOP_DIR . 'includes/cart.php';
require_once BSHOP_DIR . 'includes/checkout.php';
require_once BSHOP_DIR . 'includes/orders-admin.php';
require_once BSHOP_DIR . 'includes/accounting.php';
require_once BSHOP_DIR . 'includes/coupons.php';
require_once BSHOP_DIR . 'includes/settings.php';
require_once BSHOP_DIR . 'includes/account.php';
require_once BSHOP_DIR . 'includes/shortcodes.php';
require_once BSHOP_DIR . 'includes/ajax.php';
require_once BSHOP_DIR . 'includes/dashboard.php';

/* -------------------------------------------------------------------------
 * راه‌اندازی
 * ---------------------------------------------------------------------- */

register_activation_hook( __FILE__, 'bshop_activate' );

function bshop_activate() {
	bshop_register_post_types();
	bshop_register_taxonomies();
	bshop_default_settings();
	bshop_create_pages();
	flush_rewrite_rules();
}

register_deactivation_hook(
	__FILE__,
	function () {
		flush_rewrite_rules();
	}
);

add_action(
	'after_setup_theme',
	function () {
		add_image_size( 'bshop-card', 640, 640, true );
		add_image_size( 'bshop-thumb', 240, 240, true );
		add_image_size( 'bshop-banner', 1400, 700, true );
	}
);

/**
 * ساخت صفحات ضروری فروشگاه در فعال‌سازی.
 */
function bshop_create_pages() {
	$pages = array(
		'shop'     => array( 'فروشگاه', 'shop', '[bshop_shop]' ),
		'cart'     => array( 'سبد خرید', 'cart', '[bshop_cart]' ),
		'checkout' => array( 'تسویه حساب', 'checkout', '[bshop_checkout]' ),
		'account'  => array( 'حساب کاربری', 'account', '[bshop_account]' ),
		'compare'  => array( 'مقایسه محصولات', 'compare', '[bshop_compare]' ),
	);
	foreach ( $pages as $key => $data ) {
		if ( get_option( 'bshop_page_' . $key ) ) {
			continue;
		}
		$existing = get_page_by_path( $data[1] );
		if ( ! $existing ) {
			$id = wp_insert_post(
				array(
					'post_title'   => $data[0],
					'post_name'    => $data[1],
					'post_content' => $data[1],
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_author'  => 1,
				)
			);
		} else {
			$id = $existing->ID;
		}
		if ( $id && ! is_wp_error( $id ) ) {
			update_option( 'bshop_page_' . $key, (int) $id );
		}
	}
}

/* -------------------------------------------------------------------------
 * دارایی‌های استایل و اسکریپت
 * ---------------------------------------------------------------------- */

add_action(
	'wp_enqueue_scripts',
	function () {
		$css = BSHOP_DIR . 'assets/css/shop.css';
		$js  = BSHOP_DIR . 'assets/js/shop.js';
		wp_enqueue_style( 'bshop-shop', BSHOP_URL . 'assets/css/shop.css', array(), file_exists( $css ) ? filemtime( $css ) : BSHOP_VERSION );
		wp_enqueue_script( 'bshop-shop', BSHOP_URL . 'assets/js/shop.js', array(), file_exists( $js ) ? filemtime( $js ) : BSHOP_VERSION, true );
		wp_localize_script(
			'bshop-shop',
			'BSHOP',
			array(
				'ajax'       => admin_url( 'admin-ajax.php' ),
				'nonce'      => wp_create_nonce( 'bshop_nonce' ),
				'cartUrl'    => bshop_url( 'cart' ),
				'checkout'   => bshop_url( 'checkout' ),
				'compareUrl' => bshop_url( 'compare' ),
				'currency'   => bshop_setting( 'currency', 'تومان' ),
				'emptyCart'  => 'سبد خرید شما خالی است.',
				'i18n'       => array(
					'added'   => 'به سبد خرید اضافه شد',
					'error'   => 'خطایی رخ داد، دوباره تلاش کنید.',
					'copied'  => 'کد کپی شد',
					'confirm' => 'آیا مطمئن هستید؟',
				),
			)
		);
		wp_localize_script( 'bshop-shop', 'bshop_currency', array( 'suffix' => bshop_setting( 'currency', 'تومان' ) ) );
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		$css = BSHOP_DIR . 'assets/css/admin.css';
		wp_enqueue_style( 'bshop-admin', BSHOP_URL . 'assets/css/admin.css', array(), file_exists( $css ) ? filemtime( $css ) : BSHOP_VERSION );
		$js = BSHOP_DIR . 'assets/js/admin.js';
		wp_enqueue_script( 'bshop-admin', BSHOP_URL . 'assets/js/admin.js', array( 'jquery' ), file_exists( $js ) ? filemtime( $js ) : BSHOP_VERSION, true );
	}
);

/* -------------------------------------------------------------------------
 * پشتیبانی‌های جانبی
 * ---------------------------------------------------------------------- */

// تعداد محصول در هر صفحه فروشگاه.
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( is_admin() || ! $query->is_main_query() ) {
			return;
		}
		if ( is_post_type_archive( 'bshop_product' ) || is_tax( 'bshop_cat' ) || is_tax( 'bshop_brand' ) ) {
			$query->set( 'posts_per_page', 12 );
		}
	}
);

// نمایش شماره سفارش در عنوان.
add_filter(
	'the_title',
	function ( $title, $id = 0 ) {
		if ( 'bshop_order' === get_post_type( $id ) && is_admin() ) {
			return 'سفارش #' . bshop_fa_digits( $id ) . ' — ' . $title;
		}
		return $title;
	},
	10,
	2
);

// شمردن بازدید محصول برای گزارش پرفروش‌ترین/پربازدیدترین.
add_action(
	'wp',
	function () {
		if ( is_singular( 'bshop_product' ) ) {
			$views = (int) get_post_meta( get_the_ID(), '_views', true );
			update_post_meta( get_the_ID(), '_views', $views + 1 );
		}
	}
);
