<?php
/**
 * صفحه اصلی
 */

get_header();

$featured = new WP_Query(
	array(
		'post_type'      => 'bshop_product',
		'posts_per_page' => 8,
		'meta_key'       => '_featured',
		'meta_value'     => '1',
	)
);

$deals = new WP_Query(
	array(
		'post_type'      => 'bshop_product',
		'posts_per_page' => 3,
		'meta_query'     => array(
			array(
				'key'     => '_sale_price',
				'value'   => 0,
				'compare' => '>',
				'type'    => 'NUMERIC',
			),
		),
		'orderby'        => 'rand',
	)
);

$popular = new WP_Query(
	array(
		'post_type'      => 'bshop_product',
		'posts_per_page' => 4,
		'meta_key'       => '_sales',
		'orderby'        => 'meta_value_num',
		'order'          => 'DESC',
	)
);

$hero_img_1 = get_template_directory_uri() . '/assets/img/hero-1.jpg';
$hero_img_2 = get_template_directory_uri() . '/assets/img/hero-2.jpg';
$hero_img_3 = get_template_directory_uri() . '/assets/img/hero-3.jpg';
?>

<main class="site-main">

	<!-- هیرو -->
	<section class="hero">
		<div class="container">
			<div class="hero-grid">
				<div class="hero-slider">
					<div class="hero-slide is-active">
						<div class="hero-copy">
							<span class="hero-eyebrow">✦ کالکشن جدید ۱۴۰۴</span>
							<h1 class="hero-title">تجربه‌ای تازه از<br>خرید کالای دیجیتال</h1>
							<p class="hero-desc">هدفون، ساعت هوشمند و گجت‌های پرچم‌دار با گارانتی ۱۸ ماهه و ارسال رایگان.</p>
							<div class="hero-actions">
								<a class="hero-btn" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>">شروع خرید ←</a>
								<a class="hero-btn hero-btn-ghost" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>?orderby=cheap">تخفیف‌ها</a>
							</div>
						</div>
						<div class="hero-visual">
							<?php if ( file_exists( get_template_directory() . '/assets/img/hero-1.jpg' ) ) : ?>
								<img src="<?php echo esc_url( $hero_img_1 ); ?>" alt="کالکشن جدید">
							<?php else : ?>
								<div class="hero-emoji">🎧</div>
							<?php endif; ?>
							<div class="hero-badge"><span>★</span> امتیاز ۴.۹ از ۵ کاربران</div>
						</div>
					</div>

					<div class="hero-slide">
						<div class="hero-copy">
							<span class="hero-eyebrow">⚡ پیشنهاد امروز</span>
							<h2 class="hero-title">تا ۴۰٪ تخفیف<br>روی لوازم هوشمند</h2>
							<p class="hero-desc">ساعت هوشمند، اسپیکر بلوتوثی و لوازم جانبی موبایل با قیمت‌های شکسته.</p>
							<div class="hero-actions">
								<a class="hero-btn" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>">دیدن پیشنهادها ←</a>
							</div>
						</div>
						<div class="hero-visual">
							<?php if ( file_exists( get_template_directory() . '/assets/img/hero-2.jpg' ) ) : ?>
								<img src="<?php echo esc_url( $hero_img_2 ); ?>" alt="لوازم هوشمند">
							<?php else : ?>
								<div class="hero-emoji">⌚</div>
							<?php endif; ?>
						</div>
					</div>

					<div class="hero-slide">
						<div class="hero-copy">
							<span class="hero-eyebrow">🏠 خانه هوشمند</span>
							<h2 class="hero-title">آشپزخانه‌ای<br>مدرن‌تر</h2>
							<p class="hero-desc">لوازم خانگی و آشپزخانه با ضمانت اصالت و خدمات نصب رایگان در تهران.</p>
							<div class="hero-actions">
								<a class="hero-btn" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>">مشاهده محصولات ←</a>
							</div>
						</div>
						<div class="hero-visual">
							<?php if ( file_exists( get_template_directory() . '/assets/img/hero-3.jpg' ) ) : ?>
								<img src="<?php echo esc_url( $hero_img_3 ); ?>" alt="لوازم خانگی">
							<?php else : ?>
								<div class="hero-emoji">☕</div>
							<?php endif; ?>
						</div>
					</div>

					<div class="hero-dots">
						<button class="hero-dot is-active" aria-label="اسلاید ۱"></button>
						<button class="hero-dot" aria-label="اسلاید ۲"></button>
						<button class="hero-dot" aria-label="اسلاید ۳"></button>
					</div>
				</div>

				<div class="hero-side">
					<a class="promo-card" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>?orderby=cheap">
						<div>
							<small>فرصت محدود</small>
							<strong>تا ۳۰٪ تخفیف<br>لوازم جانبی</strong>
						</div>
						<span class="promo-link">خرید کنید ←</span>
						<span class="promo-emoji">🎁</span>
					</a>
					<a class="promo-card dark" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>">
						<div>
							<small>جدیدترین‌ها</small>
							<strong>کالکشن<br>پاییز و زمستان</strong>
						</div>
						<span class="promo-link">مشاهده ←</span>
						<span class="promo-emoji">❄️</span>
					</a>
				</div>
			</div>

			<?php bazaar_trust_badges(); ?>
		</div>
	</section>

	<!-- دسته‌بندی‌ها -->
	<section class="section" style="padding-bottom:0">
		<div class="container">
			<div class="section-head">
				<div>
					<h2 class="section-title">دسته‌بندی محصولات</h2>
					<p class="section-sub">هر چیزی که نیاز دارید، دسته‌بندی‌شده و مرتب</p>
				</div>
				<a class="section-link" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>">همه دسته‌ها</a>
			</div>
			<?php echo do_shortcode( '[bshop_categories limit="8"]' ); ?>
		</div>
	</section>

	<!-- تخفیف ویژه -->
	<?php if ( $deals->have_posts() ) : ?>
		<section class="section">
			<div class="container">
				<div class="deal-band">
					<div class="deal-copy">
						<span class="deal-tag">پیشنهاد شگفت‌انگیز</span>
						<h2 class="deal-title">تخفیف‌های امروز</h2>
						<p class="deal-desc">فقط تا پایان زمان شمارش معکوس!</p>
						<div class="countdown" data-countdown="<?php echo esc_attr( gmdate( 'Y-m-d H:i:s', strtotime( '+2 days' ) ) ); ?>">
							<div class="countdown-cell"><b data-d>۰۰</b><span>روز</span></div>
							<div class="countdown-cell"><b data-h>۰۰</b><span>ساعت</span></div>
							<div class="countdown-cell"><b data-m>۰۰</b><span>دقیقه</span></div>
							<div class="countdown-cell"><b data-s>۰۰</b><span>ثانیه</span></div>
						</div>
					</div>
					<div class="deal-products">
						<?php
						while ( $deals->have_posts() ) :
							$deals->the_post();
							echo bshop_product_card( get_the_ID() );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- محصولات ویژه -->
	<?php
	if ( $featured->have_posts() ) {
		echo do_shortcode( '[bshop_products title="منتخب بازار" subtitle="محصولاتی که مشتریان ما بیشتر دوست دارند" featured="1" limit="8" columns="4" more="' . esc_url( bshop_url( 'shop' ) ) . '"]' );
	}
	?>

	<!-- بنرها -->
	<div class="container">
		<div class="banner-pair">
			<a class="banner-card one" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>">
				<small>کالای دیجیتال</small>
				<strong>هدفون و اسپیکر</strong>
				<span>صدای واقعی، قیمت منطقی</span>
				<span class="banner-art">🎧</span>
			</a>
			<a class="banner-card two" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>">
				<small>لوازم خانگی</small>
				<strong>آشپزخانه هوشمند</strong>
				<span>خرید مطمئن با گارانتی</span>
				<span class="banner-art">🍳</span>
			</a>
		</div>
	</div>

	<!-- پرفروش‌ها -->
	<?php
	if ( $popular->have_posts() ) {
		wp_reset_postdata();
		echo do_shortcode( '[bshop_products title="پرفروش‌ترین‌ها" subtitle="انتخاب هزاران مشتری بازار" orderby="popular" limit="4" columns="4"]' );
	}
	?>

	<!-- برندها -->
	<section class="section" style="padding-top:0">
		<div class="container">
			<div class="section-head" style="justify-content:center;text-align:center">
				<div>
					<h2 class="section-title" style="padding:0">برندهای معتبر</h2>
					<p class="section-sub">فقط کالاهای اورجینال و دارای گارانتی</p>
				</div>
			</div>
			<div class="brand-strip">
				<?php
				$brands = get_terms( array( 'taxonomy' => 'bshop_brand', 'hide_empty' => false ) );
				if ( ! is_wp_error( $brands ) && $brands ) :
					foreach ( $brands as $brand ) :
						?>
						<a class="brand-pill" href="<?php echo esc_url( get_term_link( $brand ) ); ?>"><?php echo esc_html( $brand->name ); ?></a>
						<?php
					endforeach;
				else :
					foreach ( array( 'سامسونگ', 'اپل', 'شیائومی', 'سونی', 'بوش', 'فیلیپس' ) as $name ) :
						?>
						<span class="brand-pill"><?php echo esc_html( $name ); ?></span>
						<?php
					endforeach;
				endif;
				?>
			</div>
		</div>
	</section>

	<!-- نظرات -->
	<section class="section" style="padding-top:0">
		<div class="container">
			<div class="section-head">
				<div>
					<h2 class="section-title">مشتریان درباره ما چه می‌گویند</h2>
					<p class="section-sub">بیش از ۱۲٬۰۰۰ سفارش موفق</p>
				</div>
			</div>
			<div class="testimonial-grid">
				<?php
				$testimonials = array(
					array( 'سارا محمدی', 'تهران', 'سفارش من کمتر از ۲۴ ساعت به دستم رسید. کیفیت هدفون واقعاً عالی بود و بسته‌بندی خیلی مرتب.', 'س' ),
					array( 'امیر رضایی', 'اصفهان', 'قیمت‌ها منصفانه‌ست و پشتیبانی هم واقعاً پاسخگو. دو بار خرید کردم و هر دو بار راضی بودم.', 'ا' ),
					array( 'نگار کریمی', 'شیراز', 'فرآیند خرید و پرداخت خیلی ساده بود. امکان پیگیری سفارش از حساب کاربری خیلی به کارم آمد.', 'ن' ),
				);
				foreach ( $testimonials as $t ) :
					?>
					<div class="testimonial">
						<?php echo bshop_stars( 5, 13 ); ?>
						<p><?php echo esc_html( $t[2] ); ?></p>
						<div class="testimonial-author">
							<span class="testimonial-avatar"><?php echo esc_html( $t[3] ); ?></span>
							<div>
								<strong><?php echo esc_html( $t[0] ); ?></strong>
								<small><?php echo esc_html( $t[1] ); ?></small>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- مجله -->
	<?php
	$posts = new WP_Query( array( 'posts_per_page' => 3, 'post_type' => 'post' ) );
	if ( $posts->have_posts() ) :
		?>
		<section class="section" style="padding-top:0">
			<div class="container">
				<div class="section-head">
					<div>
						<h2 class="section-title">مجله بازار</h2>
						<p class="section-sub">راهنما‌های خرید و مقالات تخصصی</p>
					</div>
				</div>
				<div class="blog-grid">
					<?php
					while ( $posts->have_posts() ) :
						$posts->the_post();
						?>
						<a class="post-card" href="<?php the_permalink(); ?>">
							<div class="post-card-img">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'bazaar-wide' ); ?>
								<?php endif; ?>
							</div>
							<div class="post-card-body">
								<div class="post-card-meta"><span><?php echo esc_html( bshop_date( get_post_timestamp() ) ); ?></span><span><?php echo bshop_fa_digits( get_comments_number() ); ?> دیدگاه</span></div>
								<h3><?php the_title(); ?></h3>
								<p><?php echo esc_html( bshop_excerpt( get_the_excerpt(), 16 ) ); ?></p>
								<span class="read-more">ادامه مطلب ←</span>
							</div>
						</a>
					<?php endwhile; ?>
				</div>
			</div>
		</section>
		<?php
		wp_reset_postdata();
	endif;
	?>

</main>

<?php get_footer(); ?>
