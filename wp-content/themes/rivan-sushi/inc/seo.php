<?php
/**
 * Lightweight SEO helpers (no paid plugins).
 *
 * @package RivanSushi
 */

declare(strict_types=1);

namespace Rivan\Seo;

if (!defined('ABSPATH')) {
	exit;
}

function bootstrap(): void {
	add_action('wp_head', __NAMESPACE__ . '\\meta_description', 1);
	add_action('wp_head', __NAMESPACE__ . '\\open_graph', 3);
	add_action('wp_head', __NAMESPACE__ . '\\json_ld', 5);
	add_filter('document_title_parts', __NAMESPACE__ . '\\title_parts');
}

/**
 * @param array<string, string> $parts
 * @return array<string, string>
 */
function title_parts(array $parts): array {
	$site = get_bloginfo('name') ?: 'Rivan Sushi';

	if (function_exists('is_shop') && is_shop()) {
		$parts['title'] = \Rivan\I18n\t('seo_shop_title');
		$parts['site'] = $site;
	}

	return $parts;
}

function meta_description(): void {
	$desc = '';

	if (is_singular('product')) {
		$desc = \Rivan\I18n\product_text(get_the_ID(), 'short_description');
	} elseif (function_exists('is_shop') && is_shop()) {
		$desc = \Rivan\I18n\t('seo_shop_desc');
	} elseif (is_singular()) {
		$desc = has_excerpt() ? get_the_excerpt() : wp_trim_words(wp_strip_all_tags(get_post()->post_content ?? ''), 30);
	} else {
		$desc = \Rivan\I18n\t('seo_home_desc');
	}

	$desc = wp_strip_all_tags($desc);
	if ($desc === '') {
		return;
	}

	printf(
		'<meta name="description" content="%s" />' . "\n",
		esc_attr(wp_html_excerpt($desc, 160, '…'))
	);
}

function open_graph(): void {
	$title = wp_get_document_title();
	$url = is_singular() ? get_permalink() : home_url(add_query_arg([]));
	$type = is_singular('product') ? 'product' : 'website';
	$image = '';

	if (is_singular() && has_post_thumbnail()) {
		$image = get_the_post_thumbnail_url(null, 'large') ?: '';
	}

	printf('<meta property="og:title" content="%s" />' . "\n", esc_attr($title));
	printf('<meta property="og:type" content="%s" />' . "\n", esc_attr($type));
	printf('<meta property="og:url" content="%s" />' . "\n", esc_url((string) $url));
	printf('<meta property="og:locale" content="%s" />' . "\n", esc_attr(og_locale()));
	if ($image) {
		printf('<meta property="og:image" content="%s" />' . "\n", esc_url($image));
	}
}

function og_locale(): string {
	$map = [
		'lv' => 'lv_LV',
		'ru' => 'ru_RU',
		'en' => 'en_US',
	];
	$lang = \Rivan\I18n\current_lang();
	return $map[$lang] ?? 'lv_LV';
}

function json_ld(): void {
	$data = [
		'@context' => 'https://schema.org',
		'@type'    => 'Restaurant',
		'name'     => get_bloginfo('name') ?: 'Rivan Sushi',
		'url'      => home_url('/'),
		'servesCuisine' => 'Japanese',
		'priceRange'    => '€€',
	];

	if (is_singular('product') && function_exists('wc_get_product')) {
		$product = wc_get_product(get_the_ID());
		if ($product) {
			$data = [
				'@context' => 'https://schema.org',
				'@type'    => 'Product',
				'name'     => \Rivan\I18n\product_text($product->get_id(), 'title'),
				'description' => wp_strip_all_tags(\Rivan\I18n\product_text($product->get_id(), 'short_description')),
				'image'    => get_the_post_thumbnail_url($product->get_id(), 'full') ?: '',
				'offers'   => [
					'@type'         => 'Offer',
					'priceCurrency' => get_woocommerce_currency(),
					'price'         => $product->get_price(),
					'availability'  => $product->is_in_stock()
						? 'https://schema.org/InStock'
						: 'https://schema.org/OutOfStock',
					'url'           => get_permalink($product->get_id()),
				],
			];
		}
	}

	echo '<script type="application/ld+json">' .
		wp_json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) .
		'</script>' . "\n";
}
