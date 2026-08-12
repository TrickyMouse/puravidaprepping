<?php
/**
 * Pura Vida theme functions.
 *
 * @package Pura_Vida
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PURA_VIDA_VERSION', '2.2.0' );

function pura_vida_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_post_type_support( 'page', 'excerpt' );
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
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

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

/**
 * Theme setting with defaults.
 *
 * @param string $key Setting key.
 * @return string
 */
function pura_vida_get_option( $key ) {
	$defaults = array(
		'hero_title'   => "Pura Vida\nPrepping",
		'stamp_url'    => home_url( '/energy-freedom/' ),
		'whatsapp'     => '+506 6042 8538',
		'whatsapp_url' => 'https://wa.me/50660428538',
		'email'        => 'energy@puravidaprepping.com',
		'location'     => 'Tinamaste, Pérez Zeledón, Costa Rica',
	);
	$value = get_theme_mod( 'pura_vida_' . $key, $defaults[ $key ] ?? '' );
	return is_string( $value ) ? $value : '';
}

function pura_vida_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'pura_vida_content',
		array(
			'title'    => __( 'Pura Vida Content', 'pura-vida' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'hero_title'   => array(
			'label' => __( 'Home hero title (use line break between words)', 'pura-vida' ),
			'type'  => 'textarea',
		),
		'stamp_url'    => array(
			'label' => __( 'Energy Freedom stamp URL', 'pura-vida' ),
			'type'  => 'url',
		),
		'whatsapp'     => array(
			'label' => __( 'WhatsApp display number', 'pura-vida' ),
			'type'  => 'text',
		),
		'whatsapp_url' => array(
			'label' => __( 'WhatsApp link', 'pura-vida' ),
			'type'  => 'url',
		),
		'email'        => array(
			'label' => __( 'Email', 'pura-vida' ),
			'type'  => 'email',
		),
		'location'     => array(
			'label' => __( 'Location', 'pura-vida' ),
			'type'  => 'text',
		),
	);

	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			'pura_vida_' . $key,
			array(
				'default'           => pura_vida_get_option( $key ),
				'sanitize_callback' => 'url' === $field['type'] ? 'esc_url_raw' : ( 'email' === $field['type'] ? 'sanitize_email' : 'sanitize_textarea_field' ),
			)
		);
		$wp_customize->add_control(
			'pura_vida_' . $key,
			array(
				'label'   => $field['label'],
				'section' => 'pura_vida_content',
				'type'    => $field['type'],
			)
		);
	}
}
add_action( 'customize_register', 'pura_vida_customize_register' );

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

/**
 * Render contact details from Customizer.
 */
function pura_vida_contact_list() {
	$whatsapp     = pura_vida_get_option( 'whatsapp' );
	$whatsapp_url = pura_vida_get_option( 'whatsapp_url' );
	$email        = pura_vida_get_option( 'email' );
	$location     = pura_vida_get_option( 'location' );
	?>
	<div class="contact-list">
		<?php if ( $whatsapp && $whatsapp_url ) : ?>
			<a href="<?php echo esc_url( $whatsapp_url ); ?>">
				<small><?php esc_html_e( 'WhatsApp', 'pura-vida' ); ?></small>
				<?php echo esc_html( $whatsapp ); ?>
			</a>
		<?php endif; ?>
		<?php if ( $email ) : ?>
			<a href="<?php echo esc_url( 'mailto:' . $email ); ?>">
				<small><?php esc_html_e( 'Email', 'pura-vida' ); ?></small>
				<?php echo esc_html( $email ); ?>
			</a>
		<?php endif; ?>
		<?php if ( $location ) : ?>
			<span>
				<small><?php esc_html_e( 'Location', 'pura-vida' ); ?></small>
				<?php echo esc_html( $location ); ?>
			</span>
		<?php endif; ?>
	</div>
	<?php
}

function pura_vida_contact_shortcode() {
	ob_start();
	pura_vida_contact_list();
	return ob_get_clean();
}
add_shortcode( 'pura_vida_contact', 'pura_vida_contact_shortcode' );
