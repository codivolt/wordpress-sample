<?php
/**
 * صفحه برگه
 */

get_header();
?>
<main class="site-main">
	<div class="container page-pad">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article class="page-entry">
				<?php if ( ! is_front_page() ) : ?>
					<header class="entry-header">
						<h1 class="page-header-title"><?php the_title(); ?></h1>
					</header>
				<?php endif; ?>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php get_footer(); ?>
