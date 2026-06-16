<?php
/**
 * Single Dice card. Expects to run inside a loop (the_post() already called).
 * Used by template-dice-loop.php and the dice_load_more AJAX handler.
 */
?>
<article <?php post_class( 'dice-card' ); ?>>

	<a class="dice-card__thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'medium_large' ); ?>
		<?php else : ?>
			<span class="dice-card__thumb-placeholder"></span>
		<?php endif; ?>
	</a>

	<div class="dice-card__body">
		<h2 class="dice-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<p class="dice-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '&hellip;' ) ); ?></p>

		<a class="btn small dice-card__btn" href="<?php the_permalink(); ?>">Read More</a>
	</div>

</article>
