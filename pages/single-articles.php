<?php
/*
	Template name: Статья
	Template post type: articles
 */
?>

<?php
	get_header();
?>

		<main class="page blog-page">
			<section class="blog-page__breadcrumbs breadcrumbs">
				<div class="breadcrumbs__container">
					<div class="breadcrumbs__wrapper">
						<a href="<?php echo get_home_url(); ?>" class="breadcrumbs__link">Главная</a>
						<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/chevron-right.svg" class="breadcrumbs__arrow" alt="Стрелка вправо">
						<a href="<?php echo get_home_url(); ?>/blog" class="breadcrumbs__link">Блог</a>
						<img src="<?php echo bloginfo('template_url') ?>/assets/img/icons/chevron-right.svg" class="breadcrumbs__arrow" alt="Стрелка вправо">
						<div class="breadcrumbs__current"><?php the_title(); ?></div>
					</div>
				</div>
			</section>
			<section class="blog-page__article blog-article">
				<div class="blog-article__container">
                <h1 class="blog-article__h1 h1"><?php the_title(); ?></h1>
					<div class="blog-article__info">
						<div class="blog-article__item">
							<svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M9.33301 14.6667H11.9997V17.3334H9.33301V14.6667ZM9.33301 20H11.9997V22.6667H9.33301V20ZM14.6663 14.6667H17.333V17.3334H14.6663V14.6667ZM14.6663 20H17.333V22.6667H14.6663V20ZM19.9997 14.6667H22.6663V17.3334H19.9997V14.6667ZM19.9997 20H22.6663V22.6667H19.9997V20Z" fill="#ed0b0e"/>
								<path d="M6.66667 29.3334H25.3333C26.804 29.3334 28 28.1374 28 26.6667V8.00002C28 6.52935 26.804 5.33335 25.3333 5.33335H22.6667V2.66669H20V5.33335H12V2.66669H9.33333V5.33335H6.66667C5.196 5.33335 4 6.52935 4 8.00002V26.6667C4 28.1374 5.196 29.3334 6.66667 29.3334ZM25.3333 10.6667L25.3347 26.6667H6.66667V10.6667H25.3333Z" fill="#ed0b0e"/>
							</svg>
							<div class="blog-article__value"><?php echo get_the_date( 'd.m.Y' ); ?></div>
						</div>
						<div class="blog-article__item">
							<svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M16.0003 29.3334C23.3643 29.3334 29.3337 23.364 29.3337 16C29.3337 8.63602 23.3643 2.66669 16.0003 2.66669C8.63633 2.66669 2.66699 8.63602 2.66699 16C2.66699 23.364 8.63633 29.3334 16.0003 29.3334Z" stroke="#ed0b0e" stroke-width="2" stroke-linejoin="round"/>
								<path d="M16.0049 8V16.0067L21.6576 21.66" stroke="#ed0b0e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
							<div class="blog-article__value"><?php echo mt_rand(5, 10); ?> мин</div>
						</div>
						<div class="blog-article__item">
							<svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M1.33301 15.6C1.33301 15.6 5.73301 5.33331 15.9997 5.33331C26.2663 5.33331 30.6663 15.6 30.6663 15.6C30.6663 15.6 26.2663 25.8666 15.9997 25.8666C5.73301 25.8666 1.33301 15.6 1.33301 15.6Z" stroke="#ed0b0e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M15.9986 20.0005C18.4286 20.0005 20.3986 18.0305 20.3986 15.6005C20.3986 13.1704 18.4286 11.2005 15.9986 11.2005C13.5686 11.2005 11.5986 13.1704 11.5986 15.6005C11.5986 18.0305 13.5686 20.0005 15.9986 20.0005Z" stroke="#ed0b0e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
							<div class="blog-article__value"><?php if(function_exists('the_views')) { the_views(); } ?></div>
						</div>
					</div>

					<div class="blog-article__contents contents-article">
						<div class="contents-post__subtitle">Содержание</div>
						<div class="contents-post__wrapper">

						</div>
					</div>

					<div class="blog-article__body">
						<?php the_content(); ?>
					</div>
				</div>
			</section>
			
			<?php get_template_part( 'components/banner-with-form' ); ?>

			<section class="blog-page__article-rec article-rec">
				<div class="article-rec__container">
					<h2 class="article-rec__title h2">Так же читайте</h2>
					<div class="cases__grid">
						<?php 
							$args = array( 'post_type' => 'articles',
								'post_status' => 'publish',
								'orderby'    => 'rand',
								'exclude' => get_the_ID(),
								'posts_per_page' => 3,
								'paged' => 1,);
							$loop = new WP_Query( $args );
							while( $loop->have_posts() ) :
							$loop->the_post(); ?>
							<div class="cases__item _hover-brightness">
								<div class="cases__img">
									<?php the_post_thumbnail();?>
								</div>
								<div class="cases__info">
									<div class="cases__name"><?php the_title(); ?></div>
									<a aria-label="Читать статью" href="<?php the_permalink(); ?>" class="cases__link">
										<span>Подробнее</span>
										<svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path fill-rule="evenodd" clip-rule="evenodd" d="M4.87167 4L1.66667 1.06595L2.32805 0.333333L6.33333 4L2.32805 7.66667L1.66667 6.93405L4.87167 4Z" fill="#ED0B0E" />
										</svg>
									</a>
								</div>
							</div>
						<?php endwhile; wp_reset_postdata(); ?>
					</div>
				</div>
			</section>
		</main>

		<script>
			addEventListener("DOMContentLoaded", () => {
				let articleTitles = document.querySelectorAll('.blog-article__body h2');
				let toc = document.querySelector('.contents-post__wrapper');
				let i = 1;

				articleTitles.forEach(title => {
						title.id = `title-${i}`;
						let articleTitle = `<div class="contents-post__item" id=${i}><a href="#title-${i}">${i}. ${title.textContent}</a></div>`;

						toc.insertAdjacentHTML('beforeend', articleTitle);
						i++;
					});
				});
		</script>
		
<?php
	get_footer();
?>