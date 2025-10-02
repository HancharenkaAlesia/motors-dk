<?php
/*
Template Name: О нас
*/
?>

<?php
	get_header();
?>

		<main class="page about-page">
			<section class="about-page__text text">
				<div class="text__container">
					<h1 class="text__title h2">О компании</h1>
					<article class="text__article">
						<?php the_content(); ?>
					</article>
				</div>
			</section>

			<?php get_template_part( 'components/reviews' ); ?>

			<?php get_template_part( 'components/why-us' ); ?>

			<?php get_template_part( 'components/banner-with-form' ); ?>

			<?php get_template_part( 'components/car-selection' ); ?>
			
		</main>
		
<?php
	get_footer();
?>
