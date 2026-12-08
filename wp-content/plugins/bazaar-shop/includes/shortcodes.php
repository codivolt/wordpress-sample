<?php
/**
 * شورت‌کدها و رابط کاربری فروشگاه
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * اجزای مشترک
 * ---------------------------------------------------------------------- */

function bshop_provinces() {
	return array( 'تهران', 'البرز', 'اصفهان', 'فارس', 'خراسان رضوی', 'آذربایجان شرقی', 'آذربایجان غربی', 'اردبیل', 'بوشهر', 'چهارمحال و بختیاری', 'خراسان جنوبی', 'خراسان شمالی', 'خوزستان', 'زنجان', 'سمنان', 'سیستان و بلوچستان', 'قزوین', 'قم', 'کردستان', 'کرمان', 'کرمانشاه', 'کهگیلویه و بویراحمد', 'گلستان', 'گیلان', 'لرستان', 'مازندران', 'مرکزی', 'هرمزگان', 'همدان', 'یزد', 'ایلام' );
}

/**
 * کارت محصول.
 */
function bshop_product_card( $product_id, $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'class' => '',
			'style' => 'grid',
		)
	);
	$prices = bshop_product_prices( $product_id );
	$rating = bshop_rating( $product_id );
	$brand  = bshop_brand( $product_id );
	$badge  = get_post_meta( $product_id, '_badge', true );
	$in     = bshop_in_stock( $product_id );
	$wish   = in_array( (int) $product_id, array_map( 'intval', bshop_wishlist() ), true );

	ob_start();
	?>
	<div class="product-card <?php echo esc_attr( $args['class'] ); ?><?php echo $in ? '' : ' is-out'; ?>" data-product="<?php echo (int) $product_id; ?>">
		<div class="product-card-media">
			<a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>" class="product-thumb" aria-label="<?php echo esc_attr( get_the_title( $product_id ) ); ?>">
				<?php echo bshop_image( $product_id, 'bshop-card' ); ?>
			</a>
			<div class="product-badges">
				<?php echo bshop_badges( $product_id ); ?>
				<?php if ( $badge ) : ?>
					<span class="bshop-badge is-custom"><?php echo esc_html( $badge ); ?></span>
				<?php endif; ?>
			</div>
			<div class="product-tools">
				<button type="button" class="tool-btn js-wishlist <?php echo $wish ? 'is-active' : ''; ?>" data-id="<?php echo (int) $product_id; ?>" title="افزودن به علاقه‌مندی‌ها" aria-label="افزودن به علاقه‌مندی‌ها">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21.2l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.8z"/></svg>
				</button>
				<button type="button" class="tool-btn js-compare" data-id="<?php echo (int) $product_id; ?>" title="افزودن به مقایسه" aria-label="افزودن به مقایسه">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 16V4M7 4 3 8m4-4 4 4M17 8v12m0 0 4-4m-4 4-4-4"/></svg>
				</button>
				<a class="tool-btn" href="<?php echo esc_url( get_permalink( $product_id ) ); ?>" title="مشاهده سریع" aria-label="مشاهده سریع">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
				</a>
			</div>
		</div>
		<div class="product-card-body">
			<?php if ( $brand ) : ?>
				<span class="product-brand"><?php echo esc_html( $brand ); ?></span>
			<?php endif; ?>
			<h3 class="product-title"><a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>"><?php echo esc_html( get_the_title( $product_id ) ); ?></a></h3>
			<div class="product-meta">
				<?php echo bshop_stars( $rating['avg'] ); ?>
				<span class="product-rating-count"><?php echo $rating['count'] ? '(' . bshop_fa_digits( $rating['count'] ) . ' دیدگاه)' : 'بدون دیدگاه'; ?></span>
			</div>
			<div class="product-footer">
				<div class="product-price">
					<?php if ( $prices['on_sale'] ) : ?>
						<del><?php echo bshop_price( $prices['regular'], false ); ?></del>
					<?php endif; ?>
					<strong><?php echo bshop_price( $prices['final'] ); ?></strong>
				</div>
				<?php if ( $in ) : ?>
					<button type="button" class="add-cart js-add-to-cart" data-id="<?php echo (int) $product_id; ?>" aria-label="افزودن به سبد خرید">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
					</button>
				<?php else : ?>
					<span class="add-cart is-disabled">ناموجود</span>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

/* -------------------------------------------------------------------------
 * شورت‌کدها
 * ---------------------------------------------------------------------- */

add_shortcode( 'bshop_products', 'bshop_shortcode_products' );
add_shortcode( 'bshop_shop', 'bshop_shortcode_shop' );
add_shortcode( 'bshop_cart', 'bshop_shortcode_cart' );
add_shortcode( 'bshop_checkout', 'bshop_shortcode_checkout' );
add_shortcode( 'bshop_account', 'bshop_shortcode_account' );
add_shortcode( 'bshop_compare', 'bshop_shortcode_compare' );
add_shortcode( 'bshop_categories', 'bshop_shortcode_categories' );
add_shortcode( 'bshop_contact', 'bshop_shortcode_contact' );

/**
 * بخش محصولات.
 */
