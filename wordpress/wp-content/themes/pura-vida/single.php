<?php
/**
 * Single post template.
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
				<span class="section__eyebrow"><?php echo esc_html( get_the_date() ); ?></span>
				<h1><?php the_title(); ?></h1>
			</div>
		</header>
		<article class="content-area">
			<div class="wrap entry-content reveal">
				<?php
				if ( has_post_thumbnail() ) {
					the_post_thumbnail( 'large' );
				}
				the_content();
				?>
			</div>
		</article>
	<?php endwhile; ?>
</main>

<?php
get_footer();
