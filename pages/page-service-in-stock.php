<?php
/*
Template Name: Услуги Выкуп Авто в Крыму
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
						<div class="breadcrumbs__current">Выкуп авто в Крыму</div>
					</div>
				</div>
			</section>
			<section class="service-page__service service">
				<div class="service__container">
					<div class="service__flex">
						<div class="service__info">
							<h1 class="service__title h2">Мгновенный выкуп автомобилей в Крыму!</h1>
							<ul class="service__list">
								<li>
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/car.svg" alt="Машина Иконка">
									<div class="service__wrapper">
<!-- 										<div class="service__caption">Выгодные цены</div> -->
										<div class="service__text">Все модели и состояния — мы готовы купить ваш автомобиль, независимо от его состояния, марки или года выпуска!</div>
									</div>
								</li>
								<li>
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/time.svg" alt="Время Иконка">
									<div class="service__wrapper">
<!-- 										<div class="service__caption">Выгодные цены</div> -->
										<div class="service__text">Всего за 60 минут! Мы организуем эвакуацию и переоформление за наш счет. </div>
									</div>
								</li>
								<li>
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/money.svg" alt="Машина Иконка">
									<div class="service__wrapper">
										<!-- <div class="service__caption">Огромный выбор автомобилей</div> -->
										<div class="service__text">Получите деньги и документы в день обращения! Работаем без выходных — 24/7.
										</div>
									</div>
								</li>
								<li>
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/round-check.svg" alt="Галочка Иконка">
									<div class="service__wrapper">
										<!-- <div class="service__caption">Хорошее техническое состояние</div> -->
										<div class="service__text">Оценка по телефону всего за 10 минут! Не упустите возможность быстро и выгодно продать свой автомобиль!</div>
									</div>
								</li>
							</ul>
							<div class="service__btns">
								<a href="https://dk-motors.ru/" target="_blank" class="service__btn btn">Выкуп авто</a>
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
							<img src="<?php echo bloginfo('template_url') ?>/assets/img/services/in-stock.webp" alt="Импорт автомобилей из Европы, Кореи и Китая">
						</div>
					</div>
				</div>
			</section>

			<?php get_template_part( 'components/steps-repurchase' ); ?>

			<?php get_template_part( 'components/service-article' ); ?>

			<?php get_template_part( 'components/banner-with-form-repurchase' ); ?>

		</main>
		
<?php
	get_footer();
?>