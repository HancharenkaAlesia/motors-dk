<?php
/*
Template Name: Пригон Авто Китай
*/
?>

<?php
	get_header();
?>

		<main class="page auto-page">
			<section class="auto-page__breadcrumbs breadcrumbs">
				<div class="breadcrumbs__container">
					<div class="breadcrumbs__wrapper">
						<a href="<?php echo get_home_url(); ?>" class="breadcrumbs__link">Главная</a>
						<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/chevron-right.svg" class="breadcrumbs__arrow" alt="Стрелка вправо">
						<div class="breadcrumbs__current">Пригон автомобилей из Китая</div>
					</div>
				</div>
			</section>
			<section class="auto-page__service service">
				<div class="service__container">
					<div class="service__flex">
						<div class="service__info">
							<h1 class="service__title h2">Пригон автомобилей из Китая в Россию</h1>
							<div class="service__content">Компания DK Motors предлагает услуги по подбору, быстрой и
								безопасной покупке, а также доставке автомобилей из Китая в
								Россию!
								Наши специалисты ежедневно анализируют и выбирают самые выгодные предложения на китайском
								автомобильном рынке, включая
								модели Geely Tugella, Geely Coolray, Geely Monjaro, VW ID4, Changan Uni-K, Changan Uni-T, BYD
								Han, Zeekr 001 и многие
								другие.
							</div>
							<ul class="service__list">
								<li>
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/person-gear.svg" alt="Человек Иконка">
									<div class="service__wrapper">
										<div class="service__text">Ваш личный менеджер поможет подобрать автомобиль в соответствии
											с вашими требованиями и предложит несколько подходящих
											вариантов.
										</div>
									</div>
								</li>
								<li>
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/pictures.svg" alt="Картинки Иконка">
									<div class="service__wrapper">
										<div class="service__text">По запросу мы предоставим детальный фото- и видеоотчёт.
										</div>
									</div>
								</li>
								<li>
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/stage-all.svg" alt="Текст Иконка">
									<div class="service__wrapper">
										<div class="service__text">Мы будем с вами на каждом этапе: организуем процесс оплаты
											автомобиля, подготовим все необходимые документы для экспорта
											и обеспечим доставку вашего нового авто.
										</div>
									</div>
								</li>
								<li>
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/time.svg" alt="Время Иконка">
									<div class="service__wrapper">
										<div class="service__text">Сроки доставки автомобилей из Китая составляют до 3 месяцев.
										</div>
									</div>
								</li>
							</ul>
							<div class="service__btns">
								<a href="#" data-popup="#popup" class="service__btn btn">Рассчитать стоимость</a>
								<a href="#" data-popup="#popup-price" class="service__btn btn _white">Получить консультацию</a>
							</div>
							<div class="service__socials">
								<div class="service__descr">Пишите нам:</div>
								<a target="_blank" aria-label="Ссылка на Whatsapp" href="<?php the_field('whatsapp', 8); ?>" class="service__soc">
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/whatsapp-white.svg" alt="Whatsapp Icon">
								</a>
								<!-- <a target="_blank" aria-label="Ссылка на Viber" href="#" class="service__soc">
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/viber-white.svg" alt="Viber Icon">
								</a> -->
								<a target="_blank" aria-label="Ссылка на Telegram" href="<?php the_field('telegram', 8); ?>" class="service__soc">
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/telegram-white.svg" alt="Telegram Icon">
								</a>
							</div>
						</div>
						<div class="service__img">
							<img src="<?php echo bloginfo('template_url') ?>/assets/img/services/auto-chinese.webp" alt="Пригон автомобилей из Китая в Россию">
						</div>
					</div>
				</div>
			</section>
            
            <?php get_template_part( 'components/banner' ); ?>
            
			<section class="auto-page__catalog catalog">
				<div class="catalog__container">
					<h2 class="catalog__title h2">Каталог автомобилей из Китая</h2>
					<div class="catalog__grid">
						<?php 
							$args = array( 'post_type' => 'auto',
								'post_status' => 'publish',
								'orderby' => 'date',
								'tag_id' => 4,
								'order' => 'ASC',
								'posts_per_page' => -1,
								'paged' => 1,);
							$loop = new WP_Query( $args );
							while( $loop->have_posts() ) :
							$loop->the_post(); ?>
								<div class="catalog__item">
									<div class="catalog__slider swiper">
										<div class="catalog__wrap swiper-wrapper" data-gallery>
											<?php foreach(acf_photo_gallery('fotografii', get_the_id()) as $value){ ?>
												<a class="catalog__slide swiper-slide" href="<?php echo acf_photo_gallery_resize_image($value['full_image_url'], 880, 660); ?>">
													<img src="<?php echo acf_photo_gallery_resize_image($value['full_image_url'], 480, 360); ?>" alt="<?php the_title(); ?>">
												</a>
											<?php } ?>
										</div>
										<div class="catalog__nav">
											<div class="catalog__prev"><img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/prev-arrow.svg" alt="Стрелка Влево"></div>
											<div class="catalog__next"><img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/next-arrow.svg" alt="Стрелка Вправо"></div>
										</div>
									</div>
									<div class="catalog__name"><?php the_title(); ?></div>
									<div class="catalog__wrapper">
										<div class="catalog__body">
											<ul class="catalog__info">
												<li>
													<span>Туп кузова</span>
													<span><?php the_field('tip_kuzova'); ?></span>
												</li>
												<li>
													<span>Двигатель</span>
													<span><?php the_field('dvigatel'); ?></span>
												</li>
												<li>
													<span>Коробка передач</span>
													<span><?php the_field('korobka_peredach'); ?></span>
												</li>
												<?php if(get_field('obyom_dvigatelya') != '') { ?>
													<li>
														<span>Объем двигателя</span>
														<span><?php the_field('obyom_dvigatelya'); ?></span>
													</li>
												<?php } ?>
												<?php if(get_field('yomkost_batarei') != '') { ?>
													<li>
														<span>Ёмкость батареи</span>
														<span><?php the_field('yomkost_batarei'); ?></span>
													</li>
												<?php } ?>
												<?php if(get_field('moshhnost_elektrodvigatelya') != '') { ?>
													<li>
														<span>Мощность электродвигателя</span>
														<span><?php the_field('moshhnost_elektrodvigatelya'); ?></span>
													</li>
												<?php } ?>
												<li>
													<span>Привод</span>
													<span><?php the_field('privod'); ?></span>
												</li>
												<li>
													<span>Пробег</span>
													<span><?php the_field('probeg'); ?></span>
												</li>
												<li>
													<span>Год выпуска</span>
													<span><?php the_field('god_vypuska'); ?></span>
												</li>
											</ul>
										</div>
										<div class="catalog__bottom">
											<div class="catalog__price"><?php the_field('price'); ?></div>
											<div class="catalog__descr"><?php the_field('price_text'); ?></div>
											<a href="#" data-popup="#popup-key" class="catalog__btn btn" id="<?php the_id(); ?>">Рассчитать под ключ</a>
										</div>
									</div>
								</div>
						<?php endwhile; wp_reset_postdata(); ?>
					</div>
					<button class="catalog__more btn">Показать ещё</button>
				</div>
			</section>
			<section class="auto-page__how how">
				<div class="how__container">
					<h2 class="how__title h2">Как осуществляется подбор и покупка автомобилей из Китая?</h2>
					<ul class="how__list">
						<li class="how__item _hover-brightness">
							<div class="how__img ">
								<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/gear.svg" alt="Шестерня иконка" class="how__img">
							</div>
							<div class="how__caption">1. Подбор автомобиля по параметрам</div>
							<div class="how__text">После заключения договора мы осуществляем подбор автомобиля с учетом
								индивидуальных пожеланий клиента. Мы работаем со
								всеми крупными площадками, а также с дилерами, что обеспечивает нашим клиентам широкий выбор
								автомобилей.</div>
						</li>
						<li class="how__item _hover-brightness">
							<div class="how__img ">
								<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/search.svg" alt="Поиск иконка">
							</div>
							<div class="how__caption">2. Осмотр и проверка</div>
							<div class="how__text">После вашего подтверждения, наш представитель выезжает а место нахождения
								автомобиля и делает осмотр и проверку. Если
								автомобиль вас устраивает, вносится залог и начинается процесс оформления покупки. Вы
								оплачиваете напрямую в Корею по
								выставленному счету.</div>
						</li>
						<li class="how__item _hover-brightness">
							<div class="how__img ">
								<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/box.svg" alt="Коробка иконка">
							</div>
							<div class="how__caption">3. Доставка автомобиля</div>
							<div class="how__text">После поступления денег, автомобиль оформляется на экспорт в ваш адрес.
								Далее погрузка в контейнер и отправка в
								Казахстан. Путь проходит через море (паромом) далее Китай (контейнеровоз или жд).</div>
						</li>
					</ul>
				</div>
			</section>

			<?php get_template_part( 'components/service-article' ); ?>

			<?php get_template_part( 'components/offers' ); ?>
			
			<?php get_template_part( 'components/banner-with-form' ); ?>

			<?php get_template_part( 'components/car-selection' ); ?>

			<?php get_template_part( 'components/seo-article' ); ?>

		</main>
		
<?php
	get_footer();
?>