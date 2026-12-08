<?php
/**
 * صفحه محصول
 */

get_header();

while ( have_posts() ) :
	the_post();

	$product_id = get_the_ID();
	$prices     = bshop_product_prices( $product_id );
	$rating     = bshop_rating( $product_id );
	$stock      = bshop_stock( $product_id );
	$in_stock   = bshop_in_stock( $product_id );
	$sku        = get_post_meta( $product_id, '_sku', true );
	$brand      = bshop_brand( $product_id );
	$gallery    = get_post_meta( $product_id, '_gallery', true );
	$gallery_ids = $gallery ? array_filter( array_map( 'intval', explode( ',', $gallery ) ) ) : array();
	$specs      = bshop_get_specs( $product_id );
	$min_qty    = max( 1, (int) get_post_meta( $product_id, '_min_qty', true ) );
	$max_qty    = null !== $stock ? max( $min_qty, $stock ) : 99;
	$categories = get_the_terms( $product_id, 'bshop_cat' );
	?>

	<main class="site-main">
		<div class="container page-pad">
			<div class="product-detail">
				<div class="product-gallery">
					<div class="gallery-main">
						<?php
						$main_img = bshop_image_url( $product_id, 'full' );
						if ( $main_img ) :
							?>
							<img src="<?php echo esc_url( $main_img ); ?>" alt="<?php the_title_attribute(); ?>">
						<?php else : ?>
							<?php echo bshop_image( $product_id, 'bshop-card' ); ?>
						<?php endif; ?>
					</div>

					<?php if ( $gallery_ids ) : ?>
						<div class="gallery-thumbs">
							<button type="button" class="gallery-thumb is-active" data-full="<?php echo esc_url( $main_img ); ?>">
								<?php echo wp_get_attachment_image( get_post_thumbnail_id( $product_id ), 'bshop-thumb' ); ?>
							</button>
							<?php foreach ( $gallery_ids as $img_id ) : ?>
								<?php $full = wp_get_attachment_image_url( $img_id, 'full' ); ?>
								<button type="button" class="gallery-thumb" data-full="<?php echo esc_url( $full ); ?>">
									<?php echo wp_get_attachment_image( $img_id, 'bshop-thumb' ); ?>
								</button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<div class="product-info">
					<?php if ( $brand ) : ?>
						<span class="product-brand"><?php echo esc_html( $brand ); ?></span>
					<?php endif; ?>
					<h1><?php the_title(); ?></h1>

					<div class="rating-row">
						<?php echo bshop_stars( $rating['avg'], 15 ); ?>
						<span><?php echo $rating['count'] ? bshop_fa_digits( $rating['avg'] ) . ' از ۵ (' . bshop_fa_digits( $rating['count'] ) . ' دیدگاه)' : 'اولین دیدگاه را ثبت کنید'; ?></span>
						<span>|</span>
						<span><?php echo bshop_fa_digits( (int) get_post_meta( $product_id, '_sales', true ) ); ?> فروش موفق</span>
					</div>

					<div class="price-box">
						<?php if ( $prices['on_sale'] ) : ?>
							<span class="price-old"><?php echo bshop_price( $prices['regular'] ); ?></span>
							<span class="price-now"><?php echo bshop_price( $prices['final'] ); ?></span>
							<span class="price-off"><?php echo bshop_fa_digits( $prices['off'] ); ?>٪ تخفیف</span>
						<?php else : ?>
							<span class="price-now"><?php echo bshop_price( $prices['final'] ); ?></span>
						<?php endif; ?>
					</div>

					<div class="stock-line">
						<span class="stock-dot <?php echo $in_stock ? '' : 'out'; ?>"></span>
						<?php if ( $in_stock ) : ?>
							<span><?php echo null === $stock ? 'موجود در انبار' : 'موجود در انبار (' . bshop_fa_digits( $stock ) . ' عدد)'; ?></span>
						<?php else : ?>
							<span>این محصول فعلاً ناموجود است</span>
						<?php endif; ?>
					</div>

					<p class="muted" style="font-size:13px;line-height:2.1"><?php echo esc_html( bshop_excerpt( get_the_excerpt(), 34 ) ); ?></p>

					<div class="buy-box">
						<?php if ( $in_stock ) : ?>
							<div class="qty">
								<button type="button" class="qty-btn" data-step="down" aria-label="کاهش">−</button>
								<input type="number" class="qty-input" value="<?php echo (int) $min_qty; ?>" min="<?php echo (int) $min_qty; ?>" max="<?php echo (int) $max_qty; ?>" aria-label="تعداد">
								<button type="button" class="qty-btn" data-step="up" aria-label="افزایش">+</button>
							</div>
							<button type="button" class="buy-btn js-add-to-cart" data-id="<?php echo (int) $product_id; ?>">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
								افزودن به سبد خرید
							</button>
							<button type="button" class="tool-btn js-wishlist" data-id="<?php echo (int) $product_id; ?>" title="علاقه‌مندی" style="width:46px;height:46px;border:1px solid var(--c-line);box-shadow:none">
								<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21.2l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.8z"/></svg>
							</button>
						<?php else : ?>
							<span class="btn btn-ghost w-full">فعلاً ناموجود</span>
						<?php endif; ?>
					</div>

					<div class="product-features">
						<div class="feature-chip">🚚 ارسال سریع ۲۴ ساعته</div>
						<div class="feature-chip">🛡 گارانتی ۱۸ ماهه</div>
						<div class="feature-chip">↩ ۷ روز بازگشت کالا</div>
						<div class="feature-chip">🔒 پرداخت امن</div>
					</div>

					<ul class="product-meta-list">
						<?php if ( $sku ) : ?>
							<li>کد کالا: <strong dir="ltr"><?php echo esc_html( bshop_fa_digits( $sku ) ); ?></strong></li>
						<?php endif; ?>
						<?php if ( $categories && ! is_wp_error( $categories ) ) : ?>
							<li>دسته‌بندی: <strong><?php echo esc_html( implode( '، ', wp_list_pluck( $categories, 'name' ) ) ); ?></strong></li>
						<?php endif; ?>
						<?php if ( $brand ) : ?>
							<li>برند: <strong><?php echo esc_html( $brand ); ?></strong></li>
						<?php endif; ?>
						<li>شناسه محصول: <strong><?php echo bshop_fa_digits( $product_id ); ?></strong></li>
					</ul>
				</div>
			</div>

			<div class="tabs">
				<div class="tab-btns">
					<button class="tab-btn is-active" data-tab="tab-desc">توضیحات</button>
					<button class="tab-btn" data-tab="tab-specs">مشخصات فنی</button>
					<button class="tab-btn" data-tab="tab-reviews">دیدگاه‌ها (<?php echo bshop_fa_digits( $rating['count'] ); ?>)</button>
				</div>

				<div class="tab-panel is-active" id="tab-desc">
					<?php the_content(); ?>
				</div>

				<div class="tab-panel" id="tab-specs">
					<?php if ( is_array( $specs ) && $specs ) : ?>
						<table class="spec-table">
							<tbody>
							<?php foreach ( $specs as $spec ) : ?>
								<tr>
									<td><?php echo esc_html( $spec['label'] ); ?></td>
									<td><?php echo esc_html( $spec['value'] ); ?></td>
								</tr>
							<?php endforeach; ?>
							</tbody>
						</table>
					<?php else : ?>
						<p class="muted">مشخصات فنی برای این محصول ثبت نشده است.</p>
					<?php endif; ?>
				</div>

				<div class="tab-panel" id="tab-reviews">
					<div class="comments-area" style="border:none;padding:0;margin:0">
						<?php comments_template(); ?>
					</div>
				</div>
			</div>

			<?php
			$related = bshop_related_products( $product_id, 4 );
			if ( $related->have_posts() ) :
				?>
				<section class="section">
					<div class="section-head">
						<div><h2 class="section-title">محصولات مشابه</h2></div>
					</div>
					<div class="product-grid cols-4">
						<?php
						while ( $related->have_posts() ) :
							$related->the_post();
							echo bshop_product_card( get_the_ID() );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</section>
			<?php endif; ?>
		</div>
	</main>

	<?php
endwhile;

get_footer();
