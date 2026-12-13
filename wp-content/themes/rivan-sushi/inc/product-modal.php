<?php
/**
 * Product quick-view modal (instant payload + AJAX fallback).
 *
 * @package RivanSushi
 */

declare(strict_types=1);

namespace Rivan\ProductModal;

if (!defined('ABSPATH')) {
	exit;
}

function bootstrap(): void {
	add_action('wp_ajax_rivan_product_modal', __NAMESPACE__ . '\\ajax_product');
	add_action('wp_ajax_nopriv_rivan_product_modal', __NAMESPACE__ . '\\ajax_product');
	add_action('wp_ajax_rivan_modal_add_to_cart', __NAMESPACE__ . '\\ajax_add_to_cart');
	add_action('wp_ajax_nopriv_rivan_modal_add_to_cart', __NAMESPACE__ . '\\ajax_add_to_cart');
}

/**
 * Build modal payload for a product.
 *
 * @return array<string, mixed>|null
 */
function get_payload(int $product_id): ?array {
	$product = wc_get_product($product_id);
	if (!$product || !$product->is_visible()) {
		return null;
	}

	$lang = \Rivan\I18n\current_lang();
	$title = \Rivan\I18n\product_text($product_id, 'title');
	$short = \Rivan\I18n\product_text($product_id, 'short_description');

	$composition_raw = (string) get_post_meta($product_id, '_rivan_composition_' . $lang, true);
	if ($composition_raw === '') {
		$composition_raw = (string) get_post_meta($product_id, '_rivan_composition_lv', true);
	}

	$includes = (string) get_post_meta($product_id, '_rivan_includes_' . $lang, true);
	if ($includes === '') {
		$includes = (string) get_post_meta($product_id, '_rivan_includes_lv', true);
	}
	if ($includes === '') {
		$includes = \Rivan\I18n\t('product_includes_default');
	}

	$composition = array_values(array_filter(array_map(
		static fn(string $item): string => trim($item),
		preg_split('/\r\n|\r|\n|,/', $composition_raw) ?: []
	)));

	$badge = (string) get_post_meta($product_id, '_rivan_badge', true);
	if ($badge === '' && $product->is_on_sale()) {
		$badge = 'sale';
	}

	$badge_keys = [
		'sale'    => 'badge_sale',
		'deal'    => 'badge_deal',
		'new'     => 'badge_new',
		'popular' => 'badge_popular',
	];
	$badge_label = ($badge !== '' && isset($badge_keys[$badge]))
		? \Rivan\I18n\t($badge_keys[$badge])
		: '';

	$image = wp_get_attachment_image_url($product->get_image_id(), 'rivan-product')
		?: wp_get_attachment_image_url($product->get_image_id(), 'large')
		?: wc_placeholder_img_src('large');

	$variations = variation_choices($product);

	return [
		'id'             => $product_id,
		'type'           => $product->get_type(),
		'title'          => $title,
		'short'          => wp_strip_all_tags($short),
		'composition'    => $composition,
		'includes'       => $includes,
		'badge'          => $badge,
		'badge_label'    => $badge_label,
		'image'          => $image,
		'permalink'      => get_permalink($product_id),
		'price_html'     => $product->get_price_html(),
		'price'          => (float) $product->get_price(),
		'is_in_stock'    => $product->is_in_stock(),
		'is_purchasable' => $product->is_purchasable(),
		'variations'     => $variations,
		'image_note'     => \Rivan\I18n\t('product_image_note'),
		'labels'         => [
			'composition' => \Rivan\I18n\t('product_composition'),
			'choose'      => \Rivan\I18n\t('product_choose_portion'),
			'best'        => \Rivan\I18n\t('portion_best'),
			'add'         => \Rivan\I18n\t('add_to_cart'),
			'close'       => \Rivan\I18n\t('close'),
			'qty'         => \Rivan\I18n\t('quantity'),
		],
	];
}

/**
 * Portion options for a variable product (8 / 16 pieces, etc.).
 *
 * @return array<int, array<string, mixed>>
 */
