<?php
/**
 * WooCommerce integration & template hooks.
 *
 * @package RivanSushi
 */

declare(strict_types=1);

namespace Rivan\WooCommerce;

if (!defined('ABSPATH')) {
	exit;
}

function bootstrap(): void {
	add_action('after_setup_theme', __NAMESPACE__ . '\\gallery_support');
	add_filter('woocommerce_enqueue_styles', '__return_empty_array');
	add_filter('loop_shop_columns', static fn(): int => 4);
	add_filter('loop_shop_per_page', static fn(): int => 16);

	// Use custom product card markup.
	remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10);
	remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10);
	remove_action('woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10);
	remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5);
	remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10);
	remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10);

	add_action('woocommerce_before_shop_loop_item_title', __NAMESPACE__ . '\\loop_badge', 5);
	add_action('woocommerce_before_shop_loop_item_title', __NAMESPACE__ . '\\loop_thumbnail', 10);
	add_action('woocommerce_shop_loop_item_title', __NAMESPACE__ . '\\loop_title', 10);
	add_action('woocommerce_after_shop_loop_item_title', __NAMESPACE__ . '\\loop_excerpt', 8);
	add_action('woocommerce_after_shop_loop_item_title', __NAMESPACE__ . '\\loop_price', 10);
	add_action('woocommerce_after_shop_loop_item', __NAMESPACE__ . '\\loop_add_to_cart', 10);

	add_filter('woocommerce_add_to_cart_fragments', __NAMESPACE__ . '\\cart_count_fragment');
	add_filter('the_title', __NAMESPACE__ . '\\filter_product_title', 10, 2);

	add_filter('woocommerce_product_tabs', __NAMESPACE__ . '\\product_tabs');
	add_filter('woocommerce_output_related_products_args', static function (array $args): array {
		$args['posts_per_page'] = 4;
		$args['columns'] = 4;
		return $args;
	});

	add_filter('woocommerce_short_description', __NAMESPACE__ . '\\filter_short_description');
	add_filter('woocommerce_product_single_add_to_cart_text', static fn(): string => \Rivan\I18n\t('add_to_cart'));
	add_filter('woocommerce_product_related_products_heading', static fn(): string => \Rivan\I18n\t('related_products'));
	add_filter('woocommerce_product_cross_sells_products_heading', static fn(): string => \Rivan\I18n\t('cart_new'));
	add_filter('woocommerce_return_to_shop_text', static fn(): string => \Rivan\I18n\t('back_to_shop'));
	add_filter('woocommerce_order_button_text', static fn(): string => \Rivan\I18n\t('place_order'));
	add_filter('woocommerce_thankyou_order_received_text', static fn(): string => \Rivan\I18n\t('order_received'));
	add_filter('woocommerce_cart_item_name', __NAMESPACE__ . '\\cart_item_localized_name', 20, 3);

	// Keep cart summary sticky/clean: recommendations below the layout.
	remove_action('woocommerce_cart_collaterals', 'woocommerce_cross_sell_display');
	add_action('woocommerce_after_cart', 'woocommerce_cross_sell_display', 20);

	// Shop toolbar: result count + ordering.
	remove_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);
	remove_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30);
	add_action('woocommerce_before_shop_loop', __NAMESPACE__ . '\\shop_toolbar_open', 15);
	add_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);
	add_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30);
	add_action('woocommerce_before_shop_loop', __NAMESPACE__ . '\\shop_toolbar_close', 35);
	add_filter('woocommerce_catalog_orderby', __NAMESPACE__ . '\\catalog_orderby_labels');
	add_filter('woocommerce_default_catalog_orderby_options', __NAMESPACE__ . '\\catalog_orderby_labels');
}

function shop_toolbar_open(): void {
	echo '<div class="rivan-shop-toolbar">';
}

function shop_toolbar_close(): void {
	echo '</div>';
}

/**
 * @param array<string, string> $options
 * @return array<string, string>
 */
