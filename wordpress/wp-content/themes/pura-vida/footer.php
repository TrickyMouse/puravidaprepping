<?php
/**
 * Footer template.
 *
 * @package Pura_Vida
 */
?>
<footer class="site-footer">
	<div class="wrap">
		<div class="footer-grid">
			<div>
				<div class="footer-brand"><?php bloginfo( 'name' ); ?></div>
				<p><?php esc_html_e( 'Jungle-tested sustainable energy for Costa Rica — off-grid, on-grid, and everything between.', 'pura-vida' ); ?></p>
			</div>
			<div class="footer-col">
				<h3><?php esc_html_e( 'Explore', 'pura-vida' ); ?></h3>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'fallback_cb'    => false,
						'depth'          => 1,
					)
				);
				?>
			</div>
			<div class="footer-col">
				<h3><?php esc_html_e( 'Connect', 'pura-vida' ); ?></h3>
				<ul>
					<?php if ( pura_vida_get_option( 'whatsapp_url' ) && pura_vida_get_option( 'whatsapp' ) ) : ?>
						<li><a href="<?php echo esc_url( pura_vida_get_option( 'whatsapp_url' ) ); ?>">WhatsApp <?php echo esc_html( pura_vida_get_option( 'whatsapp' ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( pura_vida_get_option( 'email' ) ) : ?>
						<li><a href="<?php echo esc_url( 'mailto:' . pura_vida_get_option( 'email' ) ); ?>"><?php echo esc_html( pura_vida_get_option( 'email' ) ); ?></a></li>
					<?php endif; ?>
					<li><a href="https://www.instagram.com/puravidaprepping/" target="_blank" rel="noopener">Instagram</a></li>
					<li><a href="https://www.facebook.com/puravidaprepping" target="_blank" rel="noopener">Facebook</a></li>
				</ul>
			</div>
		</div>
		<div class="footer-bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
			<span><?php echo esc_html( pura_vida_get_option( 'location' ) ?: __( 'Tinamaste, Pérez Zeledón, Costa Rica', 'pura-vida' ) ); ?></span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
