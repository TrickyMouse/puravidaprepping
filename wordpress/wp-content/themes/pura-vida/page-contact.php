<?php
/**
 * Template Name: Contact
 *
 * @package Pura_Vida
 */

get_header();
?>

<main id="main">
	<header class="page-hero">
		<div class="wrap reveal">
			<span class="section__eyebrow"><?php esc_html_e( 'Contact', 'pura-vida' ); ?></span>
			<h1><?php esc_html_e( 'Let\'s talk energy', 'pura-vida' ); ?></h1>
			<p><?php esc_html_e( 'Questions via WhatsApp, phone, text, or email — we are here for unique homes and projects across Costa Rica.', 'pura-vida' ); ?></p>
		</div>
	</header>

	<section class="section">
		<div class="wrap contact-band" style="align-items: start;">
			<div class="reveal">
				<span class="section__eyebrow"><?php esc_html_e( 'Reach us', 'pura-vida' ); ?></span>
				<div class="contact-list" style="margin-top: 1.5rem;">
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
			</div>

			<form class="contact-form reveal reveal-delay-1" action="mailto:energy@puravidaprepping.com" method="get" enctype="text/plain">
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
