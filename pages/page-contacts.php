<?php
/*
Template Name: Контакты
*/
?>

<?php
	get_header();
?>

		<main class="page contacts-page">
			<div class="contacts-page__contacts contacts">
				<div class="contacts__container">
					<h2 class="contacts__title h2">Контакты DK Motors - авто из Европы, Кореи, Китая</h2>
					<div class="contacts__flex">
						<div class="contacts__info">
							<div class="contacts__col">
								<div class="contacts__item">
									<div class="contacts__caption">Адрес</div>
									<address class="contacts__address"><?php the_field('address', 8); ?></address>
								</div>
								<div class="contacts__item">
									<div class="contacts__caption">Время работы</div>
									<ul class="contacts__shedule">
										<li>
											<span>Пн - Вс</span>
											<span>8:00 - 21:00</span>
										</li>
										<li>
											<span>Без выходных и праздничных</span>
										</li>
									</ul>
								</div>
								<div class="contacts__item">
									<div class="contacts__caption">Телефоны</div>
									<ul class="contacts__phones">
										<?php foreach(get_field('menedzhery', 8) as $value){
											if ($value['phone'] != '') { ?>
											<li><a href="tel:<?php echo $value['phone']; ?>"><?php echo $value['phone'] ?></a></li>
												<?php }
										} ?>	
									</ul>
								</div>
							</div>
							<div class="contacts__col">
								<!-- <div class="contacts__item">
									<div class="contacts__caption">Социальные сети</div>
									<div class="contacts__socials">
										<a target="_blank" aria-label="Ссылка на Facebook" href="#" class="contacts__soc">
											<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/facebook-white.svg" alt="Facebook Icon">
										</a>
										<a target="_blank" aria-label="Ссылка на Instagram" href="#" class="contacts__soc">
											<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/inst-white.svg" alt="Instagram Icon">
										</a>
										<a target="_blank" aria-label="Ссылка на YouTube" href="#" class="contacts__soc">
											<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/yt-white.svg" alt="YouTube Icon">
										</a>
										<a target="_blank" aria-label="Ссылка на TikTok" href="#" class="contacts__soc">
											<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/tt-white.svg" alt="TikTok Icon">
										</a>
									</div>
								</div> -->
								<div class="contacts__item">
									<div class="contacts__caption">Мессенджеры</div>
									<div class="contacts__socials">
										<a target="_blank" aria-label="Ссылка на Whatsapp" href="<?php the_field('whatsapp', 8); ?>" class="contacts__soc">
											<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/whatsapp-white.svg" alt="Whatsapp Icon">
										</a>
										<!-- <a target="_blank" aria-label="Ссылка на Viber" href="#" class="contacts__soc">
											<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/viber-white.svg" alt="Viber Icon">
										</a> -->
										<a target="_blank" aria-label="Ссылка на Telegram" href="<?php the_field('telegram', 8); ?>" class="contacts__soc">
											<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/telegram-white.svg" alt="Telegram Icon">
										</a>
									</div>
								</div>
								<div class="contacts__item">
									<div class="contacts__caption">Электронная почта</div>
									<ul class="contacts__emails">
										<li><a href="mailto:<?php the_field('email', 8); ?>"><?php the_field('email', 8); ?></a></li>
									</ul>
								</div>
							</div>
						</div>
						<div class="contacts__wrapper">
							<div class="contacts__frame frame">
								<div class="frame__wrapper">
									<div class="frame__title">Оставьте заявку на бесплатную консультацию</div>
									<div class="frame__caption">Напишите нам в удобный для вас мессенджер</div>
									<div class="frame__socials">
										<a target="_blank" href="<?php the_field('whatsapp', 8); ?>" class="frame__whatsapp">
											<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/ws.svg" alt="Whatsapp Иконка">
											<span>Написать в WhatsApp</span>
										</a>
										<a target="_blank" href="<?php the_field('telegram', 8); ?>" class="frame__telegram">
											<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/tg.svg" alt="Telegram Иконка">
											<span>Написать в Telegram</span>
										</a>
									</div>
									<div class="frame__caption">Или введите свой номер телефона и мы перезвоним вам в течение
										часа</div>
									<form id="form-frame" action="#" class="frame__form form-frame">
										<input type="hidden" name="Форма" value="Заявка на бесплатную консультацию">
										<input type="hidden" name="recaptcha_response">
										<div class="form-frame__flex">
											<div class="form-frame__input _person">
												<input name="Имя" placeholder="Ваше имя" type="text" required>
											</div>
											<div class="form-frame__input _phone">
												<input name="Номер" placeholder="Ваш номер телефона" required type="text" required>
											</div>
											<button form="form-frame" class="form-frame__submit btn" type="submit" value="Оставить заявку">Оставить
												заявку</button>
										</div>
										<div class="form-frame__checkbox">
											<input checked required type="checkbox" id="policy" name="Политика" />
											<label for="policy">Принимаю <a href="#">политику конфиденциальности</a></label>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</main>
		
<?php
	get_footer();
?>