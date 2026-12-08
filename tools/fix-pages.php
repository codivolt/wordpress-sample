<?php
/**
 * اصلاح نامک (slug) صفحات فروشگاه به انگلیسی
 * اجرا: php tools/fix-pages.php
 */

require_once dirname( __DIR__ ) . '/wp-load.php';

$map = array(
	'shop'     => array( 'فروشگاه', '[bshop_shop]' ),
	'cart'     => array( 'سبد خرید', '[bshop_cart]' ),
	'checkout' => array( 'تسویه حساب', '[bshop_checkout]' ),
	'account'  => array( 'حساب کاربری', '[bshop_account]' ),
	'compare'  => array( 'مقایسه محصولات', '[bshop_compare]' ),
);

global $wpdb;

foreach ( $map as $slug => $data ) {
	$page_id = (int) get_option( 'bshop_page_' . $slug );

	// اگر صفحه با نامک فارسی ساخته شده باشد، همان را پیدا کن
	if ( ! $page_id ) {
		$found = $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type='page' AND post_content LIKE %s AND post_status='publish' LIMIT 1", '%' . $data[1] . '%' ) );
		$page_id = (int) $found;
	}

	if ( ! $page_id ) {
		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $data[0],
				'post_name'    => $slug,
				'post_content' => $data[1],
				'post_author'  => 1,
			)
		);
		echo "صفحه ساخته شد: {$slug}\n";
	} else {
		wp_update_post(
			array(
				'ID'           => $page_id,
				'post_name'    => $slug,
				'post_title'   => $data[0],
				'post_content' => $data[1],
			)
		);
		echo "صفحه اصلاح شد: {$slug} (ID {$page_id})\n";
	}

	update_option( 'bshop_page_' . $slug, (int) $page_id );
}

flush_rewrite_rules();

foreach ( array( 'shop', 'cart', 'checkout', 'account', 'compare' ) as $slug ) {
	echo $slug . ' => ' . bshop_url( $slug ) . "\n";
}
