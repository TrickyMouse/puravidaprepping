<?php
/**
 * Template Name: Energy Freedom
 *
 * Edit this page in Pages → Energy Freedom (title, excerpt, content).
 *
 * @package Pura_Vida
 */

get_header();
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
		<article class="content-area">
			<div class="wrap entry-content reveal">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>

<?php
get_footer();
