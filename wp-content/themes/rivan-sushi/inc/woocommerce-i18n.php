<?php
/**
 * Route WooCommerce / theme UI strings through Rivan\I18n\t().
 *
 * WC styles/locale alone do not follow the site language switcher (/ru/, /en/).
 *
 * @package RivanSushi
 */

declare(strict_types=1);

namespace Rivan\WooCommerceI18n;

if (!defined('ABSPATH')) {
	exit;
}

function bootstrap(): void {
	add_filter('gettext', __NAMESPACE__ . '\\filter_gettext', 20, 3);
	add_filter('gettext_with_context', __NAMESPACE__ . '\\filter_gettext_with_context', 20, 4);
	add_filter('ngettext', __NAMESPACE__ . '\\filter_ngettext', 20, 5);

	add_filter('woocommerce_account_menu_items', __NAMESPACE__ . '\\account_menu_items');
	add_filter('woocommerce_default_address_fields', __NAMESPACE__ . '\\default_address_fields');
	add_filter('woocommerce_billing_fields', __NAMESPACE__ . '\\billing_fields');
	add_filter('woocommerce_shipping_fields', __NAMESPACE__ . '\\shipping_fields');
	add_filter('woocommerce_checkout_fields', __NAMESPACE__ . '\\checkout_fields');
	add_filter('woocommerce_checkout_must_be_logged_in_message', static fn(): string => \Rivan\I18n\t('checkout_must_login'));
	add_filter('woocommerce_my_account_my_address_description', static fn(): string => \Rivan\I18n\t('account_addresses_intro'));
	add_filter('woocommerce_order_again_button_text', static fn(): string => \Rivan\I18n\t('order_again'));
}

/**
 * English WC msgid → catalog key.
 *
 * @return array<string, string>
 */
