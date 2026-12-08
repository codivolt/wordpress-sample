<?php
/**
 * روتر سرور توسعه PHP برای وردپرس (لینک‌های یکتا).
 * اجرا: php -S 127.0.0.1:8080 router.php
 */

$path = parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );
$file = __DIR__ . urldecode( $path );

if ( $path !== '/' && file_exists( $file ) && ! is_dir( $file ) ) {
	return false;
}

if ( is_dir( $file ) && file_exists( rtrim( $file, '/' ) . '/index.php' ) ) {
	require rtrim( $file, '/' ) . '/index.php';
	return true;
}

require __DIR__ . '/index.php';
