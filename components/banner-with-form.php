<section class="main-page__banner banner">
		<div class="banner__container">
			<div class="banner__frame">
				<h2 class="banner__title h2">Хотите узнать стоимость вашего будущего автомобиля?</h2>
				<div class="banner__subtitle">Оставьте заявку, мы свяжемся с вами и обсудим детали, а также
					рассчитаем стоимость.</div>
				<div class="banner__wrapper">
					<form id="form-feedback" action="#" class="banner__form form-feedback">
                    <input type="hidden" name="Форма" value="Заявка на обратную связь">
                    <input type="hidden" name="recaptcha_response">
						<div class="form-feedback__flex">
							<input name="URL" type="text" value="<?php echo get_page_link(); ?>" required hidden>
							<div class="form-feedback__input _person">
								<input name="Имя" placeholder="Ваше имя" type="text" required>
							</div>
							<div class="form-feedback__input _phone">
								<input name="Номер" placeholder="Ваш номер телефона" required type="text" required>
							</div>
							<button form="form-feedback" class="form-feedback__submit" type="submit" value="Оставить заявку">Оставить
								заявку</button>
							<a aria-label="Задать вопрос в WhatsApp" data-popup="#popup-whatsapp" href="#" class="form-feedback__whatsapp whatsapp _hover-brightness">
								<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/whatsapp.svg" alt="Whatsapp Logo" title="Whatsapp Logo">
								<span>Задать вопрос в WhatsApp</span>
							</a>
						</div>
						<div class="form-feedback__checkbox">
							<input checked required type="checkbox" id="policy" name="Политика" />
							<label for="policy">Принимаю <a href="#">политику конфиденциальности</a></label>
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>