function catalog_orderby_labels(array $options): array {
	$map = [
		'menu_order' => \Rivan\I18n\t('sort_default'),
		'popularity' => \Rivan\I18n\t('sort_popularity'),
		'rating'     => \Rivan\I18n\t('sort_rating'),
		'date'       => \Rivan\I18n\t('sort_latest'),
		'price'      => \Rivan\I18n\t('sort_price_asc'),
		'price-desc' => \Rivan\I18n\t('sort_price_desc'),
	];

	foreach ($options as $key => $label) {
		if (isset($map[$key])) {
			$options[$key] = $map[$key];
		}
	}

	return $options;
}

/**
 * Prefer theme localized product title in cart.
 *
 * @param string               $name
 * @param array<string, mixed> $cart_item
 * @param string               $cart_item_key
 */
function cart_item_localized_name(string $name, array $cart_item, string $cart_item_key): string {
	$product_id = isset($cart_item['product_id']) ? (int) $cart_item['product_id'] : 0;
	if (!$product_id) {
		return $name;
	}

	$localized = \Rivan\I18n\product_text($product_id, 'title');
	if ($localized === '') {
		return $name;
	}

	// Keep variation label suffix if present after " - " / " — ".
	if (!empty($cart_item['variation_id']) && is_string($name)) {
		foreach ([' — ', ' - ', ' – '] as $sep) {
			$pos = strpos($name, $sep);
			if ($pos !== false) {
				return $localized . substr($name, $pos);
			}
		}
	}

	return $localized;
}

function gallery_support(): void {
	// Declared in Setup; kept here for WC clarity.
}

function loop_badge(): void {
	global $product;
	if (!$product instanceof \WC_Product) {
		return;
	}

	$badge = (string) get_post_meta($product->get_id(), '_rivan_badge', true);
	if ($badge === '' && $product->is_on_sale()) {
		$badge = 'sale';
	}
	if ($badge === '') {
		return;
	}

	$labels = [
		'sale'    => \Rivan\I18n\t('badge_sale'),
		'deal'    => \Rivan\I18n\t('badge_deal'),
		'new'     => \Rivan\I18n\t('badge_new'),
		'popular' => \Rivan\I18n\t('badge_popular'),
	];

	$label = $labels[$badge] ?? $badge;
	$mod = sanitize_html_class($badge);

	printf(
		'<span class="rivan-badge rivan-badge--%s">%s</span>',
		esc_attr($mod),
		esc_html($label)
	);
}

function loop_thumbnail(): void {
	echo '<div class="rivan-card__media">';
	woocommerce_template_loop_product_thumbnail();
	echo '</div>';
}

function loop_title(): void {
	global $product;
	$id = $product instanceof \WC_Product ? $product->get_id() : get_the_ID();
	$title = \Rivan\I18n\product_text((int) $id, 'title');

	printf(
		'<h2 class="rivan-card__title woocommerce-loop-product__title">%s</h2>',
		esc_html($title)
	);
}

function loop_excerpt(): void {
	global $product;
	if (!$product instanceof \WC_Product) {
		return;
	}

	$text = \Rivan\I18n\product_text($product->get_id(), 'short_description');
	$text = wp_strip_all_tags($text);
	if ($text === '') {
		return;
	}

	printf(
		'<p class="rivan-card__excerpt">%s</p>',
		esc_html(wp_trim_words($text, 18, '…'))
	);
}