function bshop_shortcode_products( $atts ) {
	$atts = shortcode_atts(
		array(
			'title'    => '',
			'subtitle' => '',
			'limit'    => 8,
			'cat'      => '',
			'featured' => '',
			'sale'     => '',
			'orderby'  => 'date',
			'columns'  => 4,
			'more'     => '',
		),
		$atts
	);

	$args = array(
		'post_type'      => 'bshop_product',
		'posts_per_page' => (int) $atts['limit'],
		'post_status'    => 'publish',
	);

	if ( $atts['cat'] ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'bshop_cat',
				'field'    => is_numeric( $atts['cat'] ) ? 'term_id' : 'slug',
				'terms'    => $atts['cat'],
			),
		);
	}
	if ( $atts['featured'] ) {
		$args['meta_query'][] = array(
			'key'   => '_featured',
			'value' => '1',
		);
	}
	if ( 'popular' === $atts['orderby'] ) {
		$args['meta_key'] = '_sales';
		$args['orderby']  = 'meta_value_num';
		$args['order']    = 'DESC';
	} elseif ( 'rand' === $atts['orderby'] ) {
		$args['orderby'] = 'rand';
	} else {
		$args['orderby'] = 'date';
	}

	$q = new WP_Query( $args );
	if ( ! $q->have_posts() ) {
		return '';
	}

	ob_start();
	?>
	<section class="section">
		<div class="container">
			<?php if ( $atts['title'] ) : ?>
				<div class="section-head">
					<div>
						<h2 class="section-title"><?php echo esc_html( $atts['title'] ); ?></h2>
						<?php if ( $atts['subtitle'] ) : ?>
							<p class="section-sub"><?php echo esc_html( $atts['subtitle'] ); ?></p>
						<?php endif; ?>
					</div>
					<?php if ( $atts['more'] ) : ?>
						<a class="section-link" href="<?php echo esc_url( $atts['more'] ); ?>">مشاهده همه</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<div class="product-grid cols-<?php echo (int) $atts['columns']; ?>">
				<?php
				while ( $q->have_posts() ) :
					$q->the_post();
					echo bshop_product_card( get_the_ID() );
				endwhile;
				?>
			</div>
		</div>
	</section>
	<?php
	wp_reset_postdata();
	return ob_get_clean();
}

/**
 * صفحه فروشگاه با فیلترها.
 */
