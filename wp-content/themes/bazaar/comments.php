<?php
/**
 * دیدگاه‌ها
 */

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$count = get_comments_number();
			echo bshop_fa_digits( $count ) . ' دیدگاه برای «' . esc_html( get_the_title() ) . '»';
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
					'avatar_size' => 40,
					'callback'   => function ( $comment, $args, $depth ) {
						$rating = (int) get_comment_meta( $comment->comment_ID, 'rating', true );
						?>
						<li id="comment-<?php comment_ID(); ?>" <?php comment_class(); ?>>
							<div class="comment-body">
								<div class="comment-author">
									<?php echo get_avatar( $comment, 40 ); ?>
									<?php echo get_comment_author_link(); ?>
									<?php if ( $rating ) : ?>
										<span style="margin-right:auto"><?php echo bshop_stars( $rating, 12 ); ?></span>
									<?php endif; ?>
								</div>
								<div class="comment-meta"><?php echo esc_html( bshop_date( strtotime( $comment->comment_date ) ) ); ?></div>
								<?php comment_text(); ?>
							</div>
						</li>
						<?php
					},
				)
			);
			?>
		</ol>

		<?php the_comments_pagination( array( 'prev_text' => 'قبلی', 'next_text' => 'بعدی' ) ); ?>
	<?php endif; ?>

	<?php
	if ( ! comments_open() && get_comments_number() ) :
		?>
		<p class="muted">دیدگاه‌ها بسته شده‌اند.</p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'        => 'دیدگاه خود را بنویسید',
			'label_submit'       => 'ثبت دیدگاه',
			'comment_notes_before' => '<p class="muted" style="font-size:11.5px">ایمیل شما منتشر نمی‌شود.</p>',
			'comment_field'      => '<p class="comment-form-comment"><label for="comment">متن دیدگاه</label><textarea id="comment" name="comment" rows="5" required></textarea></p>',
		)
	);
	?>
</div>
