<?php
/**
 * Product card in loop.
 *
 * @package RivanSushi
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

global $product;

if (empty($product) || !$product->is_visible()) {
	return;
}

$payload = \Rivan\ProductModal\get_payload($product->get_id());
?>
<li <?php wc_product_class('rivan-card', $product); ?> data-product-id="<?php echo esc_attr((string) $product->get_id()); ?>">
	<?php if ($payload) : ?>
		<script type="application/json" class="rivan-product-payload"><?php echo wp_json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
	<?php endif; ?>
	<?php
	/**
	 * Hook: woocommerce_before_shop_loop_item
	 */
	do_action('woocommerce_before_shop_loop_item');

	/**
	 * Hook: woocommerce_before_shop_loop_item_title
	 */
	do_action('woocommerce_before_shop_loop_item_title');

	echo '<div class="rivan-card__body">';

	/**
	 * Hook: woocommerce_shop_loop_item_title
	 */
	do_action('woocommerce_shop_loop_item_title');

	/**
	 * Hook: woocommerce_after_shop_loop_item_title
	 */
	do_action('woocommerce_after_shop_loop_item_title');

	/**
	 * Hook: woocommerce_after_shop_loop_item
	 */
	do_action('woocommerce_after_shop_loop_item');

	echo '</div>';
	?>
</li>