function bshop_shortcode_shop( $atts ) {
	$atts = shortcode_atts( array( 'per_page' => 12 ), $atts );

	$paged   = max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) );
	$s       = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
	$cat     = isset( $_GET['cat'] ) ? sanitize_text_field( wp_unslash( $_GET['cat'] ) ) : '';
	$orderby = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : 'newest';
	$min     = isset( $_GET['min'] ) ? (float) $_GET['min'] : 0;
	$max     = isset( $_GET['max'] ) ? (float) $_GET['max'] : 0;
	$stock   = ! empty( $_GET['instock'] );
	$view    = isset( $_GET['view'] ) && 'list' === $_GET['view'] ? 'list' : 'grid';

	$args = array(
		'post_type'      => 'bshop_product',
		'post_status'    => 'publish',
		'posts_per_page' => (int) $atts['per_page'],
		'paged'          => $paged,
	);

	if ( $s ) {
		$args['s'] = $s;
	}
	if ( $cat ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'bshop_cat',
				'field'    => is_numeric( $cat ) ? 'term_id' : 'slug',
				'terms'    => $cat,
			),
		);
	}
	if ( $min || $max ) {
		$range = array( 'key' => '_price', 'type' => 'NUMERIC' );
		if ( $min && $max ) {
			$range['value']   = array( $min, $max );
			$range['compare'] = 'BETWEEN';
		} elseif ( $max ) {
			$range['value']   = $max;
			$range['compare'] = '<=';
		} else {
			$range['value']   = $min;
			$range['compare'] = '>=';
		}
		$args['meta_query'][] = $range;
	}
	if ( $stock ) {
		$args['meta_query'][] = array(
			'key'     => '_stock',
			'value'   => 0,
			'compare' => '>',
			'type'    => 'NUMERIC',
		);
	}

	switch ( $orderby ) {
		case 'cheap':
			$args['meta_key'] = '_price';
			$args['orderby']  = 'meta_value_num';
			$args['order']    = 'ASC';
			break;
		case 'expensive':
			$args['meta_key'] = '_price';
			$args['orderby']  = 'meta_value_num';
			$args['order']    = 'DESC';
			break;
		case 'popular':
			$args['meta_key'] = '_sales';
			$args['orderby']  = 'meta_value_num';
			$args['order']    = 'DESC';
			break;
		default:
			$args['orderby'] = 'date';
			$args['order']   = 'DESC';
	}

	$q      = new WP_Query( $args );
	$cats   = get_terms( array( 'taxonomy' => 'bshop_cat', 'hide_empty' => true ) );
	$brands = get_terms( array( 'taxonomy' => 'bshop_brand', 'hide_empty' => true ) );

	ob_start();
	?>
	<div class="shop-wrap container">
		<div class="shop-layout">
			<aside class="shop-sidebar">
				<form method="get" action="<?php echo esc_url( bshop_url( 'shop' ) ); ?>" class="filters">
					<div class="filter-block">
						<h4>جستجو</h4>
						<div class="filter-search">
							<input type="search" name="s" value="<?php echo esc_attr( $s ); ?>" placeholder="نام محصول...">
							<button type="submit" aria-label="جستجو">⌕</button>
						</div>
					</div>

					<div class="filter-block">
						<h4>دسته‌بندی</h4>
						<ul class="filter-list">
							<li><a class="<?php echo $cat ? '' : 'active'; ?>" href="<?php echo esc_url( remove_query_arg( 'cat' ) ); ?>">همه محصولات</a></li>
							<?php foreach ( $cats as $term ) : ?>
								<li>
									<a class="<?php echo (string) $cat === (string) $term->slug ? 'active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'cat', $term->slug ) ); ?>">
										<?php echo esc_html( $term->name ); ?>
										<span><?php echo bshop_fa_digits( $term->count ); ?></span>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>

					<div class="filter-block">
						<h4>محدوده قیمت</h4>
						<div class="price-inputs">
							<input type="number" name="min" placeholder="از" value="<?php echo $min ? esc_attr( (int) $min ) : ''; ?>">
							<input type="number" name="max" placeholder="تا" value="<?php echo $max ? esc_attr( (int) $max ) : ''; ?>">
						</div>
						<label class="check"><input type="checkbox" name="instock" value="1" <?php checked( $stock ); ?>> فقط کالاهای موجود</label>
					</div>

					<?php if ( $brands && ! is_wp_error( $brands ) ) : ?>
						<div class="filter-block">
							<h4>برندها</h4>
							<div class="brand-chips">
								<?php foreach ( $brands as $brand ) : ?>
									<a href="<?php echo esc_url( get_term_link( $brand ) ); ?>"><?php echo esc_html( $brand->name ); ?></a>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>

					<button type="submit" class="btn btn-primary w-full">اعمال فیلتر</button>
					<a class="filter-reset" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>">پاک کردن فیلترها</a>
				</form>
			</aside>

			<div class="shop-main">
				<div class="shop-toolbar">
					<span class="shop-count"><?php echo bshop_fa_digits( $q->found_posts ); ?> محصول</span>
					<div class="shop-toolbar-right">
						<form method="get" class="sort-form">
							<?php
							foreach ( array( 's', 'cat', 'min', 'max', 'instock' ) as $keep ) {
								if ( isset( $_GET[ $keep ] ) && '' !== $_GET[ $keep ] ) {
									echo '<input type="hidden" name="' . esc_attr( $keep ) . '" value="' . esc_attr( wp_unslash( $_GET[ $keep ] ) ) . '">';
								}
							}
							?>
							<select name="orderby" onchange="this.form.submit()" aria-label="مرتب‌سازی">
								<option value="newest" <?php selected( $orderby, 'newest' ); ?>>جدیدترین</option>
								<option value="cheap" <?php selected( $orderby, 'cheap' ); ?>>ارزان‌ترین</option>
								<option value="expensive" <?php selected( $orderby, 'expensive' ); ?>>گران‌ترین</option>
								<option value="popular" <?php selected( $orderby, 'popular' ); ?>>پرفروش‌ترین</option>
							</select>
						</form>
						<div class="view-toggle">
							<a class="<?php echo 'grid' === $view ? 'active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'view', 'grid' ) ); ?>" aria-label="نمایش شبکه‌ای">▦</a>
							<a class="<?php echo 'list' === $view ? 'active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'view', 'list' ) ); ?>" aria-label="نمایش لیستی">☰</a>
						</div>
					</div>
				</div>

				<?php if ( $q->have_posts() ) : ?>
					<div class="product-grid cols-3 <?php echo 'list' === $view ? 'is-list' : ''; ?>">
						<?php
						while ( $q->have_posts() ) :
							$q->the_post();
							echo bshop_product_card( get_the_ID() );
						endwhile;
						?>
					</div>
					<div class="pagination">
						<?php
						echo paginate_links(
							array(
								'total'     => $q->max_num_pages,
								'current'   => $paged,
								'prev_text' => 'قبلی',
								'next_text' => 'بعدی',
							)
						);
						?>
					</div>
				<?php else : ?>
					<div class="empty-state">
						<div class="empty-icon">🔍</div>
						<h3>محصولی پیدا نشد</h3>
						<p>فیلترها را تغییر دهید یا عبارت دیگری جستجو کنید.</p>
						<a class="btn btn-primary" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>">مشاهده همه محصولات</a>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
	wp_reset_postdata();
	return ob_get_clean();
}

/**
 * صفحه سبد خرید.
 */
