<?php
/*
	Template name: Кейс
	Template post type: post
 */
?>

<?php
	get_header();
?>

		<main class="page case-page">
			<section class="case-page__breadcrumbs breadcrumbs">
				<div class="breadcrumbs__container">
					<div class="breadcrumbs__wrapper">
						<a href="<?php echo get_home_url(); ?>" class="breadcrumbs__link">Главная</a>
						<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/chevron-right.svg" class="breadcrumbs__arrow" alt="Стрелка вправо">
						<div class="breadcrumbs__current">Кейсы</div>
						<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/chevron-right.svg" class="breadcrumbs__arrow" alt="Стрелка вправо">
						<div class="breadcrumbs__current"><?php the_title(); ?></div>
					</div>
				</div>
			</section>
			<section class="case-page__case case">
				<div class="case__container">
					<h2 class="case__title h2"><?php the_title(); ?></h2>
					<div class="case__flex">
						<div class="case__col">
							<ul class="case__info">
								<?php if(get_field('tip_kuzova_2') != '') {?>
									<li>
										<span>Туп кузова</span>
										<span><?php the_field('tip_kuzova_2'); ?></span>
									</li>
								<?php } ?>
								<?php if(get_field('dvigatel_2') != '') {?>
									<li>
										<span>Двигатель</span>
										<span><?php the_field('dvigatel_2'); ?></span>
									</li>
								<?php } ?>
								<?php if(get_field('korobka_peredach_2') != '') {?>
									<li>
										<span>Коробка передач</span>
										<span><?php the_field('korobka_peredach_2'); ?></span>
									</li>
								<?php } ?>
								<?php if(get_field('obyom_dvigatelya_2') != '') {?>
									<li>
										<span>Объем двигателя</span>
										<span><?php the_field('obyom_dvigatelya_2'); ?></span>
									</li>
								<?php } ?>
								<?php if(get_field('privod_2') != '') {?>
									<li>
										<span>Привод</span>
										<span><?php the_field('privod_2'); ?></span>
									</li>
								<?php } ?>
								<?php if(get_field('probeg_2') != '') {?>
									<li>
										<span>Пробег</span>
										<span><?php the_field('probeg_2'); ?></span>
									</li>
								<?php } ?>
								<?php if(get_field('god_vypuska_2') != '') {?>
									<li>
										<span>Год выпуска</span>
										<span><?php the_field('god_vypuska_2'); ?></span>
									</li>
								<?php } ?>
							</ul>
							<div class="case__text">
								<?php the_content(); ?>
							</div>
						</div>
						<div class="case__gallery">
							<div class="case__grid" data-gallery>
								<?php foreach(acf_photo_gallery('galereya_2', get_the_id()) as $value){ ?>
									<a aria-label="Фото Кейса" href="<?php echo $value['full_image_url']; ?>" class="case__image _hover-brightness">
										<img alt="<?php the_title(); ?>" src="<?php echo $value['full_image_url']; ?>" class="gallery__preview">
									</a>
								<?php } ?>
							</div>
						</div>
					</div>
				</div>
			</section>

			<?php get_template_part( 'components/services' ); ?>
			
			<?php get_template_part( 'components/banner-with-form' ); ?>
		</main>
		
<?php
	get_footer();
?>
