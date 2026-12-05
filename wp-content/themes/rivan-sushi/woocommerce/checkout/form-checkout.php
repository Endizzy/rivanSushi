<?php
/**
 * Checkout form — branded layout.
 *
 * @package RivanSushi
 * @version 9.4.0
 */

defined('ABSPATH') || exit;

use function Rivan\I18n\t;

do_action('woocommerce_before_checkout_form', $checkout);

if (!$checkout->is_registration_enabled() && $checkout->is_registration_required() && !is_user_logged_in()) {
	echo esc_html(apply_filters('woocommerce_checkout_must_be_logged_in_message', __('You must be logged in to checkout.', 'woocommerce')));
	return;
}
?>

<div class="rivan-checkout">
	<header class="rivan-checkout__head">
		<p class="rivan-checkout__brand">Rivan Sushi</p>
		<h1 class="rivan-checkout__title"><?php echo esc_html(t('checkout_title')); ?></h1>
		<p class="rivan-checkout__lead"><?php echo esc_html(t('checkout_lead')); ?></p>
	</header>

	<form name="checkout" method="post" class="checkout woocommerce-checkout rivan-checkout__form" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data" aria-label="<?php echo esc_attr(t('checkout')); ?>">

		<?php if ($checkout->get_checkout_fields()) : ?>
			<?php do_action('woocommerce_checkout_before_customer_details'); ?>

			<div class="rivan-checkout__details col2-set" id="customer_details">
				<section class="rivan-checkout__card col-1">
					<?php do_action('woocommerce_checkout_billing'); ?>
				</section>

				<section class="rivan-checkout__card col-2">
					<?php do_action('woocommerce_checkout_shipping'); ?>
				</section>
			</div>

			<?php do_action('woocommerce_checkout_after_customer_details'); ?>
		<?php endif; ?>

		<?php do_action('woocommerce_checkout_before_order_review_heading'); ?>

		<section class="rivan-checkout__review">
			<h2 id="order_review_heading" class="rivan-checkout__review-title"><?php echo esc_html(t('your_order')); ?></h2>

			<?php do_action('woocommerce_checkout_before_order_review'); ?>

			<div id="order_review" class="woocommerce-checkout-review-order rivan-checkout__review-box">
				<?php do_action('woocommerce_checkout_order_review'); ?>
			</div>

			<?php do_action('woocommerce_checkout_after_order_review'); ?>
		</section>
	</form>
</div>

<?php do_action('woocommerce_after_checkout_form', $checkout); ?>
