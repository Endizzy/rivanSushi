<?php
/**
 * Catalog ordering — custom Rivan dropdown.
 *
 * @package RivanSushi
 * @version 9.7.0
 */

defined('ABSPATH') || exit;

use function Rivan\I18n\t;

$id_suffix = wp_unique_id();
$current_label = $catalog_orderby_options[$orderby] ?? reset($catalog_orderby_options);
?>
<form class="woocommerce-ordering rivan-shop-sort" method="get" data-rivan-sort>
	<label class="rivan-shop-sort__label" id="rivan-sort-label-<?php echo esc_attr($id_suffix); ?>">
		<?php echo esc_html(t('sort_label')); ?>
	</label>

	<div class="rivan-shop-sort__control">
		<select
			name="orderby"
			class="orderby rivan-shop-sort__select"
			id="woocommerce-orderby-<?php echo esc_attr($id_suffix); ?>"
			tabindex="-1"
			aria-hidden="true"
		>
			<?php foreach ($catalog_orderby_options as $id => $name) : ?>
				<option value="<?php echo esc_attr($id); ?>" <?php selected($orderby, $id); ?>><?php echo esc_html($name); ?></option>
			<?php endforeach; ?>
		</select>

		<button
			type="button"
			class="rivan-shop-sort__trigger"
			aria-haspopup="listbox"
			aria-expanded="false"
			aria-labelledby="rivan-sort-label-<?php echo esc_attr($id_suffix); ?> rivan-sort-value-<?php echo esc_attr($id_suffix); ?>"
			data-rivan-sort-trigger
		>
			<span class="rivan-shop-sort__value" id="rivan-sort-value-<?php echo esc_attr($id_suffix); ?>" data-rivan-sort-value>
				<?php echo esc_html((string) $current_label); ?>
			</span>
			<span class="rivan-shop-sort__chev" aria-hidden="true"></span>
		</button>

		<ul class="rivan-shop-sort__menu" role="listbox" hidden data-rivan-sort-menu>
			<?php foreach ($catalog_orderby_options as $id => $name) : ?>
				<li role="option" data-value="<?php echo esc_attr($id); ?>" <?php echo selected($orderby, $id, false) ? 'aria-selected="true"' : 'aria-selected="false"'; ?>>
					<?php echo esc_html($name); ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>

	<input type="hidden" name="paged" value="1" />
	<?php wc_query_string_form_fields(null, ['orderby', 'submit', 'paged', 'product-page']); ?>
</form>