function string_map(): array {
	static $map = null;
	if ($map !== null) {
		return $map;
	}

	$map = [
		// Auth / account forms
		'Username or email address' => 'auth_username_or_email',
		'Username or email' => 'auth_username_or_email',
		'Password' => 'auth_password',
		'Remember me' => 'auth_remember_me',
		'Log in' => 'login',
		'Login' => 'login',
		'Lost your password?' => 'auth_lost_password',
		'Lost your password' => 'auth_lost_password',
		'Username' => 'auth_username',
		'Email address' => 'email_address',
		'A link to set a new password will be sent to your email address.' => 'auth_password_link_hint',
		'Register' => 'register',
		'Show password' => 'auth_show_password',
		'Hide password' => 'auth_hide_password',
		'Reset password' => 'auth_reset_password',
		'Enter a new password below.' => 'auth_enter_new_password',
		'New password' => 'auth_new_password',
		'Re-enter new password' => 'auth_confirm_password',
		'Confirm new password' => 'auth_confirm_password',
		'Save' => 'auth_save',
		'Lost password' => 'auth_lost_password_title',
		'Forgot password?' => 'auth_lost_password',
		'Please enter your username or email address. You will receive a link to create a new password via email.' => 'auth_lost_password_lead',
		'Password reset email has been sent.' => 'auth_reset_email_sent',
		'First name' => 'checkout_first_name',
		'Last name' => 'checkout_last_name',
		'Display name' => 'auth_display_name',
		'This will be how your name will be displayed in the account section and in reviews' => 'auth_display_name_hint',
		'Current password (leave blank to leave unchanged)' => 'auth_current_password',
		'New password (leave blank to leave unchanged)' => 'auth_new_password_optional',
		'Save changes' => 'auth_save_changes',
		'Password changed successfully.' => 'auth_password_changed',
		'Account details changed successfully.' => 'auth_details_changed',

		// Account navigation / pages
		'Dashboard' => 'account_dashboard',
		'Orders' => 'orders',
		'Downloads' => 'account_downloads',
		'Addresses' => 'addresses',
		'Payment methods' => 'account_payment_methods',
		'Account details' => 'account_details',
		'Log out' => 'logout',
		'Logout' => 'logout',
		'Billing address' => 'billing_address',
		'Shipping address' => 'shipping_address',
		'Add address' => 'add_address',
		'Edit' => 'edit',
		'Delete' => 'delete',
		'Save address' => 'save_address',
		'You have not set up this type of address yet.' => 'address_not_set',
		'The following addresses will be used on the checkout page by default.' => 'account_addresses_intro',
		'No order has been made yet.' => 'no_orders',
		'Browse products' => 'browse_products',
		'Order' => 'order_label',
		'Date' => 'order_date',
		'Status' => 'order_status',
		'Total' => 'cart_total',
		'Actions' => 'actions',
		'View' => 'view',
		'Pay' => 'pay',
		'Cancel' => 'cancel',
		'Order again' => 'order_again',
		'No downloads available yet.' => 'no_downloads',
		'Go shop' => 'back_to_shop',
		'Recent orders' => 'recent_orders',
		'Hello %1$s (not %1$s? <a href="%2$s">Log out</a>)' => 'account_hello_logout_html',

		// Cart
		'Remove %s from cart' => 'cart_remove',
		'Remove this item' => 'cart_remove_item',
		'%s quantity' => 'quantity_named',
		'Quantity' => 'quantity',
		'Product quantity' => 'quantity',
		'Product' => 'product',
		'Price' => 'price',
		'Subtotal' => 'cart_subtotal',
		'Coupon code' => 'coupon_code',
		'Apply coupon' => 'apply_coupon',
		'Update cart' => 'update_cart',
		'Cart totals' => 'cart_totals',
		'Proceed to checkout' => 'checkout',
		'Continue shopping' => 'continue_shopping',
		'Your cart is currently empty.' => 'empty_cart',
		'Return to shop' => 'back_to_shop',
		'Coupon:' => 'coupon_label',
		'Coupon: %s' => 'coupon_label_named',
		'[Remove]' => 'remove_bracket',
		'Remove' => 'remove',
		'Free shipping' => 'free_shipping',
		'Free!' => 'free',
		'Shipping' => 'delivery',
		'Calculate shipping' => 'calculate_shipping',
		'Change address' => 'change_address',
		'Shipping to %s.' => 'shipping_to',
		'Enter your address to view shipping options.' => 'shipping_enter_address',
		'There are no shipping options available. Please ensure that your address has been entered correctly, or contact us if you need any help.' => 'shipping_none',
		'Shipping costs are calculated during checkout.' => 'shipping_calc_checkout',

		// Checkout
		'You must be logged in to checkout.' => 'checkout_must_login',
		'Billing details' => 'checkout_billing_details',
		'Billing &amp; Shipping' => 'checkout_billing_shipping',
		'Ship to a different address?' => 'checkout_ship_to_different',
		'Additional information' => 'checkout_additional_info',
		'Order notes' => 'checkout_order_notes',
		'Notes about your order, e.g. special notes for delivery.' => 'checkout_order_notes_placeholder',
		'Create an account?' => 'checkout_create_account',
		'Create an account password' => 'checkout_account_password',
		'Company name' => 'checkout_company',
		'Country / Region' => 'checkout_country',
		'Country' => 'checkout_country',
		'Street address' => 'checkout_address_1',
		'House number and street name' => 'checkout_address_1_placeholder',
		'Apartment, suite, unit, etc. (optional)' => 'checkout_address_2_placeholder',
		'Apartment, suite, unit, etc.' => 'checkout_address_2',
		'Town / City' => 'checkout_city',
		'State / County' => 'checkout_state',
		'Postcode / ZIP' => 'checkout_postcode',
		'Phone' => 'checkout_phone',
		'Email' => 'email_address',
		'Place order' => 'place_order',
		'Your order' => 'your_order',
		'Have a coupon?' => 'have_coupon',
		'Click here to enter your code' => 'coupon_click_enter',
		'If you have a coupon code, please apply it below.' => 'coupon_apply_below',
		'Sorry, it seems that there are no available payment methods. Please contact us if you require assistance or wish to make alternate arrangements.' => 'payment_none_available',
		'Please fill in your details above to see available payment methods.' => 'payment_fill_details',
		'Unfortunately your order cannot be processed as the originating bank/merchant has declined your transaction. Please attempt your purchase again.' => 'order_failed_text',
		'I have read and agree to the website %s' => 'checkout_terms',
		'terms and conditions' => 'terms_and_conditions',
		'Privacy policy' => 'privacy_policy',
		'Returning customer?' => 'returning_customer',
		'Click here to login' => 'click_to_login',

		// Misc shop
		'Sale!' => 'badge_sale',
		'Related products' => 'related_products',
		'Description' => 'product_description',
		'Additional information' => 'checkout_additional_info',
		'Reviews' => 'product_reviews',
		'Out of stock' => 'out_of_stock',
		'In stock' => 'in_stock',
		'Add to cart' => 'add_to_cart',
		'View cart' => 'view_cart',
		'No products were found matching your selection.' => 'no_products_found',
		'Search results' => 'search_results',
		'Default sorting' => 'sort_default',
		'Sort by popularity' => 'sort_popularity',
		'Sort by average rating' => 'sort_rating',
		'Sort by latest' => 'sort_latest',
		'Sort by price: low to high' => 'sort_price_asc',
		'Sort by price: high to low' => 'sort_price_desc',
	];

	return $map;
}

