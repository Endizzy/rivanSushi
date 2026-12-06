<?php
/**
 * WooCommerce wrapper.
 *
 * @package RivanSushi
 */

declare(strict_types=1);

get_header();

if (function_exists('is_shop') && is_shop() && !is_product_taxonomy()) {
	\Rivan\Banners\render_carousel('rivan-hero--shop');
}
?>

<section class="rivan-section rivan-section--woo">
	<div class="rivan-container">
		<?php
		if (is_product()) {
			?>
			<div class="rivan-product-top">
				<p class="rivan-product-top__brand">Rivan Sushi</p>
				<?php woocommerce_breadcrumb(); ?>
			</div>
			<?php
		} elseif (function_exists('is_product_taxonomy') && is_product_taxonomy()) {
			\Rivan\Banners\render_carousel('rivan-hero--contained');
		}
		?>

		<?php woocommerce_content(); ?>
	</div>
</section>

<?php
get_footer();
