<?php
/**
 * Thank you / order received — branded.
 *
 * @package RivanSushi
 * @version 11.2.0
 *
 * @var WC_Order $order
 */

defined('ABSPATH') || exit;

use function Rivan\I18n\t;
?>

<div class="woocommerce-order rivan-thankyou">

	<?php if ($order) : ?>
		<?php do_action('woocommerce_before_thankyou', $order->get_id()); ?>

		<?php if ($order->has_status('failed')) : ?>
			<div class="rivan-thankyou__card rivan-thankyou__card--error">
				<p class="rivan-thankyou__brand">Rivan Sushi</p>
				<h1 class="rivan-thankyou__title"><?php echo esc_html(t('order_failed_title')); ?></h1>
				<p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed">
					<?php
					$default_order_failed_text = esc_html__('Unfortunately your order cannot be processed as the originating bank/merchant has declined your transaction. Please attempt your purchase again.', 'woocommerce');
					$order_failed_text = apply_filters('woocommerce_thankyou_order_failed_text', $default_order_failed_text, $order);
					echo wp_kses_post(is_string($order_failed_text) ? $order_failed_text : $default_order_failed_text);
					?>
				</p>
				<p class="rivan-thankyou__actions">
					<a href="<?php echo esc_url($order->get_checkout_payment_url()); ?>" class="button rivan-btn rivan-btn--primary pay"><?php echo esc_html(t('pay_again')); ?></a>
					<?php if (is_user_logged_in()) : ?>
						<a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>" class="button rivan-btn rivan-btn--ghost pay"><?php echo esc_html(t('account')); ?></a>
					<?php endif; ?>
				</p>
			</div>
		<?php else : ?>
			<div class="rivan-thankyou__hero">
				<div class="rivan-thankyou__check" aria-hidden="true">✓</div>
				<p class="rivan-thankyou__brand">Rivan Sushi</p>
				<?php wc_get_template('checkout/order-received.php', ['order' => $order]); ?>
				<p class="rivan-thankyou__hint"><?php echo esc_html(t('order_received_hint')); ?></p>
			</div>

			<ul class="woocommerce-order-overview woocommerce-thankyou-order-details order_details rivan-thankyou__overview">
				<li class="woocommerce-order-overview__order order">
					<span><?php echo esc_html(t('order_number')); ?></span>
					<strong><?php echo $order->get_order_number(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
				</li>
				<li class="woocommerce-order-overview__date date">
					<span><?php echo esc_html(t('order_date')); ?></span>
					<strong><?php echo wc_format_datetime($order->get_date_created()); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
				</li>
				<?php if (is_user_logged_in() && $order->get_user_id() === get_current_user_id() && $order->get_billing_email()) : ?>
					<li class="woocommerce-order-overview__email email">
						<span><?php echo esc_html(t('order_email')); ?></span>
						<strong><?php echo esc_html($order->get_billing_email()); ?></strong>
					</li>
				<?php endif; ?>
				<li class="woocommerce-order-overview__total total">
					<span><?php echo esc_html(t('cart_total')); ?></span>
					<strong><?php echo $order->get_formatted_order_total(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></strong>
				</li>
				<?php if ($order->get_payment_method_title()) : ?>
					<li class="woocommerce-order-overview__payment-method method">
						<span><?php echo esc_html(t('payment_method')); ?></span>
						<strong><?php echo wp_kses_post($order->get_payment_method_title()); ?></strong>
					</li>
				<?php endif; ?>
			</ul>

			<div class="rivan-thankyou__actions">
				<a class="rivan-btn rivan-btn--primary" href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">
					<?php echo esc_html(t('back_to_shop')); ?>
				</a>
				<?php if (is_user_logged_in()) : ?>
					<a class="rivan-btn rivan-btn--ghost" href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>">
						<?php echo esc_html(t('orders')); ?>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="rivan-thankyou__details">
			<?php do_action('woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id()); ?>
			<?php do_action('woocommerce_thankyou', $order->get_id()); ?>
		</div>

	<?php else : ?>
		<div class="rivan-thankyou__hero">
			<p class="rivan-thankyou__brand">Rivan Sushi</p>
			<?php wc_get_template('checkout/order-received.php', ['order' => false]); ?>
			<a class="rivan-btn rivan-btn--primary" href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">
				<?php echo esc_html(t('back_to_shop')); ?>
			</a>
		</div>
	<?php endif; ?>

</div>
