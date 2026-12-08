<?php
/**
 * بررسی اتصال MySQL و ساخت دیتابیس در صورت نیاز
 * اجرا: php tools/db-setup.php
 */

$envFile = dirname( __DIR__ ) . '/.env';
if ( ! file_exists( $envFile ) ) {
	fwrite( STDERR, "فایل .env پیدا نشد.\n" );
	exit( 1 );
}

$env = array();
foreach ( file( $envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES ) as $line ) {
	$line = trim( $line );
	if ( '' === $line || '#' === $line[0] || false === strpos( $line, '=' ) ) {
		continue;
	}
	list( $k, $v ) = explode( '=', $line, 2 );
	$k = trim( $k );
	$v = trim( $v );
	$v = trim( $v, "\"'" );
	$env[ $k ] = $v;
}

$host = $env['DB_HOST'] ?? '127.0.0.1';
$port = $env['DB_PORT'] ?? '3306';
$user = $env['DB_USER'] ?? 'root';
$pass = $env['DB_PASSWORD'] ?? '';
$name = $env['DB_NAME'] ?? 'bazaar';

try {
	$pdo = new PDO( "mysql:host={$host};port={$port}", $user, $pass, array( PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION ) );
	echo "اتصال به MySQL برقرار شد.\n";
	$pdo->exec( "CREATE DATABASE IF NOT EXISTS `{$name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci" );
	echo "دیتابیس آماده است: " . substr( $name, 0, 3 ) . str_repeat( '*', max( 0, strlen( $name ) - 3 ) ) . "\n";
	$pdo->exec( "USE `{$name}`" );
	$tables = $pdo->query( 'SHOW TABLES' )->fetchAll( PDO::FETCH_COLUMN );
	echo 'تعداد جداول موجود: ' . count( $tables ) . "\n";
} catch ( Throwable $e ) {
	fwrite( STDERR, 'خطا: ' . $e->getMessage() . "\n" );
	exit( 1 );
}
