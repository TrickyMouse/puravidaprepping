<?php
/**
 * Archive template.
 *
 * @package Pura_Vida
 */

get_header();
?>

<main id="main">
	<header class="page-hero">
		<div class="wrap reveal">
			<span class="section__eyebrow"><?php esc_html_e( 'Browse', 'pura-vida' ); ?></span>
			<h1><?php the_archive_title(); ?></h1>
			<?php the_archive_description( '<p>', '</p>' ); ?>
		</div>
	</header>

	<section class="content-area">
		<div class="wrap post-list">
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : ?>
					<?php the_post(); ?>
					<a class="post-row reveal" href="<?php the_permalink(); ?>">
						<div>
							<h2><?php the_title(); ?></h2>
							<?php the_excerpt(); ?>
						</div>
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					</a>
				<?php endwhile; ?>
				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'Nothing found in this category yet.', 'pura-vida' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
