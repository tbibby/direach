<?php
/**
 * Direach functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Direach
 */

if ( ! function_exists( 'direach_setup' ) ) :
/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function direach_setup() {
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on Direach, use a find and replace
	 * to change 'direach' to the name of your theme in all the template files.
	 */
	load_theme_textdomain( 'direach', get_template_directory() . '/languages' );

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
	register_nav_menus( array(
		'primary' => esc_html__( 'Primary', 'direach' ),
	) );

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
	) );

	// Set up the WordPress core custom background feature.
	add_theme_support( 'custom-background', apply_filters( 'direach_custom_background_args', array(
		'default-color' => 'ffffff',
		'default-image' => '',
	) ) );
}
endif;
add_action( 'after_setup_theme', 'direach_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function direach_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'direach_content_width', 640 );
}
add_action( 'after_setup_theme', 'direach_content_width', 0 );

/* make sure our menu shows a home link */

function direach_page_menu_args( $args ) {
        if ( ! isset( $args['show_home'] ) )
                $args['show_home'] = true;
        return $args;
}
add_filter( 'wp_page_menu_args', 'direach_page_menu_args' );

/**
 * Register our two front page sidebars.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function direach_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'First Front Page Widget Area', 'direach' ),
		'id'            => 'sidebar-2',
		'description'   => esc_html__( 'Appears on the front page only', 'direach' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
	register_sidebar( array(
                'name'          => esc_html__( 'Second Front Page Widget Area', 'direach' ),
                'id'            => 'sidebar-3',
                'description'   => esc_html__( 'Appears on the front page only', 'direach' ),
                'before_widget' => '<section id="%1$s" class="widget %2$s">',
                'after_widget'  => '</section>',
                'before_title'  => '<h3 class="widget-title">',
                'after_title'   => '</h3>',
        ) );

}
add_action( 'widgets_init', 'direach_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function direach_scripts() {
	// Use the theme's version number on stylesheet URLs, so that browsers and caches
	// pick up new CSS when the theme is updated.
	$direach_version = wp_get_theme( get_template() )->get( 'Version' );

	// load the normalise stylesheet first
	wp_enqueue_style( 'normalise', get_template_directory_uri() . '/normalise.css', array(), $direach_version );
	// The Atkinson Hyperlegible fonts are declared in theme.json, and WordPress prints
	// their @font-face rules itself, on the site and in the editor.
	wp_enqueue_style( 'direach-style', get_stylesheet_uri(), array( 'normalise' ), $direach_version );
//remove javascript
	//wp_enqueue_script( 'direach-navigation', get_template_directory_uri() . '/js/navigation.js', array(), '20151215', true );

	//wp_enqueue_script( 'direach-skip-link-focus-fix', get_template_directory_uri() . '/js/skip-link-focus-fix.js', array(), '20151215', true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'direach_scripts' );

/**
 * Preload the body text font, so text appears in Atkinson Hyperlegible straight away
 * rather than briefly showing a fallback font first.
 */
function direach_preload_fonts() {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_template_directory_uri() . '/fonts/atkinson-hyperlegible-next-normal-latin.woff2' )
	);
}
add_action( 'wp_head', 'direach_preload_fonts', 1 );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Custom functions that act independently of the theme templates.
 */
require get_template_directory() . '/inc/extras.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
require get_template_directory() . '/inc/jetpack.php';

/**
 * Registers an editor stylesheet for the theme.
 */
function direach_theme_add_editor_styles() {
	// Apply the editor stylesheet in the block editor as well as the classic editor,
	// so posts look the same while you write them as they do on the site.
	add_theme_support( 'editor-styles' );
	// (the fonts themselves come from theme.json)
	add_editor_style( 'custom-editor-style.css' );
}
add_action( 'after_setup_theme', 'direach_theme_add_editor_styles' );
