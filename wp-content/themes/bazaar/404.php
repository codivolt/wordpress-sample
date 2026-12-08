<?php
/**
 * صفحه ۴۰۴
 */

get_header();
?>
<main class="site-main">
	<div class="container">
		<div class="error-page">
			<div class="error-code">۴۰۴</div>
			<h1>صفحه‌ای که دنبالش بودید پیدا نشد</h1>
			<p>ممکن است آدرس اشتباه باشد یا صفحه حذف شده باشد.</p>
			<div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
				<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">بازگشت به خانه</a>
				<a class="btn btn-ghost" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>">مشاهده فروشگاه</a>
			</div>
			<div style="max-width:420px;margin:28px auto 0">
				<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="background:var(--c-surface)">
					<input type="search" name="s" placeholder="چه چیزی می‌خواهید؟">
					<input type="hidden" name="post_type" value="bshop_product">
					<button type="submit" aria-label="جستجو">⌕</button>
				</form>
			</div>
		</div>
	</div>
</main>
<?php get_footer(); ?>
