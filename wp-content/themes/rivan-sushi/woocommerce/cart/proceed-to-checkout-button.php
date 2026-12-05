<?php
/**
 * Proceed to checkout button.
 *
 * @package RivanSushi
 * @version 7.0.1
 */

defined('ABSPATH') || exit;

use function Rivan\I18n\t;
?>

<a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="checkout-button button alt wc-forward rivan-btn rivan-btn--primary rivan-cart-checkout">
	<?php echo esc_html(t('checkout')); ?>
</a>
