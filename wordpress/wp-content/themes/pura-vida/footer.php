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
				<p><?php esc_html_e( 'Making sustainable energy accessible in Costa Rica — off-grid, on-grid, and everything between.', 'pura-vida' ); ?></p>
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
					<li><a href="https://wa.me/50660428538">WhatsApp +506 6042 8538</a></li>
					<li><a href="mailto:energy@puravidaprepping.com">energy@puravidaprepping.com</a></li>
					<li><a href="https://www.instagram.com/puravidaprepping/" target="_blank" rel="noopener">Instagram</a></li>
					<li><a href="https://www.facebook.com/puravidaprepping" target="_blank" rel="noopener">Facebook</a></li>
				</ul>
			</div>
		</div>
		<div class="footer-bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
			<span><?php esc_html_e( 'Tinamaste, Pérez Zeledón, Costa Rica', 'pura-vida' ); ?></span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
