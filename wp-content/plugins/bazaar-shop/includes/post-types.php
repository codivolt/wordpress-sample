<?php
/**
 * انواع محتوا و دسته‌بندی‌ها
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'bshop_register_post_types' );
add_action( 'init', 'bshop_register_taxonomies' );
add_action( 'init', 'bshop_register_order_statuses' );
add_action( 'init', 'bshop_register_shortcode_rewrites' );

function bshop_register_post_types() {

	register_post_type(
		'bshop_product',
		array(
			'labels'       => array(
				'name'               => 'محصولات',
				'singular_name'      => 'محصول',
				'add_new'            => 'افزودن محصول',
				'add_new_item'       => 'افزودن محصول جدید',
				'edit_item'          => 'ویرایش محصول',
				'new_item'           => 'محصول جدید',
				'view_item'          => 'مشاهده محصول',
				'search_items'       => 'جستجوی محصولات',
				'not_found'          => 'محصولی یافت نشد',
				'not_found_in_trash' => 'محصولی در زباله‌دان نیست',
				'all_items'          => 'همه محصولات',
				'menu_name'          => 'محصولات',
			),
			'public'       => true,
			'has_archive'  => 'shop',
			'menu_icon'    => 'dashicons-cart',
			'menu_position'=> 26,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'comments', 'custom-fields' ),
			'rewrite'      => array( 'slug' => 'product', 'with_front' => false ),
			'show_in_rest' => true,
			'taxonomies'   => array( 'bshop_cat', 'bshop_brand' ),
		)
	);

	register_post_type(
		'bshop_order',
		array(
			'labels'       => array(
				'name'          => 'سفارش‌ها',
				'singular_name' => 'سفارش',
				'all_items'     => 'همه سفارش‌ها',
				'edit_item'     => 'جزئیات سفارش',
				'menu_name'     => 'سفارش‌ها',
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-clipboard',
			'menu_position'=> 27,
			'supports'     => array( 'title' ),
			'capability_type' => 'post',
			'capabilities' => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap' => true,
		)
	);

	register_post_type(
		'bshop_coupon',
		array(
			'labels'       => array(
				'name'          => 'کوپن‌های تخفیف',
				'singular_name' => 'کوپن',
				'add_new_item'  => 'افزودن کوپن',
				'all_items'     => 'همه کوپن‌ها',
				'menu_name'     => 'کوپن‌ها',
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-tag',
			'menu_position'=> 28,
			'supports'     => array( 'title' ),
		)
	);

	register_post_type(
		'bshop_expense',
		array(
			'labels'       => array(
				'name'          => 'هزینه‌ها',
				'singular_name' => 'هزینه',
				'add_new_item'  => 'ثبت هزینه جدید',
				'all_items'     => 'همه هزینه‌ها',
				'menu_name'     => 'هزینه‌ها',
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-money-alt',
			'menu_position'=> 29,
			'supports'     => array( 'title' ),
		)
	);

	register_post_type(
		'bshop_message',
		array(
			'labels'       => array(
				'name'          => 'پیام‌های تماس',
				'singular_name' => 'پیام',
				'all_items'     => 'پیام‌ها',
				'menu_name'     => 'پیام‌ها',
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-email-alt',
			'menu_position'=> 30,
			'supports'     => array( 'title', 'editor' ),
		)
	);
}

function bshop_register_taxonomies() {
	register_taxonomy(
		'bshop_cat',
		array( 'bshop_product' ),
		array(
			'labels'            => array(
				'name'          => 'دسته‌بندی محصولات',
				'singular_name' => 'دسته',
				'add_new_item'  => 'افزودن دسته',
				'menu_name'     => 'دسته‌بندی‌ها',
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'category', 'with_front' => false ),
			'show_in_rest'      => true,
		)
	);

	register_taxonomy(
		'bshop_brand',
		array( 'bshop_product' ),
		array(
			'labels'            => array(
				'name'          => 'برندها',
				'singular_name' => 'برند',
				'menu_name'     => 'برندها',
			),
			'hierarchical'      => false,
			'public'            => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'brand', 'with_front' => false ),
			'show_in_rest'      => true,
		)
	);
}

function bshop_register_order_statuses() {
	$statuses = array(
		'paid'       => 'پرداخت شده',
		'processing' => 'در حال پردازش',
		'shipped'    => 'ارسال شده',
		'completed'  => 'تکمیل شده',
		'cancelled'  => 'لغو شده',
		'refunded'   => 'مرجوع شده',
	);
	foreach ( $statuses as $slug => $label ) {
		register_post_status(
			$slug,
			array(
				'label'                     => $label,
				'public'                    => false,
				'internal'                  => false,
				'protected'                 => true,
				'exclude_from_search'       => true,
				'show_in_admin_all_list'    => true,
				'show_in_admin_status_list' => true,
				'label_count'               => _n_noop( $label . ' <span class="count">(%s)</span>', $label . ' <span class="count">(%s)</span>' ),
			)
		);
	}
}

function bshop_register_shortcode_rewrites() {
	// اختیاری: مسیر کوتاه برای فاکتور سفارش
	add_rewrite_rule( '^invoice/([0-9]+)/?$', 'index.php?bshop_invoice=$matches[1]', 'top' );
	add_rewrite_tag( '%bshop_invoice%', '([0-9]+)' );
}

/* -------------------------------------------------------------------------
 * ستون‌های لیست محصولات در پیشخوان
 * ---------------------------------------------------------------------- */