function loop_price(): void {
	global $product;
	if (!$product instanceof \WC_Product) {
		return;
	}
	echo '<div class="rivan-card__price">' . $product->get_price_html() . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

function loop_add_to_cart(): void {
	woocommerce_template_loop_add_to_cart([
		'class' => 'button rivan-btn rivan-btn--cart product_type_simple add_to_cart_button ajax_add_to_cart',
	]);
}

/**
 * @param array<string, string> $fragments
 * @return array<string, string>
 */
function cart_count_fragment(array $fragments): array {
	ob_start();
	cart_count_markup();
	$fragments['span.rivan-cart-count'] = ob_get_clean() ?: '<span class="rivan-cart-count">0</span>';
	return $fragments;
}

function cart_count_markup(): void {
	$count = function_exists('WC') && WC()->cart ? (int) WC()->cart->get_cart_contents_count() : 0;
	printf('<span class="rivan-cart-count">%d</span>', $count);
}

/**
 * @param string $title
 * @param int    $post_id
 */
function filter_product_title(string $title, $post_id = 0): string {
	if (!$post_id || get_post_type((int) $post_id) !== 'product') {
		return $title;
	}
	if (is_admin() && !wp_doing_ajax()) {
		return $title;
	}

	$localized = \Rivan\I18n\product_text((int) $post_id, 'title');
	return $localized !== '' ? $localized : $title;
}

/**
 * @param string $html
 */
function filter_short_description(string $html): string {
	if (!is_product()) {
		return $html;
	}

	$id = get_the_ID();
	if (!$id) {
		return $html;
	}

	$text = \Rivan\I18n\product_text((int) $id, 'short_description');
	return $text !== '' ? wpautop(esc_html($text)) : $html;
}

/**
 * Keep only useful tabs; rename via i18n when possible.
 *
 * @param array<string, array<string, mixed>> $tabs
 * @return array<string, array<string, mixed>>
 */
function product_tabs(array $tabs): array {
	unset($tabs['reviews'], $tabs['additional_information']);

	if (isset($tabs['description'])) {
		$tabs['description']['title'] = \Rivan\I18n\t('product_description');
	}

	$tabs['composition'] = [
		'title'    => \Rivan\I18n\t('product_composition'),
		'priority' => 15,
		'callback' => __NAMESPACE__ . '\\render_composition_tab',
	];

	return $tabs;
}

function render_composition_tab(): void {
	$id = get_the_ID();
	if (!$id) {
		return;
	}

	$lang = \Rivan\I18n\current_lang();
	$raw = (string) get_post_meta($id, '_rivan_composition_' . $lang, true);
	if ($raw === '') {
		$raw = (string) get_post_meta($id, '_rivan_composition_lv', true);
	}

	$items = array_values(array_filter(array_map(
		static fn(string $item): string => trim($item),
		preg_split('/\r\n|\r|\n|,/', $raw) ?: []
	)));

	if (!$items) {
		echo '<p>' . esc_html(\Rivan\I18n\t('product_composition_empty')) . '</p>';
		return;
	}

	echo '<ul class="rivan-composition-list">';
	foreach ($items as $item) {
		echo '<li>' . esc_html($item) . '</li>';
	}
	echo '</ul>';
}

/**
 * Category nav items for header (icon strip).
 *
 * @return array<int, array{name:string,url:string,slug:string,image:string}>
 */
function category_nav_items(): array {
	if (!taxonomy_exists('product_cat')) {
		return [];
	}

	$terms = get_terms([
		'taxonomy'   => 'product_cat',
		'hide_empty' => false,
		'parent'     => 0,
	]);

	if (is_wp_error($terms) || !$terms) {
		return [];
	}

	$items = [];
	foreach ($terms as $term) {
		if ($term->slug === 'uncategorized') {
			continue;
		}

		$thumb_id = (int) get_term_meta($term->term_id, 'thumbnail_id', true);
		$image    = '';
		if ($thumb_id) {
			// Uncropped sizes only — square WP/Woo thumbs clip tall sticker icons.
			$image = (string) (
				wp_get_attachment_image_url($thumb_id, 'rivan-cat-icon')
				?: wp_get_attachment_image_url($thumb_id, 'medium')
				?: wp_get_attachment_image_url($thumb_id, 'full')
				?: ''
			);
		}

		$items[] = [
			'name'  => \Rivan\CategoryMeta\term_name((int) $term->term_id) ?: $term->name,
			'url'   => get_term_link($term),
			'slug'  => $term->slug,
			'image' => $image,
		];
	}

	return $items;
}
