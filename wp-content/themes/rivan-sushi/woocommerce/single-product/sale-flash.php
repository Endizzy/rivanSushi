<?php
/**
 * Product sale / promo badge on single product.
 *
 * @package RivanSushi
 * @version 1.6.4
 */

defined('ABSPATH') || exit;

global $product;

if (!$product instanceof WC_Product) {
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
?>
<span class="rivan-badge rivan-badge--<?php echo esc_attr(sanitize_html_class($badge)); ?> rivan-badge--single">
	<?php echo esc_html($label); ?>
</span>
