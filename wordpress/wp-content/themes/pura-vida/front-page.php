<?php
/**
 * Front page template.
 *
 * @package Pura_Vida
 */

get_header();
?>

<main id="main">
	<section class="hero" aria-label="<?php esc_attr_e( 'Introduction', 'pura-vida' ); ?>">
		<div class="hero__media" aria-hidden="true">
			<img src="<?php echo esc_url( pura_vida_img( 'solar-roof.png' ) ); ?>" alt="" width="1600" height="1000">
		</div>
		<div class="hero__content">
			<h1 class="hero__brand">
				Pura Vida
				<span>Prepping</span>
			</h1>
			<p class="hero__lede"><?php esc_html_e( 'Take control of your energy. Sustainable solar, storage, and off-grid tools for life in Costa Rica.', 'pura-vida' ); ?></p>
			<div class="button-row">
				<a class="button" href="<?php echo esc_url( home_url( '/energy-freedom/' ) ); ?>"><?php esc_html_e( 'Explore Energy Freedom', 'pura-vida' ); ?></a>
				<a class="button button--ghost" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Talk with us', 'pura-vida' ); ?></a>
			</div>
		</div>
		<a class="hero__scroll" href="#mission">
			<span class="hero__scroll-line" aria-hidden="true"></span>
			<?php esc_html_e( 'Scroll', 'pura-vida' ); ?>
		</a>
	</section>

	<section id="mission" class="section">
		<div class="wrap split">
			<div class="split__visual reveal">
				<img src="<?php echo esc_url( pura_vida_img( 'solar-install.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Solar panel installation on a Costa Rica rooftop', 'pura-vida' ); ?>" width="800" height="600">
				<span class="split__caption"><?php esc_html_e( 'Solar Startup Kit', 'pura-vida' ); ?></span>
			</div>
			<div class="reveal reveal-delay-1">
				<span class="section__eyebrow"><?php esc_html_e( 'Why we exist', 'pura-vida' ); ?></span>
				<h2 class="section__title"><?php esc_html_e( 'Take control of your energy', 'pura-vida' ); ?></h2>
				<p class="section__lead"><?php esc_html_e( 'Making sustainable energy accessible in Costa Rica. Whether you are off the grid or on it, we help you move toward a more resilient, independent power future.', 'pura-vida' ); ?></p>
				<p><?php esc_html_e( 'All the gear you need to get up and running — plus lighting, mini home solar systems, portable wood-burning stoves, and more.', 'pura-vida' ); ?></p>
				<div class="button-row" style="margin-top: 1.75rem;">
					<a class="button button--dark" href="<?php echo esc_url( home_url( '/energy-freedom/' ) ); ?>"><?php esc_html_e( 'See the Solar Startup Kit', 'pura-vida' ); ?></a>
				</div>
			</div>
		</div>
	</section>

	<section class="section section--mist">
		<div class="wrap">
			<div class="section-head reveal">
				<span class="section__eyebrow"><?php esc_html_e( 'How we help', 'pura-vida' ); ?></span>
				<h2 class="section__title"><?php esc_html_e( 'Power for jungle living', 'pura-vida' ); ?></h2>
				<p class="section__lead"><?php esc_html_e( 'From full rooftop installs to portable tools for remote living — practical energy that works in Costa Rica.', 'pura-vida' ); ?></p>
			</div>
			<div class="lanes">
				<article class="lane reveal">
					<div class="lane__label"><?php esc_html_e( 'Install or DIY', 'pura-vida' ); ?></div>
					<h3><?php esc_html_e( 'Solar systems', 'pura-vida' ); ?></h3>
					<p><?php esc_html_e( 'Panels, hybrid inverters, LFP batteries, and mounting — sized for your home and project.', 'pura-vida' ); ?></p>
					<a href="<?php echo esc_url( home_url( '/energy-freedom/' ) ); ?>"><?php esc_html_e( 'View packages', 'pura-vida' ); ?> →</a>
				</article>
				<article class="lane reveal reveal-delay-1">
					<div class="lane__label"><?php esc_html_e( 'Everyday tools', 'pura-vida' ); ?></div>
					<h3><?php esc_html_e( 'Lighting & heat', 'pura-vida' ); ?></h3>
					<p><?php esc_html_e( 'Portable lighting, rechargeable fire pits, and wood-burning solutions for camp and cabin life.', 'pura-vida' ); ?></p>
					<a href="<?php echo esc_url( home_url( '/category/biolite/' ) ); ?>"><?php esc_html_e( 'Browse BioLite', 'pura-vida' ); ?> →</a>
				</article>
				<article class="lane reveal reveal-delay-2">
					<div class="lane__label"><?php esc_html_e( 'Local expertise', 'pura-vida' ); ?></div>
					<h3><?php esc_html_e( 'Jungle-tested', 'pura-vida' ); ?></h3>
					<p><?php esc_html_e( 'We experiment with solar, hydro, and wood solutions so you get what actually works here.', 'pura-vida' ); ?></p>
					<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About us', 'pura-vida' ); ?> →</a>
				</article>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="wrap">
			<div class="section-head reveal">
				<span class="section__eyebrow"><?php esc_html_e( 'In the field', 'pura-vida' ); ?></span>
				<h2 class="section__title"><?php esc_html_e( 'Tools that earn their keep', 'pura-vida' ); ?></h2>
			</div>
			<div class="mosaic">
				<a class="mosaic__item reveal" href="<?php echo esc_url( home_url( '/energy-freedom/' ) ); ?>">
					<img src="<?php echo esc_url( pura_vida_img( 'solar-kit.jpg' ) ); ?>" alt="" width="900" height="1200">
					<div class="mosaic__copy">
						<h3><?php esc_html_e( 'Solar Startup Kit', 'pura-vida' ); ?></h3>
						<p><?php esc_html_e( 'Everything to get powered — panels, storage, and control.', 'pura-vida' ); ?></p>
					</div>
				</a>
				<a class="mosaic__item reveal reveal-delay-1" href="<?php echo esc_url( home_url( '/category/biolite/' ) ); ?>">
					<img src="<?php echo esc_url( pura_vida_img( 'firepit.jpg' ) ); ?>" alt="" width="800" height="600">
					<div class="mosaic__copy">
						<h3><?php esc_html_e( 'Portable fire pits', 'pura-vida' ); ?></h3>
						<p><?php esc_html_e( 'Less smoke. Rechargeable. Camp-ready.', 'pura-vida' ); ?></p>
					</div>
				</a>
				<a class="mosaic__item reveal reveal-delay-2" href="<?php echo esc_url( home_url( '/category/felicity-solar/' ) ); ?>">
					<img src="<?php echo esc_url( pura_vida_img( 'battery.jpeg' ) ); ?>" alt="" width="800" height="600">
					<div class="mosaic__copy">
						<h3><?php esc_html_e( 'Home battery storage', 'pura-vida' ); ?></h3>
						<p><?php esc_html_e( 'Maintenance-free LFP for day-to-night power.', 'pura-vida' ); ?></p>
					</div>
				</a>
			</div>
		</div>
	</section>

	<section class="section section--canopy">
		<div class="wrap">
			<div class="section-head reveal">
				<span class="section__eyebrow"><?php esc_html_e( 'Partners', 'pura-vida' ); ?></span>
				<h2 class="section__title"><?php esc_html_e( 'Brands we carry', 'pura-vida' ); ?></h2>
				<p class="section__lead"><?php esc_html_e( 'Proven equipment we import and support for Costa Rican homes and projects.', 'pura-vida' ); ?></p>
			</div>
			<div class="brands">
				<a class="brand-link reveal" href="<?php echo esc_url( home_url( '/category/biolite/' ) ); ?>">
					<strong>BioLite</strong>
					<span><?php esc_html_e( 'Lighting & portable fire', 'pura-vida' ); ?></span>
				</a>
				<a class="brand-link reveal reveal-delay-1" href="<?php echo esc_url( home_url( '/category/felicity-solar/' ) ); ?>">
					<strong>Felicity Solar</strong>
					<span><?php esc_html_e( 'Panels, kits & batteries', 'pura-vida' ); ?></span>
				</a>
				<a class="brand-link reveal reveal-delay-2" href="<?php echo esc_url( home_url( '/category/deye/' ) ); ?>">
					<strong>Deye</strong>
					<span><?php esc_html_e( 'Hybrid inverters', 'pura-vida' ); ?></span>
				</a>
			</div>
		</div>
	</section>

	<section class="section section--canopy" style="padding-top: 0;">
		<div class="wrap contact-band reveal">
			<div>
				<span class="section__eyebrow"><?php esc_html_e( 'Next step', 'pura-vida' ); ?></span>
				<h2 class="section__title"><?php esc_html_e( 'Ready to get your power under control?', 'pura-vida' ); ?></h2>
				<p class="section__lead"><?php esc_html_e( 'Tell us about your home or project — we will help you size a system that fits.', 'pura-vida' ); ?></p>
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
