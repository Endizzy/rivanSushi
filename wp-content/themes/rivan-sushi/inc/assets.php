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

	wp_enqueue_script(
		'rivan-main',
		RIVAN_THEME_URI . '/assets/js/main.js',
		[],
		RIVAN_THEME_VERSION,
		true
	);

	wp_enqueue_script(
		'rivan-product-modal',
		RIVAN_THEME_URI . '/assets/js/product-modal.js',
		['rivan-main'],
		RIVAN_THEME_VERSION,
		true
	);

	wp_localize_script('rivan-main', 'rivanTheme', [
		'ajaxUrl' => admin_url('admin-ajax.php'),
		'lang'    => \Rivan\I18n\current_lang(),
		'i18n'    => [
			'added'   => \Rivan\I18n\t('added_to_cart'),
			'cart'    => \Rivan\I18n\t('cart'),
			'loading' => \Rivan\I18n\t('loading'),
			'close'   => \Rivan\I18n\t('close'),
		],
	]);
}
