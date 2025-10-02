<?php if(get_field('seo_title') != '' && get_field('seo_article') != '') {?>
	<section class="main-page__seo seo">
		<div class="seo__container">
			<div class="seo__title"><?php the_field('seo_title'); ?></div>
			<article class="seo__article">
				<div class="seo__visible">
					<?php the_field('seo_article'); ?>
				</div>
				<div class="seo__hidden">
					<?php the_field('seo_article_hidden'); ?>
				</div>
				<button class="seo__btn btn _hover-brightness">Читать статью</button>
			</article>
		</div>
	</section>
<?php } ?>