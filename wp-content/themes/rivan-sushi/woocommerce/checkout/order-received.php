<?php
/**
 * Order received message.
 *
 * @package RivanSushi
 * @version 8.8.0
 *
 * @var WC_Order|false $order
 */

defined('ABSPATH') || exit;

use function Rivan\I18n\t;

$message = apply_filters(
	'woocommerce_thankyou_order_received_text',
	t('order_received'),
	$order
);
?>

<h1 class="woocommerce-notice woocommerce-notice--success woocommerce-thankyou-order-received rivan-thankyou__title">
	<?php echo esc_html(is_string($message) ? $message : t('order_received')); ?>
</h1>
