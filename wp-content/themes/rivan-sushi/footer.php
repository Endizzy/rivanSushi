<?php
/**
 * Footer template.
 *
 * @package RivanSushi
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

use function Rivan\I18n\t;
use function Rivan\WooCommerce\category_nav_items;

$footer_logo_url = RIVAN_THEME_URI . '/assets/img/logo-icon-white.png';

$news_query = new WP_Query([
	'post_type'           => 'post',
	'posts_per_page'      => 2,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
]);

$order_cats = array_slice(category_nav_items(), 0, 6);

/** @var array<string, string> $social_links */
$social_links = apply_filters('rivan_social_links', [
	'facebook'  => (string) get_theme_mod('rivan_facebook', ''),
	'instagram' => (string) get_theme_mod('rivan_instagram', ''),
	'tiktok'    => (string) get_theme_mod('rivan_tiktok', ''),
]);

$posts_page_id  = (int) get_option('page_for_posts');
$news_archive   = $posts_page_id ? get_permalink($posts_page_id) : home_url('/');
$shop_url       = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/');

?>
</main>

<footer class="rivan-footer">
	<div class="rivan-footer__inner">
		<div class="rivan-footer__cols">
			<section class="rivan-footer__col" aria-labelledby="rivan-footer-news">
				<h3 id="rivan-footer-news"><?php echo esc_html(t('news')); ?></h3>
				<?php if ($news_query->have_posts()) : ?>
					<ul class="rivan-footer__news">
						<?php
						while ($news_query->have_posts()) :
							$news_query->the_post();
							$thumb = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail');
							?>
							<li>
								<a class="rivan-footer__news-item" href="<?php the_permalink(); ?>">
									<span class="rivan-footer__news-thumb" aria-hidden="true">
										<?php if ($thumb) : ?>
											<img src="<?php echo esc_url($thumb); ?>" alt="" width="56" height="56" loading="lazy" decoding="async">
										<?php else : ?>
											<svg viewBox="0 0 56 56" width="56" height="56" fill="none">
												<rect width="56" height="56" fill="#2c2118"/>
												<path d="M14 36c3-10 25-10 28 0v6H14v-6z" fill="#3a2c20" stroke="#e07828" stroke-width="1.2"/>
												<circle cx="28" cy="24" r="5" fill="#e07828"/>
											</svg>
										<?php endif; ?>
									</span>
									<span class="rivan-footer__news-title"><?php the_title(); ?></span>
								</a>
							</li>
						<?php endwhile; ?>
					</ul>
					<a class="rivan-footer__more" href="<?php echo esc_url((string) $news_archive); ?>"><?php echo esc_html(t('view_all')); ?></a>
					<?php
					wp_reset_postdata();
					?>
				<?php else : ?>
					<p class="rivan-footer__empty"><?php echo esc_html(t('news_empty')); ?></p>
				<?php endif; ?>
			</section>

			<nav class="rivan-footer__col" aria-labelledby="rivan-footer-nav">
				<h3 id="rivan-footer-nav"><?php echo esc_html(t('navigation')); ?></h3>
				<ul class="rivan-footer__links">
					<li><a href="<?php echo esc_url(home_url('/piegade/')); ?>"><?php echo esc_html(t('delivery')); ?></a></li>
					<li><a href="<?php echo esc_url(home_url('/kontakti/')); ?>"><?php echo esc_html(t('contacts')); ?></a></li>
					<li><a href="<?php echo esc_url(home_url('/alergeni/')); ?>"><?php echo esc_html(t('allergens')); ?></a></li>
				</ul>
			</nav>

			<nav class="rivan-footer__col" aria-labelledby="rivan-footer-order">
				<h3 id="rivan-footer-order"><?php echo esc_html(t('order')); ?></h3>
				<ul class="rivan-footer__links">
					<?php if ($order_cats) : ?>
						<?php foreach ($order_cats as $cat) : ?>
							<li>
								<a href="<?php echo esc_url($cat['url']); ?>"><?php echo esc_html($cat['name']); ?></a>
							</li>
						<?php endforeach; ?>
					<?php else : ?>
						<li>
							<a href="<?php echo esc_url((string) $shop_url); ?>"><?php echo esc_html(t('all_products')); ?></a>
						</li>
					<?php endif; ?>
				</ul>
			</nav>

			<div class="rivan-footer__col rivan-footer__col--brand">
				<a class="rivan-footer__cta" href="<?php echo esc_url((string) $shop_url); ?>">
					<span class="rivan-footer__cta-logo" aria-hidden="true">
						<img src="<?php echo esc_url($footer_logo_url); ?>" alt="" width="64" height="64" decoding="async">
					</span>
					<span class="rivan-footer__cta-text"><?php echo esc_html(t('order_delivery_cta')); ?></span>
				</a>

				<p class="rivan-footer__social-label"><?php echo esc_html(t('follow_us')); ?></p>
				<ul class="rivan-footer__social">
					<li>
						<?php if (($social_links['facebook'] ?? '') !== '') : ?>
							<a class="rivan-footer__social-link" href="<?php echo esc_url($social_links['facebook']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
								<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M14.5 8.5V7.2c0-.7.5-1.2 1.2-1.2H17V3h-2.1C12.4 3 11 4.4 11 6.4v2.1H9v3h2V21h3.5v-9.5h2.4l.6-3z"/></svg>
							</a>
						<?php else : ?>
							<span class="rivan-footer__social-link rivan-footer__social-link--muted" aria-hidden="true">
								<svg viewBox="0 0 24 24" width="18" height="18"><path fill="currentColor" d="M14.5 8.5V7.2c0-.7.5-1.2 1.2-1.2H17V3h-2.1C12.4 3 11 4.4 11 6.4v2.1H9v3h2V21h3.5v-9.5h2.4l.6-3z"/></svg>
							</span>
						<?php endif; ?>
					</li>
					<li>
						<?php if (($social_links['instagram'] ?? '') !== '') : ?>
							<a class="rivan-footer__social-link" href="<?php echo esc_url($social_links['instagram']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
								<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M12 7.2A4.8 4.8 0 1 0 16.8 12 4.8 4.8 0 0 0 12 7.2zm0 7.9A3.1 3.1 0 1 1 15.1 12 3.1 3.1 0 0 1 12 15.1zm6.1-8.9a1.1 1.1 0 1 1-1.1-1.1 1.1 1.1 0 0 1 1.1 1.1zM12 4.6c-2 0-2.3 0-3.1.1a4.3 4.3 0 0 0-2.9 1.1 4.3 4.3 0 0 0-1.1 2.9c-.1.8-.1 1.1-.1 3.1s0 2.3.1 3.1a4.3 4.3 0 0 0 1.1 2.9 4.3 4.3 0 0 0 2.9 1.1c.8.1 1.1.1 3.1.1s2.3 0 3.1-.1a4.3 4.3 0 0 0 2.9-1.1 4.3 4.3 0 0 0 1.1-2.9c.1-.8.1-1.1.1-3.1s0-2.3-.1-3.1a4.3 4.3 0 0 0-1.1-2.9 4.3 4.3 0 0 0-2.9-1.1c-.8-.1-1.1-.1-3.1-.1zm0 1.5c2 0 2.2 0 3 .1a2.8 2.8 0 0 1 1.9.7 2.8 2.8 0 0 1 .7 1.9c.1.8.1 1 .1 3s0 2.2-.1 3a2.8 2.8 0 0 1-.7 1.9 2.8 2.8 0 0 1-1.9.7c-.8.1-1 .1-3 .1s-2.2 0-3-.1a2.8 2.8 0 0 1-1.9-.7 2.8 2.8 0 0 1-.7-1.9c-.1-.8-.1-1-.1-3s0-2.2.1-3a2.8 2.8 0 0 1 .7-1.9 2.8 2.8 0 0 1 1.9-.7c.8-.1 1-.1 3-.1z"/></svg>
							</a>
						<?php else : ?>
							<span class="rivan-footer__social-link rivan-footer__social-link--muted" aria-hidden="true">
								<svg viewBox="0 0 24 24" width="18" height="18"><path fill="currentColor" d="M12 7.2A4.8 4.8 0 1 0 16.8 12 4.8 4.8 0 0 0 12 7.2zm0 7.9A3.1 3.1 0 1 1 15.1 12 3.1 3.1 0 0 1 12 15.1zm6.1-8.9a1.1 1.1 0 1 1-1.1-1.1 1.1 1.1 0 0 1 1.1 1.1zM12 4.6c-2 0-2.3 0-3.1.1a4.3 4.3 0 0 0-2.9 1.1 4.3 4.3 0 0 0-1.1 2.9c-.1.8-.1 1.1-.1 3.1s0 2.3.1 3.1a4.3 4.3 0 0 0 1.1 2.9 4.3 4.3 0 0 0 2.9 1.1c.8.1 1.1.1 3.1.1s2.3 0 3.1-.1a4.3 4.3 0 0 0 2.9-1.1 4.3 4.3 0 0 0 1.1-2.9c.1-.8.1-1.1.1-3.1s0-2.3-.1-3.1a4.3 4.3 0 0 0-1.1-2.9 4.3 4.3 0 0 0-2.9-1.1c-.8-.1-1.1-.1-3.1-.1zm0 1.5c2 0 2.2 0 3 .1a2.8 2.8 0 0 1 1.9.7 2.8 2.8 0 0 1 .7 1.9c.1.8.1 1 .1 3s0 2.2-.1 3a2.8 2.8 0 0 1-.7 1.9 2.8 2.8 0 0 1-1.9.7c-.8.1-1 .1-3 .1s-2.2 0-3-.1a2.8 2.8 0 0 1-1.9-.7 2.8 2.8 0 0 1-.7-1.9c-.1-.8-.1-1-.1-3s0-2.2.1-3a2.8 2.8 0 0 1 .7-1.9 2.8 2.8 0 0 1 1.9-.7c.8-.1 1-.1 3-.1z"/></svg>
							</span>
						<?php endif; ?>
					</li>
					<li>
						<?php if (($social_links['tiktok'] ?? '') !== '') : ?>
							<a class="rivan-footer__social-link" href="<?php echo esc_url($social_links['tiktok']); ?>" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
								<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M19.6 8.3a6.7 6.7 0 0 1-3.9-1.2v7.1a5.5 5.5 0 1 1-4.7-5.4v2.5a3 3 0 1 0 2.1 2.9V3h2.4a4.4 4.4 0 0 0 4.1 4.1v1.2z"/></svg>
							</a>
						<?php else : ?>
							<span class="rivan-footer__social-link rivan-footer__social-link--muted" aria-hidden="true">
								<svg viewBox="0 0 24 24" width="18" height="18"><path fill="currentColor" d="M19.6 8.3a6.7 6.7 0 0 1-3.9-1.2v7.1a5.5 5.5 0 1 1-4.7-5.4v2.5a3 3 0 1 0 2.1 2.9V3h2.4a4.4 4.4 0 0 0 4.1 4.1v1.2z"/></svg>
							</span>
						<?php endif; ?>
					</li>
				</ul>
			</div>
		</div>

		<section class="rivan-footer__subscribe" aria-labelledby="rivan-footer-subscribe">
			<div class="rivan-footer__subscribe-copy">
				<h3 id="rivan-footer-subscribe"><?php echo esc_html(t('subscribe_title')); ?></h3>
				<p><?php echo esc_html(t('subscribe_lead')); ?></p>
			</div>
			<div class="rivan-footer__subscribe-art" aria-hidden="true">
				<svg viewBox="0 0 120 72" width="120" height="72" fill="none">
					<ellipse cx="46" cy="48" rx="28" ry="14" fill="rgba(224,120,40,0.18)"/>
					<path d="M28 40c4-16 32-16 36 0-4 12-32 12-36 0z" fill="#f4ebe0" stroke="#e07828" stroke-width="1.5"/>
					<path d="M38 34c2-4 14-4 16 0" stroke="#e07828" stroke-width="2" stroke-linecap="round"/>
					<circle cx="46" cy="38" r="3.5" fill="#c0392b"/>
					<path d="M72 44c6-18 34-14 34 4-6 12-30 10-34-4z" fill="#fff8f0" stroke="#e07828" stroke-width="1.5"/>
					<path d="M84 36c8-2 16 2 18 8" stroke="#3d2c1e" stroke-width="2" stroke-linecap="round"/>
					<circle cx="90" cy="42" r="2.5" fill="#7b4aa8"/>
					<path d="M52 28c4-10 18-8 20 2" stroke="#f3ebe1" stroke-width="1.4" stroke-linecap="round"/>
				</svg>
			</div>
			<form class="rivan-footer__form" method="post" action="<?php echo esc_url(home_url('/')); ?>">
				<label class="screen-reader-text" for="rivan-footer-email"><?php echo esc_html(t('email_address')); ?></label>
				<input id="rivan-footer-email" type="email" name="rivan_newsletter_email" placeholder="<?php echo esc_attr(t('email_address')); ?>" required autocomplete="email">
				<button type="submit"><?php echo esc_html(t('subscribe')); ?></button>
			</form>
		</section>

		<div class="rivan-footer__bottom">
			<p class="rivan-footer__copy">&copy; 2026 Rivan Sushi</p>
			<p class="rivan-footer__legal">SIA &laquo;Rivan&raquo; · LV40203603100</p>
			<a class="rivan-footer__phone" href="tel:+37122000870">+371 22 000 870</a>
		</div>
	</div>
</footer>

<?php if (function_exists('wc_get_cart_url')) : ?>
	<a class="rivan-fab-cart" href="<?php echo esc_url(wc_get_cart_url()); ?>" aria-label="<?php echo esc_attr(t('cart')); ?>">
		<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
			<path d="M6 6h15l-1.5 9h-12z"/><path d="M6 6 5 3H2"/><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/>
		</svg>
		<?php \Rivan\WooCommerce\cart_count_markup(); ?>
	</a>
<?php endif; ?>

<?php
if (class_exists('WooCommerce')) {
	get_template_part('template-parts/product-modal');
}
?>

<?php wp_footer(); ?>
</body>
</html>
