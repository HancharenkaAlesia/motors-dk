<?php
/*
Template Name: Услуги Растаможка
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
						<div class="breadcrumbs__current">Растаможка и постановка на учет автомобилей</div>
					</div>
				</div>
			</section>
			<section class="service-page__service service">
				<div class="service__container">
					<div class="service__flex">
						<div class="service__info">
							<h1 class="service__title h2">Растаможка и постановка на учет автомобилей в России</h1>
							<ul class="service__list">
								<li>
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/list.svg" alt="Лист Иконка">
									<div class="service__wrapper">
										<div class="service__text">Подготовим полный комплект документов, требуемых для
											деятельности таможенного брокера.
										</div>
									</div>
								</li>
								<li>
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/question.svg" alt="Вопрос Иконка">
									<div class="service__wrapper">
										<div class="service__text">Предоставим консультации по сбору необходимых первичных
											документов, особенностям платежных процедур и распространенным
											ошибкам при растаможке.
										</div>
									</div>
								</li>
								<li>
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/car.svg" alt="Машина Иконка">
									<div class="service__wrapper">
										<div class="service__text">Найдем решение в большинстве нестандартных ситуаций. Услуга
											помощи в таможенном оформлении избавит вас от ненужного
											ожидания, дополнительных (и избыточных!) визитов на склад временного хранения, а также
											поможет не превысить
											запланированный бюджет.</div>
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
				<!-- 								<a target="_blank" aria-label="Ссылка на Viber" href="#" class="service__soc">
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/viber-white.svg" alt="Viber Icon">
								</a> -->
								<a target="_blank" aria-label="Ссылка на Telegram" href="#" class="service__soc">
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/telegram-white.svg" alt="Telegram Icon">
								</a>
							</div>
						</div>
						<div class="service__img">
							<img src="<?php echo bloginfo('template_url') ?>/assets/img/services/customs.webp" alt="Растаможка и постановка на учет автомобилей в России">
						</div>
					</div>
				</div>
			</section>

			<?php get_template_part( 'components/steps' ); ?>

			<?php get_template_part( 'components/service-article' ); ?>

			<?php get_template_part( 'components/banner-with-form' ); ?>

			<?php get_template_part( 'components/car-selection' ); ?>
		</main>

<?php
	get_footer();
?>