<?php
/**
 * Pura Vida theme functions.
 *
 * @package Pura_Vida
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PURA_VIDA_VERSION', '2.3.2' );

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
}
add_action( 'after_setup_theme', 'pura_vida_setup' );

function pura_vida_assets() {
	wp_enqueue_style(
		'pura-vida-fonts',
		'https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:ital,wght@0,400;0,700;1,400&family=Barlow+Condensed:wght@600;700;800&family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&display=swap',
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

function pura_vida_img( $filename ) {
	return get_template_directory_uri() . '/assets/images/' . ltrim( $filename, '/' );
}

function pura_vida_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'is-front';
	}
	return $classes;
}
add_filter( 'body_class', 'pura_vida_body_classes' );

function pura_vida_excerpt_length() {
	return 24;
}
add_filter( 'excerpt_length', 'pura_vida_excerpt_length' );

function pura_vida_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'pura_vida_excerpt_more' );

function pura_vida_fallback_menu() {
	$items = array(
		home_url( '/' )                => __( 'Home', 'pura-vida' ),
		home_url( '/about/' )          => __( 'About', 'pura-vida' ),
		home_url( '/solar-startup-kit/' ) => __( 'Energy Freedom', 'pura-vida' ),
		home_url( '/contact-us/' )     => __( 'Contact', 'pura-vida' ),
		home_url( '/testimonials/' )   => __( 'Testimonials', 'pura-vida' ),
	);
	echo '<ul>';
	foreach ( $items as $url => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}
