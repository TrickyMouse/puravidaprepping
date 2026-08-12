<?php
/**
 * Header template.
 *
 * @package Pura_Vida
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'pura-vida' ); ?></a>

<header class="site-header">
	<div class="wrap site-header__inner">
		<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img class="site-brand__mark" src="<?php echo esc_url( pura_vida_img( 'logo.png' ) ); ?>" alt="" width="40" height="40">
			<span class="site-brand__text">
				<span class="site-brand__name"><?php bloginfo( 'name' ); ?></span>
				<span class="site-brand__tag"><?php esc_html_e( 'Alternative Energy', 'pura-vida' ); ?></span>
			</span>
		</a>

		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="<?php esc_attr_e( 'Menu', 'pura-vida' ); ?>">
			<span></span>
			<span></span>
			<span></span>
		</button>

		<nav id="primary-nav" class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'pura-vida' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'pura_vida_fallback_menu',
				)
			);
			?>
		</nav>
	</div>
</header>
