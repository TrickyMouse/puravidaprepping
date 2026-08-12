<?php
/**
 * Front page — Comp A hero chrome + editable page content.
 *
 * Edit body copy: Pages → Home
 * Edit hero title / stamp URL: Appearance → Customize → Pura Vida Content
 *
 * @package Pura_Vida
 */

get_header();

$hero_title = pura_vida_get_option( 'hero_title' );
$stamp_url  = pura_vida_get_option( 'stamp_url' );
$title_html = nl2br( esc_html( $hero_title ) );
?>

<main id="main">
	<section class="sheet-hero" aria-label="<?php esc_attr_e( 'Project sheet', 'pura-vida' ); ?>">
		<div class="sheet-hero__field" aria-hidden="true">
			<img class="sheet-hero__elevation" src="<?php echo esc_url( pura_vida_img( 'hero-elevation.png' ) ); ?>" alt="" width="1920" height="1080">
			<img class="sheet-hero__marks" src="<?php echo esc_url( pura_vida_img( 'elevation-annotations.png' ) ); ?>" alt="" width="1920" height="1080">
		</div>
		<div class="sheet-hero__border" aria-hidden="true"></div>

		<div class="sheet-hero__plate">
			<span class="cross-tr" aria-hidden="true"></span>
			<span class="cross-bl" aria-hidden="true"></span>
			<span class="tick-t" aria-hidden="true"></span>
			<span class="tick-r" aria-hidden="true"></span>
			<span class="tick-b" aria-hidden="true"></span>
			<span class="tick-l" aria-hidden="true"></span>
			<h1 class="sheet-hero__title"><?php echo wp_kses_post( $title_html ); ?></h1>
			<a class="stamp" href="<?php echo esc_url( $stamp_url ); ?>">
				<img src="<?php echo esc_url( pura_vida_img( 'stamp-energy-freedom.png' ) ); ?>" alt="<?php esc_attr_e( 'Energy Freedom', 'pura-vida' ); ?>" width="320" height="96">
			</a>
		</div>
	</section>

	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php if ( get_the_content() ) : ?>
			<article class="home-content">
				<div class="wrap entry-content reveal">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endif; ?>
	<?php endwhile; ?>
</main>

<?php
get_footer();
