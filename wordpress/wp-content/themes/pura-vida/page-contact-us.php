<?php
/**
 * Slug template: contact-us
 *
 * @package Pura_Vida
 */

get_header();
?>

<main id="main">
	<header class="page-hero">
		<div class="wrap reveal">
			<h1><?php esc_html_e( 'Contact', 'pura-vida' ); ?></h1>
			<p><?php esc_html_e( 'WhatsApp, phone, text, or email — tell us about your hillside home or project.', 'pura-vida' ); ?></p>
		</div>
	</header>

	<section class="section">
		<div class="wrap contact-grid">
			<div class="reveal">
				<div class="contact-list">
					<a href="https://wa.me/50660428538">
						<small><?php esc_html_e( 'WhatsApp', 'pura-vida' ); ?></small>
						+506 6042 8538
					</a>
					<a href="mailto:energy@puravidaprepping.com">
						<small><?php esc_html_e( 'Email', 'pura-vida' ); ?></small>
						energy@puravidaprepping.com
					</a>
					<span>
						<small><?php esc_html_e( 'Location', 'pura-vida' ); ?></small>
						Tinamaste, Pérez Zeledón, Costa Rica
					</span>
				</div>
				<div class="button-row" style="margin-top: 1.75rem;">
					<a class="button" href="<?php echo esc_url( home_url( '/solar-startup-kit/' ) ); ?>"><?php esc_html_e( 'Review Energy Freedom', 'pura-vida' ); ?></a>
				</div>
			</div>

			<form class="contact-form reveal" action="mailto:energy@puravidaprepping.com" method="get" enctype="text/plain">
				<label>
					<?php esc_html_e( 'Name', 'pura-vida' ); ?>
					<input type="text" name="subject" required placeholder="<?php esc_attr_e( 'Your name', 'pura-vida' ); ?>">
				</label>
				<label>
					<?php esc_html_e( 'Email', 'pura-vida' ); ?>
					<input type="email" name="email" required placeholder="you@example.com">
				</label>
				<label>
					<?php esc_html_e( 'Message', 'pura-vida' ); ?>
					<textarea name="body" rows="6" required placeholder="<?php esc_attr_e( 'Tell us about your home or project…', 'pura-vida' ); ?>"></textarea>
				</label>
				<button class="button" type="submit"><?php esc_html_e( 'Send message', 'pura-vida' ); ?></button>
			</form>
		</div>
	</section>
</main>

<?php
get_footer();
