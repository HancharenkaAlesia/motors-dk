<?php if(get_field('article_img') != '' && get_field('article_text') != '') {?>
	<section class="auto-page__article service-article">
		<div class="service-article__container">
			<h2 class="service-article__title h2"><?php the_field('article_title'); ?></h2>
			<div class="service-article__preview">
				<img src="<?php the_field('article_img'); ?>" alt="Image">
			</div>
			<article class="service-article__article">
				<?php the_field('article_text'); ?>
			</article>
		</div>
	</section>
<?php } ?>