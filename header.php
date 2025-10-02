<!DOCTYPE html>
<html lang="ru">

<head>
	<title><?php the_title(); ?></title>
	<meta charset="UTF-8">
	<meta name="format-detection" content="telephone=no">
	<link rel="shortcut icon" href="favicon.ico">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
    
    <!-- Yandex.Metrika counter -->
    <script type="text/javascript" >
       (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
       m[i].l=1*new Date();
       for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
       k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
       (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

       ym(99251985, "init", {
            clickmap:true,
            trackLinks:true,
            accurateTrackBounce:true,
            webvisor:true
       });
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/99251985" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
    <!-- /Yandex.Metrika counter -->
</head>

<body>
	<div class="wrapper">
		<header class="header">
			<div class="header__container">
				<div class="header__top">
					<a aria-label="На главную страницу" href="<?php echo get_home_url(); ?>" class="header__logo _hover-brightness">
						<img src="<?php echo bloginfo('template_url') ?>/assets/img/logo.webp" alt="DK Motors Logo" title="DK Motors Logo">
					</a>
					<div class="header__wrapper">
						<div class="header__feedback">
							<div class="header__img">
								<img src="<?php echo bloginfo('template_url') ?>/assets/img/man.webp" alt="Мужчина">
							</div>
							<div class="header__col">
								<div class="header__subtitle">Задайте вопрос ONLINE</div>
								<a data-popup="#popup-whatsapp" aria-label="Задать вопрос в WhatsApp" href="#" class="header__whatsapp whatsapp _hover-brightness">
									<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/whatsapp.svg" alt="Whatsapp Logo" title="Whatsapp Logo">
									<span>Задать вопрос в WhatsApp</span>
								</a>
							</div>
						</div>
						<div class="header__contacts">
							<div class="header__title">
								Звоните, <?php the_field('shedule_header', 8); ?>
							</div>
							<a data-popup="#popup-num" aria-label="Номер телефона" href="#" class="header__phone">
								<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/phone.svg" alt="Иконка телефона">
								<span><?php the_field('phone', 8); ?></span>
							</a>
						</div>
						<div class="header__btn _hover-brightness">
							<a aria-label="Открытие попапа" href="#" data-popup="#popup" class="header__consult btn">
								Получить консультацию
							</a>
						</div>
					</div>
				</div>
				<div class="header__bottom">
					<div data-da=".header__wrapper,992" class="header__menu menu">
						<button aria-label="Открыть меню" type="button" class="menu__icon icon-menu"><span></span></button>
						<nav class="menu__body">
							<?php
								wp_nav_menu( array(
									'menu' => 'header_menu',
									'menu_class' => 'menu__list',
									'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
									'container' => 'ul',
									'container_class' => false,
								) );
							?>
						</nav>
					</div>
				</div>
			</div>
		</header>