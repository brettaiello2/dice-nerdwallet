<?php
/**
 * Template Name: Dice CPT Loop
 * Template Post Type: page
 *
 * @package dice-nerdwallet
 */

get_header(); ?>

<main id="primary" class="site-main dice-loop">

	<header class="dice-loop__header page-header">
		<div class="container">
		<h1 class="page-header__page-heading"><?php echo esc_html( get_the_title() ); ?></h1>
		<div class="page-header__page-subheading">Turn to the Nerds and learn how to navigate today's economy, from how you budget, manage credit and stack your income to how to track your spending and expenses.</div>
		</div>
	</header>

	<?php
	$dice_per_page = 6;
	$paged         = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

	$dice_query = new WP_Query( array(
		'post_type'      => 'dice',
		'post_status'    => 'publish',
		'posts_per_page' => $dice_per_page,
		'paged'          => $paged,
	) );

	if ( $dice_query->have_posts() ) :
		?>
		<div class="container">
		<div class="dice-loop__grid">
			<?php
			while ( $dice_query->have_posts() ) :
				$dice_query->the_post();
				get_template_part( 'template-parts/element-dice-card' );
			endwhile;
			?>
		</div>

		<?php if ( $dice_query->max_num_pages > 1 ) : ?>
			<div class="dice-loop__more">
				<button
					type="button"
					class="btn dice-loop__load-more"
					data-page="<?php echo esc_attr( $paged ); ?>"
					data-max-pages="<?php echo esc_attr( $dice_query->max_num_pages ); ?>"
					data-per-page="<?php echo esc_attr( $dice_per_page ); ?>"
				>
					Load More
				</button>
			</div>
		<?php endif; ?>

	<?php else : ?>
		<p class="dice-loop__empty">No dice found.</p>
	<?php endif; wp_reset_postdata(); ?>
	</div>
</main>

<?php get_footer(); ?>
