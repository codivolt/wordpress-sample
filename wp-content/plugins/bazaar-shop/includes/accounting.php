<?php
/**
 * حسابداری: هزینه‌ها، دفتر مالی، گزارش سود و زیان، فاکتورها و خروجی CSV
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * متاباکس هزینه
 * ---------------------------------------------------------------------- */

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'bshop_expense_data', 'اطلاعات هزینه', 'bshop_expense_box', 'bshop_expense', 'normal', 'high' );
} );

function bshop_expense_box( $post ) {
	wp_nonce_field( 'bshop_save_expense', 'bshop_expense_nonce' );
	$amount   = get_post_meta( $post->ID, '_amount', true );
	$category = get_post_meta( $post->ID, '_category', true );
	$date     = get_post_meta( $post->ID, '_date', true );
	$vendor   = get_post_meta( $post->ID, '_vendor', true );
	$cats     = array( 'خرید کالا', 'اجاره', 'حقوق و دستمزد', 'تبلیغات', 'حمل و نقل', 'بسته‌بندی', 'مالیات', 'سایر' );
	?>
	<div class="bshop-grid-3">
		<p class="form-field">
			<label for="bshop_expense_amount">مبلغ (<?php echo esc_html( bshop_setting( 'currency', 'تومان' ) ); ?>)</label>
			<input type="number" min="0" step="1" class="widefat" id="bshop_expense_amount" name="bshop_expense_amount" value="<?php echo esc_attr( $amount ); ?>">
		</p>
		<p class="form-field">
			<label for="bshop_expense_cat">دسته هزینه</label>
			<select id="bshop_expense_cat" name="bshop_expense_category" class="widefat">
				<?php foreach ( $cats as $cat ) : ?>
					<option value="<?php echo esc_attr( $cat ); ?>" <?php selected( $category, $cat ); ?>><?php echo esc_html( $cat ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<p class="form-field">
			<label for="bshop_expense_date">تاریخ</label>
			<input type="date" class="widefat" id="bshop_expense_date" name="bshop_expense_date" value="<?php echo esc_attr( $date ? $date : gmdate( 'Y-m-d' ) ); ?>">
		</p>
		<p class="form-field">
			<label for="bshop_expense_vendor">طرف حساب / تأمین‌کننده</label>
			<input type="text" class="widefat" id="bshop_expense_vendor" name="bshop_expense_vendor" value="<?php echo esc_attr( $vendor ); ?>">
		</p>
	</div>
	<p class="description">عنوان هزینه را در فیلد بالای صفحه بنویسید (مثلاً «اجاره انبار آذر»).</p>
	<?php
}

add_action( 'save_post_bshop_expense', function ( $post_id ) {
	if ( ! isset( $_POST['bshop_expense_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bshop_expense_nonce'] ) ), 'bshop_save_expense' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, '_amount', (float) ( $_POST['bshop_expense_amount'] ?? 0 ) );
	update_post_meta( $post_id, '_category', sanitize_text_field( wp_unslash( $_POST['bshop_expense_category'] ?? '' ) ) );
	update_post_meta( $post_id, '_date', sanitize_text_field( wp_unslash( $_POST['bshop_expense_date'] ?? '' ) ) );
	update_post_meta( $post_id, '_vendor', sanitize_text_field( wp_unslash( $_POST['bshop_expense_vendor'] ?? '' ) ) );
} );

add_filter( 'manage_bshop_expense_posts_columns', function ( $cols ) {
	return array(
		'cb'       => $cols['cb'],
		'title'    => 'عنوان هزینه',
		'amount'   => 'مبلغ',
		'category' => 'دسته',
		'vendor'   => 'طرف حساب',
		'edate'    => 'تاریخ',
	);
} );

add_action( 'manage_bshop_expense_posts_custom_column', function ( $col, $post_id ) {
	switch ( $col ) {
		case 'amount':
			echo '<strong>' . bshop_price( (float) get_post_meta( $post_id, '_amount', true ) ) . '</strong>';
			break;
		case 'category':
			echo esc_html( get_post_meta( $post_id, '_category', true ) );
			break;
		case 'vendor':
			echo esc_html( get_post_meta( $post_id, '_vendor', true ) );
			break;
		case 'edate':
			$d = get_post_meta( $post_id, '_date', true );
			echo $d ? bshop_date_short( strtotime( $d ) ) : '—';
			break;
	}
}, 10, 2 );

