<?php
/**
 * تنظیمات وردپرس — فروشگاه آنلاین «بازار»
 *
 * اطلاعات دیتابیس از فایل .env خوانده می‌شود (خارج از گیت نگه داشته شود).
 */

// --- خواندن متغیرهای محیطی از .env ---
$bazaar_env_file = __DIR__ . '/.env';
if ( file_exists( $bazaar_env_file ) ) {
	foreach ( file( $bazaar_env_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES ) as $bazaar_line ) {
		$bazaar_line = trim( $bazaar_line );
		if ( '' === $bazaar_line || '#' === $bazaar_line[0] || false === strpos( $bazaar_line, '=' ) ) {
			continue;
		}
		list( $bazaar_key, $bazaar_val ) = explode( '=', $bazaar_line, 2 );
		$bazaar_key = trim( $bazaar_key );
		$bazaar_val = trim( trim( $bazaar_val ), "\"'" );
		if ( ! defined( $bazaar_key ) ) {
			define( $bazaar_key, $bazaar_val );
		}
	}
}
unset( $bazaar_env_file, $bazaar_line, $bazaar_key, $bazaar_val );

// --- دیتابیس ---
if ( ! defined( 'DB_NAME' ) ) {
	define( 'DB_NAME', 'bazaar' );
}
if ( ! defined( 'DB_USER' ) ) {
	define( 'DB_USER', 'root' );
}
if ( ! defined( 'DB_PASSWORD' ) ) {
	define( 'DB_PASSWORD', '' );
}
if ( ! defined( 'DB_HOST' ) ) {
	define( 'DB_HOST', '127.0.0.1' );
}
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// --- کلیدهای امنیتی ---
define( 'AUTH_KEY',         'Xq7#m2Lp!v9Rt@3Zc$8Kf^1Wy&6Nb*4Hd' );
define( 'SECURE_AUTH_KEY',  'p3Vz!8Qm@1Ls#5Tf%7Yr^2Kc&9Bw*6Jd' );
define( 'LOGGED_IN_KEY',    'Hn4^Rt@7Yk#2Lp%9Vf&5Zc*1Md!8Qw' );
define( 'NONCE_KEY',        'Jd6!Wm@3Zq#8Lp%1Vf&7Yc*4Rt^9Bn' );
define( 'AUTH_SALT',        'Lp2#Vf9!Qm@5Yk%8Zc&3Rt*6Hd^1Bn' );
define( 'SECURE_AUTH_SALT', 'Zc4@Hn7!Rt2#Lp%5Vf&9Yk*1Qm^8Bd' );
define( 'LOGGED_IN_SALT',   'Wm1!Qk8@Vf4#Zc%2Lp&6Rt*9Hd^3Bn' );
define( 'NONCE_SALT',       'Rt9#Bn3!Lp7@Qm%1Vf&8Zc*5Yk^2Hd' );

$table_prefix = 'wp_';

// --- محیط ---
define( 'WP_DEBUG', false );
define( 'WP_DEBUG_LOG', false );
define( 'WP_DEBUG_DISPLAY', false );
define( 'DISALLOW_FILE_EDIT', false );
define( 'FS_METHOD', 'direct' );
define( 'AUTOMATIC_UPDATER_DISABLED', true );
define( 'WP_AUTO_UPDATE_CORE', false );

define( 'WP_HOME', 'http://127.0.0.1:8080' );
define( 'WP_SITEURL', 'http://127.0.0.1:8080' );

define( 'WP_MEMORY_LIMIT', '256M' );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
