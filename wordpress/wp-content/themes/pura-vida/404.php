<?php
/**
 * 404 template.
 *
 * @package Pura_Vida
 */

get_header();
?>

<main id="main">
	<header class="page-hero">
		<div class="wrap">
			<span class="section__eyebrow"><?php esc_html_e( '404', 'pura-vida' ); ?></span>
			<h1><?php esc_html_e( 'Page not found', 'pura-vida' ); ?></h1>
			<p><?php esc_html_e( 'That link does not lead anywhere. Head home or reach out — we are happy to help.', 'pura-vida' ); ?></p>
			<div class="button-row" style="margin-top: 1.5rem;">
				<a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back home', 'pura-vida' ); ?></a>
			</div>
		</div>
	</header>
</main>

<?php
get_footer();
