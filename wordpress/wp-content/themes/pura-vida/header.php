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
<!--
THESIS: Power for hill builds is specified like a construction sheet, not sold as solar vibe.
OWN-WORLD: Blueprint paper #E6E1D6, graphite ink, canopy green, orange stamp CTA; hairline rules, title blocks, elevation drawings; Bricolage + Atkinson.
STORY: Visitor sees a jungle-ready home specified, believes Pura Vida can size it, goes to Energy Freedom.
FIRST VIEWPORT: Full-bleed casa elevation field; double-ruled title plate top-right with canopy-green brand + orange Energy Freedom stamp only.
FORM: Construction Elevation Sheets (grounded #4); seed d5afe8bb; Comp A elevation-field.
FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, and DESIGN.md
-->

<a class="screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'pura-vida' ); ?></a>

<header class="site-header">
	<div class="wrap site-header__inner">
		<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img class="site-brand__mark" src="<?php echo esc_url( pura_vida_img( 'logo.png' ) ); ?>" alt="" width="28" height="28">
			<span class="site-brand__name"><?php bloginfo( 'name' ); ?></span>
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