/* -------------------------------------------------------------------------
 * محاسبات مالی
 * ---------------------------------------------------------------------- */

/**
 * مجموع فروش در بازه زمانی (تاریخ میلادی Y-m-d).
 */
function bshop_revenue_between( $from, $to ) {
	$q = new WP_Query(
		array(
			'post_type'      => 'bshop_order',
			'posts_per_page' => -1,
			'post_status'    => array( 'paid', 'processing', 'shipped', 'completed' ),
			'date_query'     => array(
				array(
					'after'     => $from . ' 00:00:00',
					'before'    => $to . ' 23:59:59',
					'inclusive' => true,
				),
			),
			'fields'         => 'ids',
		)
	);
	$sum = 0;
	foreach ( $q->posts as $id ) {
		$sum += bshop_order_total( $id );
	}
	return $sum;
}

function bshop_expenses_between( $from, $to ) {
	$q = new WP_Query(
		array(
			'post_type'      => 'bshop_expense',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'fields'         => 'ids',
		)
	);
	$sum = 0;
	foreach ( $q->posts as $id ) {
		$d = get_post_meta( $id, '_date', true );
		$ts = $d ? strtotime( $d ) : get_post_timestamp( $id );
		if ( $ts >= strtotime( $from ) && $ts <= strtotime( $to . ' 23:59:59' ) ) {
			$sum += (float) get_post_meta( $id, '_amount', true );
		}
	}
	return $sum;
}

function bshop_order_count( $statuses = array(), $from = null, $to = null ) {
	$args = array(
		'post_type'      => 'bshop_order',
		'posts_per_page' => -1,
		'post_status'    => $statuses ? $statuses : array_keys( bshop_order_statuses() ),
		'fields'         => 'ids',
	);
	if ( $from && $to ) {
		$args['date_query'] = array(
			array(
				'after'     => $from . ' 00:00:00',
				'before'    => $to . ' 23:59:59',
				'inclusive' => true,
			),
		);
	}
	$q = new WP_Query( $args );
	return count( $q->posts );
}

/**
 * نمودار ستونی ساده SVG.
 */
function bshop_chart_svg( $data, $height = 200 ) {
	// $data = array( label => value )
	$max = max( array_merge( array( 1 ), array_map( 'floatval', array_values( $data ) ) ) );
	$w   = 100 / max( 1, count( $data ) );
	$out = '<div class="bshop-chart" style="--h:' . (int) $height . 'px">';
	foreach ( $data as $label => $value ) {
		$pct = $value > 0 ? max( 2, round( $value / $max * 100 ) ) : 0;
		$out .= '<div class="bshop-chart-col" title="' . esc_attr( $label . ': ' . bshop_price( $value ) ) . '">';
		$out .= '<span class="bshop-chart-value">' . ( $value > 0 ? bshop_fa_digits( round( $value / 1000 ) ) . ' هزار' : '' ) . '</span>';
		$out .= '<span class="bshop-chart-bar" style="height:' . $pct . '%"></span>';
		$out .= '<span class="bshop-chart-label">' . esc_html( $label ) . '</span>';
		$out .= '</div>';
	}
	$out .= '</div>';
	return $out;
}

/* -------------------------------------------------------------------------
 * منو و صفحات
 * ---------------------------------------------------------------------- */

add_action( 'admin_menu', 'bshop_admin_menu', 9 );

function bshop_admin_menu() {
	add_menu_page( 'بازار', 'بازار', 'manage_options', 'bshop-dashboard', 'bshop_dashboard_page', 'dashicons-store', 25 );

	add_submenu_page( 'bshop-dashboard', 'داشبورد فروشگاه', 'داشبورد', 'manage_options', 'bshop-dashboard', 'bshop_dashboard_page' );
	add_submenu_page( 'bshop-dashboard', 'همه سفارش‌ها', 'سفارش‌ها', 'manage_options', 'edit.php?post_type=bshop_order' );
	add_submenu_page( 'bshop-dashboard', 'همه محصولات', 'محصولات', 'manage_options', 'edit.php?post_type=bshop_product' );
	add_submenu_page( 'bshop-dashboard', 'گزارش مالی', 'گزارش مالی', 'manage_options', 'bshop-reports', 'bshop_reports_page' );
	add_submenu_page( 'bshop-dashboard', 'دفتر مالی', 'دفتر مالی', 'manage_options', 'bshop-ledger', 'bshop_ledger_page' );
	add_submenu_page( 'bshop-dashboard', 'فاکتورها', 'فاکتورها', 'manage_options', 'bshop-invoices', 'bshop_invoices_page' );
	add_submenu_page( 'bshop-dashboard', 'هزینه‌ها', 'هزینه‌ها', 'manage_options', 'edit.php?post_type=bshop_expense' );
	add_submenu_page( 'bshop-dashboard', 'تنظیمات فروشگاه', 'تنظیمات', 'manage_options', 'bshop-settings', 'bshop_settings_page' );
}