function variation_choices(\WC_Product $product): array {
	static $cache = [];

	$product_id = $product->get_id();
	if (isset($cache[$product_id])) {
		return $cache[$product_id];
	}

	if (!$product->is_type('variable')) {
		$cache[$product_id] = [];
		return [];
	}

	$rows = [];
	foreach ($product->get_children() as $child_id) {
		$variation = wc_get_product((int) $child_id);
		if (!$variation instanceof \WC_Product_Variation || !$variation->variation_is_visible()) {
			continue;
		}

		$label = variation_label($variation);
		$pieces = 0;
		if (preg_match('/(\d+)/', $label, $match)) {
			$pieces = (int) $match[1];
		}

		$rows[] = [
			'id'          => $variation->get_id(),
			'label'       => $label,
			'price_html'  => $variation->get_price_html(),
			'price'       => (float) $variation->get_price(),
			'pieces'      => $pieces,
			'is_in_stock' => $variation->is_in_stock(),
			'max_qty'     => $variation->get_max_purchase_quantity(),
			'best'        => false,
			'selected'    => false,
		];
	}

	usort($rows, static function (array $a, array $b): int {
		$by_pieces = ($b['pieces'] <=> $a['pieces']);
		if ($by_pieces !== 0) {
			return $by_pieces;
		}
		return $a['price'] <=> $b['price'];
	});

	$best_index = null;
	$best_unit  = null;
	foreach ($rows as $index => $row) {
		if (!$row['is_in_stock'] || $row['pieces'] < 1 || $row['price'] <= 0) {
			continue;
		}
		$unit = $row['price'] / $row['pieces'];
		if ($best_unit === null || $unit < $best_unit - 0.0001) {
			$best_unit  = $unit;
			$best_index = $index;
		}
	}

	$priced = 0;
	foreach ($rows as $row) {
		if ($row['pieces'] > 0 && $row['price'] > 0) {
			$priced++;
		}
	}
	if ($best_index !== null && $priced > 1) {
		$rows[$best_index]['best'] = true;
	}

	$selected = $best_index;
	if ($selected === null) {
		foreach ($rows as $index => $row) {
			if ($row['is_in_stock']) {
				$selected = $index;
				break;
			}
		}
	}
	if ($selected !== null && isset($rows[$selected])) {
		$rows[$selected]['selected'] = true;
	}

	$cache[$product_id] = $rows;
	return $rows;
}

function variation_label(\WC_Product_Variation $variation): string {
	$parts = [];
	foreach ($variation->get_variation_attributes() as $key => $value) {
		$value = (string) $value;
		if ($value === '') {
			continue;
		}
		$taxonomy = str_replace('attribute_', '', (string) $key);
		if (taxonomy_exists($taxonomy)) {
			$term = get_term_by('slug', $value, $taxonomy);
			$parts[] = ($term instanceof \WP_Term) ? $term->name : $value;
		} else {
			$parts[] = $value;
		}
	}

	$label = trim($parts ? implode(' · ', $parts) : $variation->get_name());
	if (preg_match('/^\d+$/', $label)) {
		$label .= ' ' . \Rivan\I18n\t('portion_pcs');
	}

	return $label;
}

function ajax_product(): void {
	$product_id = isset($_GET['product_id']) ? absint($_GET['product_id']) : 0;
	$payload = $product_id ? get_payload($product_id) : null;

	if (!$payload) {
		wp_send_json_error(['message' => 'Not found'], 404);
	}

	wp_send_json_success($payload);
}

function ajax_add_to_cart(): void {
	$product_id   = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
	$variation_id = isset($_POST['variation_id']) ? absint($_POST['variation_id']) : 0;
	$quantity     = isset($_POST['quantity']) ? max(1, absint($_POST['quantity'])) : 1;

	if (!$product_id || !function_exists('WC')) {
		wp_send_json_error(['message' => 'Bad request'], 400);
	}

	$product = wc_get_product($variation_id ?: $product_id);
	if (!$product || !$product->is_purchasable() || !$product->is_in_stock()) {
		wp_send_json_error(['message' => \Rivan\I18n\t('out_of_stock')], 400);
	}

	$added = false;
	if ($variation_id) {
		$variation = wc_get_product($variation_id);
		$attrs = $variation instanceof \WC_Product_Variation ? $variation->get_variation_attributes() : [];
		$added = WC()->cart->add_to_cart($product_id, $quantity, $variation_id, $attrs);
	} else {
		$added = WC()->cart->add_to_cart($product_id, $quantity);
	}

	if (!$added) {
		wp_send_json_error(['message' => \Rivan\I18n\t('add_failed')], 400);
	}

	ob_start();
	\Rivan\WooCommerce\cart_count_markup();
	$count_html = ob_get_clean() ?: '';

	wp_send_json_success([
		'message'      => \Rivan\I18n\t('added_to_cart'),
		'product_name' => $product->get_name(),
		'cart_count'   => WC()->cart->get_cart_contents_count(),
		'count_html'   => $count_html,
		'fragments'    => apply_filters('woocommerce_add_to_cart_fragments', []),
	]);
}
