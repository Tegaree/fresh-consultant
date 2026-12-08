<?php
/**
 * Fresh Consultant Theme - functions & setup
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Blok akses langsung
}

/**
 * 1. Setup dasar tema
 */
function fresh_theme_setup() {
    // Title tag dinamis di <head>
    add_theme_support( 'title-tag' );

    // Thumbnail / featured image (dipakai kartu pelatihan)
    add_theme_support( 'post-thumbnails' );

    // HTML5 markup
    add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

    // Logo kustom (admin bisa ganti logo lewat Customizer)
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    register_nav_menus( array(
        'primary' => __( 'Menu Utama (Header)', 'fresh-consultant' ),
        'footer'  => __( 'Menu Footer (Navigasi)', 'fresh-consultant' ),
    ) );
}
add_action( 'after_setup_theme', 'fresh_theme_setup' );

/**
 * 2. Enqueue styles & scripts
 */
function fresh_theme_scripts() {
    // Font Google - Plus Jakarta Sans
    wp_enqueue_style(
        'fresh-fonts',
        'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
        array(),
        null
    );

    // Style utama (style.css)
    wp_enqueue_style(
        'fresh-main',
        get_stylesheet_uri(),
        array( 'fresh-fonts' ),
        '1.0.0'
    );

    // JS utama
    wp_enqueue_script(
        'fresh-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        '1.0.0',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'fresh_theme_scripts' );

/**
 * 3. Register CPT & Taksonomi Pelatihan
 *    File terpisah agar rapi - dibuat di Tahap 3
 */
require get_template_directory() . '/inc/cpt-pelatihan.php';
