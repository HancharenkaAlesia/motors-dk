<?php
	add_action('wp_enqueue_scripts', 'auto_scripts');


	function auto_scripts() {
		wp_enqueue_style('auto-style', get_stylesheet_uri());
		wp_enqueue_style( 'auto-main-style', get_template_directory_uri() . '/assets/css/style.min.css' );

		wp_enqueue_script('auto-scripts', get_template_directory_uri() . '/assets/js/app.js', array(), null, true);
	}	

	add_theme_support( 'menus' );
	add_theme_support( 'post-thumbnails' );

	add_action( 'init', 'register_post_types' );
	function register_post_types(){
		$args = [
			'labels' => [
					'name'               => 'Автомобиль', // основное название для типа записи
					'singular_name'      => 'Автомобиль', // название для одной записи этого типа
					'add_new'            => 'Добавить автомобиль', // для добавления новой записи
					'add_new_item'       => 'Добавление автомобиля', // заголовка у вновь создаваемой записи в админ-панели.
					'edit_item'          => 'Редактирование автомобиля', // для редактирования типа записи
					'new_item'           => 'Новый автомобиль', // текст новой записи
					'view_item'          => 'Смотреть автомобиль', // для просмотра записи этого типа.
					'search_items'       => 'Искать автомобиль', // для поиска по этим типам записи
					'not_found'          => 'Не найдено', // если в результате поиска ничего не было найдено
					'not_found_in_trash' => 'Не найдено в корзине', // если не было найдено в корзине
					'menu_name'          => 'Автомобили', // название меню
			],
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'query_var'          => true,
			'rewrite'            => true,
			'capability_type'    => 'post',
			'has_archive'        => false,
			'hierarchical'       => false,
			'menu_position'      => 4,
			'taxonomies'          => array('post_tag'),
			'supports' => [ 'title', 'editor']
		];
		register_post_type( 'auto', $args );
	}

	add_action( 'init', 'register_post_types_2' );
	function register_post_types_2(){
		$args = [
			'labels' => [
					'name'               => 'Статья', // основное название для типа записи
					'singular_name'      => 'Статья', // название для одной записи этого типа
					'add_new'            => 'Добавить статью', // для добавления новой записи
					'add_new_item'       => 'Добавление статьи', // заголовка у вновь создаваемой записи в админ-панели.
					'edit_item'          => 'Редактирование статьи', // для редактирования типа записи
					'new_item'           => 'Новая статья', // текст новой записи
					'view_item'          => 'Смотреть статью', // для просмотра записи этого типа.
					'search_items'       => 'Искать статью', // для поиска по этим типам записи
					'not_found'          => 'Не найдено', // если в результате поиска ничего не было найдено
					'not_found_in_trash' => 'Не найдено в корзине', // если не было найдено в корзине
					'menu_name'          => 'Блог', // название меню
			],
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'query_var'          => true,
			'rewrite'            => true,
			'capability_type'    => 'post',
			'has_archive'        => false,
			'hierarchical'       => false,
			'menu_position'      => 4,
			'supports' => [ 'title', 'editor', 'thumbnail']
		];
		register_post_type( 'articles', $args );
	}