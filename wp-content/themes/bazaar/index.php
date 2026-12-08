<?php
/**
 * فهرست نوشته‌ها (مجله)
 */

get_header();
?>
<main class="site-main">
	<div class="container page-pad">
		<div class="blog-layout">
			<div>
				<div class="archive-head">
					<div>
						<h1><?php echo is_home() && ! is_front_page() ? 'مجله بازار' : esc_html( get_the_archive_title() ); ?></h1>
						<p>مقالات، راهنماهای خرید و اخبار دنیای فناوری</p>
					</div>
				</div>

				<?php if ( have_posts() ) : ?>
					<div class="blog-list">
						<?php
						while ( have_posts() ) :
							the_post();
							?>
							<a class="post-row" href="<?php the_permalink(); ?>">
								<div class="post-row-img">
									<?php if ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail( 'bazaar-wide' ); ?>
									<?php endif; ?>
								</div>
								<div class="post-row-body">
									<div class="post-card-meta">
										<span><?php echo esc_html( bshop_date( get_post_timestamp() ) ); ?></span>
										<span><?php echo bshop_fa_digits( get_comments_number() ); ?> دیدگاه</span>
									</div>
									<h2><?php the_title(); ?></h2>
									<p><?php echo esc_html( bshop_excerpt( get_the_excerpt(), 28 ) ); ?></p>
									<span class="read-more">ادامه مطلب ←</span>
								</div>
							</a>
						<?php endwhile; ?>
					</div>

					<div class="pagination"><?php the_posts_pagination( array( 'prev_text' => 'قبلی', 'next_text' => 'بعدی' ) ); ?></div>
				<?php else : ?>
					<div class="empty-state">
						<div class="empty-icon">📝</div>
						<h3>هنوز نوشته‌ای منتشر نشده</h3>
					</div>
				<?php endif; ?>
			</div>

			<aside>
				<div class="side-widget">
					<h3>درباره بازار</h3>
					<p class="muted" style="font-size:12.5px;line-height:2.1;margin:0">
						بازار یک فروشگاه آنلاین نمونه است که با وردپرس ساخته شده؛ با تمرکز بر سرعت، طراحی تمیز و تجربه خرید ساده.
					</p>
				</div>
				<div class="side-widget">
					<h3>دسته‌بندی محصولات</h3>
					<ul>
						<?php
						$side_cats = get_terms( array( 'taxonomy' => 'bshop_cat', 'hide_empty' => false, 'number' => 6 ) );
						if ( ! is_wp_error( $side_cats ) ) :
							foreach ( $side_cats as $side_cat ) :
								?>
								<li><a href="<?php echo esc_url( get_term_link( $side_cat ) ); ?>"><?php echo esc_html( $side_cat->name ); ?> (<?php echo bshop_fa_digits( $side_cat->count ); ?>)</a></li>
								<?php
							endforeach;
						endif;
						?>
					</ul>
				</div>
				<div class="side-widget">
					<h3>آخرین محصولات</h3>
					<ul>
						<?php
						$side_products = new WP_Query( array( 'post_type' => 'bshop_product', 'posts_per_page' => 4 ) );
						while ( $side_products->have_posts() ) :
							$side_products->the_post();
							?>
							<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
						<?php endwhile; wp_reset_postdata(); ?>
					</ul>
				</div>
			</aside>
		</div>
	</div>
</main>
<?php get_footer(); ?>
