<?php
/**
 * Front page — shop-first like reference.
 *
 * @package RivanSushi
 */

declare(strict_types=1);

get_header();

use function Rivan\I18n\t;

\Rivan\Banners\render_carousel();
?>

<div class="rivan-home">
	<section class="rivan-section rivan-section--products">
		<div class="rivan-container">
			<header class="rivan-section__head">
				<p class="rivan-section__eyebrow">Rivan Sushi</p>
				<h2><?php echo esc_html(t('promo_sets')); ?></h2>
			</header>

			<?php if (function_exists('woocommerce_product_loop')) : ?>
				<?php
				$q = new WP_Query([
					'post_type'      => 'product',
					'posts_per_page' => 8,
					'meta_key'       => '_sale_price',
					'orderby'        => 'meta_value_num',
					'order'          => 'ASC',
				]);

				if (!$q->have_posts()) {
					$q = new WP_Query([
						'post_type'      => 'product',
						'posts_per_page' => 8,
					]);
				}
				?>

				<?php if ($q->have_posts()) : ?>
					<ul class="products rivan-products columns-4">
						<?php
						while ($q->have_posts()) :
							$q->the_post();
							wc_get_template_part('content', 'product');
						endwhile;
						wp_reset_postdata();
						?>
					</ul>
				<?php else : ?>
					<p class="rivan-empty"><?php echo esc_html(t('products_empty')); ?></p>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</section>

	<section class="rivan-section rivan-section--new" aria-labelledby="rivan-new-title">
		<div class="rivan-container">
			<header class="rivan-section__head">
				<p class="rivan-section__eyebrow">Rivan Sushi</p>
				<h2 id="rivan-new-title"><?php echo esc_html(t('new_products')); ?></h2>
			</header>

			<?php if (function_exists('woocommerce_product_loop')) : ?>
				<?php
				$new_q = new WP_Query([
					'post_type'           => 'product',
					'posts_per_page'      => 8,
					'post_status'         => 'publish',
					'orderby'             => 'date',
					'order'               => 'DESC',
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
					'tax_query'           => [
						[
							'taxonomy' => 'product_visibility',
							'field'    => 'name',
							'terms'    => ['exclude-from-catalog', 'exclude-from-search'],
							'operator' => 'NOT IN',
						],
					],
				]);
				?>

				<?php if ($new_q->have_posts()) : ?>
					<ul class="products rivan-products columns-4">
						<?php
						while ($new_q->have_posts()) :
							$new_q->the_post();
							wc_get_template_part('content', 'product');
						endwhile;
						wp_reset_postdata();
						?>
					</ul>
				<?php else : ?>
					<p class="rivan-empty"><?php echo esc_html(t('new_products_empty')); ?></p>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</section>

	<section class="rivan-section rivan-section--about" id="par-mums" aria-labelledby="rivan-about-title">
		<div class="rivan-container">
			<div class="rivan-about">
				<div class="rivan-about__intro">
					<p class="rivan-about__mark">Rivan Sushi</p>
					<h2 id="rivan-about-title"><?php echo esc_html(t('tagline')); ?></h2>
					<p class="rivan-about__lead"><?php echo esc_html(t('about_short')); ?></p>
				</div>

				<ul class="rivan-about__pillars" role="list">
					<li class="rivan-about__pillar">
						<span class="rivan-about__pillar-icon" aria-hidden="true">
							<svg viewBox="0 0 32 32" width="28" height="28" fill="none">
								<path d="M6 18c2-6 18-6 20 0-2 7-18 7-20 0z" stroke="currentColor" stroke-width="1.6"/>
								<path d="M12 14c1.5-3 6.5-3 8 0" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
								<circle cx="16" cy="17" r="1.6" fill="currentColor"/>
							</svg>
						</span>
						<div>
							<h3><?php echo esc_html(t('about_pillar_fresh_title')); ?></h3>
							<p><?php echo esc_html(t('about_pillar_fresh_text')); ?></p>
						</div>
					</li>
					<li class="rivan-about__pillar">
						<span class="rivan-about__pillar-icon" aria-hidden="true">
							<svg viewBox="0 0 32 32" width="28" height="28" fill="none">
								<path d="M10 22v-6.5a6 6 0 0 1 12 0V22" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
								<path d="M8 22h16" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
								<path d="M16 8v2.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
								<path d="M12.5 25.5h7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
							</svg>
						</span>
						<div>
							<h3><?php echo esc_html(t('about_pillar_craft_title')); ?></h3>
							<p><?php echo esc_html(t('about_pillar_craft_text')); ?></p>
						</div>
					</li>
					<li class="rivan-about__pillar">
						<span class="rivan-about__pillar-icon" aria-hidden="true">
							<svg viewBox="0 0 32 32" width="28" height="28" fill="none">
								<path d="M5 20h14l3-6h5v6h-2" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
								<circle cx="10" cy="23.5" r="2" stroke="currentColor" stroke-width="1.6"/>
								<circle cx="22" cy="23.5" r="2" stroke="currentColor" stroke-width="1.6"/>
								<path d="M5 20V14h10" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
							</svg>
						</span>
						<div>
							<h3><?php echo esc_html(t('about_pillar_delivery_title')); ?></h3>
							<p><?php echo esc_html(t('about_pillar_delivery_text')); ?></p>
						</div>
					</li>
				</ul>

				<div class="rivan-about__why">
					<h3><?php echo esc_html(t('why_us')); ?></h3>
					<ul class="rivan-about__reasons" role="list">
						<li><?php echo esc_html(t('why_us_1')); ?></li>
						<li><?php echo esc_html(t('why_us_2')); ?></li>
						<li><?php echo esc_html(t('why_us_3')); ?></li>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<section class="rivan-section rivan-section--contacts" id="kontakti" aria-labelledby="rivan-contacts-title">
		<div class="rivan-container">
			<header class="rivan-section__head">
				<p class="rivan-section__eyebrow">Rivan Sushi</p>
				<h2 id="rivan-contacts-title"><?php echo esc_html(t('contacts')); ?></h2>
			</header>

			<div class="rivan-contacts">
				<div class="rivan-contacts__info">
					<p class="rivan-contacts__lead"><?php echo esc_html(t('contacts_lead')); ?></p>

					<ul class="rivan-contacts__list" role="list">
						<li>
							<span class="rivan-contacts__label"><?php echo esc_html(t('contacts_phone')); ?></span>
							<a class="rivan-contacts__value" href="tel:+37122000870">+371 22 000 870</a>
						</li>
						<li>
							<span class="rivan-contacts__label"><?php echo esc_html(t('contacts_email')); ?></span>
							<a class="rivan-contacts__value" href="mailto:info@rivansushi.lv">info@rivansushi.lv</a>
						</li>
						<li>
							<span class="rivan-contacts__label"><?php echo esc_html(t('contacts_address')); ?></span>
							<p class="rivan-contacts__value"><?php echo esc_html(t('contacts_address_value')); ?></p>
						</li>
					</ul>

					<div class="rivan-contacts__hours">
						<h3><?php echo esc_html(t('contacts_hours')); ?></h3>
						<dl class="rivan-contacts__schedule">
							<div>
								<dt><?php echo esc_html(t('day_mon')); ?></dt>
								<dd><?php echo esc_html(t('hours_closed')); ?></dd>
							</div>
							<div>
								<dt><?php echo esc_html(t('day_tue_thu')); ?></dt>
								<dd>11:00 – 21:00</dd>
							</div>
							<div>
								<dt><?php echo esc_html(t('day_fri')); ?></dt>
								<dd>11:00 – 22:00</dd>
							</div>
							<div>
								<dt><?php echo esc_html(t('day_sat')); ?></dt>
								<dd>12:00 – 22:00</dd>
							</div>
							<div>
								<dt><?php echo esc_html(t('day_sun')); ?></dt>
								<dd><?php echo esc_html(t('hours_closed')); ?></dd>
							</div>
						</dl>
					</div>

					<div class="rivan-contacts__actions">
						<a class="rivan-btn rivan-btn--primary" href="tel:+37122000870"><?php echo esc_html(t('call_us')); ?></a>
						<a class="rivan-btn rivan-btn--ghost" href="<?php echo esc_url(home_url('/piegade/')); ?>"><?php echo esc_html(t('check_delivery')); ?></a>
					</div>
				</div>

				<div class="rivan-contacts__map">
					<iframe
						title="<?php echo esc_attr(t('contacts_map_title')); ?>"
						src="https://www.openstreetmap.org/export/embed.html?bbox=24.0662802%2C56.922092%2C24.0862802%2C56.934092&amp;layer=mapnik&amp;marker=56.928092%2C24.0762802"
						loading="lazy"
						referrerpolicy="no-referrer-when-downgrade"
						allowfullscreen
					></iframe>
					<a
						class="rivan-contacts__directions"
						href="https://www.google.com/maps/dir/?api=1&destination=56.928092,24.0762802"
						target="_blank"
						rel="noopener noreferrer"
					>
						<?php echo esc_html(t('get_directions')); ?>
					</a>
				</div>
			</div>
		</div>
	</section>
</div>

<?php
get_footer();
