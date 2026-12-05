<?php
/**
 * Delivery page — /piegade/
 *
 * @package RivanSushi
 */

declare(strict_types=1);

get_header();

use function Rivan\I18n\t;

$zones = [
	[
		'color' => '#3cb371',
		'name'  => t('delivery_zone_1_name'),
		'desc'  => t('delivery_zone_1_desc'),
		'fee'   => '3.00€',
		'time'  => t('delivery_zone_1_time'),
		'free'  => t('delivery_zone_1_free'),
	],
	[
		'color' => '#e07828',
		'name'  => t('delivery_zone_2_name'),
		'desc'  => t('delivery_zone_2_desc'),
		'fee'   => '5.00€',
		'time'  => t('delivery_zone_2_time'),
		'free'  => t('delivery_zone_2_free'),
	],
	[
		'color' => '#c0392b',
		'name'  => t('delivery_zone_3_name'),
		'desc'  => t('delivery_zone_3_desc'),
		'fee'   => '7.00€',
		'time'  => t('delivery_zone_3_time'),
		'free'  => t('delivery_zone_3_free'),
	],
	[
		'color' => '#7b4aa8',
		'name'  => t('delivery_zone_4_name'),
		'desc'  => t('delivery_zone_4_desc'),
		'fee'   => '7.00€',
		'time'  => t('delivery_zone_4_time'),
		'free'  => t('delivery_zone_4_free'),
	],
];

$map_src = 'https://www.google.com/maps/d/embed?mid=1i3K6SayYVMZ0Wm6opIWad7xYsS5vOQY&ehbc=2E312F';
?>

<section class="rivan-hero rivan-hero--compact rivan-delivery__hero">
	<div class="rivan-hero__copy">
		<p class="rivan-hero__brand">Rivan Sushi</p>
		<h1 class="rivan-hero__title"><?php echo esc_html(t('delivery_page_title')); ?></h1>
		<p class="rivan-hero__sub"><?php echo esc_html(t('delivery_page_lead')); ?></p>
	</div>
</section>

<section class="rivan-section rivan-section--delivery">
	<div class="rivan-container">
		<div class="rivan-delivery__map">
			<iframe
				title="<?php echo esc_attr(t('delivery_map_title')); ?>"
				src="<?php echo esc_url($map_src); ?>"
				loading="lazy"
				referrerpolicy="no-referrer-when-downgrade"
				allowfullscreen
			></iframe>
		</div>

		<header class="rivan-section__head rivan-delivery__head">
			<h2><?php echo esc_html(t('delivery_zones_title')); ?></h2>
			<p><?php echo esc_html(t('delivery_zones_lead')); ?></p>
		</header>

		<ul class="rivan-delivery__zones">
			<?php foreach ($zones as $index => $zone) : ?>
				<li class="rivan-delivery-zone" style="--zone-color: <?php echo esc_attr($zone['color']); ?>">
					<span class="rivan-delivery-zone__index" aria-hidden="true"><?php echo esc_html((string) ($index + 1)); ?></span>
					<div class="rivan-delivery-zone__body">
						<h3 class="rivan-delivery-zone__title"><?php echo esc_html($zone['name']); ?></h3>
						<p class="rivan-delivery-zone__desc"><?php echo esc_html($zone['desc']); ?></p>
						<ul class="rivan-delivery-zone__meta">
							<li>
								<span class="rivan-delivery-zone__icon rivan-delivery-zone__icon--fee" aria-hidden="true"></span>
								<span>
									<small><?php echo esc_html(t('delivery_fee')); ?></small>
									<strong><?php echo esc_html($zone['fee']); ?></strong>
								</span>
							</li>
							<li>
								<span class="rivan-delivery-zone__icon rivan-delivery-zone__icon--time" aria-hidden="true"></span>
								<span>
									<small><?php echo esc_html(t('delivery_time')); ?></small>
									<strong><?php echo esc_html($zone['time']); ?></strong>
								</span>
							</li>
							<li>
								<span class="rivan-delivery-zone__icon rivan-delivery-zone__icon--free" aria-hidden="true"></span>
								<span>
									<small><?php echo esc_html(t('delivery_free_over')); ?></small>
									<strong><?php echo esc_html($zone['free']); ?></strong>
								</span>
							</li>
						</ul>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>

		<div class="rivan-delivery__cta">
			<?php if (function_exists('wc_get_page_id')) : ?>
				<a class="rivan-btn rivan-btn--primary" href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>">
					<?php echo esc_html(t('all_products')); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php
get_footer();
