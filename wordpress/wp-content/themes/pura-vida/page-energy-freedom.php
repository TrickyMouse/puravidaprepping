<?php
/**
 * Template Name: Energy Freedom
 * Template for solar packages page.
 *
 * @package Pura_Vida
 */

get_header();
?>

<main id="main">
	<header class="page-hero">
		<div class="wrap reveal">
			<span class="section__eyebrow"><?php esc_html_e( 'Energy Freedom', 'pura-vida' ); ?></span>
			<h1><?php esc_html_e( 'We install — or you DIY', 'pura-vida' ); ?></h1>
			<p><?php esc_html_e( 'Solar panels, batteries, inverters, and everything else you need to get powered. Sample packages below; every home is unique — contact us for a fit.', 'pura-vida' ); ?></p>
		</div>
	</header>

	<section class="section">
		<div class="wrap">
			<div class="section-head reveal">
				<span class="section__eyebrow"><?php esc_html_e( 'Sample packages', 'pura-vida' ); ?></span>
				<h2 class="section__title"><?php esc_html_e( 'Solar power pricing', 'pura-vida' ); ?></h2>
				<p class="section__lead"><?php esc_html_e( 'Includes basic cost estimates. Installation is available on request.', 'pura-vida' ); ?></p>
			</div>

			<div class="packages">
				<article class="package reveal">
					<div class="package__name"><?php esc_html_e( 'Solar 5K', 'pura-vida' ); ?></div>
					<div class="package__price">$14,250.86 <small>USD</small></div>
					<ul>
						<li>5K inverter (5000W, 120V)</li>
						<li>8 × 540W solar panels (4kW)</li>
						<li>LFP battery 10kWh</li>
						<li>Breakers / disconnects</li>
						<li>Rooftop mounting system</li>
						<li>Solar water heater 200L</li>
						<li>Installation &amp; programming</li>
					</ul>
					<a class="button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Ask about 5K', 'pura-vida' ); ?></a>
				</article>

				<article class="package reveal reveal-delay-1">
					<div class="package__name"><?php esc_html_e( 'Solar 15K', 'pura-vida' ); ?></div>
					<div class="package__price">$47,561.00 <small>USD</small></div>
					<ul>
						<li>Sol-Ark 15K hybrid inverter (15000W, 240V)</li>
						<li>30 × 540W solar panels (17kW)</li>
						<li>LFP batteries 40kWh</li>
						<li>Breakers / disconnects</li>
						<li>Rooftop mounting system</li>
						<li>Installation &amp; programming</li>
					</ul>
					<a class="button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Ask about 15K', 'pura-vida' ); ?></a>
				</article>
			</div>
		</div>
	</section>

	<section class="section section--mist">
		<div class="wrap split">
			<div class="split__visual reveal">
				<img src="<?php echo esc_url( pura_vida_img( 'inverter.png' ) ); ?>" alt="<?php esc_attr_e( 'Deye hybrid inverter', 'pura-vida' ); ?>" width="800" height="600" style="object-fit: contain; background: #fff; padding: 2rem;">
			</div>
			<div class="reveal reveal-delay-1">
				<span class="section__eyebrow"><?php esc_html_e( 'This year\'s imports', 'pura-vida' ); ?></span>
				<h2 class="section__title"><?php esc_html_e( 'What we are bringing in', 'pura-vida' ); ?></h2>
				<ul class="entry-content" style="list-style: disc; padding-left: 1.25rem; color: var(--ink-soft);">
					<li>Sol-Ark hybrid inverters</li>
					<li>Deye hybrid inverters</li>
					<li>540W solar panels</li>
					<li>LFP batteries for maintenance-free storage</li>
					<li>Pressurized solar water heaters</li>
					<li>Breakers, disconnects &amp; rooftop mounting materials</li>
				</ul>
				<div class="button-row" style="margin-top: 1.75rem;">
					<a class="button button--dark" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Contact us about your project', 'pura-vida' ); ?></a>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