function bshop_period_range( $period ) {
	$today = current_time( 'Y-m-d' );
	switch ( $period ) {
		case 'today':
			return array( $today, $today, 'امروز' );
		case 'week':
			return array( gmdate( 'Y-m-d', strtotime( $today . ' -6 days' ) ), $today, '۷ روز اخیر' );
		case 'year':
			return array( gmdate( 'Y-01-01' ), $today, 'سال جاری' );
		case 'month':
		default:
			return array( gmdate( 'Y-m-01' ), $today, 'ماه جاری' );
	}
}

function bshop_reports_page() {
	$period = isset( $_GET['period'] ) ? sanitize_key( wp_unslash( $_GET['period'] ) ) : 'month';
	list( $from, $to, $label ) = bshop_period_range( $period );

	$revenue  = bshop_revenue_between( $from, $to );
	$expenses = bshop_expenses_between( $from, $to );
	$profit   = $revenue - $expenses;
	$orders   = bshop_order_count( array( 'paid', 'processing', 'shipped', 'completed' ), $from, $to );
	$avg      = $orders ? $revenue / $orders : 0;

	// نمودار ۱۲ روز اخیر
	$daily = array();
	for ( $i = 11; $i >= 0; $i-- ) {
		$d = gmdate( 'Y-m-d', strtotime( $to . " -$i days" ) );
		$daily[ bshop_date_short( strtotime( $d ) ) ] = bshop_revenue_between( $d, $d );
	}

	// فروش به تفکیک دسته
	$cat_share = array();
	$q = new WP_Query(
		array(
			'post_type'      => 'bshop_order',
			'posts_per_page' => -1,
			'post_status'    => array( 'paid', 'processing', 'shipped', 'completed' ),
			'date_query'     => array( array( 'after' => $from . ' 00:00:00', 'before' => $to . ' 23:59:59', 'inclusive' => true ) ),
			'fields'         => 'ids',
		)
	);
	foreach ( $q->posts as $oid ) {
		$items = get_post_meta( $oid, '_items', true );
		if ( ! is_array( $items ) ) {
			continue;
		}
		foreach ( $items as $item ) {
			$pid   = $item['product_id'] ?? 0;
			$terms = $pid ? wp_get_post_terms( $pid, 'bshop_cat' ) : array();
			$name  = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'سایر';
			$cat_share[ $name ] = ( $cat_share[ $name ] ?? 0 ) + (float) ( $item['subtotal'] ?? 0 );
		}
	}
	arsort( $cat_share );
	$cat_share = array_slice( $cat_share, 0, 6, true );
	?>
	<div class="wrap bshop-admin">
		<h1>گزارش مالی</h1>
		<div class="bshop-tabs">
			<?php
			$periods = array( 'today' => 'امروز', 'week' => 'هفته', 'month' => 'ماه', 'year' => 'سال' );
			foreach ( $periods as $key => $plabel ) :
				?>
				<a class="<?php echo $period === $key ? 'active' : ''; ?>" href="<?php echo esc_url( add_query_arg( array( 'page' => 'bshop-reports', 'period' => $key ), admin_url( 'admin.php' ) ) ); ?>"><?php echo esc_html( $plabel ); ?></a>
			<?php endforeach; ?>
			<span class="bshop-muted" style="margin-right:auto"><?php echo esc_html( $label ); ?> — از <?php echo esc_html( bshop_date_short( strtotime( $from ) ) ); ?> تا <?php echo esc_html( bshop_date_short( strtotime( $to ) ) ); ?></span>
		</div>

		<div class="bshop-kpis">
			<div class="bshop-kpi">
				<span class="bshop-kpi-label">درآمد</span>
				<strong class="bshop-kpi-value"><?php echo bshop_price( $revenue ); ?></strong>
				<span class="bshop-kpi-note"><?php echo bshop_fa_digits( $orders ); ?> سفارش موفق</span>
			</div>
			<div class="bshop-kpi">
				<span class="bshop-kpi-label">هزینه‌ها</span>
				<strong class="bshop-kpi-value is-red"><?php echo bshop_price( $expenses ); ?></strong>
				<span class="bshop-kpi-note">در بازه <?php echo esc_html( $label ); ?></span>
			</div>
			<div class="bshop-kpi">
				<span class="bshop-kpi-label">سود خالص</span>
				<strong class="bshop-kpi-value <?php echo $profit >= 0 ? 'is-green' : 'is-red'; ?>"><?php echo bshop_price( $profit ); ?></strong>
				<span class="bshop-kpi-note">حاشیه سود: <?php echo bshop_fa_digits( $revenue > 0 ? round( $profit / $revenue * 100 ) : 0 ); ?>٪</span>
			</div>
			<div class="bshop-kpi">
				<span class="bshop-kpi-label">میانگین سبد خرید</span>
				<strong class="bshop-kpi-value"><?php echo bshop_price( $avg ); ?></strong>
				<span class="bshop-kpi-note">به ازای هر سفارش</span>
			</div>
		</div>

		<div class="bshop-panel">
			<h2>روند فروش ۱۲ روز اخیر</h2>
			<?php echo bshop_chart_svg( $daily, 220 ); ?>
		</div>

		<div class="bshop-two-col">
			<div class="bshop-panel">
				<h2>فروش به تفکیک دسته</h2>
				<?php if ( $cat_share ) : ?>
					<table class="widefat bshop-table">
						<thead><tr><th>دسته</th><th>مبلغ فروش</th><th>سهم</th></tr></thead>
						<tbody>
						<?php $total_cat = array_sum( $cat_share ); ?>
						<?php foreach ( $cat_share as $name => $amount ) : ?>
							<tr>
								<td><?php echo esc_html( $name ); ?></td>
								<td><?php echo bshop_price( $amount ); ?></td>
								<td>
									<div class="bshop-progress"><span style="width:<?php echo esc_attr( $total_cat ? round( $amount / $total_cat * 100 ) : 0 ); ?>%"></span></div>
									<small><?php echo bshop_fa_digits( $total_cat ? round( $amount / $total_cat * 100 ) : 0 ); ?>٪</small>
								</td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
				<?php else : ?>
					<p class="bshop-muted">داده‌ای برای این بازه وجود ندارد.</p>
				<?php endif; ?>
			</div>

			<div class="bshop-panel">
				<h2>خروجی و ابزارها</h2>
				<p>گزارش‌ها را می‌توانید برای حسابداری خود به صورت فایل CSV دریافت کنید.</p>
				<p>
					<a class="button button-primary" href="<?php echo esc_url( wp_nonce_url( add_query_arg( array( 'action' => 'bshop_export', 'type' => 'orders', 'from' => $from, 'to' => $to ), admin_url( 'admin-post.php' ) ), 'bshop_export' ) ); ?>">خروجی سفارش‌ها (CSV)</a>
					<a class="button" href="<?php echo esc_url( wp_nonce_url( add_query_arg( array( 'action' => 'bshop_export', 'type' => 'expenses', 'from' => $from, 'to' => $to ), admin_url( 'admin-post.php' ) ), 'bshop_export' ) ); ?>">خروجی هزینه‌ها (CSV)</a>
				</p>
				<h2 style="margin-top:24px">ثبت هزینه سریع</h2>
				<p><a class="button" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=bshop_expense' ) ); ?>">+ هزینه جدید</a></p>
			</div>
		</div>
	</div>
	<?php
}

