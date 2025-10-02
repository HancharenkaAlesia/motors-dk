<?php
/*
Template Name: Отзывы
*/
?>

<?php
	get_header();
?>

		<main class="page reviews-page">
			<section class="reviews-page__cases cases">
				<div class="cases__container">
					<h1 class="cases__main-title h2">Отзывы о нашей работе</h1>
					<h2 class="cases__title h2">Наши кейсы</h2>
					<div class="cases__grid">
						<?php 
							$args = array( 'post_type' => 'post',
								'post_status' => 'publish',
								'orderby' => 'date',
								'order' => 'ASC',
								'posts_per_page' => -1,
								'paged' => 1,);
							$loop = new WP_Query( $args );
							while( $loop->have_posts() ) :
							$loop->the_post(); ?>
							<div class="cases__item _hover-brightness">
								<div class="cases__img">
									<?php the_post_thumbnail();?>
								</div>
								<div class="cases__info">
									<div class="cases__name"><?php the_title(); ?></div>
									<a aria-label="Подробнее о кейсе" href="<?php the_permalink(); ?>" class="cases__link">
										<span>Подробнее</span>
										<svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path fill-rule="evenodd" clip-rule="evenodd" d="M4.87167 4L1.66667 1.06595L2.32805 0.333333L6.33333 4L2.32805 7.66667L1.66667 6.93405L4.87167 4Z" fill="#ED0B0E" />
										</svg>
									</a>
								</div>
							</div>
						<?php endwhile; wp_reset_postdata(); ?>
					</div>
					<button class="cases__more btn">Показать ещё</button>
				</div>
			</section>

			<?php get_template_part( 'components/reviews' ); ?>

			<?php get_template_part( 'components/offers' ); ?>

			<?php get_template_part( 'components/seo-article' ); ?>

			<?php get_template_part( 'components/banner-with-form' ); ?>

			<?php get_template_part( 'components/car-selection' ); ?>


		</main>

<?php
	get_footer();
?>
