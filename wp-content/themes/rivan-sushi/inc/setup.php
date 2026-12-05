<?php
/**
 * Theme supports, menus, image sizes.
 *
 * @package RivanSushi
 */

declare(strict_types=1);

namespace Rivan\Setup;

if (!defined('ABSPATH')) {
	exit;
}

function bootstrap(): void {
	add_action('after_setup_theme', __NAMESPACE__ . '\\theme_supports');
	add_action('init', __NAMESPACE__ . '\\register_menus');
	add_filter('body_class', __NAMESPACE__ . '\\body_classes');
}

function theme_supports(): void {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', [
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	]);
	add_theme_support('woocommerce');
	add_theme_support('wc-product-gallery-zoom');
	add_theme_support('wc-product-gallery-lightbox');
	add_theme_support('wc-product-gallery-slider');
	add_theme_support('custom-logo', [
		'height'      => 80,
		'width'       => 220,
		'flex-height' => true,
		'flex-width'  => true,
	]);

	add_image_size('rivan-product', 600, 600, true);
	add_image_size('rivan-hero', 1600, 700, true);
	add_image_size('rivan-cat-icon', 256, 256, false);
}

function register_menus(): void {
	register_nav_menus([
		'primary'   => __('Primary menu', 'rivan-sushi'),
		'footer'    => __('Footer menu', 'rivan-sushi'),
		'account'   => __('Account menu', 'rivan-sushi'),
	]);
}

/**
 * @param string[] $classes
 * @return string[]
 */
function body_classes(array $classes): array {
	$classes[] = 'rivan-theme';
	$classes[] = 'lang-' . \Rivan\I18n\current_lang();

	if (function_exists('is_shop') && (is_shop() || is_product_category() || is_product_tag())) {
		$classes[] = 'rivan-shop';
	}

	return $classes;
}
