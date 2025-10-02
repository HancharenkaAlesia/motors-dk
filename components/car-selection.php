<section class="main-page__selection selection">
		<div class="selection__container">
			<h2 class="selection__title h2">Воспользуйтесь подбором прямо сейчас!</h2>
			<div class="selection__subtitle">Отметьте необходимые для Вас 3 параметра: тип топлива, тип кузова и
				бюджет.</div>
			<div class="selection__descr">Мы пришлем Вам несколько выгодных для пригона вариантов автомобилей
				максимально соответствующих вашим требованиям и
				рынку Росии.</div>
			<div class="selection__frame">
				<form id="form-selection" action="#" class="selection__form form-selection">
					<div class="form-selection__col">
						<div class="form-selection__group">
							<div class="form-selection__caption">Тип топлива</div>
							<ul class="form-selection__list">
								<li class="form-selection__form-unit">
									<label class="form-selection__form-label">
										<input class="form-selection__form-input form-selectFuel" type="radio" name="fuel" value="Электро" checked>
										<span class="form-selection__form-name">Электро</span>
									</label>
								</li>
								<li class="form-selection__form-unit">
									<label class="form-selection__form-label">
										<input class="form-selection__form-input form-selectFuel" type="radio" name="fuel" value="Гибрид">
										<span class="form-selection__form-name">Гибрид</span>
									</label>
								</li>
								<li class="form-selection__form-unit">
									<label class="form-selection__form-label">
										<input class="form-selection__form-input form-selectFuel" type="radio" name="fuel" value="Бензин">
										<span class="form-selection__form-name">Бензин</span>
									</label>
								</li>
								<li class="form-selection__form-unit">
									<label class="form-selection__form-label">
										<input class="form-selection__form-input form-selectFuel" type="radio" name="fuel" value="Дизель">
										<span class="form-selection__form-name">Дизель</span>
									</label>
								</li>
							</ul>
						</div>
						<div class="form-selection__group">
							<div class="form-selection__caption">Ваш бюджет (USD)</div>
							<div class="form-selection__descr">*включая доставку и растаможку</div>
							<ul class="form-selection__list">
								<li class="form-selection__form-unit">
									<label class="form-selection__form-label">
										<input class="form-selection__form-input form-selectPrice" type="radio" name="price" value="до 10000" checked>
										<span class="form-selection__form-name">до 10 000</span>
									</label>
								</li>
								<li class="form-selection__form-unit">
									<label class="form-selection__form-label">
										<input class="form-selection__form-input form-selectPrice" type="radio" name="price" value="10 000 - 15 000">
										<span class="form-selection__form-name">10 000 - 15 000</span>
									</label>
								</li>
								<li class="form-selection__form-unit">
									<label class="form-selection__form-label">
										<input class="form-selection__form-input form-selectPrice" type="radio" name="price" value="15 000 - 20 000">
										<span class="form-selection__form-name">15 000 - 20 000</span>
									</label>
								</li>
								<li class="form-selection__form-unit">
									<label class="form-selection__form-label">
										<input class="form-selection__form-input form-selectPrice" type="radio" name="price" value="20 000 - 30 000+">
										<span class="form-selection__form-name">20 000 - 30 000+</span>
									</label>
								</li>
							</ul>
						</div>
					</div>
					<div class="form-selection__col">
						<div class="form-selection__caption">Тип кузова</div>
						<div class="form-selection__grid">
							<label class="form-selection__item">
								<img class="form-selection__item-img" src="<?php echo bloginfo('template_url') ?>/assets/img/car-bodys/sedan.webp" alt="седан из сша">
								<div class="form-selection__wrapper">
									<input class="form-selection__item-input form-selectModel" type="radio" name="model" value="СЕДАН" checked>
									<span class="form-selection__item-name">Седан</span>
								</div>
							</label>
							<label class="form-selection__item">
								<img class="form-selection__item-img" src="<?php echo bloginfo('template_url') ?>/assets/img/car-bodys/hetchback.webp" alt="хэтчбек из америки">
								<div class="form-selection__wrapper">
									<input class="form-selection__item-input form-selectModel" type="radio" name="model" value="ХЭТЧБЕК">
									<span class="form-selection__item-name">Хэтчбек</span>
								</div>
							</label>
							<label class="form-selection__item">
								<img class="form-selection__item-img" src="<?php echo bloginfo('template_url') ?>/assets/img/car-bodys/kupe.webp" alt="купе из сша">
								<div class="form-selection__wrapper">
									<input class="form-selection__item-input form-selectModel" type="radio" name="model" value="КУПЕ">
									<span class="form-selection__item-name">Купе</span>
								</div>
							</label>
							<label class="form-selection__item">
								<img class="form-selection__item-img" src="<?php echo bloginfo('template_url') ?>/assets/img/car-bodys/kabriolet.webp" alt="кабриолет из штатов">
								<div class="form-selection__wrapper">
									<input class="form-selection__item-input form-selectModel" type="radio" name="model" value="КАБРИОЛЕТ">
									<span class="form-selection__item-name">Кабриолет</span>
								</div>
							</label>
							<label class="form-selection__item">
								<img class="form-selection__item-img" src="<?php echo bloginfo('template_url') ?>/assets/img/car-bodys/krossover.webp" alt="кроссовер из сша">
								<div class="form-selection__wrapper">
									<input class="form-selection__item-input form-selectModel" type="radio" name="model" value="КРОСCОВЕР">
									<span class="form-selection__item-name">Кроссовер</span>
								</div>
							</label>
							<label class="form-selection__item">
								<img class="form-selection__item-img" src="<?php echo bloginfo('template_url') ?>/assets/img/car-bodys/pickup.webp" alt="пикап из америки сша">
								<div class="form-selection__wrapper">
									<input class="form-selection__item-input form-selectModel" type="radio" name="model" value="ПИКАП">
									<span class="form-selection__item-name">Пикап</span>
								</div>
							</label>
							<label class="form-selection__item">
								<img class="form-selection__item-img" src="<?php echo bloginfo('template_url') ?>/assets/img/car-bodys/vnedorozhnik.webp" alt="внедорожник из сша">
								<div class="form-selection__wrapper">
									<input class="form-selection__item-input form-selectModel" type="radio" name="model" value="ВНЕДОРОЖНИК">
									<span class="form-selection__item-name">Внедорожник</span>
								</div>
							</label>
							<label class="form-selection__item">
								<img class="form-selection__item-img" src="<?php echo bloginfo('template_url') ?>/assets/img/car-bodys/miniven.webp" alt="минивэн из америки">
								<div class="form-selection__wrapper">
									<input class="form-selection__item-input form-selectModel" type="radio" name="model" value="МИНИВЭН">
									<span class="form-selection__item-name">Минивэн</span>
								</div>
							</label>
							<label class="form-selection__item">
								<img class="form-selection__item-img" src="<?php echo bloginfo('template_url') ?>/assets/img/car-bodys/moto.webp" alt="мотоцикл из америки">
								<div class="form-selection__wrapper">
									<input class="form-selection__item-input form-selectModel" type="radio" name="model" value="МОТОЦИКЛ">
									<span class="form-selection__item-name">Мотоцикл</span>
								</div>
							</label>
							<label class="form-selection__item">
								<img class="form-selection__item-img" src="<?php echo bloginfo('template_url') ?>/assets/img/car-bodys/kvadro.webp" alt="квадроцикл из америки">
								<div class="form-selection__wrapper">
									<input class="form-selection__item-input form-selectModel" type="radio" name="model" value="КВАДРОЦИКЛ">
									<span class="form-selection__item-name">Квадроцикл</span>
								</div>
							</label>
							<label class="form-selection__item">
								<img class="form-selection__item-img" src="<?php echo bloginfo('template_url') ?>/assets/img/car-bodys/baggi.webp" alt="багги из америки">
								<div class="form-selection__wrapper">
									<input class="form-selection__item-input form-selectModel" type="radio" name="model" value="БАГГИ">
									<span class="form-selection__item-name">Багги</span>
								</div>
							</label>
							<label class="form-selection__item">
								<img class="form-selection__item-img" src="<?php echo bloginfo('template_url') ?>/assets/img/car-bodys/hydro.webp" alt="гидроцикл из америки">
								<div class="form-selection__wrapper">
									<input class="form-selection__item-input form-selectModel" type="radio" name="model" value="ГИДРОЦИКЛ">
									<span class="form-selection__item-name">Гидроцикл</span>
								</div>
							</label>
						</div>
					</div>
				</form>
			</div>
			<a data-popup="#popup-calc" href="#" class="selection__btn btn _hover-brightness">Подобрать
				автомобиль</a>
		</div>
	</section>