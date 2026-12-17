
<?php
/**
 * Theme functions and definitions.
 *
 * @package FlowYoga
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Set up theme features.
 */
function flow_yoga_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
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

    register_nav_menus(
        array(
            'primary' => __( 'Primary Menu', 'flow-yoga' ),
        )
    );
}
add_action( 'after_setup_theme', 'flow_yoga_setup' );


/**
 * Enqueue theme styles and scripts.
 */
function flow_yoga_enqueue_assets() {
    $theme_version = wp_get_theme()->get( 'Version' );

    wp_enqueue_style(
        'flow-yoga-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=DM+Sans:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'flow-yoga-main',
        get_theme_file_uri( '/assets/css/main.css' ),
        array( 'flow-yoga-fonts' ),
        $theme_version
    );

    wp_enqueue_script(
        'flow-yoga-main',
        get_theme_file_uri( '/assets/js/main.js' ),
        array(),
        $theme_version,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'flow_yoga_enqueue_assets' );