/**
 * @return array<string, string>
 */
function context_map(): array {
	return [
		'Street address' => 'checkout_address_1',
	];
}

function filter_gettext(string $translation, string $text, string $domain): string {
	// Front switcher only remaps WooCommerce; keep WP admin / theme textdomain intact.
	if ($domain !== 'woocommerce') {
		return $translation;
	}

	// Avoid remapping in wp-admin (except AJAX storefront calls).
	if (is_admin() && !wp_doing_ajax()) {
		return $translation;
	}

	$map = string_map();
	if (!isset($map[$text])) {
		return $translation;
	}

	$translated = \Rivan\I18n\t($map[$text]);
	return $translated !== $map[$text] ? $translated : $translation;
}

function filter_gettext_with_context(string $translation, string $text, string $context, string $domain): string {
	if ($domain !== 'woocommerce') {
		return $translation;
	}

	$ctx = context_map();
	if (isset($ctx[$text])) {
		$translated = \Rivan\I18n\t($ctx[$text]);
		return $translated !== $ctx[$text] ? $translated : $translation;
	}

	return filter_gettext($translation, $text, $domain);
}

function filter_ngettext(string $translation, string $single, string $plural, int $number, string $domain): string {
	if ($domain !== 'woocommerce') {
		return $translation;
	}

	// Prefer singular msgid mapping for format strings used with counts.
	$map = string_map();
	$key = $number === 1 ? $single : $plural;
	if (!isset($map[$key]) && isset($map[$single])) {
		$key = $single;
	}
	if (!isset($map[$key])) {
		return $translation;
	}

	$translated = \Rivan\I18n\t($map[$key]);
	return $translated !== $map[$key] ? $translated : $translation;
}

/**
 * @param array<string, string> $items
 * @return array<string, string>
 */
function account_menu_items(array $items): array {
	$keys = [
		'dashboard'       => 'account_dashboard',
		'orders'          => 'orders',
		'downloads'       => 'account_downloads',
		'edit-address'    => 'addresses',
		'payment-methods' => 'account_payment_methods',
		'edit-account'    => 'account_details',
		'customer-logout' => 'logout',
	];

	foreach ($keys as $endpoint => $string_key) {
		if (isset($items[$endpoint])) {
			$items[$endpoint] = \Rivan\I18n\t($string_key);
		}
	}

	return $items;
}

/**
 * @param array<string, array<string, mixed>> $fields
 * @return array<string, array<string, mixed>>
 */
function default_address_fields(array $fields): array {
	$labels = [
		'first_name' => 'checkout_first_name',
		'last_name'  => 'checkout_last_name',
		'company'    => 'checkout_company',
		'country'    => 'checkout_country',
		'address_1'  => 'checkout_address_1',
		'address_2'  => 'checkout_address_2',
		'city'       => 'checkout_city',
		'state'      => 'checkout_state',
		'postcode'   => 'checkout_postcode',
	];

	foreach ($labels as $field => $key) {
		if (isset($fields[$field])) {
			$fields[$field]['label'] = \Rivan\I18n\t($key);
		}
	}

	if (isset($fields['address_1']['placeholder'])) {
		$fields['address_1']['placeholder'] = \Rivan\I18n\t('checkout_address_1_placeholder');
	}
	if (isset($fields['address_2']['placeholder'])) {
		$fields['address_2']['placeholder'] = \Rivan\I18n\t('checkout_address_2_placeholder');
	}

	return $fields;
}

/**
 * @param array<string, array<string, mixed>> $fields
 * @return array<string, array<string, mixed>>
 */
function billing_fields(array $fields): array {
	if (isset($fields['billing_phone'])) {
		$fields['billing_phone']['label'] = \Rivan\I18n\t('checkout_phone');
	}
	if (isset($fields['billing_email'])) {
		$fields['billing_email']['label'] = \Rivan\I18n\t('email_address');
	}
	return $fields;
}

/**
 * @param array<string, array<string, mixed>> $fields
 * @return array<string, array<string, mixed>>
 */
function shipping_fields(array $fields): array {
	return $fields;
}

/**
 * @param array<string, array<string, array<string, mixed>>> $fields
 * @return array<string, array<string, array<string, mixed>>>
 */
function checkout_fields(array $fields): array {
	if (isset($fields['order']['order_comments'])) {
		$fields['order']['order_comments']['label'] = \Rivan\I18n\t('checkout_order_notes');
		$fields['order']['order_comments']['placeholder'] = \Rivan\I18n\t('checkout_order_notes_placeholder');
	}

	if (isset($fields['account']['account_password'])) {
		$fields['account']['account_password']['label'] = \Rivan\I18n\t('auth_password');
	}

	return $fields;
}