function bshop_ledger_page() {
	$orders = new WP_Query(
		array(
			'post_type'      => 'bshop_order',
			'posts_per_page' => 100,
			'post_status'    => array( 'paid', 'processing', 'shipped', 'completed', 'pending' ),
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
	$expenses = get_posts(
		array(
			'post_type'      => 'bshop_expense',
			'posts_per_page' => 100,
			'post_status'    => 'publish',
		)
	);

	$rows = array();
	foreach ( $orders->posts as $o ) {
		$paid = bshop_order_paid( $o->ID );
		if ( $paid <= 0 && 'completed' !== $o->post_status ) {
			continue;
		}
		$rows[] = array(
			'ts'     => get_post_timestamp( $o->ID ),
			'type'   => 'income',
			'title'  => 'فروش سفارش #' . $o->ID . ' — ' . get_the_title( $o ),
			'amount' => $paid > 0 ? $paid : bshop_order_total( $o->ID ),
			'link'   => get_edit_post_link( $o->ID ),
			'method' => get_post_meta( $o->ID, '_payment_method', true ),
		);
	}
	foreach ( $expenses as $e ) {
		$d = get_post_meta( $e->ID, '_date', true );
		$rows[] = array(
			'ts'     => $d ? strtotime( $d ) : get_post_timestamp( $e->ID ),
			'type'   => 'expense',
			'title'  => $e->post_title,
			'amount' => (float) get_post_meta( $e->ID, '_amount', true ),
			'link'   => get_edit_post_link( $e->ID ),
			'method' => get_post_meta( $e->ID, '_category', true ),
		);
	}
	usort( $rows, fn( $a, $b ) => $b['ts'] <=> $a['ts'] );

	$income  = array_sum( wp_list_pluck( array_filter( $rows, fn( $r ) => 'income' === $r['type'] ), 'amount' ) );
	$outcome = array_sum( wp_list_pluck( array_filter( $rows, fn( $r ) => 'expense' === $r['type'] ), 'amount' ) );
	?>
	<div class="wrap bshop-admin">
		<h1>دفتر مالی</h1>
		<div class="bshop-kpis">
			<div class="bshop-kpi"><span class="bshop-kpi-label">جمع دریافت‌ها</span><strong class="bshop-kpi-value is-green"><?php echo bshop_price( $income ); ?></strong></div>
			<div class="bshop-kpi"><span class="bshop-kpi-label">جمع پرداخت‌ها</span><strong class="bshop-kpi-value is-red"><?php echo bshop_price( $outcome ); ?></strong></div>
			<div class="bshop-kpi"><span class="bshop-kpi-label">مانده صندوق</span><strong class="bshop-kpi-value"><?php echo bshop_price( $income - $outcome ); ?></strong></div>
		</div>
		<table class="widefat bshop-table">
			<thead><tr><th>تاریخ</th><th>شرح</th><th>نوع</th><th>مبلغ</th></tr></thead>
			<tbody>
			<?php if ( ! $rows ) : ?>
				<tr><td colspan="4" class="bshop-muted">تراکنشی ثبت نشده است.</td></tr>
			<?php endif; ?>
			<?php foreach ( $rows as $row ) : ?>
				<tr>
					<td><?php echo esc_html( bshop_date( $row['ts'] ) ); ?></td>
					<td><a href="<?php echo esc_url( $row['link'] ); ?>"><?php echo esc_html( $row['title'] ); ?></a></td>
					<td><?php echo 'income' === $row['type'] ? '<span class="bshop-pill is-green">دریافت</span>' : '<span class="bshop-pill is-red">هزینه</span>'; ?></td>
					<td class="<?php echo 'income' === $row['type'] ? 'is-green' : 'is-red'; ?>"><?php echo ( 'expense' === $row['type'] ? '− ' : '+ ' ) . bshop_price( $row['amount'] ); ?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}

function bshop_invoices_page() {
	$q = new WP_Query(
		array(
			'post_type'      => 'bshop_order',
			'posts_per_page' => 50,
			'post_status'    => array_keys( bshop_order_statuses() ),
		)
	);
	?>
	<div class="wrap bshop-admin">
		<h1>فاکتورها</h1>
		<p class="bshop-muted">فاکتور هر سفارش به صورت خودکار صادر می‌شود و قابل چاپ است.</p>
		<table class="widefat bshop-table">
			<thead><tr><th>شماره فاکتور</th><th>مشتری</th><th>تاریخ</th><th>مبلغ</th><th>وضعیت</th><th>عملیات</th></tr></thead>
			<tbody>
			<?php if ( ! $q->have_posts() ) : ?>
				<tr><td colspan="6" class="bshop-muted">هنوز سفارشی ثبت نشده است.</td></tr>
			<?php endif; ?>
			<?php
			while ( $q->have_posts() ) :
				$q->the_post();
				$oid = get_the_ID();
				?>
				<tr>
					<td><strong>#<?php echo bshop_fa_digits( $oid ); ?></strong></td>
					<td><?php the_title(); ?></td>
					<td><?php echo esc_html( bshop_date( get_post_timestamp() ) ); ?></td>
					<td><?php echo bshop_price( bshop_order_total( $oid ) ); ?></td>
					<td><?php echo bshop_status_badge( get_post_status() ); ?></td>
					<td>
						<a class="button button-small" target="_blank" href="<?php echo esc_url( add_query_arg( array( 'page' => 'bshop-invoice', 'order' => $oid, 'print' => 1 ), admin_url( 'admin.php' ) ) ); ?>">چاپ</a>
						<a class="button button-small" href="<?php echo esc_url( get_edit_post_link( $oid ) ); ?>">سفارش</a>
					</td>
				</tr>
			<?php endwhile; ?>
			</tbody>
		</table>
	</div>
	<?php
	wp_reset_postdata();
}

/* -------------------------------------------------------------------------
 * خروجی CSV
 * ---------------------------------------------------------------------- */

add_action( 'admin_post_bshop_export', 'bshop_export_csv' );

function bshop_export_csv() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'دسترسی ندارید.' );
	}
	check_admin_referer( 'bshop_export' );

	$type = sanitize_key( $_GET['type'] ?? 'orders' );
	$from = sanitize_text_field( $_GET['from'] ?? '2000-01-01' );
	$to   = sanitize_text_field( $_GET['to'] ?? current_time( 'Y-m-d' ) );

	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="bazaar-' . $type . '-' . $to . '.csv"' );

	$out = fopen( 'php://output', 'w' );
	fwrite( $out, "\xEF\xBB\xBF" );

	if ( 'expenses' === $type ) {
		fputcsv( $out, array( 'شناسه', 'عنوان', 'دسته', 'طرف حساب', 'مبلغ', 'تاریخ' ) );
		$posts = get_posts( array( 'post_type' => 'bshop_expense', 'posts_per_page' => -1, 'post_status' => 'publish' ) );
		foreach ( $posts as $p ) {
			$d = get_post_meta( $p->ID, '_date', true );
			fputcsv( $out, array( $p->ID, $p->post_title, get_post_meta( $p->ID, '_category', true ), get_post_meta( $p->ID, '_vendor', true ), get_post_meta( $p->ID, '_amount', true ), $d ) );
		}
	} else {
		fputcsv( $out, array( 'شماره سفارش', 'مشتری', 'موبایل', 'شهر', 'تاریخ', 'وضعیت', 'جمع کالا', 'تخفیف', 'ارسال', 'مالیات', 'مبلغ کل', 'پرداخت‌شده', 'روش پرداخت' ) );
		$q = new WP_Query(
			array(
				'post_type'      => 'bshop_order',
				'posts_per_page' => -1,
				'post_status'    => array_keys( bshop_order_statuses() ),
				'date_query'     => array( array( 'after' => $from . ' 00:00:00', 'before' => $to . ' 23:59:59', 'inclusive' => true ) ),
			)
		);
		while ( $q->have_posts() ) {
			$q->the_post();
			$id  = get_the_ID();
			$c   = get_post_meta( $id, '_customer', true );
			fputcsv(
				$out,
				array(
					$id,
					is_array( $c ) ? ( $c['name'] ?? '' ) : '',
					is_array( $c ) ? ( $c['phone'] ?? '' ) : '',
					is_array( $c ) ? ( $c['city'] ?? '' ) : '',
					bshop_date_short( get_post_timestamp() ),
					bshop_status_label( get_post_status() ),
					get_post_meta( $id, '_subtotal', true ),
					get_post_meta( $id, '_discount', true ),
					get_post_meta( $id, '_shipping', true ),
					get_post_meta( $id, '_tax', true ),
					get_post_meta( $id, '_total', true ),
					bshop_order_paid( $id ),
					get_post_meta( $id, '_payment_method', true ),
				)
			);
		}
	}
	fclose( $out );
	exit;
}
