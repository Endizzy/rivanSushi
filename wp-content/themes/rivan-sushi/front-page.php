<?php
/**
 * Front page — shop-first like reference.
 *
 * @package RivanSushi
 */

declare(strict_types=1);

get_header();

use function Rivan\I18n\t;
?>

<section class="rivan-hero">
	<div class="rivan-hero__copy">
		<p class="rivan-hero__brand">Rivan Sushi</p>
		<h1 class="rivan-hero__title"><?php echo esc_html(t('hero_title')); ?></h1>
		<p class="rivan-hero__sub"><?php echo esc_html(t('hero_subtitle')); ?></p>
		<?php if (function_exists('wc_get_page_id')) : ?>
			<a class="rivan-btn rivan-btn--primary" href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>">
				<?php echo esc_html(t('all_products')); ?>
			</a>
		<?php endif; ?>
	</div>
	<div class="rivan-hero__visual" role="img" aria-label="Rivan Sushi"></div>
</section>

<section class="rivan-section rivan-section--products">
	<div class="rivan-container">
		<header class="rivan-section__head">
			<h2><?php echo esc_html(t('promo_sets')); ?></h2>
		</header>

		<?php if (function_exists('woocommerce_product_loop')) : ?>
			<?php
			$q = new WP_Query([
				'post_type'      => 'product',
				'posts_per_page' => 8,
				'meta_key'       => '_sale_price',
				'orderby'        => 'meta_value_num',
				'order'          => 'ASC',
			]);

			if (!$q->have_posts()) {
				$q = new WP_Query([
					'post_type'      => 'product',
					'posts_per_page' => 8,
				]);
			}
			?>

			<?php if ($q->have_posts()) : ?>
				<ul class="products rivan-products columns-4">
					<?php
					while ($q->have_posts()) :
						$q->the_post();
						wc_get_template_part('content', 'product');
					endwhile;
					wp_reset_postdata();
					?>
				</ul>
			<?php else : ?>
				<p class="rivan-empty"><?php echo esc_html(t('all_products')); ?> — WooCommerce products will appear here.</p>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</section>

<section class="rivan-section rivan-section--cats">
	<div class="rivan-container">
		<header class="rivan-section__head">
			<h2><?php echo esc_html(t('categories')); ?></h2>
		</header>
		<ul class="rivan-cat-grid">
			<?php foreach (\Rivan\WooCommerce\category_nav_items() as $item) : ?>
				<li>
					<a class="rivan-cat-tile<?php echo !empty($item['image']) ? ' rivan-cat-tile--has-image' : ''; ?>" href="<?php echo esc_url($item['url']); ?>">
						<?php if (!empty($item['image'])) : ?>
							<span class="rivan-cat-tile__media" aria-hidden="true">
								<img src="<?php echo esc_url($item['image']); ?>" alt="" loading="lazy" decoding="async">
							</span>
						<?php endif; ?>
						<span><?php echo esc_html($item['name']); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="rivan-section rivan-section--about">
	<div class="rivan-container rivan-about">
		<h2><?php echo esc_html(t('tagline')); ?></h2>
		<p><?php echo esc_html(t('about_short')); ?></p>
	</div>
</section>

<?php
get_footer();
