<?php
/**
 * Result count — Rivan styled / i18n.
 *
 * @package RivanSushi
 * @version 10.8.0
 */

defined('ABSPATH') || exit;

use function Rivan\I18n\t;
?>
<p class="woocommerce-result-count rivan-shop-count" role="status" aria-relevant="all" <?php echo (empty($orderedby) || 1 === (int) $total) ? '' : 'data-is-sorted-by="true"'; ?>>
	<?php
	if (1 === (int) $total) {
		echo esc_html(t('sort_showing_one'));
	} elseif ($total <= $per_page || -1 === $per_page) {
		echo esc_html(sprintf(t('sort_showing_all'), (int) $total));
	} else {
		$first = ($per_page * $current) - $per_page + 1;
		$last  = min($total, $per_page * $current);
		echo esc_html(sprintf(t('sort_showing_range'), (int) $first, (int) $last, (int) $total));
	}
	?>
</p>
