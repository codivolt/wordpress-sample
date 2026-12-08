<?php
/**
 * توابع قالب بازار
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BAZAAR_VERSION', '1.0.0' );

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'bazaar', get_template_directory() . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'custom-logo', array( 'height' => 60, 'width' => 200, 'flex-height' => true, 'flex-width' => true ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );

		register_nav_menus(
			array(
				'primary' => 'منوی اصلی',
				'footer'  => 'منوی فوتر',
				'topbar'  => 'نوار بالای سایت',
			)
		);

		add_image_size( 'bazaar-wide', 1200, 600, true );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$dir = get_template_directory();
		$uri = get_template_directory_uri();

		$font_css = $dir . '/assets/css/fonts.css';
		if ( file_exists( $font_css ) ) {
			wp_enqueue_style( 'bazaar-fonts', $uri . '/assets/css/fonts.css', array(), filemtime( $font_css ) );
		}

		wp_enqueue_style( 'bazaar-main', $uri . '/assets/css/main.css', array( 'bshop-shop' ), filemtime( $dir . '/assets/css/main.css' ) );
		wp_enqueue_style( 'bazaar-style', get_stylesheet_uri(), array( 'bazaar-main' ), BAZAAR_VERSION );

		wp_enqueue_script( 'bazaar-main', $uri . '/assets/js/main.js', array(), filemtime( $dir . '/assets/js/main.js' ), true );
		wp_localize_script(
			'bazaar-main',
			'BAZAAR',
			array(
				'home' => home_url( '/' ),
			)
		);

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
);

/**
 * پشتیبانی از کتابخانه رسانه در پیشخوان (برای گالری محصول).
 */
add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		$screen = get_current_screen();
		if ( $screen && 'bshop_product' === $screen->post_type ) {
			wp_enqueue_media();
		}
	}
);

/* -------------------------------------------------------------------------
 * ویجت‌ها
 * ---------------------------------------------------------------------- */

add_action(
	'widgets_init',
	function () {
		register_sidebar(
			array(
				'name'          => 'فوتر — ستون ۱',
				'id'            => 'footer-1',
				'before_widget' => '<div class="footer-widget">',
				'after_widget'  => '</div>',
				'before_title'  => '<h4>',
				'after_title'   => '</h4>',
			)
		);
		register_sidebar(
			array(
				'name'          => 'فوتر — ستون ۲',
				'id'            => 'footer-2',
				'before_widget' => '<div class="footer-widget">',
				'after_widget'  => '</div>',
				'before_title'  => '<h4>',
				'after_title'   => '</h4>',
			)
		);
		register_sidebar(
			array(
				'name'          => 'کنار نوشته‌ها',
				'id'            => 'blog-sidebar',
				'before_widget' => '<div class="side-widget">',
				'after_widget'  => '</div>',
				'before_title'  => '<h3>',
				'after_title'   => '</h3>',
			)
		);
	}
);

/* -------------------------------------------------------------------------
 * ابزارهای نمایشی
 * ---------------------------------------------------------------------- */

/**
 * تعداد اقلام سبد خرید برای هدر.
 */
function bazaar_cart_count() {
	return function_exists( 'bshop_cart_count' ) ? bshop_cart_count() : 0;
}

/**
 * دکمه‌های هدر (حساب، سبد، جستجو).
 */
function bazaar_header_actions() {
	$account_url = function_exists( 'bshop_url' ) ? bshop_url( 'account' ) : wp_login_url();
	?>
	<a class="head-action head-account" href="<?php echo esc_url( $account_url ); ?>" aria-label="حساب کاربری">
		<svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg>
		<span class="head-action-text">
			<small><?php echo is_user_logged_in() ? 'خوش آمدید' : 'ورود / ثبت‌نام'; ?></small>
			<strong><?php echo is_user_logged_in() ? esc_html( wp_get_current_user()->display_name ) : 'حساب من'; ?></strong>
		</span>
	</a>

	<button type="button" class="head-action head-cart" data-open-cart aria-label="سبد خرید">
		<svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
		<span class="cart-count <?php echo bazaar_cart_count() ? '' : 'is-empty'; ?>" data-value="<?php echo (int) bazaar_cart_count(); ?>"><?php echo bshop_fa_digits( bazaar_cart_count() ); ?></span>
		<span class="head-action-text">
			<small>سبد خرید</small>
			<strong>خرید شما</strong>
		</span>
	</button>
	<?php
}

/**
 * مسیر (بریدکرامب).
 */
