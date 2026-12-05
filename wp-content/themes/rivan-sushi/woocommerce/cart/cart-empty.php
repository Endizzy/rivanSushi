<?php
/**
 * Empty cart — branded.
 *
 * @package RivanSushi
 * @version 7.0.1
 */

defined('ABSPATH') || exit;

use function Rivan\I18n\t;

remove_action('woocommerce_cart_is_empty', 'wc_empty_cart_message', 10);
do_action('woocommerce_cart_is_empty');
?>

<div class="rivan-cart-empty">
	<div class="rivan-cart-empty__icon" aria-hidden="true">
		<svg viewBox="0 0 24 24" width="42" height="42" fill="none" stroke="currentColor" stroke-width="1.6">
			<path d="M6 6h15l-1.5 9h-12z"/><path d="M6 6 5 3H2"/><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/>
		</svg>
	</div>
	<p class="rivan-cart-empty__brand">Rivan Sushi</p>
	<h2 class="rivan-cart-empty__title"><?php echo esc_html(t('empty_cart')); ?></h2>
	<p class="rivan-cart-empty__text"><?php echo esc_html(t('empty_cart_hint')); ?></p>

	<?php if (wc_get_page_id('shop') > 0) : ?>
		<p class="return-to-shop">
			<a class="rivan-btn rivan-btn--primary button wc-backward" href="<?php echo esc_url(apply_filters('woocommerce_return_to_shop_redirect', wc_get_page_permalink('shop'))); ?>">
				<?php echo esc_html(t('back_to_shop')); ?>
			</a>
		</p>
	<?php endif; ?>
</div>
