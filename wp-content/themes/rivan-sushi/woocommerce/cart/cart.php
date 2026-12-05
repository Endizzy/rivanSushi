<?php
/**
 * Cart page — branded card layout.
 *
 * @package RivanSushi
 * @version 11.3.0
 */

defined('ABSPATH') || exit;

use function Rivan\I18n\t;

do_action('woocommerce_before_cart');
?>

<div class="rivan-cart">
	<header class="rivan-cart__head">
		<p class="rivan-cart__brand">Rivan Sushi</p>
		<h1 class="rivan-cart__title"><?php echo esc_html(t('cart')); ?></h1>
		<p class="rivan-cart__lead"><?php echo esc_html(t('cart_lead')); ?></p>
	</header>

	<form class="woocommerce-cart-form rivan-cart__layout" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
		<?php do_action('woocommerce_before_cart_table'); ?>

		<div class="rivan-cart__items shop_table shop_table_responsive cart woocommerce-cart-form__contents" role="table">
			<?php do_action('woocommerce_before_cart_contents'); ?>

			<?php
			foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
				$_product   = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
				$product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);
				$visible    = apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key);

				if (!($_product instanceof WC_Product) || !$_product->exists() || $cart_item['quantity'] <= 0 || !$visible) {
					continue;
				}

				$cart_item_name = WC()->cart->get_item_product_name($cart_item, $_product);
				$product_name = apply_filters('woocommerce_cart_item_name', $cart_item_name, $cart_item, $cart_item_key);
				$product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);

				// Prefer localized title for parent/simple.
				$localized_title = \Rivan\I18n\product_text((int) $product_id, 'title');
				if ($localized_title !== '' && empty($cart_item['variation_id'])) {
					$product_name = $localized_title;
				}
				?>
				<article class="rivan-cart-item woocommerce-cart-form__cart-item <?php echo esc_attr(apply_filters('woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key)); ?>" role="row">
					<div class="rivan-cart-item__media" role="cell">
						<?php
						$thumbnail = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image('rivan-product'), $cart_item, $cart_item_key);
						if (!$product_permalink) {
							echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						} else {
							printf('<a href="%s">%s</a>', esc_url($product_permalink), $thumbnail); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						}
						?>
					</div>

					<div class="rivan-cart-item__info" role="cell">
						<h2 class="rivan-cart-item__name">
							<?php
							if (!$product_permalink) {
								echo wp_kses_post($product_name);
							} else {
								echo wp_kses_post(sprintf('<a href="%s">%s</a>', esc_url($product_permalink), $product_name));
							}
							?>
						</h2>
						<?php
						do_action('woocommerce_after_cart_item_name', $cart_item, $cart_item_key);
						echo wc_get_formatted_cart_item_data($cart_item); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						?>
						<div class="rivan-cart-item__unit">
							<?php echo apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					</div>

					<div class="rivan-cart-item__qty" role="cell">
						<?php
						if ($_product->is_sold_individually()) {
							$min_quantity = 1;
							$max_quantity = 1;
						} else {
							$min_quantity = 0;
							$max_quantity = $_product->get_max_purchase_quantity();
						}

						$product_quantity = woocommerce_quantity_input(
							[
								'input_name'   => "cart[{$cart_item_key}][qty]",
								'input_value'  => $cart_item['quantity'],
								'max_value'    => $max_quantity,
								'min_value'    => $min_quantity,
								'product_name' => $product_name,
							],
							$_product,
							false
						);

						echo apply_filters('woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						?>
					</div>

					<div class="rivan-cart-item__total" role="cell">
						<?php echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>

					<div class="rivan-cart-item__remove" role="cell">
						<?php
						echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							'woocommerce_cart_item_remove_link',
							sprintf(
								'<a role="button" href="%s" class="rivan-cart-item__remove-btn remove" aria-label="%s" data-product_id="%s" data-product_sku="%s"><span aria-hidden="true">×</span></a>',
								esc_url(wc_get_cart_remove_url($cart_item_key)),
								esc_attr(sprintf(__('Remove %s from cart', 'woocommerce'), wp_strip_all_tags($product_name))),
								esc_attr((string) $product_id),
								esc_attr($_product->get_sku())
							),
							$cart_item_key
						);
						?>
					</div>
				</article>
				<?php
			}
			?>

			<?php do_action('woocommerce_cart_contents'); ?>

			<div class="rivan-cart__actions actions">
				<?php if (wc_coupons_enabled()) : ?>
					<div class="rivan-cart__coupon coupon">
						<label class="screen-reader-text" for="coupon_code"><?php echo esc_html(t('coupon_code')); ?></label>
						<input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php echo esc_attr(t('coupon_code')); ?>" />
						<button type="submit" class="rivan-btn rivan-btn--ghost button" name="apply_coupon" value="<?php echo esc_attr(t('apply_coupon')); ?>">
							<?php echo esc_html(t('apply_coupon')); ?>
						</button>
						<?php do_action('woocommerce_cart_coupon'); ?>
					</div>
				<?php endif; ?>

				<button type="submit" class="rivan-btn rivan-btn--cart button" name="update_cart" value="<?php echo esc_attr(t('update_cart')); ?>">
					<?php echo esc_html(t('update_cart')); ?>
				</button>

				<?php do_action('woocommerce_cart_actions'); ?>
				<?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>
			</div>

			<?php do_action('woocommerce_after_cart_contents'); ?>
		</div>

		<?php do_action('woocommerce_after_cart_table'); ?>
	</form>

	<?php do_action('woocommerce_before_cart_collaterals'); ?>

	<div class="cart-collaterals rivan-cart__side">
		<?php
		/**
		 * Cart collaterals hook.
		 *
		 * @hooked woocommerce_cross_sell_display
		 * @hooked woocommerce_cart_totals - 10
		 */
		do_action('woocommerce_cart_collaterals');
		?>
	</div>
</div>

<?php do_action('woocommerce_after_cart'); ?>
