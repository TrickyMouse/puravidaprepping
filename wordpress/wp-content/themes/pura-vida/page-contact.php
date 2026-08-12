<?php
/**
 * Template Name: Contact
 *
 * Edit intro copy in Pages → Contact Us (title, excerpt, content).
 * Edit WhatsApp / email / location in Appearance → Customize → Pura Vida Content.
 *
 * @package Pura_Vida
 */

get_header();

$email = pura_vida_get_option( 'email' );
?>

<main id="main">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<header class="page-hero">
			<div class="wrap reveal">
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<section class="section">
			<div class="wrap contact-grid">
				<div class="reveal">
					<?php if ( get_the_content() ) : ?>
						<div class="entry-content" style="margin-bottom: 1.5rem;">
							<?php the_content(); ?>
						</div>
					<?php endif; ?>
					<?php pura_vida_contact_list(); ?>
					<div class="button-row" style="margin-top: 1.75rem;">
						<a class="button" href="<?php echo esc_url( home_url( '/energy-freedom/' ) ); ?>"><?php esc_html_e( 'Review Energy Freedom', 'pura-vida' ); ?></a>
					</div>
				</div>

				<form class="contact-form reveal" action="<?php echo esc_url( 'mailto:' . $email ); ?>" method="get" enctype="text/plain">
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
	<?php endwhile; ?>
</main>

<?php
get_footer();
