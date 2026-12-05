<?php
/**
 * My Account navigation.
 *
 * @package RivanSushi
 * @version 9.3.0
 */

defined('ABSPATH') || exit;

use function Rivan\I18n\t;

do_action('woocommerce_before_account_navigation');

$user = wp_get_current_user();
$name = $user->display_name ?: $user->user_login;
$initial = function_exists('mb_substr')
	? mb_strtoupper(mb_substr($name, 0, 1))
	: strtoupper(substr($name, 0, 1));

$icons = [
	'dashboard'       => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 10.5 12 4l8 6.5V20a1 1 0 0 1-1 1h-5v-6H10v6H5a1 1 0 0 1-1-1v-9.5z"/></svg>',
	'orders'          => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M7 4h10l1 4H6l1-4z"/><path d="M6 8h12l-1 12H7L6 8z"/><path d="M9 12h6"/></svg>',
	'downloads'       => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 4v10"/><path d="m8 10 4 4 4-4"/><path d="M5 18h14"/></svg>',
	'edit-address'    => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>',
	'payment-methods' => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3 10h18"/><path d="M7 15h4"/></svg>',
	'edit-account'    => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="3.5"/><path d="M5 19c1.5-3.5 4-5 7-5s5.5 1.5 7 5"/></svg>',
	'customer-logout' => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 7V5a2 2 0 0 1 2-2h7v18h-7a2 2 0 0 1-2-2v-2"/><path d="M15 12H3"/><path d="m6 9-3 3 3 3"/></svg>',
];
?>

<aside class="woocommerce-MyAccount-navigation rivan-account-nav" aria-label="<?php echo esc_attr(t('account')); ?>">
	<div class="rivan-account-nav__profile">
		<span class="rivan-account-nav__avatar" aria-hidden="true"><?php echo esc_html($initial); ?></span>
		<div class="rivan-account-nav__meta">
			<p class="rivan-account-nav__eyebrow"><?php echo esc_html(t('account')); ?></p>
			<strong class="rivan-account-nav__name"><?php echo esc_html($name); ?></strong>
		</div>
	</div>

	<ul class="rivan-account-nav__list">
		<?php foreach (wc_get_account_menu_items() as $endpoint => $label) : ?>
			<li class="<?php echo esc_attr(wc_get_account_menu_item_classes($endpoint)); ?>">
				<a href="<?php echo esc_url(wc_get_account_endpoint_url($endpoint)); ?>" <?php echo wc_is_current_account_menu_item($endpoint) ? 'aria-current="page"' : ''; ?>>
					<span class="rivan-account-nav__icon" aria-hidden="true">
						<?php echo $icons[$endpoint] ?? $icons['dashboard']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
					<span class="rivan-account-nav__label"><?php echo esc_html($label); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</aside>

<?php do_action('woocommerce_after_account_navigation'); ?>