function bshop_shortcode_cart() {
	$items  = bshop_cart_items();
	$totals = bshop_cart_totals();
	$flash  = bshop_flash();

	ob_start();
	?>
	<div class="container page-pad">
		<?php if ( $flash ) : ?>
			<div class="notice notice-<?php echo esc_attr( $flash['type'] ); ?>"><?php echo esc_html( $flash['message'] ); ?></div>
		<?php endif; ?>

		<h1 class="page-title">سبد خرید</h1>

		<?php if ( ! $items ) : ?>
			<div class="empty-state">
				<div class="empty-icon">🛒</div>
				<h3>سبد خرید شما خالی است</h3>
				<p>می‌توانید از فروشگاه محصولات مورد علاقه خود را انتخاب کنید.</p>
				<a class="btn btn-primary" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>">شروع خرید</a>
			</div>
		<?php else : ?>
			<div class="cart-layout">
				<div class="cart-items">
					<?php foreach ( $items as $item ) : ?>
						<div class="cart-item">
							<a class="cart-item-img" href="<?php echo esc_url( $item['slug'] ); ?>"><?php echo $item['image']; ?></a>
							<div class="cart-item-info">
								<a class="cart-item-title" href="<?php echo esc_url( $item['slug'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
								<?php if ( $item['price'] < $item['regular'] ) : ?>
									<span class="cart-item-old"><?php echo bshop_price( $item['regular'] ); ?></span>
								<?php endif; ?>
								<span class="cart-item-price"><?php echo bshop_price( $item['price'] ); ?></span>
							</div>
							<div class="qty">
								<form method="get" action="" class="qty-form">
									<input type="hidden" name="bshop_action" value="update_cart">
									<?php wp_nonce_field( 'bshop_action_update_cart', '_wpnonce', false ); ?>
									<button type="submit" name="qty[<?php echo (int) $item['id']; ?>]" value="<?php echo (int) $item['qty'] - 1; ?>" class="qty-btn" aria-label="کاهش">−</button>
									<span class="qty-value"><?php echo bshop_fa_digits( $item['qty'] ); ?></span>
									<button type="submit" name="qty[<?php echo (int) $item['id']; ?>]" value="<?php echo (int) $item['qty'] + 1; ?>" class="qty-btn" aria-label="افزایش">+</button>
								</form>
							</div>
							<div class="cart-item-total"><?php echo bshop_price( $item['subtotal'] ); ?></div>
							<a class="cart-remove" href="<?php echo esc_url( bshop_action_url( 'remove_item', array( 'product' => $item['id'] ) ) ); ?>" aria-label="حذف">×</a>
						</div>
					<?php endforeach; ?>

					<div class="cart-actions">
						<a class="btn btn-ghost" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>">← ادامه خرید</a>
						<a class="btn btn-ghost js-confirm" href="<?php echo esc_url( bshop_action_url( 'remove_coupon', array() ) ); ?>" style="display:none"></a>
					</div>
				</div>

				<aside class="cart-summary">
					<h3>خلاصه سفارش</h3>
					<div class="summary-row"><span>جمع کالاها</span><strong><?php echo bshop_price( $totals['subtotal'] ); ?></strong></div>
					<?php if ( $totals['discount'] > 0 ) : ?>
						<div class="summary-row is-green"><span>تخفیف <?php echo esc_html( $totals['coupon_code'] ); ?></span><strong>− <?php echo bshop_price( $totals['discount'] ); ?></strong></div>
					<?php endif; ?>
					<div class="summary-row">
						<span>هزینه ارسال</span>
						<strong><?php echo $totals['shipping'] > 0 ? bshop_price( $totals['shipping'] ) : 'رایگان'; ?></strong>
					</div>
					<?php if ( $totals['tax'] > 0 ) : ?>
						<div class="summary-row"><span>مالیات (<?php echo bshop_fa_digits( $totals['tax_rate'] ); ?>٪)</span><strong><?php echo bshop_price( $totals['tax'] ); ?></strong></div>
					<?php endif; ?>
					<div class="summary-total"><span>مبلغ قابل پرداخت</span><strong><?php echo bshop_price( $totals['total'] ); ?></strong></div>

					<?php if ( $totals['free_remaining'] > 0 ) : ?>
						<div class="free-shipping-hint">
							<?php echo bshop_price( $totals['free_remaining'] ); ?> تا ارسال رایگان!
						</div>
					<?php endif; ?>

					<form class="coupon-form" method="get" action="">
						<input type="hidden" name="bshop_action" value="apply_coupon">
						<?php wp_nonce_field( 'bshop_action_apply_coupon', '_wpnonce', false ); ?>
						<input type="text" name="coupon" placeholder="کد تخفیف" value="<?php echo esc_attr( $totals['coupon_code'] ); ?>">
						<button type="submit" class="btn btn-dark">اعمال</button>
					</form>
					<?php if ( $totals['coupon_code'] ) : ?>
						<a class="coupon-remove" href="<?php echo esc_url( bshop_action_url( 'remove_coupon' ) ); ?>">حذف کد تخفیف</a>
					<?php endif; ?>

					<a class="btn btn-primary btn-lg w-full" href="<?php echo esc_url( bshop_url( 'checkout' ) ); ?>">تکمیل خرید</a>
					<div class="summary-trust">
						<span>🔒 پرداخت امن</span>
						<span>↩ ۷ روز ضمانت بازگشت</span>
					</div>
				</aside>
			</div>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * صفحه تسویه حساب و رسید سفارش.
 */
function bshop_shortcode_checkout() {
	$order = bshop_get_order_from_request();
	$flash = bshop_flash();

	if ( $order ) {
		return bshop_order_receipt( $order );
	}

	$items  = bshop_cart_items();
	$totals = bshop_cart_totals();

	ob_start();
	?>
	<div class="container page-pad">
		<?php if ( $flash ) : ?>
			<div class="notice notice-<?php echo esc_attr( $flash['type'] ); ?>"><?php echo esc_html( $flash['message'] ); ?></div>
		<?php endif; ?>

		<h1 class="page-title">تسویه حساب</h1>

		<?php if ( ! $items ) : ?>
			<div class="empty-state">
				<div class="empty-icon">🧾</div>
				<h3>سبد خرید خالی است</h3>
				<a class="btn btn-primary" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>">رفتن به فروشگاه</a>
			</div>
		<?php else : ?>
			<form method="post" class="checkout-layout" novalidate>
				<?php wp_nonce_field( 'bshop_place_order', 'bshop_checkout_nonce' ); ?>
				<input type="hidden" name="bshop_place_order" value="1">

				<div class="checkout-main">
					<div class="panel">
						<h3 class="panel-title"><span>۱</span> اطلاعات تحویل‌گیرنده</h3>
						<div class="form-grid">
							<label>نام <input type="text" name="first_name" required value="<?php echo esc_attr( wp_get_current_user()->first_name ); ?>"></label>
							<label>نام خانوادگی <input type="text" name="last_name" required value="<?php echo esc_attr( wp_get_current_user()->last_name ); ?>"></label>
							<label>شماره موبایل <input type="tel" name="phone" required placeholder="09121234567" dir="ltr" value="<?php echo esc_attr( get_user_meta( get_current_user_id(), 'billing_phone', true ) ); ?>"></label>
							<label>ایمیل (اختیاری) <input type="email" name="email" dir="ltr" value="<?php echo esc_attr( wp_get_current_user()->user_email ); ?>"></label>
							<label>استان
								<select name="province">
									<?php foreach ( bshop_provinces() as $province ) : ?>
										<option value="<?php echo esc_attr( $province ); ?>"><?php echo esc_html( $province ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
							<label>شهر <input type="text" name="city" required value="<?php echo esc_attr( get_user_meta( get_current_user_id(), 'billing_city', true ) ); ?>"></label>
							<label class="span-2">نشانی کامل <textarea name="address" rows="3" required><?php echo esc_textarea( get_user_meta( get_current_user_id(), 'billing_address', true ) ); ?></textarea></label>
							<label>کد پستی <input type="text" name="postal" required dir="ltr" maxlength="10" value="<?php echo esc_attr( get_user_meta( get_current_user_id(), 'billing_postal', true ) ); ?>"></label>
							<label>یادداشت سفارش (اختیاری) <input type="text" name="note" placeholder="مثلاً: زنگ واحد ۳"></label>
						</div>
						<?php if ( ! is_user_logged_in() ) : ?>
							<label class="check create-account"><input type="checkbox" name="create_account" value="1" checked> با این اطلاعات یک حساب کاربری بساز (پیشنهاد می‌شود)</label>
						<?php endif; ?>
					</div>

					<div class="panel">
						<h3 class="panel-title"><span>۲</span> روش پرداخت</h3>
						<div class="payment-methods">
							<?php foreach ( bshop_payment_methods() as $key => $method ) : ?>
								<label class="payment-method">
									<input type="radio" name="payment_method" value="<?php echo esc_attr( $key ); ?>" <?php checked( $key, 'online' ); ?> required>
									<span class="pm-icon"><?php echo esc_html( $method['icon'] ); ?></span>
									<span class="pm-text">
										<strong><?php echo esc_html( $method['label'] ); ?></strong>
										<small><?php echo esc_html( $method['desc'] ); ?></small>
									</span>
								</label>
							<?php endforeach; ?>
						</div>
					</div>
				</div>

				<aside class="checkout-summary">
					<h3>سفارش شما</h3>
					<ul class="checkout-items">
						<?php foreach ( $items as $item ) : ?>
							<li>
								<span class="ci-img"><?php echo $item['image']; ?></span>
								<span class="ci-title"><?php echo esc_html( $item['title'] ); ?> <small>× <?php echo bshop_fa_digits( $item['qty'] ); ?></small></span>
								<span class="ci-price"><?php echo bshop_price( $item['subtotal'] ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
					<div class="summary-row"><span>جمع کالاها</span><strong><?php echo bshop_price( $totals['subtotal'] ); ?></strong></div>
					<?php if ( $totals['discount'] > 0 ) : ?>
						<div class="summary-row is-green"><span>تخفیف</span><strong>− <?php echo bshop_price( $totals['discount'] ); ?></strong></div>
					<?php endif; ?>
					<div class="summary-row"><span>ارسال</span><strong><?php echo $totals['shipping'] > 0 ? bshop_price( $totals['shipping'] ) : 'رایگان'; ?></strong></div>
					<?php if ( $totals['tax'] > 0 ) : ?>
						<div class="summary-row"><span>مالیات</span><strong><?php echo bshop_price( $totals['tax'] ); ?></strong></div>
					<?php endif; ?>
					<div class="summary-total"><span>مبلغ نهایی</span><strong><?php echo bshop_price( $totals['total'] ); ?></strong></div>
					<button type="submit" class="btn btn-primary btn-lg w-full">ثبت نهایی سفارش</button>
					<p class="checkout-terms">با ثبت سفارش، <a href="<?php echo esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/terms/' ) ); ?>">قوانین فروشگاه</a> را می‌پذیرید.</p>
				</aside>
			</form>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * رسید / پیگیری سفارش.
 */
function bshop_order_receipt( $order ) {
	$order_id = $order->ID;
	$items    = get_post_meta( $order_id, '_items', true );
	$total    = bshop_order_total( $order_id );
	$state    = bshop_order_payment_state( $order_id );
	$customer = get_post_meta( $order_id, '_customer', true );

	ob_start();
	?>
	<div class="container page-pad">
		<div class="receipt">
			<div class="receipt-head">
				<div class="receipt-check">
					<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
				</div>
				<h1>سفارش شما با موفقیت ثبت شد</h1>
				<p class="receipt-sub">شماره پیگیری: <strong>#<?php echo bshop_fa_digits( $order_id ); ?></strong> — <?php echo esc_html( bshop_date( get_post_timestamp( $order_id ), true ) ); ?></p>
				<div class="receipt-status">
					<?php echo bshop_status_badge( get_post_status( $order_id ) ); ?>
					<span class="bshop-status" style="--c:<?php echo esc_attr( $state['color'] ); ?>"><?php echo esc_html( $state['label'] ); ?></span>
				</div>
			</div>

			<div class="receipt-body">
				<div class="receipt-col">
					<h4>اقلام سفارش</h4>
					<ul class="receipt-items">
						<?php foreach ( (array) $items as $item ) : ?>
							<li><span><?php echo esc_html( $item['title'] ); ?> × <?php echo bshop_fa_digits( $item['qty'] ); ?></span><strong><?php echo bshop_price( $item['subtotal'] ); ?></strong></li>
						<?php endforeach; ?>
					</ul>
					<div class="receipt-total"><span>مبلغ کل</span><strong><?php echo bshop_price( $total ); ?></strong></div>
				</div>
				<div class="receipt-col">
					<h4>اطلاعات ارسال</h4>
					<p><?php echo esc_html( $customer['name'] ?? '' ); ?></p>
					<p dir="ltr" style="text-align:right"><?php echo esc_html( $customer['phone'] ?? '' ); ?></p>
					<p><?php echo esc_html( ( $customer['province'] ?? '' ) . '، ' . ( $customer['city'] ?? '' ) ); ?></p>
					<p><?php echo esc_html( $customer['address'] ?? '' ); ?></p>
					<h4 style="margin-top:20px">روش پرداخت</h4>
					<?php $methods = bshop_payment_methods(); ?>
					<p><?php echo esc_html( $methods[ get_post_meta( $order_id, '_payment_method', true ) ]['label'] ?? '—' ); ?></p>
				</div>
			</div>

			<div class="receipt-actions">
				<a class="btn btn-primary" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>">ادامه خرید</a>
				<?php if ( is_user_logged_in() ) : ?>
					<a class="btn btn-ghost" href="<?php echo esc_url( bshop_url( 'account' ) ); ?>">پیگیری در حساب من</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * حساب کاربری.
 */
function bshop_shortcode_account() {
	$flash = bshop_flash();

	if ( ! is_user_logged_in() ) {
		ob_start();
		?>
		<div class="container page-pad">
			<?php if ( $flash ) : ?>
				<div class="notice notice-<?php echo esc_attr( $flash['type'] ); ?>"><?php echo esc_html( $flash['message'] ); ?></div>
			<?php endif; ?>
			<div class="auth-wrap">
				<div class="auth-card">
					<h1>ورود به بازار</h1>
					<p class="auth-sub">برای پیگیری سفارش‌ها و خرید سریع‌تر وارد شوید.</p>
					<form method="post">
						<?php wp_nonce_field( 'bshop_account_login' ); ?>
						<input type="hidden" name="bshop_account_action" value="login">
						<input type="hidden" name="redirect" value="<?php echo esc_url( bshop_url( 'account' ) ); ?>">
						<label>ایمیل یا نام کاربری <input type="text" name="login" required></label>
						<label>گذرواژه <input type="password" name="password" required></label>
						<button class="btn btn-primary btn-lg w-full" type="submit">ورود</button>
					</form>
					<p class="auth-switch">حساب ندارید؟ <a href="<?php echo esc_url( add_query_arg( 'tab', 'register', bshop_url( 'account' ) ) ); ?>">ثبت‌نام کنید</a></p>
				</div>

				<div class="auth-card" id="register">
					<h1>ساخت حساب جدید</h1>
					<p class="auth-sub">با ثبت‌نام، سفارش‌هایتان را پیگیری کنید.</p>
					<form method="post">
						<?php wp_nonce_field( 'bshop_account_register' ); ?>
						<input type="hidden" name="bshop_account_action" value="register">
						<input type="hidden" name="redirect" value="<?php echo esc_url( bshop_url( 'account' ) ); ?>">
						<label>نام و نام خانوادگی <input type="text" name="name" required></label>
						<label>ایمیل <input type="email" name="email" required dir="ltr"></label>
						<label>موبایل <input type="tel" name="phone" dir="ltr" placeholder="09121234567"></label>
						<label>گذرواژه <input type="password" name="password" required minlength="6"></label>
						<button class="btn btn-dark btn-lg w-full" type="submit">ثبت‌نام</button>
					</form>
				</div>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	$user   = wp_get_current_user();
	$tab    = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'dashboard';
	$orders = bshop_customer_orders( $user->ID );
	$wish   = bshop_wishlist( $user->ID );

	ob_start();
	?>
	<div class="container page-pad">
		<?php if ( $flash ) : ?>
			<div class="notice notice-<?php echo esc_attr( $flash['type'] ); ?>"><?php echo esc_html( $flash['message'] ); ?></div>
		<?php endif; ?>
		<div class="account-layout">
			<aside class="account-menu">
				<div class="account-hello">
					<div class="avatar"><?php echo esc_html( mb_substr( $user->display_name, 0, 1 ) ); ?></div>
					<strong><?php echo esc_html( $user->display_name ); ?></strong>
					<small><?php echo esc_html( $user->user_email ); ?></small>
				</div>
				<nav>
					<a class="<?php echo 'dashboard' === $tab ? 'active' : ''; ?>" href="<?php echo esc_url( bshop_url( 'account' ) ); ?>">داشبورد</a>
					<a class="<?php echo 'orders' === $tab ? 'active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'tab', 'orders', bshop_url( 'account' ) ) ); ?>">سفارش‌های من</a>
					<a class="<?php echo 'wishlist' === $tab ? 'active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'tab', 'wishlist', bshop_url( 'account' ) ) ); ?>">علاقه‌مندی‌ها</a>
					<a class="<?php echo 'profile' === $tab ? 'active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'tab', 'profile', bshop_url( 'account' ) ) ); ?>">اطلاعات حساب</a>
					<form method="post">
						<?php wp_nonce_field( 'bshop_account_logout' ); ?>
						<input type="hidden" name="bshop_account_action" value="logout">
						<button type="submit" class="link-danger">خروج از حساب</button>
					</form>
				</nav>
			</aside>

			<div class="account-content">
				<?php if ( 'orders' === $tab ) : ?>
					<h1 class="page-title">سفارش‌های من</h1>
					<?php if ( ! $orders ) : ?>
						<div class="empty-state"><div class="empty-icon">📦</div><h3>هنوز سفارشی ندارید</h3><a class="btn btn-primary" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>">شروع خرید</a></div>
					<?php else : ?>
						<?php foreach ( $orders as $o ) : ?>
							<?php
							$items = get_post_meta( $o->ID, '_items', true );
							$state = bshop_order_payment_state( $o->ID );
							$key   = get_post_meta( $o->ID, '_order_key', true );
							?>
							<div class="order-card">
								<div class="order-card-head">
									<div><strong>سفارش #<?php echo bshop_fa_digits( $o->ID ); ?></strong><span class="muted"><?php echo esc_html( bshop_date( get_post_timestamp( $o->ID ) ) ); ?></span></div>
									<div><?php echo bshop_status_badge( $o->post_status ); ?> <span class="bshop-status" style="--c:<?php echo esc_attr( $state['color'] ); ?>"><?php echo esc_html( $state['label'] ); ?></span></div>
								</div>
								<div class="order-card-body">
									<?php foreach ( (array) $items as $item ) : ?>
										<span class="order-line"><?php echo esc_html( $item['title'] ); ?> × <?php echo bshop_fa_digits( $item['qty'] ); ?></span>
									<?php endforeach; ?>
								</div>
								<div class="order-card-foot">
									<span>مبلغ: <strong><?php echo bshop_price( bshop_order_total( $o->ID ) ); ?></strong></span>
									<a class="btn btn-ghost btn-sm" href="<?php echo esc_url( add_query_arg( array( 'order' => $o->ID, 'key' => $key ), bshop_url( 'checkout' ) ) ); ?>">جزئیات و پیگیری</a>
								</div>
							</div>
						<?php endforeach; ?>
					<?php endif; ?>

				<?php elseif ( 'wishlist' === $tab ) : ?>
					<h1 class="page-title">علاقه‌مندی‌ها</h1>
					<?php if ( ! $wish ) : ?>
						<div class="empty-state"><div class="empty-icon">♡</div><h3>لیست علاقه‌مندی‌ها خالی است</h3><p>روی قلب کارت محصول بزنید تا اینجا ذخیره شود.</p></div>
					<?php else : ?>
						<div class="product-grid cols-3">
							<?php foreach ( $wish as $pid ) : ?>
								<?php if ( 'bshop_product' === get_post_type( $pid ) ) : ?>
									<?php echo bshop_product_card( $pid ); ?>
								<?php endif; ?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

				<?php elseif ( 'profile' === $tab ) : ?>
					<h1 class="page-title">اطلاعات حساب</h1>
					<form method="post" class="panel">
						<?php wp_nonce_field( 'bshop_account_profile' ); ?>
						<input type="hidden" name="bshop_account_action" value="profile">
						<input type="hidden" name="redirect" value="<?php echo esc_url( add_query_arg( 'tab', 'profile', bshop_url( 'account' ) ) ); ?>">
						<div class="form-grid">
							<label>نام نمایشی <input type="text" name="name" value="<?php echo esc_attr( $user->display_name ); ?>"></label>
							<label>ایمیل <input type="email" name="email" dir="ltr" value="<?php echo esc_attr( $user->user_email ); ?>"></label>
							<label>موبایل <input type="tel" name="phone" dir="ltr" value="<?php echo esc_attr( get_user_meta( $user->ID, 'billing_phone', true ) ); ?>"></label>
							<label>شهر <input type="text" name="city" value="<?php echo esc_attr( get_user_meta( $user->ID, 'billing_city', true ) ); ?>"></label>
							<label class="span-2">نشانی <textarea name="address" rows="3"><?php echo esc_textarea( get_user_meta( $user->ID, 'billing_address', true ) ); ?></textarea></label>
							<label>کد پستی <input type="text" name="postal" dir="ltr" value="<?php echo esc_attr( get_user_meta( $user->ID, 'billing_postal', true ) ); ?>"></label>
						</div>
						<button class="btn btn-primary" type="submit">ذخیره تغییرات</button>
					</form>

				<?php else : ?>
					<h1 class="page-title">سلام، <?php echo esc_html( $user->display_name ); ?> 👋</h1>
					<div class="account-stats">
						<div class="stat-card"><span>تعداد سفارش‌ها</span><strong><?php echo bshop_fa_digits( count( $orders ) ); ?></strong></div>
						<div class="stat-card"><span>علاقه‌مندی‌ها</span><strong><?php echo bshop_fa_digits( count( $wish ) ); ?></strong></div>
						<div class="stat-card"><span>مجموع خرید</span><strong><?php echo bshop_price( array_sum( array_map( 'bshop_order_total', wp_list_pluck( $orders, 'ID' ) ) ) ); ?></strong></div>
					</div>
					<h2 class="sub-title">آخرین سفارش‌ها</h2>
					<?php if ( $orders ) : ?>
						<div class="order-list-mini">
							<?php foreach ( array_slice( $orders, 0, 3 ) as $o ) : ?>
								<a href="<?php echo esc_url( add_query_arg( 'tab', 'orders', bshop_url( 'account' ) ) ); ?>">
									<span>#<?php echo bshop_fa_digits( $o->ID ); ?></span>
									<span><?php echo esc_html( bshop_date( get_post_timestamp( $o->ID ) ) ); ?></span>
									<span><?php echo bshop_price( bshop_order_total( $o->ID ) ); ?></span>
									<?php echo bshop_status_badge( $o->post_status ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					<?php else : ?>
						<p class="muted">هنوز سفارشی ثبت نکرده‌اید.</p>
					<?php endif; ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * مقایسه محصولات (بر اساس ارسال شناسه‌ها).
 */
function bshop_shortcode_compare() {
	$ids = isset( $_GET['ids'] ) ? array_filter( array_map( 'intval', explode( ',', sanitize_text_field( wp_unslash( $_GET['ids'] ) ) ) ) ) : array();
	ob_start();
	?>
	<div class="container page-pad">
		<h1 class="page-title">مقایسه محصولات</h1>
		<?php if ( count( $ids ) < 2 ) : ?>
			<div class="empty-state">
				<div class="empty-icon">⇄</div>
				<h3>محصولی برای مقایسه انتخاب نشده</h3>
				<p>از صفحه هر محصول، دکمه «افزودن به مقایسه» را بزنید.</p>
			</div>
		<?php else : ?>
			<div class="table-scroll">
				<table class="compare-table">
					<thead><tr><th></th><?php foreach ( $ids as $id ) : ?><th><?php echo esc_html( get_the_title( $id ) ); ?></th><?php endforeach; ?></tr></thead>
					<tbody>
						<tr><td>تصویر</td><?php foreach ( $ids as $id ) : ?><td><?php echo bshop_image( $id, 'bshop-thumb' ); ?></td><?php endforeach; ?></tr>
						<tr><td>قیمت</td><?php foreach ( $ids as $id ) : ?><td><?php echo bshop_price( bshop_price_of( $id ) ); ?></td><?php endforeach; ?></tr>
						<tr><td>موجودی</td><?php foreach ( $ids as $id ) : ?><td><?php echo bshop_in_stock( $id ) ? 'موجود' : 'ناموجود'; ?></td><?php endforeach; ?></tr>
						<?php
						$all_labels = array();
						foreach ( $ids as $id ) {
							foreach ( bshop_get_specs( $id ) as $spec ) {
								$all_labels[ $spec['label'] ] = true;
							}
						}
						foreach ( array_keys( $all_labels ) as $label ) :
							?>
							<tr>
								<td><?php echo esc_html( $label ); ?></td>
								<?php
								foreach ( $ids as $id ) :
									$value = '';
									foreach ( bshop_get_specs( $id ) as $spec ) {
										if ( $spec['label'] === $label ) {
											$value = $spec['value'];
										}
									}
									?>
									<td><?php echo esc_html( $value ); ?></td>
								<?php endforeach; ?>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * شبکه دسته‌بندی‌ها.
 */
function bshop_shortcode_categories( $atts ) {
	$atts = shortcode_atts( array( 'limit' => 8 ), $atts );
	$cats = get_terms(
		array(
			'taxonomy'   => 'bshop_cat',
			'hide_empty' => false,
			'number'     => (int) $atts['limit'],
			'parent'     => 0,
		)
	);
	if ( is_wp_error( $cats ) || ! $cats ) {
		return '';
	}
	ob_start();
	?>
	<div class="cat-grid">
		<?php foreach ( $cats as $cat ) : ?>
			<?php
			$thumb_id = get_term_meta( $cat->term_id, 'thumbnail_id', true );
			$img      = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'bshop-card' ) : '';
			?>
			<a class="cat-tile" href="<?php echo esc_url( get_term_link( $cat ) ); ?>">
				<span class="cat-tile-img" <?php echo $img ? 'style="background-image:url(' . esc_url( $img ) . ')"' : ''; ?>>
					<?php echo $img ? '' : '🛍'; ?>
				</span>
				<strong><?php echo esc_html( $cat->name ); ?></strong>
				<small><?php echo bshop_fa_digits( $cat->count ); ?> کالا</small>
			</a>
		<?php endforeach; ?>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * فرم تماس.
 */
function bshop_shortcode_contact() {
	$flash = bshop_flash();
	ob_start();
	?>
	<div class="container page-pad">
		<div class="contact-layout">
			<div class="panel">
				<h2>با ما در تماس باشید</h2>
				<?php if ( $flash ) : ?>
					<div class="notice notice-<?php echo esc_attr( $flash['type'] ); ?>"><?php echo esc_html( $flash['message'] ); ?></div>
				<?php endif; ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="bshop_contact">
					<?php wp_nonce_field( 'bshop_contact' ); ?>
					<label>نام شما <input type="text" name="name" required></label>
					<label>ایمیل یا موبایل <input type="text" name="contact" required dir="ltr"></label>
					<label>موضوع <input type="text" name="subject" required></label>
					<label>متن پیام <textarea name="message" rows="5" required></textarea></label>
					<button class="btn btn-primary" type="submit">ارسال پیام</button>
				</form>
			</div>
			<div class="contact-info">
				<div class="info-card"><span>📞</span><div><strong>تلفن</strong><p dir="ltr"><?php echo esc_html( bshop_setting( 'store_phone' ) ); ?></p></div></div>
				<div class="info-card"><span>✉️</span><div><strong>ایمیل</strong><p dir="ltr"><?php echo esc_html( bshop_setting( 'store_email' ) ); ?></p></div></div>
				<div class="info-card"><span>📍</span><div><strong>نشانی</strong><p><?php echo esc_html( bshop_setting( 'store_address' ) ); ?></p></div></div>
				<div class="info-card"><span>🕘</span><div><strong>ساعات پاسخگویی</strong><p><?php echo esc_html( bshop_setting( 'store_hours' ) ); ?></p></div></div>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
