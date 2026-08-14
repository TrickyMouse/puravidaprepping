<?php
/**
 * Slug template: solar-startup-kit
 *
 * @package Pura_Vida
 */

get_header();
?>

<main id="main">
	<header class="page-hero">
		<div class="wrap reveal">
			<h1><?php esc_html_e( 'Energy Freedom', 'pura-vida' ); ?></h1>
			<p><?php esc_html_e( 'We install — or you DIY. Sample packages with real component lists. Every hillside home is unique; contact us to fit yours.', 'pura-vida' ); ?></p>
		</div>
	</header>

	<section class="section">
		<div class="wrap">
			<div class="section-head reveal">
				<h2 class="section__title"><?php esc_html_e( 'Sample packages', 'pura-vida' ); ?></h2>
				<p class="section__lead"><?php esc_html_e( 'Basic cost estimates in USD. Installation available on request.', 'pura-vida' ); ?></p>
			</div>

			<div class="packages">
				<article class="package reveal">
					<div class="package__head">
						<h3 class="package__name"><?php esc_html_e( 'Solar 5K', 'pura-vida' ); ?></h3>
						<div class="package__price">$14,250.86 <small>USD</small></div>
					</div>
					<ul>
						<li><span>INV</span> 5K inverter (5000W, 120V)</li>
						<li><span>PV</span> 8 × 540W panels (4kW)</li>
						<li><span>BAT</span> LFP battery 10kWh</li>
						<li><span>ELC</span> Breakers / disconnects</li>
						<li><span>MNT</span> Rooftop mounting system</li>
						<li><span>HW</span> Solar water heater 200L</li>
						<li><span>WRK</span> Installation &amp; programming</li>
					</ul>
					<div class="package__foot">
						<a class="button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Ask about 5K', 'pura-vida' ); ?></a>
					</div>
				</article>

				<article class="package reveal">
					<div class="package__head">
						<h3 class="package__name"><?php esc_html_e( 'Solar 15K', 'pura-vida' ); ?></h3>
						<div class="package__price">$47,561.00 <small>USD</small></div>
					</div>
					<ul>
						<li><span>INV</span> Sol-Ark 15K hybrid (15000W, 240V)</li>
						<li><span>PV</span> 30 × 540W panels (17kW)</li>
						<li><span>BAT</span> LFP batteries 40kWh</li>
						<li><span>ELC</span> Breakers / disconnects</li>
						<li><span>MNT</span> Rooftop mounting system</li>
						<li><span>WRK</span> Installation &amp; programming</li>
					</ul>
					<div class="package__foot">
						<a class="button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Ask about 15K', 'pura-vida' ); ?></a>
					</div>
				</article>
			</div>
		</div>
	</section>

	<section class="section section--band">
		<div class="wrap proof-split">
			<figure class="proof-split__media reveal">
				<img src="<?php echo esc_url( pura_vida_img( 'inverter.png' ) ); ?>" alt="<?php esc_attr_e( 'Deye hybrid inverter', 'pura-vida' ); ?>" width="800" height="600" style="object-fit: contain; background: var(--white); padding: 2rem; min-height: 18rem;">
				<figcaption><?php esc_html_e( 'Import schedule · Hybrid inverters', 'pura-vida' ); ?></figcaption>
			</figure>
			<div class="reveal">
				<h2 class="section__title"><?php esc_html_e( 'What we are importing', 'pura-vida' ); ?></h2>
				<ul class="entry-content" style="list-style: disc; padding-left: 1.2rem; color: var(--ink-soft);">
					<li>Sol-Ark hybrid inverters</li>
					<li>Deye hybrid inverters</li>
					<li>540W solar panels</li>
					<li>LFP batteries for maintenance-free storage</li>
					<li>Pressurized solar water heaters</li>
					<li>Breakers, disconnects &amp; rooftop mounting materials</li>
				</ul>
				<div class="button-row" style="margin-top: 1.5rem;">
					<a class="button" href="https://wa.me/50660428538"><?php esc_html_e( 'WhatsApp your project', 'pura-vida' ); ?></a>
					<a class="button button--ghost" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Contact form', 'pura-vida' ); ?></a>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
