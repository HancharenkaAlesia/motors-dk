		<footer class="footer">
			<div class="footer__container">
				<div class="footer__flex">
					<div class="footer__col">
						<a href="<?php echo get_home_url(); ?>" class="footer__logo _hover-brightness"><img src="<?php echo bloginfo('template_url') ?>/assets/img/logo.webp" alt="MD Motors"></a>
						<a data-da=".footer__flex,768" href="/policy" class="footer__policy">Политика конфиденциальности</a>
                        <div class="footer__recaptcha">This site is protected by reCAPTCHA and the Google
<a target="_blank" href="https://policies.google.com/privacy">Privacy Policy</a> and<a target="_blank" href="https://policies.google.com/terms">Terms of Service</a> apply.</div>
					</div>
					<div class="footer__col">
						<?php
							wp_nav_menu( array(
								'menu' => 'footer_menu',
								'menu_class' => 'footer__menu',
								'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
								'container' => 'ul',
								'container_class' => false,
							) );
						?>
					</div>
					<div class="footer__col">
						<div class="footer__caption">Менеджеры</div>
						<ul class="footer__phones">
							<?php foreach(get_field('menedzhery', 8) as $value){
								if ($value['phone'] != '') { ?>
								<li class="footer__phone">
									<a href="tel:<?php echo $value['phone']; ?>" class=""><?php echo $value['phone'] ?></a>
									<!-- <span><?php echo $value['name'] ?></span> -->
								</li>
									<?php }
							} ?>	
						</ul>
					</div>
					<div class="footer__col">
						<div class="footer__caption">Время работы</div>
						<div class="footer__shedule">
							<p>ПН - ВС: <?php the_field('shedule_weekdays', 8); ?></p>
						</div>
						<div class="footer__socials">
							<div class="footer__line">
								<a target="_blank" aria-label="Ссылка на Whatsapp" href="<?php the_field('whatsapp', 8); ?>" class="footer__soc">
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/whatsapp-white.svg" alt="Whatsapp Icon">
								</a>
								<a target="_blank" aria-label="Ссылка на Telegram" href="<?php the_field('telegram', 8); ?>" class="footer__soc">
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/telegram-white.svg" alt="Telegram Icon">
								</a>
							</div>
							<!-- <div class="footer__line">
								<a target="_blank" aria-label="Ссылка на Facebook" href="#" class="footer__soc">
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/facebook-white.svg" alt="Facebook Icon">
								</a>
								<a target="_blank" aria-label="Ссылка на Instagram" href="#" class="footer__soc">
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/inst-white.svg" alt="Instagram Icon">
								</a>
								<a target="_blank" aria-label="Ссылка на YouTube" href="#" class="footer__soc">
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/yt-white.svg" alt="YouTube Icon">
								</a>
								<a target="_blank" aria-label="Ссылка на TikTok" href="#" class="footer__soc">
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/tt-white.svg" alt="TikTok Icon">
								</a>
							</div> -->
						</div>
					</div>
				</div>
			</div>
		</footer>
		
		<div id="popup" aria-hidden="true" class="popup">
			<div class="popup__wrapper">
				<div class="popup__content">
					<button data-close type="button" class="popup__close">
						<svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path opacity="0.850056" d="M1.73333 1.48883L21.5469 21.0288" stroke="#979797" stroke-linecap="square" />
							<path opacity="0.850056" d="M21.2667 1.48883L1.45309 21.0288" stroke="#979797" stroke-linecap="square" />
						</svg>
					</button>
					<div class="popup__frame frame">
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
						<form id="form-frame-2" action="#" class="frame__form form-frame">
							<input type="hidden" name="Форма" value="Заявка на бесплатную консультацию">
							<input type="hidden" name="recaptcha_response">
							<input name="URL" type="text" value="<?php echo get_page_link(); ?>" required hidden>
							<div class="form-frame__flex">
								<div class="form-frame__input _person">
									<input name="Имя" placeholder="Ваше имя" type="text" required>
								</div>
								<div class="form-frame__input _phone">
									<input name="Номер" placeholder="Ваш номер телефона" required type="text" required>
								</div>
								<button form="form-frame-2" class="form-frame__submit btn" type="submit" value="Оставить заявку">Оставить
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

		<div id="popup-order" aria-hidden="true" class="popup">
			<div class="popup__wrapper">
				<div class="popup__content">
					<button data-close type="button" class="popup__close">
						<svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path opacity="0.850056" d="M1.73333 1.48883L21.5469 21.0288" stroke="#979797" stroke-linecap="square" />
							<path opacity="0.850056" d="M21.2667 1.48883L1.45309 21.0288" stroke="#979797" stroke-linecap="square" />
						</svg>
					</button>
					<div class="popup__frame frame">
						<div class="frame__title">Заказать автомобиль</div>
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
						<form id="form-frame-3" action="#" class="frame__form form-frame">
							<input type="hidden" name="Форма" value="Заказать автомобиль">
							<input type="hidden" name="recaptcha_response">
							<input name="URL" type="text" value="<?php echo get_page_link(); ?>" required hidden>
							<div class="form-frame__flex">
								<div class="form-frame__input _person">
									<input name="Имя" placeholder="Ваше имя" type="text" required>
								</div>
								<div class="form-frame__input _phone">
									<input name="Номер" placeholder="Ваш номер телефона" required type="text" required>
								</div>
								<button form="form-frame-3" class="form-frame__submit btn" type="submit" value="Оставить заявку">Оставить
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

		<div id="popup-price" aria-hidden="true" class="popup">
			<div class="popup__wrapper">
				<div class="popup__content">
					<button data-close type="button" class="popup__close">
						<svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path opacity="0.850056" d="M1.73333 1.48883L21.5469 21.0288" stroke="#979797" stroke-linecap="square" />
							<path opacity="0.850056" d="M21.2667 1.48883L1.45309 21.0288" stroke="#979797" stroke-linecap="square" />
						</svg>
					</button>
					<div class="popup__frame frame">
						<div class="frame__title">Рассчитать стоимость</div>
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
						<form id="form-frame-30" action="#" class="frame__form form-frame">
							<input type="hidden" name="Форма" value="Рассчитать стоимость">
							<input type="hidden" name="recaptcha_response">
							<input name="URL" type="text" value="<?php echo get_page_link(); ?>" required hidden>
							<div class="form-frame__flex">
								<div class="form-frame__input _person">
									<input name="Имя" placeholder="Ваше имя" type="text" required>
								</div>
								<div class="form-frame__input _phone">
									<input name="Номер" placeholder="Ваш номер телефона" required type="text" required>
								</div>
								<button form="form-frame-30" class="form-frame__submit btn" type="submit" value="Оставить заявку">Оставить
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

		<div id="popup-key" aria-hidden="true" class="popup">
			<div class="popup__wrapper">
				<div class="popup__content">
					<button data-close type="button" class="popup__close">
						<svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path opacity="0.850056" d="M1.73333 1.48883L21.5469 21.0288" stroke="#979797" stroke-linecap="square" />
							<path opacity="0.850056" d="M21.2667 1.48883L1.45309 21.0288" stroke="#979797" stroke-linecap="square" />
						</svg>
					</button>
					<div class="popup__frame frame">
						<div class="frame__title">Рассчитать под ключ</div>
						<div class="frame__car"></div>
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
						<form id="form-frame-300" action="#" class="frame__form form-frame">
							<input type="hidden" name="Форма" value="Рассчитать под ключ">
							<input type="hidden" name="recaptcha_response">
							<input name="URL" type="text" value="<?php echo get_page_link(); ?>" required hidden>
							<input id="input-car" name="Автомобиль" type="text" value="" required hidden>
							<div class="form-frame__flex">
								<div class="form-frame__input _person">
									<input name="Имя" placeholder="Ваше имя" type="text" required>
								</div>
								<div class="form-frame__input _phone">
									<input name="Номер" placeholder="Ваш номер телефона" required type="text" required>
								</div>
								<button form="form-frame-300" class="form-frame__submit btn" type="submit" value="Оставить заявку">Оставить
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

		<div id="popup-success" aria-hidden="true" class="popup">
			<div class="popup__wrapper">
				<div class="popup__content">
					<button data-close type="button" class="popup__close">
						<svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path opacity="0.850056" d="M1.73333 1.48883L21.5469 21.0288" stroke="#979797" stroke-linecap="square" />
							<path opacity="0.850056" d="M21.2667 1.48883L1.45309 21.0288" stroke="#979797" stroke-linecap="square" />
						</svg>
					</button>
					<div class="popup__title">Успешно отправлено!</div>
					<div class="popup__subtitle">В ближайшее время мы с Вами свяжемся.</div>
				</div>
			</div>
		</div>

		<div id="popup-error" aria-hidden="true" class="popup">
			<div class="popup__wrapper">
				<div class="popup__content">
					<button data-close type="button" class="popup__close">
						<svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path opacity="0.850056" d="M1.73333 1.48883L21.5469 21.0288" stroke="#979797" stroke-linecap="square" />
							<path opacity="0.850056" d="M21.2667 1.48883L1.45309 21.0288" stroke="#979797" stroke-linecap="square" />
						</svg>
					</button>
					<div class="popup__title">Что-то пошло нет так..</div>
					<div class="popup__subtitle">Попробуйте ещё раз.</div>
				</div>
			</div>
		</div>

		<div id="popup-calc" aria-hidden="true" class="popup">
			<div class="popup__wrapper">
				<div class="popup__content">
					<button data-close type="button" class="popup__close">
						<svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path opacity="0.850056" d="M1.73333 1.48883L21.5469 21.0288" stroke="#979797" stroke-linecap="square" />
							<path opacity="0.850056" d="M21.2667 1.48883L1.45309 21.0288" stroke="#979797" stroke-linecap="square" />
						</svg>
					</button>
					<div class="popup__frame frame">
						<div class="frame__title">Подобрать авто</div>
						<div class="frame__subtitle">Ваш выбор:</div>
						<ul class="frame__info">
							<li class="frame__item">
								<span>ТИП ТОПЛИВА</span>
								<span id="span-fuel">Текст</span>
							</li>
							<li class="frame__item">
								<span>ЦЕНА, USD</span>
								<span id="span-budget">Текст</span>
							</li>
							<li class="frame__item">
								<span>ТИП КУЗОВА</span>
								<span id="span-body">Текст</span>
							</li>
						</ul>
						<div class="frame__caption">Введите свой номер телефона и мы перезвоним вам в течение
							часа</div>
						<form id="form-frame-4" action="#" class="frame__form form-frame">
							<input type="hidden" name="Форма" value="Подобрать авто">
							<input type="hidden" name="recaptcha_response">
							<input name="URL" type="text" value="<?php echo get_page_link(); ?>" required hidden>
							<input id="input-fuel" name="Тип топлива" type="text" value="">
							<input id="input-budget" name="Бюджет" type="text" value="">
							<input id="input-body" name="Тип кузова" type="text" value="">
							<div class="form-frame__flex">
								<div class="form-frame__input _person">
									<input name="Имя" placeholder="Ваше имя" type="text" required>
								</div>
								<div class="form-frame__input _phone">
									<input name="Номер" placeholder="Ваш номер телефона" required type="text" required>
								</div>
								<button form="form-frame-4" class="form-frame__submit btn" type="submit" value="Оставить заявку">Оставить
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

		<div id="popup-num" aria-hidden="true" class="popup">
			<div class="popup__wrapper">
				<div class="popup__content">
					<button data-close type="button" class="popup__close">
						<svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path opacity="0.850056" d="M1.73333 1.48883L21.5469 21.0288" stroke="#979797" stroke-linecap="square" />
							<path opacity="0.850056" d="M21.2667 1.48883L1.45309 21.0288" stroke="#979797" stroke-linecap="square" />
						</svg>
					</button>
					<div class="popup__frame frame">
						<div class="frame__title">Остались вопросы?</div>
						<a href="tel:<?php the_field('phone', 8); ?>" class="frame__btn btn">
							Позвонить
						</a>
					</div>
				</div>
			</div>
		</div>

		<div id="popup-whatsapp" aria-hidden="true" class="popup">
			<div class="popup__wrapper">
				<div class="popup__content">
					<button data-close type="button" class="popup__close">
						<svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path opacity="0.850056" d="M1.73333 1.48883L21.5469 21.0288" stroke="#979797" stroke-linecap="square" />
							<path opacity="0.850056" d="M21.2667 1.48883L1.45309 21.0288" stroke="#979797" stroke-linecap="square" />
						</svg>
					</button>
					<div class="popup__frame frame">
						<div class="frame__title">Остались вопросы?</div>
						<a target="_blank" href="<?php the_field('whatsapp', 8); ?>" class="frame__whatsapp _green _hover-brightness">
							<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/whatsapp.svg" alt="Whatsapp Иконка">
							<span>Написать в WhatsApp</span>
						</a>
					</div>

				</div>
			</div>
		</div>
        
        <!-- Cookie -->
		<div class="cookie-alert">
			<div class="cookie-alert__text">Сайт использует куки-файлы, чтобы включить основные функции веб-сайта, предложить вам лучший опыт, анализировать трафик и обслуживать целевую рекламу. Для получения дополнительной информации о файлах cookie, см.
				<a href="<?php echo get_home_url(null, 'policy') ?>" target="_blank">Нашу политику конфиденциальности</a></div>
			<button class="cookie-alert__btn">Принять</button>
		</div>
		<!-- / Cookie -->

		<div class="footer__to-top"> 
			<svg width="20px" height="18px" viewBox="0 0 20 18" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"> <defs></defs> <g id="Icons" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd" stroke-linecap="round" stroke-linejoin="round"> <g id="24-px-Icons" transform="translate(-266.000000, -27.000000)" stroke="#ffffff"> <g id="ic_upward" transform="translate(264.000000, 24.000000)"> <g transform="translate(12.000000, 12.000000) rotate(-270.000000) translate(-12.000000, -12.000000) " id="ic_back"> <g transform="translate(12.000000, 12.000000) scale(-1, 1) translate(-12.000000, -12.000000) " stroke-width="2"> <g id="forward" transform="translate(4.000000, 3.000000)"> <path d="M0,9 L16,9" id="Line"></path> <path d="M16,9 L7.93774223,0.937742233" id="Line"></path> <path d="M16,9 L7.93774223,17.0622578" id="Line"></path> </g> </g> </g> </g> </g> </g> </svg>
		</div>
	</div>
    
    <script async src="https://www.google.com/recaptcha/api.js?render=6Lf-RZ8qAAAAAAOmfs-2iIbFT8vPLfrKffH9zYkU"></script>
	
	<?php
		wp_footer();
	?>
</body>

</html>