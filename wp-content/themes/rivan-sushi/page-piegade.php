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
		'id'    => 1,
		'color' => '#3cb371',
		'name'  => t('delivery_zone_1_name'),
		'desc'  => t('delivery_zone_1_desc'),
		'fee'   => '3.00€',
		'time'  => t('delivery_zone_1_time'),
		'free'  => t('delivery_zone_1_free'),
	],
	[
		'id'    => 2,
		'color' => '#e07828',
		'name'  => t('delivery_zone_2_name'),
		'desc'  => t('delivery_zone_2_desc'),
		'fee'   => '5.00€',
		'time'  => t('delivery_zone_2_time'),
		'free'  => t('delivery_zone_2_free'),
	],
	[
		'id'    => 3,
		'color' => '#c0392b',
		'name'  => t('delivery_zone_3_name'),
		'desc'  => t('delivery_zone_3_desc'),
		'fee'   => '7.00€',
		'time'  => t('delivery_zone_3_time'),
		'free'  => t('delivery_zone_3_free'),
	],
	[
		'id'    => 4,
		'color' => '#7b4aa8',
		'name'  => t('delivery_zone_4_name'),
		'desc'  => t('delivery_zone_4_desc'),
		'fee'   => '7.00€',
		'time'  => t('delivery_zone_4_time'),
		'free'  => t('delivery_zone_4_free'),
	],
];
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
		<div class="rivan-delivery-check" data-rivan-delivery-check>
			<div class="rivan-delivery-check__panel">
				<h2><?php echo esc_html(t('delivery_check_title')); ?></h2>
				<p class="rivan-delivery-check__lead"><?php echo esc_html(t('delivery_check_lead')); ?></p>

				<form class="rivan-delivery-check__form" data-rivan-delivery-form autocomplete="off">
					<label class="screen-reader-text" for="rivan-delivery-address"><?php echo esc_html(t('delivery_placeholder')); ?></label>
					<div class="rivan-delivery-check__field">
						<input
							id="rivan-delivery-address"
							type="text"
							name="address"
							data-rivan-delivery-input
							placeholder="<?php echo esc_attr(t('delivery_placeholder')); ?>"
							autocomplete="street-address"
							aria-autocomplete="list"
							aria-expanded="false"
							aria-controls="rivan-delivery-suggestions"
						>
						<div
							id="rivan-delivery-suggestions"
							class="rivan-delivery-check__suggestions"
							data-rivan-delivery-suggestions
							role="listbox"
							hidden
						></div>
					</div>
					<button type="submit" class="rivan-btn rivan-btn--primary">
						<?php echo esc_html(t('check_delivery')); ?>
					</button>
				</form>

				<div class="rivan-delivery-check__result" data-rivan-delivery-result hidden></div>
			</div>

			<div
				id="rivan-delivery-map"
				class="rivan-delivery__map rivan-delivery__map--live"
				role="region"
				aria-label="<?php echo esc_attr(t('delivery_map_title')); ?>"
			></div>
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
