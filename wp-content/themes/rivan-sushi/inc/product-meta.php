<?php
/**
 * Product translation meta + badge + composition.
 *
 * @package RivanSushi
 */

declare(strict_types=1);

namespace Rivan\ProductMeta;

if (!defined('ABSPATH')) {
	exit;
}

function bootstrap(): void {
	add_action('add_meta_boxes', __NAMESPACE__ . '\\add_boxes');
	add_action('save_post_product', __NAMESPACE__ . '\\save', 10, 2);
}

function add_boxes(): void {
	add_meta_box(
		'rivan_product_i18n',
		__('Rivan — translations, badge & composition', 'rivan-sushi'),
		__NAMESPACE__ . '\\render_box',
		'product',
		'normal',
		'high'
	);
}

function render_box(\WP_Post $post): void {
	wp_nonce_field('rivan_product_meta', 'rivan_product_meta_nonce');

	$badge = (string) get_post_meta($post->ID, '_rivan_badge', true);
	$langs = [
		'lv' => 'Latviešu',
		'ru' => 'Русский',
		'en' => 'English',
	];
	?>
	<p>
		<label for="rivan_badge"><strong><?php esc_html_e('Promo badge', 'rivan-sushi'); ?></strong></label><br>
		<select name="rivan_badge" id="rivan_badge">
			<option value=""><?php esc_html_e('— none —', 'rivan-sushi'); ?></option>
			<option value="sale" <?php selected($badge, 'sale'); ?>><?php esc_html_e('Cheaper (sale)', 'rivan-sushi'); ?></option>
			<option value="deal" <?php selected($badge, 'deal'); ?>><?php esc_html_e('Good deal', 'rivan-sushi'); ?></option>
			<option value="new" <?php selected($badge, 'new'); ?>><?php esc_html_e('New', 'rivan-sushi'); ?></option>
			<option value="popular" <?php selected($badge, 'popular'); ?>><?php esc_html_e('Popular', 'rivan-sushi'); ?></option>
		</select>
	</p>
	<p class="description">
		<?php esc_html_e('Composition: one ingredient per line (or comma-separated). Includes: e.g. wasabi, ginger, soy.', 'rivan-sushi'); ?>
	</p>
	<?php
	foreach ($langs as $code => $label) :
		$title = (string) get_post_meta($post->ID, '_rivan_title_' . $code, true);
		$short = (string) get_post_meta($post->ID, '_rivan_short_description_' . $code, true);
		$composition = (string) get_post_meta($post->ID, '_rivan_composition_' . $code, true);
		$includes = (string) get_post_meta($post->ID, '_rivan_includes_' . $code, true);
		?>
		<hr>
		<h4><?php echo esc_html($label); ?> (<?php echo esc_html($code); ?>)</h4>
		<p>
			<label><?php esc_html_e('Title', 'rivan-sushi'); ?></label><br>
			<input type="text" class="widefat" name="rivan_title_<?php echo esc_attr($code); ?>" value="<?php echo esc_attr($title); ?>">
		</p>
		<p>
			<label><?php esc_html_e('Short description', 'rivan-sushi'); ?></label><br>
			<textarea class="widefat" rows="2" name="rivan_short_description_<?php echo esc_attr($code); ?>"><?php echo esc_textarea($short); ?></textarea>
		</p>
		<p>
			<label><?php esc_html_e('Composition / ingredients', 'rivan-sushi'); ?></label><br>
			<textarea class="widefat" rows="4" name="rivan_composition_<?php echo esc_attr($code); ?>" placeholder="Laša fileja&#10;Krēmsiers"><?php echo esc_textarea($composition); ?></textarea>
		</p>
		<p>
			<label><?php esc_html_e('Included with order', 'rivan-sushi'); ?></label><br>
			<input type="text" class="widefat" name="rivan_includes_<?php echo esc_attr($code); ?>" value="<?php echo esc_attr($includes); ?>" placeholder="Komplektā: vasabi • ingvers • soja">
		</p>
	<?php
	endforeach;
}

function save(int $post_id, \WP_Post $post): void {
	if (!isset($_POST['rivan_product_meta_nonce']) ||
		!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['rivan_product_meta_nonce'])), 'rivan_product_meta')) {
		return;
	}
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}

	$badge = isset($_POST['rivan_badge']) ? sanitize_key(wp_unslash($_POST['rivan_badge'])) : '';
	update_post_meta($post_id, '_rivan_badge', $badge);

	foreach (['lv', 'ru', 'en'] as $code) {
		$title = isset($_POST['rivan_title_' . $code]) ? sanitize_text_field(wp_unslash($_POST['rivan_title_' . $code])) : '';
		$short = isset($_POST['rivan_short_description_' . $code]) ? sanitize_textarea_field(wp_unslash($_POST['rivan_short_description_' . $code])) : '';
		$composition = isset($_POST['rivan_composition_' . $code]) ? sanitize_textarea_field(wp_unslash($_POST['rivan_composition_' . $code])) : '';
		$includes = isset($_POST['rivan_includes_' . $code]) ? sanitize_text_field(wp_unslash($_POST['rivan_includes_' . $code])) : '';

		update_post_meta($post_id, '_rivan_title_' . $code, $title);
		update_post_meta($post_id, '_rivan_short_description_' . $code, $short);
		update_post_meta($post_id, '_rivan_composition_' . $code, $composition);
		update_post_meta($post_id, '_rivan_includes_' . $code, $includes);
	}
}
