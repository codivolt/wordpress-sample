<?php
/**
 * نوشته تک
 */

get_header();
?>
<main class="site-main">
	<div class="container page-pad">
		<article class="single-post-wrap page-entry">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<header class="entry-header">
					<?php
					$cats = get_the_category();
					if ( $cats ) :
						?>
						<span class="bshop-badge" style="background:var(--c-primary-soft);color:var(--c-primary)"><?php echo esc_html( $cats[0]->name ); ?></span>
					<?php endif; ?>
					<h1><?php the_title(); ?></h1>
					<div class="entry-meta">
						<span>✍ <?php the_author(); ?></span>
						<span>📅 <?php echo esc_html( bshop_date( get_post_timestamp() ) ); ?></span>
						<span>💬 <?php echo bshop_fa_digits( get_comments_number() ); ?> دیدگاه</span>
					</div>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div style="border-radius:16px;overflow:hidden;margin-bottom:22px"><?php the_post_thumbnail( 'full' ); ?></div>
				<?php endif; ?>

				<div class="entry-content">
					<?php the_content(); ?>
				</div>

				<div style="margin-top:30px;padding-top:20px;border-top:1px solid var(--c-line)">
					<?php comments_template(); ?>
				</div>
			<?php endwhile; ?>
		</article>
	</div>
</main>
<?php get_footer(); ?>