add_filter(
	'manage_bshop_product_posts_columns',
	function ( $columns ) {
		$new = array();
		foreach ( $columns as $key => $label ) {
			if ( 'title' === $key ) {
				$new['bshop_image'] = 'تصویر';
			}
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['price'] = 'قیمت';
				$new['stock'] = 'موجودی';
				$new['sku']   = 'کد کالا';
				$new['sales'] = 'فروش';
			}
		}
		return $new;
	}
);

add_action(
	'manage_bshop_product_posts_custom_column',
	function ( $column, $post_id ) {
		switch ( $column ) {
			case 'bshop_image':
				echo '<div class="bshop-admin-thumb">' . bshop_image( $post_id, 'bshop-thumb' ) . '</div>';
				break;
			case 'price':
				$p = bshop_product_prices( $post_id );
				if ( $p['on_sale'] ) {
					echo '<span class="bshop-old">' . bshop_price( $p['regular'] ) . '</span><br><strong>' . bshop_price( $p['final'] ) . '</strong>';
				} else {
					echo '<strong>' . bshop_price( $p['final'] ) . '</strong>';
				}
				break;
			case 'stock':
				$stock = bshop_stock( $post_id );
				if ( null === $stock ) {
					echo '<span class="bshop-pill is-gray">نامحدود</span>';
				} elseif ( $stock > (int) bshop_setting( 'low_stock', 3 ) ) {
					echo '<span class="bshop-pill is-green">' . bshop_fa_digits( $stock ) . '</span>';
				} elseif ( $stock > 0 ) {
					echo '<span class="bshop-pill is-amber">' . bshop_fa_digits( $stock ) . '</span>';
				} else {
					echo '<span class="bshop-pill is-red">ناموجود</span>';
				}
				break;
			case 'sku':
				echo esc_html( bshop_fa_digits( get_post_meta( $post_id, '_sku', true ) ) );
				break;
			case 'sales':
				echo bshop_fa_digits( (int) get_post_meta( $post_id, '_sales', true ) );
				break;
		}
	},
	10,
	2
);

add_filter(
	'manage_bshop_product_posts_sortable_columns',
	function ( $cols ) {
		$cols['price'] = 'price';
		$cols['sales'] = 'sales';
		return $cols;
	}
);

/* -------------------------------------------------------------------------
 * ستون‌های سفارش‌ها در پیشخوان
 * ---------------------------------------------------------------------- */

add_filter(
	'manage_bshop_order_posts_columns',
	function ( $columns ) {
		$new = array();
		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['customer'] = 'مشتری';
				$new['total']    = 'مبلغ کل';
				$new['payment']  = 'پرداخت';
				$new['items']    = 'اقلام';
				$new['odate']    = 'تاریخ';
			}
		}
		unset( $new['date'] );
		return $new;
	}
);

add_action(
	'manage_bshop_order_posts_custom_column',
	function ( $column, $post_id ) {
		switch ( $column ) {
			case 'customer':
				$customer = get_post_meta( $post_id, '_customer', true );
				echo '<strong>' . esc_html( is_array( $customer ) ? ( $customer['name'] ?? '' ) : '' ) . '</strong><br><small dir="ltr" style="color:#666">' . esc_html( is_array( $customer ) ? ( $customer['phone'] ?? '' ) : '' ) . '</small>';
				break;
			case 'total':
				echo '<strong>' . bshop_price( bshop_order_total( $post_id ) ) . '</strong>';
				break;
			case 'payment':
				$state = bshop_order_payment_state( $post_id );
				echo '<span class="bshop-status" style="--c:' . esc_attr( $state['color'] ) . '">' . esc_html( $state['label'] ) . '</span>';
				break;
			case 'items':
				$items = get_post_meta( $post_id, '_items', true );
				echo is_array( $items ) ? bshop_fa_digits( array_sum( wp_list_pluck( $items, 'qty' ) ) ) . ' کالا' : '—';
				break;
			case 'odate':
				echo bshop_date_short( get_post_timestamp( $post_id ) );
				break;
		}
	},
	10,
	2
);

add_action(
	'restrict_manage_posts',
	function () {
		global $typenow;
		if ( 'bshop_order' !== $typenow ) {
			return;
		}
		$current = isset( $_GET['order_status_filter'] ) ? sanitize_text_field( wp_unslash( $_GET['order_status_filter'] ) ) : '';
		echo '<select name="order_status_filter"><option value="">همه وضعیت‌ها</option>';
		foreach ( bshop_order_statuses() as $slug => $data ) {
			printf( '<option value="%s" %s>%s</option>', esc_attr( $slug ), selected( $current, $slug, false ), esc_html( $data['label'] ) );
		}
		echo '</select>';
	}
);

add_filter(
	'parse_query',
	function ( $query ) {
		global $pagenow;
		if ( is_admin() && 'edit.php' === $pagenow && isset( $_GET['order_status_filter'] ) && 'bshop_order' === ( $query->query['post_type'] ?? '' ) ) {
			$status = sanitize_text_field( wp_unslash( $_GET['order_status_filter'] ) );
			if ( $status ) {
				$query->query_vars['post_status'] = $status;
			}
		}
	}
);
