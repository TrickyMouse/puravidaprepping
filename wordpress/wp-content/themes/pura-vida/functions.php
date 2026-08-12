<?php
/**
 * Pura Vida theme functions.
 *
 * @package Pura_Vida
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PURA_VIDA_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function pura_vida_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 80,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'woocommerce' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'pura-vida' ),
			'footer'  => __( 'Footer Menu', 'pura-vida' ),
		)
	);

	add_image_size( 'pura-vida-hero', 1920, 1080, true );
	add_image_size( 'pura-vida-card', 800, 600, true );
}
add_action( 'after_setup_theme', 'pura_vida_setup' );

/**
 * Enqueue scripts and styles.
 */
function pura_vida_assets() {
	wp_enqueue_style(
		'pura-vida-fonts',
		'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'pura-vida-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'pura-vida-fonts' ),
		PURA_VIDA_VERSION
	);

	wp_enqueue_script(
		'pura-vida-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		PURA_VIDA_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'pura_vida_assets' );

/**
 * Theme image helper.
 *
 * @param string $filename Image file name in assets/images.
 * @return string
 */
function pura_vida_img( $filename ) {
	return get_template_directory_uri() . '/assets/images/' . ltrim( $filename, '/' );
}

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function pura_vida_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'is-front';
	}
	return $classes;
}
add_filter( 'body_class', 'pura_vida_body_classes' );

/**
 * Excerpt length.
 *
 * @param int $length Length.
 * @return int
 */
function pura_vida_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'pura_vida_excerpt_length' );

/**
 * Excerpt more.
 *
 * @return string
 */
function pura_vida_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'pura_vida_excerpt_more' );

/**
 * Fallback menu when no menu is assigned.
 */
function pura_vida_fallback_menu() {
	$items = array(
		home_url( '/' )                => __( 'Home', 'pura-vida' ),
		home_url( '/about/' )          => __( 'About', 'pura-vida' ),
		home_url( '/energy-freedom/' ) => __( 'Energy Freedom', 'pura-vida' ),
		home_url( '/contact-us/' )     => __( 'Contact', 'pura-vida' ),
		home_url( '/testimonials/' )   => __( 'Testimonials', 'pura-vida' ),
	);
	echo '<ul>';
	foreach ( $items as $url => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}
