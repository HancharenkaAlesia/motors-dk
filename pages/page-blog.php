<?php
/* Template Name: Блог */
?>

<?php get_header(); ?>

<main class="page blog-page">
	<section class="blog-page__cases cases">
		<div class="cases__container">
			<h2 class="cases__title h2">Блог</h2>
			<div class="cases__grid">
				<?php 
					$current = absint( max( 1, get_query_var( 'paged' ) ? get_query_var( 'paged' ) : get_query_var( 'page' ) ) );

					$args = array( 'post_type' => 'articles',
						'post_status' => 'publish',
						'orderby' => 'date',
						'order' => 'ASC',
						'posts_per_page' => 6,
                  'paged' => $current);
					$loop = new WP_Query( $args );
					while( $loop->have_posts() ) :
					$loop->the_post(); ?>
					<div class="cases__item _hover-brightness">
						<div class="cases__img">
							<?php the_post_thumbnail();?>
						</div>
						<div class="cases__info">
							<div class="cases__name"><?php the_title(); ?></div>
							<a aria-label="Читать статью" href="<?php the_permalink(); ?>" class="cases__link">
								<span>Подробнее</span>
								<svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path fill-rule="evenodd" clip-rule="evenodd" d="M4.87167 4L1.66667 1.06595L2.32805 0.333333L6.33333 4L2.32805 7.66667L1.66667 6.93405L4.87167 4Z" fill="#ED0B0E" />
								</svg>
							</a>
						</div>
					</div>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
			 <div class="cases__pagination">
					<?php
					echo wp_kses_post(
						paginate_links(
							[
								'total'   => $loop->max_num_pages, // количество берем из дефолтной опции запроса
								'current' => $current, // текущая страница
								'prev_text' => __( 'Назад' ),
								'next_text' => __( 'Вперёд' ),
							]
						)
					); ?>
				</div> 
		</div>
	</section>
</main>

<?php get_footer(); ?>