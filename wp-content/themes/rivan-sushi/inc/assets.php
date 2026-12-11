<?php
/**
 * Enqueue scripts and styles.
 *
 * @package RivanSushi
 */

declare(strict_types=1);

namespace Rivan\Assets;

if (!defined('ABSPATH')) {
	exit;
}

function bootstrap(): void {
	add_action('wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue');
}

function enqueue(): void {
	wp_enqueue_style(
		'rivan-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600;700&display=swap',
		[],
		null
	);

	$main_css = RIVAN_THEME_DIR . '/assets/css/main.css';
	wp_enqueue_style(
		'rivan-main',
		RIVAN_THEME_URI . '/assets/css/main.css',
		['rivan-fonts'],
		(string) (is_readable($main_css) ? filemtime($main_css) : RIVAN_THEME_VERSION)
	);

	if (is_front_page()) {
		$home_css = RIVAN_THEME_DIR . '/assets/css/home.css';
		wp_enqueue_style(
			'rivan-home',
			RIVAN_THEME_URI . '/assets/css/home.css',
			['rivan-main'],
			(string) (is_readable($home_css) ? filemtime($home_css) : RIVAN_THEME_VERSION)
		);
	}

	$main_js = RIVAN_THEME_DIR . '/assets/js/main.js';
	wp_enqueue_script(
		'rivan-main',
		RIVAN_THEME_URI . '/assets/js/main.js',
		[],
		(string) (is_readable($main_js) ? filemtime($main_js) : RIVAN_THEME_VERSION),
		true
	);

	$modal_js = RIVAN_THEME_DIR . '/assets/js/product-modal.js';
	wp_enqueue_script(
		'rivan-product-modal',
		RIVAN_THEME_URI . '/assets/js/product-modal.js',
		['rivan-main'],
		(string) (is_readable($modal_js) ? filemtime($modal_js) : RIVAN_THEME_VERSION),
		true
	);

	wp_localize_script('rivan-main', 'rivanTheme', [
		'ajaxUrl' => admin_url('admin-ajax.php'),
		'cartUrl' => function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/'),
		'lang'    => \Rivan\I18n\current_lang(),
		'i18n'    => [
			'added'    => \Rivan\I18n\t('added_to_cart'),
			'viewCart' => \Rivan\I18n\t('view_cart'),
			'cart'     => \Rivan\I18n\t('cart'),
			'loading'  => \Rivan\I18n\t('loading'),
			'close'    => \Rivan\I18n\t('close'),
		],
	]);

	if (is_page_template('page-piegade.php') || is_page('piegade')) {
		enqueue_delivery_assets();
	}
}

function enqueue_delivery_assets(): void {
	wp_enqueue_style(
		'leaflet',
		'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
		[],
		'1.9.4'
	);
	wp_enqueue_script(
		'leaflet',
		'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
		[],
		'1.9.4',
		true
	);

	$delivery_js = RIVAN_THEME_DIR . '/assets/js/delivery-check.js';
	wp_enqueue_script(
		'rivan-delivery-check',
		RIVAN_THEME_URI . '/assets/js/delivery-check.js',
		['leaflet'],
		(string) (is_readable($delivery_js) ? filemtime($delivery_js) : RIVAN_THEME_VERSION),
		true
	);

	$zones = [
		1 => [
			'name'  => \Rivan\I18n\t('delivery_zone_1_name'),
			'fee'   => '3.00€',
			'time'  => \Rivan\I18n\t('delivery_zone_1_time'),
			'free'  => \Rivan\I18n\t('delivery_zone_1_free'),
			'color' => '#3cb371',
		],
		2 => [
			'name'  => \Rivan\I18n\t('delivery_zone_2_name'),
			'fee'   => '5.00€',
			'time'  => \Rivan\I18n\t('delivery_zone_2_time'),
			'free'  => \Rivan\I18n\t('delivery_zone_2_free'),
			'color' => '#e07828',
		],
		3 => [
			'name'  => \Rivan\I18n\t('delivery_zone_3_name'),
			'fee'   => '7.00€',
			'time'  => \Rivan\I18n\t('delivery_zone_3_time'),
			'free'  => \Rivan\I18n\t('delivery_zone_3_free'),
			'color' => '#c0392b',
		],
		4 => [
			'name'  => \Rivan\I18n\t('delivery_zone_4_name'),
			'fee'   => '7.00€',
			'time'  => \Rivan\I18n\t('delivery_zone_4_time'),
			'free'  => \Rivan\I18n\t('delivery_zone_4_free'),
			'color' => '#7b4aa8',
		],
	];

	wp_localize_script('rivan-delivery-check', 'rivanDelivery', [
		'zonesUrl'        => RIVAN_THEME_URI . '/assets/data/delivery-zones.geojson',
		'zones'           => $zones,
		'restaurant'         => [
			'lat' => 56.928092,
			'lng' => 24.0762802,
		],
		'restaurantLabel'    => \Rivan\I18n\t('delivery_restaurant_label'),
		'restaurantIconUrl'  => RIVAN_THEME_URI . '/assets/img/restaurant-pin.svg',
		'i18n'            => [
			'loading'      => \Rivan\I18n\t('loading'),
			'zone'         => \Rivan\I18n\t('delivery_zone_label'),
			'fee'          => \Rivan\I18n\t('delivery_fee'),
			'time'         => \Rivan\I18n\t('delivery_time'),
			'free'         => \Rivan\I18n\t('delivery_free_over'),
			'found'        => \Rivan\I18n\t('delivery_check_found'),
			'outside'      => \Rivan\I18n\t('delivery_check_outside'),
			'notFound'     => \Rivan\I18n\t('delivery_check_not_found'),
			'enterAddress' => \Rivan\I18n\t('delivery_check_enter'),
			'error'        => \Rivan\I18n\t('delivery_check_error'),
		],
	]);
}
