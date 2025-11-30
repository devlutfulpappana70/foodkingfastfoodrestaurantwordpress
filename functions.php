<?php
/**
 * foodking functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package foodking
 */

if ( ! defined( '_FOODKING_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define('_FOODKING_VERSION', time());
}
define('FOODKING_THEME_URI', get_template_directory_uri());
define('FOODKING_THEME_DIR', get_template_directory());
define('FOODKING_CSS', get_template_directory_uri() . '/assets/css/');
define('FOODKING_JS', get_template_directory_uri() . '/assets/js/');
/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function foodking_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on foodking, use a find and replace
		* to change 'foodking' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'foodking', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'primary-menu' => esc_html__( 'Primary Menu', 'foodking' ),
			'footer-menu1' => esc_html__( 'Quick Links Footer Menu', 'foodking' ),
			'footer-menu2' => esc_html__( 'My Account Footer Menu', 'foodking' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	remove_theme_support( 'widgets-block-editor' );
}
add_action( 'after_setup_theme', 'foodking_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function foodking_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'foodking_content_width', 640 );
}
add_action( 'after_setup_theme', 'foodking_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function foodking_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'foodking' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'foodking' ),
			'before_widget' => '<div id="%1$s" class="single-sidebar-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="wid-title">',
			'after_title'   => '</h4>',
		)
	);
	// Shop Sidebar
	if ( class_exists( 'WooCommerce' ) ) {
		register_sidebar( array( 
			'name'          => esc_html__( 'Shop Sidebar', 'foodking' ),
			'id'            => 'shop',
			'description'   => esc_html__( 'Add widgets here.', 'foodking' ),
			'before_widget' => '<div id="%1$s" class="single-sidebar-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="wid-title">',
			'after_title'   => '</h4>',
		) );
	}
}
add_action( 'widgets_init', 'foodking_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function foodking_scripts() {
	wp_enqueue_style( 'foodking-style', get_stylesheet_uri(), array(), _FOODKING_VERSION );

	wp_enqueue_style( 'bootstrap',			   FOODKING_CSS .'bootstrap.min.css', array(), _FOODKING_VERSION );
	wp_enqueue_style( 'font-awesome-all',	   FOODKING_CSS .'font-awesome-all.css', array(), _FOODKING_VERSION );
	wp_enqueue_style( 'animate',			   FOODKING_CSS .'animate.css', array(), _FOODKING_VERSION );
	wp_enqueue_style( 'magnific-popup',		   FOODKING_CSS .'magnific-popup.css', array(), _FOODKING_VERSION );
	wp_enqueue_style( 'swiper-bundle',		   FOODKING_CSS .'swiper-bundle.min.css', array(), _FOODKING_VERSION );
	wp_enqueue_style( 'nice-select',		   FOODKING_CSS .'nice-select.css', array(), _FOODKING_VERSION );
	wp_enqueue_style( 'foodking-woocommerce',  FOODKING_CSS .'foodking-woocommerce.css', array(), _FOODKING_VERSION );
	wp_enqueue_style( 'foodking-main', 	       FOODKING_CSS .'foodking-main.css', array(), _FOODKING_VERSION );
	wp_enqueue_style( 'foodking-blog', 		   FOODKING_CSS .'foodking-blog.css', array(), _FOODKING_VERSION );

	// Register All JS
	wp_enqueue_script( 'viewport-jquery',	  	FOODKING_JS .'viewport.jquery.js', array('jquery'), _FOODKING_VERSION, true);
	wp_enqueue_script( 'bootstrap-bundle',	  	FOODKING_JS .'bootstrap.bundle.min.js', array('jquery'), _FOODKING_VERSION, true);
	wp_enqueue_script( 'jquery-nice-select',  	FOODKING_JS .'jquery.nice-select.min.js', array('jquery'), _FOODKING_VERSION, true);
	wp_enqueue_script( 'jquery-waypoints', 	  	FOODKING_JS .'jquery.waypoints.js', array('jquery'), _FOODKING_VERSION, true);
	wp_enqueue_script( 'jquery-counterup', 	  	FOODKING_JS .'jquery.counterup.min.js', array('jquery'), _FOODKING_VERSION, true);
	wp_enqueue_script( 'swiper-bundle',		  	FOODKING_JS .'swiper-bundle.min.js', array('jquery'), _FOODKING_VERSION, true);
	wp_enqueue_script( 'magnific-popup',		FOODKING_JS .'magnific-popup.min.js', array('jquery'), _FOODKING_VERSION, true);
	wp_enqueue_script( 'animation', 			FOODKING_JS .'animation.js', array('jquery'), _FOODKING_VERSION, true);
	wp_enqueue_script( 'wow', 					FOODKING_JS .'wow.min.js', array('jquery'), _FOODKING_VERSION, true);
	wp_enqueue_script( 'ajaxchimp', 			FOODKING_JS .'ajaxchimp.min.js', array('jquery'), _FOODKING_VERSION, true);
	wp_enqueue_script( 'foodking-main',     	FOODKING_JS .'foodking-main.js', array('jquery'), _FOODKING_VERSION, true);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'foodking_scripts' );

// Excerpt more text
if ( ! function_exists( 'foodking_excerpt_more' ) ) :
	function foodking_excerpt_more( $more ) {
		return ' ';
	}
endif;
add_filter('excerpt_more', 'foodking_excerpt_more');

// Google Fonts
if ( ! function_exists( 'foodking_fonts' ) ) {
	function foodking_fonts() {
		wp_enqueue_style( 'foodking-oswald', "//fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap", '', '1.0.0', 'screen' );
	}
}
add_action( 'wp_enqueue_scripts', 'foodking_fonts' );

// If page edited by elementor
if ( ! function_exists( 'foodking_is_elementor' ) ) :
	function foodking_is_elementor(){
		if ( function_exists( 'elementor_load_plugin_textdomain' ) ):
			global $post;
			if( $post != '' ):
				return \Elementor\Plugin::$instance->documents->get($post->ID)->is_built_with_elementor();
			endif;
		endif;
	}
endif;

// Load WooCommerce compatibility file.
if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
}

// Header content
require FOODKING_THEME_DIR. '/template-parts/header/header-content.php';

// Footer content
require FOODKING_THEME_DIR. '/template-parts/footer/footer-content.php';

// Social link
require FOODKING_THEME_DIR. '/inc/social-links.php';

// Custom Style for Changing Color
require FOODKING_THEME_DIR. '/inc/custom-style.php';

// Custom Style for Social Media Share
require FOODKING_THEME_DIR. '/inc/social_media_share.php';

// Navigation Walker
require_once get_template_directory() . '/inc/class-wp-bootstrap-navwalker.php';

// Functions which enhance the theme by hooking into WordPress.
require get_template_directory() . '/inc/template-functions.php';

// Custom Breadcrumb for this theme.
require get_template_directory() . '/inc/breadcrumb.php';

// Recommended Plugins
require get_template_directory() . '/lib/recommended-plugin.php';

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}