<?php
/**
 * Checkout payment section.
 *
 * @package RivanSushi
 * @version 10.9.0
 */

defined('ABSPATH') || exit;

use function Rivan\I18n\t;

if (!wp_doing_ajax()) {
	do_action('woocommerce_review_order_before_payment');
}
?>

<div id="payment" class="woocommerce-checkout-payment rivan-checkout-payment">
	<?php if (WC()->cart && WC()->cart->needs_payment()) : ?>
		<p class="rivan-checkout-payment__label"><?php echo esc_html(t('payment_method')); ?></p>
		<ul class="wc_payment_methods payment_methods methods" aria-label="<?php echo esc_attr(t('payment_method')); ?>">
			<?php
			if (!empty($available_gateways)) {
				foreach ($available_gateways as $gateway) {
					wc_get_template('checkout/payment-method.php', ['gateway' => $gateway]);
				}
			} else {
				echo '<li>';
				wc_print_notice(
					apply_filters(
						'woocommerce_no_available_payment_methods_message',
						WC()->customer->get_billing_country()
							? esc_html__('Sorry, it seems that there are no available payment methods. Please contact us if you require assistance or wish to make alternate arrangements.', 'woocommerce')
							: esc_html__('Please fill in your details above to see available payment methods.', 'woocommerce')
					),
					'notice'
				);
				echo '</li>';
			}
			?>
		</ul>
	<?php endif; ?>

	<div class="form-row place-order">
		<?php wc_get_template('checkout/terms.php'); ?>
		<?php do_action('woocommerce_review_order_before_submit'); ?>

		<?php
		$button_text = t('place_order');
		echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'woocommerce_order_button_html',
			'<button type="submit" class="button alt rivan-btn rivan-btn--primary rivan-checkout__submit' . esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : '') . '" name="woocommerce_checkout_place_order" id="place_order" value="' . esc_attr($button_text) . '" data-value="' . esc_attr($button_text) . '">' . esc_html($button_text) . '</button>'
		);
		?>

		<?php do_action('woocommerce_review_order_after_submit'); ?>
		<?php wp_nonce_field('woocommerce-process_checkout', 'woocommerce-process-checkout-nonce'); ?>
	</div>
</div>

<?php
if (!wp_doing_ajax()) {
	do_action('woocommerce_review_order_after_payment');
}
