<?php
	function get_breadcrumb() {
		echo '<ol class="breadcrumb"><li><a href="'.home_url().'" rel="nofollow">Home</a></li><li class="active">';
		if (is_category() || is_single()) {
			the_category(' &bull; ');
				if (is_single()) {
					the_title();
				}
		} elseif (is_page()) {
			echo the_title();
		} elseif (is_search()) {
			echo the_search_query();
		}
		echo "</li></ol>";
	}

	
	// register_sidebar( array(
		// 'name' => 'Footer Links',
		// 'id' => 'footer-links',
		// 'description' => 'Appears in the footer area',
		// 'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		// 'after_widget' => '</aside>',
		// 'before_title' => '<h3 class="widget-title">',
		// 'after_title' => '</h3>',
	// ) );

	add_theme_support( 'post-thumbnails' );
	add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
			)
		);
	// add_theme_support( 'posts', array( 'home', 'about', 'blog' => array( 'thumbnail' => '{{image-cafe}}' ) ));
	// add_theme_support( 'widgets' , array( 'sidebar-1' => array( 'search', 'categories', 'meta') ));
	// add_theme_support( 'attachments', array( 'image-cafe' => array( 'post_title' => 'Cafe', 'file' => 'assets/images/cafe.jpg' ) ));
	// add_theme_support( 'options', array( 'show_on_front'  => 'page', 'page_on_front' => '{{home}}', 'page_for_posts' => '{{blog}}' ));
	// add_theme_support( 'theme_mods' , array( 'panel_1' => '{{about}}' ));
	// add_theme_support( 'nav_menus', array( 'top' => array( 'name' => 'Top Menu', 'items' => array( 'link_home', 'page_about', 'page_blog' )) ));
	// add_theme_support('custom-background');
	// add_theme_support('custom-header-image');
	// add_theme_support('custom-header-uploads');
	add_theme_support('custom-logo', array(
		'height'      => 100,
		'width'       => 400,
		'flex-height' => true,
		'flex-width'  => true,
		'header-text' => array( 'site-title', 'site-description' ),
	) );
	
	function register_my_menu() {
		register_nav_menus(
			array(
			'header-menu' => __( 'Header Menu' ),
			'footer-menu' => __( 'Footer Menu' )
			)
		);
	}
	add_action( 'init', 'register_my_menu' );

	add_action('wp_enqueue_scripts', 'remove_default_styles');
	function remove_default_styles (){
		// get all styles data
		global $wp_styles,$wp_scripts;
	
		foreach ($wp_scripts->registered as $handle => $data){
			wp_deregister_style($handle);
			wp_dequeue_style($handle);
		}
		// loop over all of the registered scripts
		foreach ($wp_styles->registered as $handle => $data){
			// remove it
			wp_deregister_style($handle);
			wp_dequeue_style($handle);
		}
	}
	
	function wpdocs_theme_name_scripts() {
		wp_enqueue_style('fonts', 'http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic' );
		wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css' );
		wp_enqueue_style('bootstrap', get_template_directory_uri().'/css/bootstrap.css' );
		wp_enqueue_style('style', get_template_directory_uri().'/css/style.css');
		wp_enqueue_style('dark', get_template_directory_uri().'/css/dark.css');
		wp_enqueue_style('font-icons', get_template_directory_uri().'/css/font-icons.css');
		wp_enqueue_style('animate', get_template_directory_uri().'/css/animate.css');
		wp_enqueue_style('magnific-popup', get_template_directory_uri().'/css/magnific-popup.css');
		wp_enqueue_style('responsive', get_template_directory_uri().'/css/responsive.css');
		wp_enqueue_style('carousel-slider-css', site_url().'/wp-content/plugins/carousel-slider/assets/css/style.css');
		
		wp_enqueue_script('jquery', get_template_directory_uri().'/js/jquery.js');
		wp_enqueue_script('plugins', get_template_directory_uri().'/js/plugins.js');
		wp_enqueue_script('google-maps', 'http://maps.googleapis.com/maps/api/js?key=AIzaSyA6Wa7SUHHY6DtYTShJPP8ck7GGBVdYRTM&libraries=places&callback=initAutocomplete');
		wp_enqueue_script('gmaps', get_template_directory_uri().'/js/jquery.gmap.js');
		wp_enqueue_script('custom', get_template_directory_uri().'/js/custom.js',false,false,true);
		wp_enqueue_script('functions', get_template_directory_uri().'/js/functions.js',false,false,true);
	}
	add_action( 'wp_enqueue_scripts', 'wpdocs_theme_name_scripts' );
?>