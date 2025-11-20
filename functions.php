<?php
/**
 * red and black functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package red_and_black
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function red_and_black_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on red and black, use a find and replace
		* to change 'red-and-black' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'red-and-black', get_template_directory() . '/languages' );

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
			'menu-1' => esc_html__( 'Primary', 'red-and-black' ),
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

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'red_and_black_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'red_and_black_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function red_and_black_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'red_and_black_content_width', 640 );
}
add_action( 'after_setup_theme', 'red_and_black_content_width', 0 );



/**
 * Enqueue scripts and styles.
 */
function red_and_black_scripts() {
	wp_enqueue_style( 'red-and-black-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'red-and-black-style', 'rtl', 'replace' );

	wp_enqueue_script( 'red-and-black-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'red_and_black_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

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

// Register navigation menus
function red_and_black_register_menus() {
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'red-and-black' ),
    ) );
}
add_action( 'init', 'red_and_black_register_menus' );


// Add category support to images (attachments)
function add_categories_to_attachments() {
    register_taxonomy_for_object_type('category', 'attachment');
}
add_action('init', 'add_categories_to_attachments');



// =============================================
// 1. Register "Team Member" Custom Post Type
// =============================================
function register_team_member_cpt() {

    $labels = array(
        'name'               => 'Team Members',
        'singular_name'      => 'Team Member',
        'menu_name'          => 'Team',
        'add_new'            => 'Add New Member',
        'add_new_item'       => 'Add New Team Member',
        'edit_item'          => 'Edit Team Member',
        'new_item'           => 'New Team Member',
        'view_item'          => 'View Team Member',
        'all_items'          => 'All Team Members',
		'not_found'             => 'No team members found.',
        'not_found_in_trash'    => 'No team members found in Trash.',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => false,        // we don't need single pages or archives
        'show_ui'            => true,
        'show_in_menu'       => true,
        'show_in_rest'       => true,        // works with Gutenberg
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-groups',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        // 'title'   → Name
        // 'editor'  → Full bio
        // 'excerpt' → Short bio (optional)
        // 'thumbnail' → Photo
    );

    register_post_type( 'team_member', $args );
}
add_action( 'init', 'register_team_member_cpt' );


// =============================================
// 2. Add simple "Position" field (using ACF – free version)
// =============================================
if ( function_exists( 'acf_add_local_field_group' ) ) {

    acf_add_local_field_group( array(
        'key'    => 'team_member_position',
        'title'  => 'Team Member Info',
        'fields' => array(
            array(
                'key'   => 'field_position_title',
                'label' => 'Job Title / Position',
                'name'  => 'position',
                'type'  => 'text',
                'required' => true,
                'placeholder' => 'e.g. Senior Developer, Creative Director',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'team_member',
                ),
            ),
        ),
    ) );
}