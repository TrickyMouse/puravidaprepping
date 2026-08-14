<?php
/**
 * Front page — Elevation Field (Comp A).
 *
 * @package Pura_Vida
 */

get_header();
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
			<h1 class="sheet-hero__title">Pura Vida<br>Prepping</h1>
			<a class="stamp" href="<?php echo esc_url( home_url( '/solar-startup-kit/' ) ); ?>">
				<img src="<?php echo esc_url( pura_vida_img( 'stamp-energy-freedom.png' ) ); ?>" alt="<?php esc_attr_e( 'Energy Freedom', 'pura-vida' ); ?>" width="320" height="96">
			</a>
		</div>
	</section>

	<section class="section">
		<div class="wrap proof-split">
			<figure class="proof-split__media reveal">
				<img src="<?php echo esc_url( pura_vida_img( 'solar-install.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Solar panels installed on a Costa Rica rooftop', 'pura-vida' ); ?>" width="900" height="675">
				<figcaption><?php esc_html_e( 'Field note · Rooftop install', 'pura-vida' ); ?></figcaption>
			</figure>
			<div class="reveal">
				<h2 class="section__title"><?php esc_html_e( 'Specified for the hills', 'pura-vida' ); ?></h2>
				<p class="section__lead"><?php esc_html_e( 'Jungle-tested solar for homes in the Costa Rican hills — sized, imported, and installed or DIY. We experiment in real jungle conditions so your build gets what actually works.', 'pura-vida' ); ?></p>
				<div class="button-row" style="margin-top: 1.5rem;">
					<a class="button button--canopy" href="<?php echo esc_url( home_url( '/solar-startup-kit/' ) ); ?>"><?php esc_html_e( 'Open Energy Freedom', 'pura-vida' ); ?></a>
					<a class="button button--ghost" href="https://wa.me/50660428538"><?php esc_html_e( 'WhatsApp', 'pura-vida' ); ?></a>
				</div>
			</div>
		</div>
	</section>

	<section class="section section--band">
		<div class="wrap">
			<div class="section-head reveal">
				<h2 class="section__title"><?php esc_html_e( 'Scope of work', 'pura-vida' ); ?></h2>
				<p class="section__lead"><?php esc_html_e( 'From full rooftop systems to portable tools for remote living.', 'pura-vida' ); ?></p>
			</div>
			<div class="spec-lanes">
				<article class="spec-lane reveal">
					<h3><?php esc_html_e( 'Solar systems', 'pura-vida' ); ?></h3>
					<p><?php esc_html_e( 'Panels, hybrid inverters, LFP batteries, and mounting — install or DIY.', 'pura-vida' ); ?></p>
					<a href="<?php echo esc_url( home_url( '/solar-startup-kit/' ) ); ?>"><?php esc_html_e( 'View packages', 'pura-vida' ); ?> →</a>
				</article>
				<article class="spec-lane reveal">
					<h3><?php esc_html_e( 'Lighting & heat', 'pura-vida' ); ?></h3>
					<p><?php esc_html_e( 'Portable lighting, rechargeable fire pits, and wood-burning tools for camp and cabin life.', 'pura-vida' ); ?></p>
					<a href="<?php echo esc_url( home_url( '/category/biolite/' ) ); ?>"><?php esc_html_e( 'Browse BioLite', 'pura-vida' ); ?> →</a>
				</article>
				<article class="spec-lane reveal">
					<h3><?php esc_html_e( 'Jungle-tested', 'pura-vida' ); ?></h3>
					<p><?php esc_html_e( 'Local import pipeline and field experience in humid, remote Costa Rica conditions.', 'pura-vida' ); ?></p>
					<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About us', 'pura-vida' ); ?> →</a>
				</article>
			</div>
		</div>
	</section>

	<section class="section section--ink">
		<div class="wrap">
			<div class="section-head reveal">
				<h2 class="section__title"><?php esc_html_e( 'Specified equipment', 'pura-vida' ); ?></h2>
				<p class="section__lead"><?php esc_html_e( 'Brands we import and support for Costa Rican homes and projects.', 'pura-vida' ); ?></p>
			</div>
			<div class="brand-schedule">
				<a class="brand-row reveal" href="<?php echo esc_url( home_url( '/category/biolite/' ) ); ?>">
					<strong>BioLite</strong>
					<span><?php esc_html_e( 'Lighting & portable fire', 'pura-vida' ); ?></span>
				</a>
				<a class="brand-row reveal" href="<?php echo esc_url( home_url( '/category/felicity-solar/' ) ); ?>">
					<strong>Felicity Solar</strong>
					<span><?php esc_html_e( 'Panels, kits & batteries', 'pura-vida' ); ?></span>
				</a>
				<a class="brand-row reveal" href="<?php echo esc_url( home_url( '/category/deye/' ) ); ?>">
					<strong>Deye</strong>
					<span><?php esc_html_e( 'Hybrid inverters', 'pura-vida' ); ?></span>
				</a>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="wrap contact-grid reveal">
			<div>
				<h2 class="section__title"><?php esc_html_e( 'Ready to size your system?', 'pura-vida' ); ?></h2>
				<p class="section__lead"><?php esc_html_e( 'Start with Energy Freedom packages, then message us about your hillside project.', 'pura-vida' ); ?></p>
				<div class="button-row">
					<a class="button" href="<?php echo esc_url( home_url( '/solar-startup-kit/' ) ); ?>"><?php esc_html_e( 'Energy Freedom', 'pura-vida' ); ?></a>
					<a class="button button--ghost" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Contact', 'pura-vida' ); ?></a>
				</div>
			</div>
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
					Tinamaste, Pérez Zeledón
				</span>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
