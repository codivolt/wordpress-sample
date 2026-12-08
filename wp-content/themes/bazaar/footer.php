<?php
/**
 * فوتر سایت
 */
?>
</div><!-- #content -->

<?php if ( is_front_page() ) : ?>
	<div class="container">
		<div class="newsletter">
			<div>
				<h3>از تخفیف‌های ویژه باخبر شوید</h3>
				<p>با عضویت در خبرنامه، کدهای تخفیف و پیشنهادهای هفتگی را دریافت کنید.</p>
			</div>
			<form class="newsletter-form">
				<input type="email" placeholder="ایمیل شما..." required aria-label="ایمیل">
				<button type="submit">عضویت</button>
			</form>
		</div>
	</div>
<?php endif; ?>

<footer class="site-footer">
	<div class="container">
		<div class="footer-top">
			<div class="footer-brand">
				<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" style="text-decoration:none">
					<span class="brand-logo">ب</span>
					<span class="brand-text">
						<span class="brand-name"><?php bloginfo( 'name' ); ?></span>
						<span class="brand-tag"><?php bloginfo( 'description' ); ?></span>
					</span>
				</a>
				<p>
					بازار، فروشگاه آنلاین کالای دیجیتال و لوازم خانگی با ضمانت اصالت کالا،
					ارسال سریع و پشتیبانی واقعی. ما تلاش می‌کنیم تجربه خریدی ساده و مطمئن بسازیم.
				</p>
				<div class="footer-social">
					<a href="<?php echo esc_url( bshop_setting( 'instagram', '#' ) ); ?>" target="_blank" rel="noopener" aria-label="اینستاگرام">◎</a>
					<a href="<?php echo esc_url( bshop_setting( 'telegram', '#' ) ); ?>" target="_blank" rel="noopener" aria-label="تلگرام">✈</a>
					<a href="<?php echo esc_url( bshop_setting( 'whatsapp', '#' ) ); ?>" target="_blank" rel="noopener" aria-label="واتساپ">✆</a>
				</div>
			</div>

			<div class="footer-col">
				<h4>دسترسی سریع</h4>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => '',
							'depth'          => 1,
							'items_wrap'     => '<ul>%3$s</ul>',
						)
					);
				} else {
					?>
					<ul>
						<li><a href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>">فروشگاه</a></li>
						<li><a href="<?php echo esc_url( bshop_url( 'cart' ) ); ?>">سبد خرید</a></li>
						<li><a href="<?php echo esc_url( bshop_url( 'account' ) ); ?>">حساب کاربری</a></li>
						<li><a href="<?php echo esc_url( get_page_by_path( 'faq' ) ? get_permalink( get_page_by_path( 'faq' ) ) : home_url( '/faq/' ) ); ?>">سؤالات متداول</a></li>
					</ul>
					<?php
				}
				?>
			</div>

			<div class="footer-col">
				<h4>دسته‌بندی‌ها</h4>
				<ul>
					<?php
					$bazaar_footer_cats = get_terms(
						array(
							'taxonomy'   => 'bshop_cat',
							'hide_empty' => false,
							'number'     => 5,
						)
					);
					if ( ! is_wp_error( $bazaar_footer_cats ) ) :
						foreach ( $bazaar_footer_cats as $bazaar_footer_cat ) :
							?>
							<li><a href="<?php echo esc_url( get_term_link( $bazaar_footer_cat ) ); ?>"><?php echo esc_html( $bazaar_footer_cat->name ); ?></a></li>
							<?php
						endforeach;
					endif;
					?>
				</ul>
			</div>

			<div class="footer-col">
				<h4>تماس با ما</h4>
				<ul class="footer-contact">
					<li><span>📍</span><span><?php echo esc_html( bshop_setting( 'store_address' ) ); ?></span></li>
					<li><span>📞</span><span dir="ltr"><?php echo esc_html( bshop_setting( 'store_phone' ) ); ?></span></li>
					<li><span>✉️</span><span dir="ltr"><?php echo esc_html( bshop_setting( 'store_email' ) ); ?></span></li>
					<li><span>🕘</span><span><?php echo esc_html( bshop_setting( 'store_hours' ) ); ?></span></li>
				</ul>
			</div>
		</div>

		<div class="footer-bottom">
			<span>© <?php echo bshop_fa_digits( gmdate( 'Y' ) ); ?> — تمام حقوق برای «<?php bloginfo( 'name' ); ?>» محفوظ است.</span>
			<div class="payment-badges">
				<span>🔒 پرداخت امن</span>
				<span>💳 کارت بانکی</span>
				<span>📦 ارسال سریع</span>
			</div>
		</div>
	</div>
</footer>

<div class="compare-bar" id="compare-bar">
	<span>🔄 <b data-compare-count>۰</b> محصول انتخاب شده برای مقایسه</span>
	<a class="btn btn-primary btn-sm" href="<?php echo esc_url( bshop_url( 'compare' ) ); ?>">مقایسه کن</a>
</div>

<?php wp_footer(); ?>
</body>
</html>
