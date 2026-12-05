<?php
/**
 * My Account dashboard.
 *
 * @package RivanSushi
 * @version 4.4.0
 */

defined('ABSPATH') || exit;

use function Rivan\I18n\t;

$allowed_html = [
	'a' => ['href' => true],
	'strong' => [],
];

$cards = [
	[
		'title' => t('orders'),
		'text'  => t('account_card_orders'),
		'url'   => wc_get_endpoint_url('orders'),
		'icon'  => 'orders',
	],
	[
		'title' => t('addresses'),
		'text'  => t('account_card_addresses'),
		'url'   => wc_get_endpoint_url('edit-address'),
		'icon'  => 'address',
	],
	[
		'title' => t('profile'),
		'text'  => t('account_card_profile'),
		'url'   => wc_get_endpoint_url('edit-account'),
		'icon'  => 'profile',
	],
];
?>

<header class="rivan-account-dash__head">
	<p class="rivan-account-dash__eyebrow">Rivan Sushi</p>
	<h2 class="rivan-account-dash__title">
		<?php
		printf(
			/* translators: %s: user display name */
			esc_html(t('account_hello')),
			esc_html($current_user->display_name)
		);
		?>
	</h2>
	<p class="rivan-account-dash__lead"><?php echo esc_html(t('account_intro')); ?></p>
</header>

<div class="rivan-account-cards">
	<?php foreach ($cards as $card) : ?>
		<a class="rivan-account-card" href="<?php echo esc_url($card['url']); ?>">
			<span class="rivan-account-card__icon rivan-account-card__icon--<?php echo esc_attr($card['icon']); ?>" aria-hidden="true"></span>
			<span class="rivan-account-card__body">
				<strong><?php echo esc_html($card['title']); ?></strong>
				<span><?php echo esc_html($card['text']); ?></span>
			</span>
			<span class="rivan-account-card__arrow" aria-hidden="true">→</span>
		</a>
	<?php endforeach; ?>
</div>

<p class="rivan-account-dash__logout">
	<?php
	printf(
		wp_kses(t('account_not_you'), $allowed_html),
		esc_url(wc_logout_url())
	);
	?>
</p>

<?php
do_action('woocommerce_account_dashboard');
do_action('woocommerce_before_my_account');
do_action('woocommerce_after_my_account');
