<?php
/**
 * Product category translations (LV / RU / EN).
 * Admin: Products → Categories.
 *
 * @package RivanSushi
 */

declare(strict_types=1);

namespace Rivan\CategoryMeta;

if (!defined('ABSPATH')) {
	exit;
}

function bootstrap(): void {
	add_action('product_cat_add_form_fields', __NAMESPACE__ . '\\render_add_fields');
	add_action('product_cat_edit_form_fields', __NAMESPACE__ . '\\render_edit_fields', 10, 1);
	add_action('created_product_cat', __NAMESPACE__ . '\\save', 10, 1);
	add_action('edited_product_cat', __NAMESPACE__ . '\\save', 10, 1);

	add_filter('get_term', __NAMESPACE__ . '\\filter_term_name', 10, 2);
	add_filter('get_terms', __NAMESPACE__ . '\\filter_terms_list', 10, 2);
	add_filter('single_term_title', __NAMESPACE__ . '\\filter_single_term_title');
	add_filter('woocommerce_page_title', __NAMESPACE__ . '\\filter_woo_page_title');
}

/**
 * @return array<string, string>
 */
function lang_labels(): array {
	return [
		'lv' => 'Latviešu',
		'ru' => 'Русский',
		'en' => 'English',
	];
}

function render_add_fields(): void {
	wp_nonce_field('rivan_category_meta', 'rivan_category_meta_nonce');
	foreach (lang_labels() as $code => $label) :
		?>
		<div class="form-field">
			<label for="rivan_name_<?php echo esc_attr($code); ?>">
				<?php echo esc_html(sprintf(/* translators: %s language label */ __('Name (%s)', 'rivan-sushi'), $label)); ?>
			</label>
			<input type="text" name="rivan_name_<?php echo esc_attr($code); ?>" id="rivan_name_<?php echo esc_attr($code); ?>" value="">
			<p><?php echo $code === 'lv'
				? esc_html__('Optional. Falls back to the default category name above.', 'rivan-sushi')
				: esc_html__('Optional translation for this language.', 'rivan-sushi'); ?></p>
		</div>
		<?php
	endforeach;
}

function render_edit_fields(\WP_Term $term): void {
	wp_nonce_field('rivan_category_meta', 'rivan_category_meta_nonce');
	foreach (lang_labels() as $code => $label) :
		$value = (string) get_term_meta($term->term_id, '_rivan_name_' . $code, true);
		?>
		<tr class="form-field">
			<th scope="row">
				<label for="rivan_name_<?php echo esc_attr($code); ?>">
					<?php echo esc_html(sprintf(/* translators: %s language label */ __('Name (%s)', 'rivan-sushi'), $label)); ?>
				</label>
			</th>
			<td>
				<input type="text" class="regular-text" name="rivan_name_<?php echo esc_attr($code); ?>" id="rivan_name_<?php echo esc_attr($code); ?>" value="<?php echo esc_attr($value); ?>">
				<p class="description"><?php echo $code === 'lv'
					? esc_html__('Optional. Falls back to the default category name.', 'rivan-sushi')
					: esc_html__('Optional translation for this language.', 'rivan-sushi'); ?></p>
			</td>
		</tr>
		<?php
	endforeach;
}

function save(int $term_id): void {
	if (!isset($_POST['rivan_category_meta_nonce']) ||
		!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['rivan_category_meta_nonce'])), 'rivan_category_meta')) {
		return;
	}
	if (!current_user_can('manage_product_terms')) {
		return;
	}

	foreach (array_keys(lang_labels()) as $code) {
		$key = 'rivan_name_' . $code;
		$value = isset($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : '';
		update_term_meta($term_id, '_rivan_name_' . $code, $value);
	}
}

/**
 * Localized category name with fallback to default term name.
 */
function term_name(int $term_id, ?string $lang = null): string {
	$lang = $lang ?: \Rivan\I18n\current_lang();
	$value = trim((string) get_term_meta($term_id, '_rivan_name_' . $lang, true));
	if ($value !== '') {
		return $value;
	}

	if ($lang !== 'lv') {
		$lv = trim((string) get_term_meta($term_id, '_rivan_name_lv', true));
		if ($lv !== '') {
			return $lv;
		}
	}

	$term = get_term($term_id);
	if ($term instanceof \WP_Term && !is_wp_error($term)) {
		// Avoid recursion through get_term filter.
		return raw_term_name($term);
	}

	return '';
}

function raw_term_name(\WP_Term $term): string {
	return (string) ($term->name ?? '');
}

/**
 * Localize term name when reading a single term on the front end.
 *
 * @param \WP_Term|mixed $term
 * @param string         $taxonomy
 * @return \WP_Term|mixed
 */
function filter_term_name($term, $taxonomy) {
	if (is_admin() || !($term instanceof \WP_Term) || $taxonomy !== 'product_cat') {
		return $term;
	}

	// Prevent recursion when term_name() calls get_term().
	static $guard = false;
	if ($guard) {
		return $term;
	}

	$guard = true;
	$localized = term_name((int) $term->term_id);
	$guard = false;

	if ($localized !== '') {
		$term->name = $localized;
	}

	return $term;
}

/**
 * Localize names in term lists (nav, grids) on the front end.
 *
 * @param array<int, \WP_Term>|\WP_Error $terms
 * @param array<string, mixed>|string    $taxonomies
 * @return array<int, \WP_Term>|\WP_Error
 */
function filter_terms_list($terms, $taxonomies) {
	if (is_admin() || is_wp_error($terms) || !is_array($terms)) {
		return $terms;
	}

	$tax = is_array($taxonomies) ? $taxonomies : [$taxonomies];
	if (!in_array('product_cat', $tax, true)) {
		return $terms;
	}

	foreach ($terms as $term) {
		if (!($term instanceof \WP_Term)) {
			continue;
		}
		$localized = term_name((int) $term->term_id);
		if ($localized !== '') {
			$term->name = $localized;
		}
	}

	return $terms;
}

function filter_single_term_title(string $title): string {
	if (!is_tax('product_cat')) {
		return $title;
	}
	$term = get_queried_object();
	if (!($term instanceof \WP_Term)) {
		return $title;
	}
	$localized = term_name((int) $term->term_id);
	return $localized !== '' ? $localized : $title;
}

function filter_woo_page_title(string $title): string {
	if (!function_exists('is_product_category') || !is_product_category()) {
		return $title;
	}
	$term = get_queried_object();
	if (!($term instanceof \WP_Term)) {
		return $title;
	}
	$localized = term_name((int) $term->term_id);
	return $localized !== '' ? $localized : $title;
}
