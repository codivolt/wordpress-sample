<?php
/**
 * هدر سایت
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="light">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
	<script>
		(function () {
			try {
				var t = localStorage.getItem('bshop-theme');
				if (t) document.documentElement.setAttribute('data-theme', t);
			} catch (e) {}
		})();
	</script>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#content">رفتن به محتوا</a>

<div class="topbar">
	<div class="container">
		<div class="topbar-links">
			<span class="highlight">🚚 ارسال رایگان</span>
			<span>برای سفارش‌های بالای <?php echo bshop_price( (float) bshop_setting( 'free_shipping_min', 0 ) ); ?></span>
			<span class="divider"></span>
			<a href="<?php echo esc_url( bshop_url( 'account' ) ); ?>">پیگیری سفارش</a>
			<a href="<?php echo esc_url( get_page_by_path( 'faq' ) ? get_permalink( get_page_by_path( 'faq' ) ) : home_url( '/faq/' ) ); ?>">سؤالات متداول</a>
		</div>
		<div class="topbar-right">
			<span>📞 پشتیبانی: <?php echo esc_html( bshop_setting( 'store_phone' ) ); ?></span>
			<span class="divider"></span>
			<a href="<?php echo esc_url( bshop_setting( 'instagram', '#' ) ); ?>" target="_blank" rel="noopener">اینستاگرام</a>
			<a href="<?php echo esc_url( bshop_setting( 'telegram', '#' ) ); ?>" target="_blank" rel="noopener">تلگرام</a>
		</div>
	</div>
</div>

<header class="site-header">
	<div class="header-main">
		<div class="container">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<span class="brand-logo">ب</span>
					<span class="brand-text">
						<span class="brand-name"><?php bloginfo( 'name' ); ?></span>
						<span class="brand-tag"><?php bloginfo( 'description' ); ?></span>
					</span>
				<?php endif; ?>
			</a>

			<div class="search-wrap">
				<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<input type="search" id="site-search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="جستجوی محصول، برند یا دسته‌بندی..." autocomplete="off">
					<input type="hidden" name="post_type" value="bshop_product">
					<button type="submit" aria-label="جستجو">
						<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
					</button>
				</form>
				<div class="search-results" id="search-results"></div>
			</div>

			<div class="head-actions">
				<button type="button" class="theme-toggle" id="theme-toggle" aria-label="تغییر حالت روشن و تاریک">🌙</button>
				<?php bazaar_header_actions(); ?>
				<button type="button" class="mobile-toggle" id="mobile-toggle" aria-label="منو">☰</button>
			</div>
		</div>
	</div>

	<div class="header-nav">
		<div class="container">
			<div class="nav-cats">
				<button type="button" class="cats-toggle" id="cats-toggle">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
					دسته‌بندی محصولات
				</button>
				<div class="cats-panel" id="cats-panel">
					<?php
					$bazaar_cats = get_terms(
						array(
							'taxonomy'   => 'bshop_cat',
							'hide_empty' => false,
							'parent'     => 0,
						)
					);
					if ( ! is_wp_error( $bazaar_cats ) ) :
						foreach ( $bazaar_cats as $bazaar_cat ) :
							?>
							<a href="<?php echo esc_url( get_term_link( $bazaar_cat ) ); ?>">
								<?php echo esc_html( $bazaar_cat->name ); ?>
								<span><?php echo bshop_fa_digits( $bazaar_cat->count ); ?></span>
							</a>
							<?php
						endforeach;
					endif;
					?>
				</div>
			</div>

			<nav class="main-nav" aria-label="منوی اصلی">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'nav-menu',
							'depth'          => 2,
						)
					);
				} else {
					bazaar_default_menu();
				}
				?>
			</nav>

			<span class="nav-highlight">🎁 کد تخفیف: BAZAAR10</span>
		</div>
	</div>
</header>

<div class="mobile-nav" id="mobile-nav">
	<div class="mobile-nav-head" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
		<strong>منو</strong>
		<button type="button" class="theme-toggle" data-close-nav aria-label="بستن">✕</button>
	</div>
	<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="margin-bottom:14px">
		<input type="search" name="s" placeholder="جستجو..." style="flex:1;border:none;background:none;padding:8px">
		<input type="hidden" name="post_type" value="bshop_product">
		<button type="submit" aria-label="جستجو">⌕</button>
	</form>
	<?php
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'nav-menu',
				'depth'          => 2,
			)
		);
	} else {
		bazaar_default_menu();
	}
	?>
</div>

<div class="drawer-backdrop" data-close-cart></div>
<aside class="mini-cart" id="mini-cart" aria-label="سبد خرید">
	<div class="mini-cart-head">
		<h3>سبد خرید</h3>
		<button type="button" data-close-cart aria-label="بستن">✕</button>
	</div>
	<div id="mini-cart-body">
		<div class="cart-items">
			<?php
			$bazaar_items = bshop_cart_items();
			if ( ! $bazaar_items ) :
				?>
				<p class="muted" style="text-align:center;padding:20px 0">سبد خرید شما خالی است.</p>
				<?php
			else :
				foreach ( $bazaar_items as $bazaar_item ) :
					?>
					<div class="cart-item" style="grid-template-columns:60px 1fr auto;padding:10px">
						<a class="cart-item-img" style="width:60px;height:60px" href="<?php echo esc_url( $bazaar_item['slug'] ); ?>"><?php echo $bazaar_item['image']; ?></a>
						<div class="cart-item-info">
							<a class="cart-item-title" href="<?php echo esc_url( $bazaar_item['slug'] ); ?>"><?php echo esc_html( $bazaar_item['title'] ); ?></a>
							<span class="muted" style="font-size:11px"><?php echo bshop_fa_digits( $bazaar_item['qty'] ); ?> × <?php echo bshop_price( $bazaar_item['price'] ); ?></span>
						</div>
						<strong style="font-size:12px"><?php echo bshop_price( $bazaar_item['subtotal'] ); ?></strong>
					</div>
					<?php
				endforeach;
			endif;
			?>
		</div>
	</div>
	<div class="mini-cart-foot">
		<?php $bazaar_totals = bshop_cart_totals(); ?>
		<div class="summary-total" id="mini-cart-total">
			<span>مبلغ کل</span><strong><?php echo bshop_price( $bazaar_totals['total'] ); ?></strong>
		</div>
		<a class="btn btn-primary w-full" href="<?php echo esc_url( bshop_url( 'checkout' ) ); ?>">تکمیل خرید</a>
		<a class="btn btn-ghost w-full" href="<?php echo esc_url( bshop_url( 'cart' ) ); ?>">مشاهده سبد خرید</a>
	</div>
</aside>

<div id="content" class="site-content">
	<?php bazaar_breadcrumb(); ?>
