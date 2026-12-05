<?php
/**
 * My Account — layout shell.
 *
 * @package RivanSushi
 * @version 3.5.0
 */

defined('ABSPATH') || exit;
?>

<div class="rivan-account-shell">
	<?php do_action('woocommerce_account_navigation'); ?>

	<div class="woocommerce-MyAccount-content rivan-account-panel">
		<?php do_action('woocommerce_account_content'); ?>
	</div>
</div>
