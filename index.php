<?php
/*
Template Name: Главная страница
*/
?>

<?php
	get_header();
?>

<main class="page main-page">
	<section class="main-page__hero hero">
		<div class="hero__content">
			<div class="hero__container">
				<h1 class="hero__title h1">Пригон автомобилей под заказ</h1>
				<h2 class="hero__subtitle h2">
					<div id="typed-strings">
						<span>Европа, Корея, Китай</span>
					</div>

					<div class="text-typing">
						<span id="typed"></span>
					</div>
					
				</h2>
				<a aria-label="Заказать автомобиль" data-popup="#popup-order" href="#" class="hero__btn btn _hover-brightness">Заказать
					автомобиль</a>
			</div>
		</div>
		<div class="hero__container">
			<div class="hero__bg">
				<div class="hero__img">
					<img src="<?php echo bloginfo('template_url') ?>/assets/img/main-page/car-form-2.webp" alt="Car form">
				</div>
				<video poster="<?php echo bloginfo('template_url') ?>/assets/img/main-page/poster.webp" class="hero__video" src="<?php echo bloginfo('template_url') ?>/assets/img/main-page/video-bg.mp4" autoplay="" muted="" loop=""></video>
			</div>
		</div>
	</section>

	<script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.11"></script>

	<script>
		let typed = new Typed('#typed', { // Тут id того блока, в которм будет анимация
			stringsElement: '#typed-strings', // Тут id блока из которого берем строки для анимации
			typeSpeed: 100, // Скорость печати
			startDelay: 500, // Задержка перед стартом анимации
			backSpeed: 50, // Скорость удаления
			loop: true // Указываем, повторять ли анимацию
		});
	</script>


	<?php get_template_part( 'components/cases' ); ?>
    
    <?php get_template_part( 'components/banner' ); ?>

	<?php get_template_part( 'components/steps' ); ?>

	<?php get_template_part( 'components/brands-slider' ); ?>

	<?php get_template_part( 'components/why' ); ?>

	<?php get_template_part( 'components/why-us' ); ?>

	<?php get_template_part( 'components/reviews' ); ?>

	<?php get_template_part( 'components/banner-with-form' ); ?>

	<?php get_template_part( 'components/car-selection' ); ?>

	<?php get_template_part( 'components/seo-article' ); ?>
	
</main>

<?php
	get_footer();
?>