<?php
/**
 * آرشیو عمومی
 */

get_header();
?>
<main class="site-main">
	<div class="container page-pad">
		<div class="archive-head">
			<div>
				<h1><?php echo esc_html( get_the_archive_title() ); ?></h1>
				<?php the_archive_description( '<p>', '</p>' ); ?>
			</div>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="blog-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<a class="post-card" href="<?php the_permalink(); ?>">
						<div class="post-card-img"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'bazaar-wide' ); } ?></div>
						<div class="post-card-body">
							<div class="post-card-meta"><span><?php echo esc_html( bshop_date( get_post_timestamp() ) ); ?></span></div>
							<h3><?php the_title(); ?></h3>
							<p><?php echo esc_html( bshop_excerpt( get_the_excerpt(), 18 ) ); ?></p>
							<span class="read-more">ادامه مطلب ←</span>
						</div>
					</a>
				<?php endwhile; ?>
			</div>
			<div class="pagination"><?php the_posts_pagination( array( 'prev_text' => 'قبلی', 'next_text' => 'بعدی' ) ); ?></div>
		<?php else : ?>
			<div class="empty-state"><div class="empty-icon">📄</div><h3>موردی یافت نشد</h3></div>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
