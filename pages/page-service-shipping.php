<?php
/*
Template Name: Услуги Доставка
*/
?>

<?php
	get_header();
?>

		<main class="page service-page">
			<section class="service-page__breadcrumbs breadcrumbs">
				<div class="breadcrumbs__container">
					<div class="breadcrumbs__wrapper">
						<a href="<?php echo get_home_url(); ?>" class="breadcrumbs__link">Главная</a>
						<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/chevron-right.svg" class="breadcrumbs__arrow" alt="Стрелка вправо">
						<div class="breadcrumbs__current">Доставка автомобилей</div>
					</div>
				</div>
			</section>
			<section class="service-page__service service">
				<div class="service__container">
					<div class="service__flex">
						<div class="service__info">
							<h1 class="service__title h2">Доставка автомобилей из Европы, Кореи и Китая</h1>
							<ul class="service__list">
								<li>
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/money.svg" alt="Деньги Иконка">
									<div class="service__wrapper">
										<div class="service__caption">Выгодные цены</div>
										<div class="service__text">Конечная стоимость автомобиля на 15-25% ниже, чем аналогичной
											машины, приобретенной в России.</div>
									</div>
								</li>
								<li>
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/car.svg" alt="Машина Иконка">
									<div class="service__wrapper">
										<div class="service__caption">Огромный выбор автомобилей</div>
										<div class="service__text">На торговый площадках Азии и Европы выбор автомобилей очень
											велик.
										</div>
									</div>
								</li>
								<li>
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/round-check.svg" alt="Галочка Иконка">
									<div class="service__wrapper">
										<div class="service__caption">Хорошее техническое состояние</div>
										<div class="service__text">Практически все автомобили из Европы, Китая и Кореи привозят в
											хорошем состоянии.</div>
									</div>
								</li>
							</ul>
							<div class="service__btns">
								<a href="#" data-popup="#popup-price" class="service__btn btn">Рассчитать стоимость</a>
								<a href="" data-popup="#popup" class="service__btn btn _white">Получить консультацию</a>
							</div>
							<div class="service__socials">
								<div class="service__descr">Пишите нам:</div>
								<a target="_blank" aria-label="Ссылка на Whatsapp" href="#" class="service__soc">
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/whatsapp-white.svg" alt="Whatsapp Icon">
								</a>
								<!-- <a target="_blank" aria-label="Ссылка на Viber" href="#" class="service__soc">
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/viber-white.svg" alt="Viber Icon">
								</a> -->
								<a target="_blank" aria-label="Ссылка на Telegram" href="#" class="service__soc">
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/telegram-white.svg" alt="Telegram Icon">
								</a>
							</div>
						</div>
						<div class="service__img">
							<img src="<?php echo bloginfo('template_url') ?>/assets/img/services/shipping.webp" alt="Доставка автомобилей из Европы, Кореи и Китая">
						</div>
					</div>
				</div>
			</section>

			<?php get_template_part( 'components/steps' ); ?>
			
			<?php get_template_part( 'components/faq-delivering' ); ?>

			<?php get_template_part( 'components/banner-with-form' ); ?>

			<?php get_template_part( 'components/car-selection' ); ?>
		</main>

<?php
	get_footer();
?>