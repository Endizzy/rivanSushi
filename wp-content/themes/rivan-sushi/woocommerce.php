<?php
/**
 * WooCommerce wrapper.
 *
 * @package RivanSushi
 */

declare(strict_types=1);

get_header();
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
		} elseif (function_exists('is_shop') && (is_shop() || is_product_taxonomy())) {
			?>
			<div class="rivan-hero rivan-hero--shop">
				<div class="rivan-hero__copy">
					<p class="rivan-hero__brand">Rivan Sushi</p>
					<h1 class="rivan-hero__title"><?php echo esc_html(\Rivan\I18n\t('hero_title')); ?></h1>
					<p class="rivan-hero__sub"><?php echo esc_html(\Rivan\I18n\t('hero_subtitle')); ?></p>
				</div>
				<div class="rivan-hero__visual" role="img" aria-label=""></div>
			</div>
			<?php
		}
		?>

		<?php woocommerce_content(); ?>
	</div>
</section>

<?php
get_footer();
