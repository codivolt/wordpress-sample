<?php
/**
 * نتایج جستجو
 */

get_header();

$product_query = new WP_Query(
	array(
		'post_type'      => 'bshop_product',
		'posts_per_page' => 12,
		's'              => get_search_query(),
	)
);
?>
<main class="site-main">
	<div class="container page-pad">
		<div class="archive-head">
			<div>
				<h1>نتایج جستجو برای «<?php echo esc_html( get_search_query() ); ?>»</h1>
				<p><?php echo bshop_fa_digits( (int) $product_query->found_posts ); ?> محصول پیدا شد</p>
			</div>
			<form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="search-form" style="max-width:320px;background:var(--c-bg)">
				<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="جستجوی دیگر...">
				<input type="hidden" name="post_type" value="bshop_product">
				<button type="submit" aria-label="جستجو">⌕</button>
			</form>
		</div>

		<?php if ( $product_query->have_posts() ) : ?>
			<div class="product-grid cols-3">
				<?php
				while ( $product_query->have_posts() ) :
					$product_query->the_post();
					echo bshop_product_card( get_the_ID() );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php elseif ( have_posts() ) : ?>
			<div class="blog-list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<a class="post-row" href="<?php the_permalink(); ?>">
						<div class="post-row-img"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'bazaar-wide' ); } ?></div>
						<div class="post-row-body">
							<h2><?php the_title(); ?></h2>
							<p><?php echo esc_html( bshop_excerpt( get_the_excerpt(), 22 ) ); ?></p>
						</div>
					</a>
				<?php endwhile; ?>
			</div>
		<?php else : ?>
			<div class="empty-state">
				<div class="empty-icon">🔍</div>
				<h3>چیزی پیدا نشد</h3>
				<p>عبارت دیگری را امتحان کنید یا همه محصولات را ببینید.</p>
				<a class="btn btn-primary" href="<?php echo esc_url( bshop_url( 'shop' ) ); ?>">همه محصولات</a>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
