<?php
/**
 * نصب خودکار وردپرس + راه‌اندازی فروشگاه نمونه
 * اجرا: php tools/install.php
 */

define( 'WP_INSTALLING', true );
define( 'WP_DISABLE_FATAL_ERROR_HANDLER', true );
ini_set( 'display_errors', 1 );
require_once dirname( __DIR__ ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/upgrade.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';

if ( is_blog_installed() ) {
	echo "WordPress already installed.\n";
} else {
	$result = wp_install(
		'بازار | فروشگاه آنلاین',
		'admin',
		'admin@bazaar.local',
		true,
		'',
		'Bazaar@1404',
		'fa_IR'
	);
	if ( is_wp_error( $result ) ) {
		echo 'Install failed: ' . $result->get_error_message() . "\n";
		exit( 1 );
	}
	echo "WordPress installed.\n";
}

update_option( 'siteurl', 'http://127.0.0.1:8080' );
update_option( 'home', 'http://127.0.0.1:8080' );
update_option( 'blogname', 'بازار' );
update_option( 'blogdescription', 'فروشگاه آنلاین کالای دیجیتال و لوازم خانگی' );
update_option( 'timezone_string', 'Asia/Tehran' );
update_option( 'date_format', 'j F Y' );
update_option( 'time_format', 'H:i' );
update_option( 'start_of_week', 6 );
update_option( 'permalink_structure', '/%postname%/' );
update_option( 'posts_per_page', 9 );
update_option( 'show_on_front', 'page' );
update_option( 'WPLANG', 'fa_IR' );

// کاربر ادمین: نام نمایشی فارسی
$admin = get_user_by( 'login', 'admin' );
if ( $admin ) {
	wp_update_user( array( 'ID' => $admin->ID, 'display_name' => 'مدیر فروشگاه', 'first_name' => 'مدیر', 'last_name' => 'فروشگاه' ) );
}

echo "Options set.\n";
