<?php
/**
 * داشبورد فروشگاه در پیشخوان
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bshop_dashboard_page() {
	$today = current_time( 'Y-m-d' );
	$month_start = gmdate( 'Y-m-01' );

	$today_revenue = bshop_revenue_between( $today, $today );
	$month_revenue = bshop_revenue_between( $month_start, $today );
	$today_orders  = bshop_order_count( array( 'paid', 'processing', 'shipped', 'completed' ), $today, $today );
	$pending       = bshop_order_count( array( 'pending' ) );

	$low_stock = new WP_Query(
		array(
			'post_type'      => 'bshop_product',
			'posts_per_page' => 8,
			'meta_query'     => array(
				array(
					'key'     => '_stock',
					'value'   => (int) bshop_setting( 'low_stock', 3 ),
					'compare' => '<=',
					'type'    => 'NUMERIC',
				),
			),
		)
	);

	$best = new WP_Query(
		array(
			'post_type'      => 'bshop_product',
			'posts_per_page' => 5,
			'meta_key'       => '_sales',
			'orderby'        => 'meta_value_num',
			'order'          => 'DESC',
		)
	);

	$recent = new WP_Query(
		array(
			'post_type'      => 'bshop_order',
			'posts_per_page' => 8,
			'post_status'    => array_keys( bshop_order_statuses() ) + array( 0 => 'pending' ),
		)
	);

	$daily = array();
	for ( $i = 6; $i >= 0; $i-- ) {
		$d = gmdate( 'Y-m-d', strtotime( $today . " -$i days" ) );
		$daily[ bshop_date_short( strtotime( $d ) ) ] = bshop_revenue_between( $d, $d );
	}
	?>
	<div class="wrap bshop-admin">
		<h1>داشبورد بازار</h1>
		<p class="bshop-muted">خلاصه وضعیت فروشگاه — امروز <?php echo esc_html( bshop_date() ); ?></p>

		<div class="bshop-kpis">
			<div class="bshop-kpi">
				<span class="bshop-kpi-label">فروش امروز</span>
				<strong class="bshop-kpi-value"><?php echo bshop_price( $today_revenue ); ?></strong>
				<span class="bshop-kpi-note"><?php echo bshop_fa_digits( $today_orders ); ?> سفارش</span>
			</div>
			<div class="bshop-kpi">
				<span class="bshop-kpi-label">فروش ماه</span>
				<strong class="bshop-kpi-value is-green"><?php echo bshop_price( $month_revenue ); ?></strong>
				<span class="bshop-kpi-note">از ابتدای ماه</span>
			</div>
			<div class="bshop-kpi">
				<span class="bshop-kpi-label">در انتظار پرداخت</span>
				<strong class="bshop-kpi-value is-amber"><?php echo bshop_fa_digits( $pending ); ?></strong>
				<a class="bshop-kpi-note" href="<?php echo esc_url( admin_url( 'edit.php?post_type=bshop_order&order_status_filter=pending' ) ); ?>">بررسی سفارش‌ها ←</a>
			</div>
			<div class="bshop-kpi">
				<span class="bshop-kpi-label">محصولات کم‌موجود</span>
				<strong class="bshop-kpi-value is-red"><?php echo bshop_fa_digits( (int) $low_stock->found_posts ); ?></strong>
				<span class="bshop-kpi-note">نیاز به تأمین</span>
			</div>
		</div>

		<div class="bshop-two-col">
			<div class="bshop-panel">
				<h2>فروش ۷ روز اخیر</h2>
				<?php echo bshop_chart_svg( $daily, 200 ); ?>
			</div>
			<div class="bshop-panel">
				<h2>پرفروش‌ترین محصولات</h2>
				<?php if ( $best->have_posts() ) : ?>
					<ul class="bshop-list">
						<?php
						while ( $best->have_posts() ) :
							$best->the_post();
							?>
							<li>
								<span class="bshop-list-thumb"><?php echo bshop_image( get_the_ID(), 'bshop-thumb' ); ?></span>
								<a href="<?php echo esc_url( get_edit_post_link() ); ?>"><?php the_title(); ?></a>
								<span class="bshop-muted"><?php echo bshop_fa_digits( (int) get_post_meta( get_the_ID(), '_sales', true ) ); ?> فروش</span>
							</li>
						<?php endwhile; ?>
					</ul>
				<?php else : ?>
					<p class="bshop-muted">هنوز فروشی ثبت نشده است.</p>
				<?php endif; ?>
				<?php wp_reset_postdata(); ?>
			</div>
		</div>

		<div class="bshop-panel">
			<h2>آخرین سفارش‌ها</h2>
			<table class="widefat bshop-table">
				<thead><tr><th>شماره</th><th>مشتری</th><th>مبلغ</th><th>وضعیت</th><th>پرداخت</th><th>تاریخ</th></tr></thead>
				<tbody>
				<?php if ( ! $recent->have_posts() ) : ?>
					<tr><td colspan="6" class="bshop-muted">سفارشی ثبت نشده است.</td></tr>
				<?php endif; ?>
				<?php
				while ( $recent->have_posts() ) :
					$recent->the_post();
					$oid  = get_the_ID();
					$c    = get_post_meta( $oid, '_customer', true );
					$ps   = bshop_order_payment_state( $oid );
					?>
					<tr>
						<td><a href="<?php echo esc_url( get_edit_post_link() ); ?>">#<?php echo bshop_fa_digits( $oid ); ?></a></td>
						<td><?php echo esc_html( is_array( $c ) ? ( $c['name'] ?? '' ) : '' ); ?></td>
						<td><?php echo bshop_price( bshop_order_total( $oid ) ); ?></td>
						<td><?php echo bshop_status_badge( get_post_status() ); ?></td>
						<td><span class="bshop-status" style="--c:<?php echo esc_attr( $ps['color'] ); ?>"><?php echo esc_html( $ps['label'] ); ?></span></td>
						<td><?php echo esc_html( bshop_date( get_post_timestamp() ) ); ?></td>
					</tr>
				<?php endwhile; ?>
				</tbody>
			</table>
			<?php wp_reset_postdata(); ?>
		</div>

		<div class="bshop-two-col">
			<div class="bshop-panel">
				<h2>هشدار موجودی</h2>
				<?php if ( $low_stock->have_posts() ) : ?>
					<ul class="bshop-list">
						<?php
						while ( $low_stock->have_posts() ) :
							$low_stock->the_post();
							?>
							<li>
								<span class="bshop-list-thumb"><?php echo bshop_image( get_the_ID(), 'bshop-thumb' ); ?></span>
								<a href="<?php echo esc_url( get_edit_post_link() ); ?>"><?php the_title(); ?></a>
								<span class="bshop-pill is-red"><?php echo bshop_fa_digits( (int) get_post_meta( get_the_ID(), '_stock', true ) ); ?> عدد</span>
							</li>
						<?php endwhile; ?>
					</ul>
				<?php else : ?>
					<p class="bshop-muted">همه محصولات موجودی کافی دارند.</p>
				<?php endif; ?>
				<?php wp_reset_postdata(); ?>
			</div>
			<div class="bshop-panel">
				<h2>دسترسی سریع</h2>
				<div class="bshop-quick">
					<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=bshop_product' ) ); ?>">+ محصول جدید</a>
					<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=bshop_expense' ) ); ?>">+ ثبت هزینه</a>
					<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=bshop_coupon' ) ); ?>">+ کوپن تخفیف</a>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=bshop-reports' ) ); ?>">گزارش مالی</a>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank">مشاهده سایت</a>
				</div>
			</div>
		</div>
	</div>
	<?php
}