function bazaar_breadcrumb() {
	if ( is_front_page() ) {
		return;
	}
	echo '<nav class="breadcrumb" aria-label="مسیر"><div class="container"><a href="' . esc_url( home_url( '/' ) ) . '">خانه</a>';
	echo '<span class="sep">›</span>';

	if ( function_exists( 'is_product' ) && is_product() ) {
		echo '<a href="' . esc_url( bshop_url( 'shop' ) ) . '">فروشگاه</a><span class="sep">›</span>';
		$terms = get_the_terms( get_the_ID(), 'bshop_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			echo '<a href="' . esc_url( get_term_link( $terms[0] ) ) . '">' . esc_html( $terms[0]->name ) . '</a><span class="sep">›</span>';
		}
		echo '<span class="current">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_singular( 'bshop_product' ) ) {
		echo '<a href="' . esc_url( bshop_url( 'shop' ) ) . '">فروشگاه</a><span class="sep">›</span>';
		$terms = get_the_terms( get_the_ID(), 'bshop_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			echo '<a href="' . esc_url( get_term_link( $terms[0] ) ) . '">' . esc_html( $terms[0]->name ) . '</a><span class="sep">›</span>';
		}
		echo '<span class="current">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_tax( 'bshop_cat' ) || is_tax( 'bshop_brand' ) ) {
		echo '<a href="' . esc_url( bshop_url( 'shop' ) ) . '">فروشگاه</a><span class="sep">›</span>';
		echo '<span class="current">' . esc_html( single_term_title( '', false ) ) . '</span>';
	} elseif ( is_post_type_archive( 'bshop_product' ) ) {
		echo '<span class="current">فروشگاه</span>';
	} elseif ( is_single() ) {
		echo '<span class="current">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_page() ) {
		echo '<span class="current">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_search() ) {
		echo '<span class="current">نتایج جستجو برای «' . esc_html( get_search_query() ) . '»</span>';
	} elseif ( is_archive() ) {
		echo '<span class="current">' . esc_html( get_the_archive_title() ) . '</span>';
	} elseif ( is_404() ) {
		echo '<span class="current">صفحه پیدا نشد</span>';
	}

	echo '</div></nav>';
}

/**
 * ستاره‌های امتیاز در دیدگاه‌ها.
 */
function bazaar_comment_rating_field() {
	?>
	<p class="comment-form-rating">
		<label for="rating">امتیاز شما</label>
		<select name="rating" id="rating">
			<option value="">انتخاب کنید</option>
			<?php for ( $i = 5; $i >= 1; $i-- ) : ?>
				<option value="<?php echo (int) $i; ?>"><?php echo bshop_fa_digits( $i ); ?> ستاره</option>
			<?php endfor; ?>
		</select>
	</p>
	<?php
}

add_filter(
	'comment_form_defaults',
	function ( $defaults ) {
		if ( is_singular( 'bshop_product' ) ) {
			$defaults['title_reply'] = 'ثبت دیدگاه و امتیاز';
		}
		return $defaults;
	}
);

add_filter(
	'comment_form_fields',
	function ( $fields ) {
		if ( is_singular( 'bshop_product' ) ) {
			ob_start();
			bazaar_comment_rating_field();
			$rating = ob_get_clean();
			$fields['rating'] = $rating;
		}
		return $fields;
	}
);

add_action(
	'comment_post',
	function ( $comment_id ) {
		if ( isset( $_POST['rating'] ) && '' !== $_POST['rating'] ) {
			$rating = max( 1, min( 5, (int) $_POST['rating'] ) );
			add_comment_meta( $comment_id, 'rating', $rating );
		}
	}
);

add_filter( 'get_comment_date', function ( $date, $comment ) {
	return bshop_date( strtotime( $comment->comment_date ) );
}, 10, 2 );

/**
 * تغییر متن دکمه ادامه مطلب.
 */
add_filter( 'excerpt_more', fn() => ' …' );
add_filter( 'excerpt_length', fn() => 24, 999 );

/**
 * کلاس بدنه.
 */
add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'bazaar-theme';
		if ( is_front_page() ) {
			$classes[] = 'is-home';
		}
		return $classes;
	}
);

/**
 * منوی پیش‌فرض در صورت نبود منو.
 */
function bazaar_default_menu() {
	$shop = function_exists( 'bshop_url' ) ? bshop_url( 'shop' ) : home_url( '/shop/' );
	echo '<ul class="nav-menu">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">خانه</a></li>';
	echo '<li><a href="' . esc_url( $shop ) . '">فروشگاه</a></li>';
	$cats = get_terms(
		array(
			'taxonomy'   => 'bshop_cat',
			'hide_empty' => false,
			'number'     => 5,
			'parent'     => 0,
		)
	);
	if ( ! is_wp_error( $cats ) ) {
		foreach ( $cats as $cat ) {
			echo '<li><a href="' . esc_url( get_term_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a></li>';
		}
	}
	$blog = get_page_by_path( 'blog' );
	echo '<li><a href="' . esc_url( $blog ? get_permalink( $blog ) : home_url( '/' ) ) . '">مجله</a></li>';
	echo '<li><a href="' . esc_url( get_page_by_path( 'contact' ) ? get_permalink( get_page_by_path( 'contact' ) ) : home_url( '/contact/' ) ) . '">تماس با ما</a></li>';
	echo '</ul>';
}

/**
 * مارک‌های اعتماد و روش‌های پرداخت در فوتر.
 */
function bazaar_trust_badges() {
	$badges = array(
		array( '🚚', 'ارسال سریع', 'تحویل ۲۴ ساعته در تهران' ),
		array( '🔒', 'پرداخت امن', 'درگاه بانکی معتبر' ),
		array( '↩️', 'بازگشت کالا', '۷ روز ضمانت بازگشت' ),
		array( '🎧', 'پشتیبانی', '۹ صبح تا ۹ شب' ),
	);
	echo '<div class="trust-row">';
	foreach ( $badges as $badge ) {
		echo '<div class="trust-item"><span class="trust-icon">' . $badge[0] . '</span><div><strong>' . esc_html( $badge[1] ) . '</strong><small>' . esc_html( $badge[2] ) . '</small></div></div>';
	}
	echo '</div>';
}
