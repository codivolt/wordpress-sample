<?php
/**
 * آرشیو محصولات
 */

get_header();
?>
<main class="site-main">
	<div class="container page-pad">
		<div class="archive-head">
			<div>
				<h1><?php echo is_tax() ? esc_html( single_term_title( '', false ) ) : 'فروشگاه'; ?></h1>
				<p>
					<?php
					if ( is_tax() ) {
						$term = get_queried_object();
						echo esc_html( $term->description ? $term->description : 'محصولات دسته «' . $term->name . '»' );
					} else {
						echo 'همه محصولات فروشگاه با بهترین قیمت و ضمانت اصالت';
					}
					?>
				</p>
			</div>
			<a class="btn btn-ghost" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>">مشاهده با فیلتر پیشرفته</a>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="product-grid cols-3">
				<?php
				while ( have_posts() ) :
					the_post();
					echo bshop_product_card( get_the_ID() );
				endwhile;
				?>
			</div>

			<div class="pagination">
				<?php the_posts_pagination( array( 'prev_text' => 'قبلی', 'next_text' => 'بعدی' ) ); ?>
			</div>
		<?php else : ?>
			<div class="empty-state">
				<div class="empty-icon">🛍</div>
				<h3>محصولی در این دسته نیست</h3>
				<p>به‌زودی محصولات جدید اضافه می‌شوند.</p>
				<a class="btn btn-primary" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>">همه محصولات</a>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
