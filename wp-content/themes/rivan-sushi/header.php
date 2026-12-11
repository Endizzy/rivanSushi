<?php
/**
 * Header template.
 *
 * @package RivanSushi
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

use function Rivan\I18n\t;
use function Rivan\I18n\current_lang;
use function Rivan\I18n\lang_labels;
use function Rivan\I18n\switch_url;
use function Rivan\WooCommerce\category_nav_items;
use function Rivan\WooCommerce\cart_count_markup;

$home_logo_url = RIVAN_THEME_URI . '/assets/img/logo.png';
$lang_code     = current_lang();
$lang_name     = lang_labels()[$lang_code] ?? strtoupper($lang_code);

?><!DOCTYPE html>
<html <?php language_attributes(); ?> lang="<?php echo esc_attr($lang_code); ?>">
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="rivan-skip" href="#content"><?php echo esc_html(t('skip_to_content')); ?></a>

<div class="rivan-promo-bar" role="note">
	<span><?php echo esc_html(t('promo_bar')); ?></span>
</div>

<header class="rivan-header">
	<div class="rivan-header__inner">
		<a class="rivan-brand" href="<?php echo esc_url(home_url('/')); ?>">
			<img class="rivan-brand__logo" src="<?php echo esc_url($home_logo_url); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" width="120" height="120" decoding="async">
		</a>

		<button class="rivan-nav-toggle" type="button" aria-expanded="false" aria-controls="rivan-cat-nav" data-rivan-nav-toggle>
			<span></span><span></span><span></span>
			<span class="screen-reader-text"><?php echo esc_html(t('menu_nav')); ?></span>
		</button>

		<nav id="rivan-cat-nav" class="rivan-cat-nav" aria-label="<?php echo esc_attr(t('categories')); ?>">
			<ul class="rivan-cat-nav__list">
				<li>
					<a class="rivan-cat-nav__link rivan-cat-nav__link--home" href="<?php echo esc_url(home_url('/')); ?>">
						<span class="rivan-cat-nav__icon rivan-cat-nav__icon--home" aria-hidden="true">
							<img src="<?php echo esc_url($home_logo_url); ?>" alt="" width="64" height="64" decoding="async">
						</span>
						<span class="rivan-cat-nav__label"><?php echo esc_html(t('home')); ?></span>
					</a>
				</li>
				<?php foreach (category_nav_items() as $item) : ?>
					<li>
						<a class="rivan-cat-nav__link" href="<?php echo esc_url($item['url']); ?>">
							<?php if (!empty($item['image'])) : ?>
								<span class="rivan-cat-nav__icon rivan-cat-nav__icon--img" aria-hidden="true">
									<img src="<?php echo esc_url($item['image']); ?>" alt="" width="44" height="44" loading="lazy" decoding="async">
								</span>
							<?php else : ?>
								<span class="rivan-cat-nav__icon rivan-cat-nav__icon--dot" aria-hidden="true"></span>
							<?php endif; ?>
							<span class="rivan-cat-nav__label"><?php echo esc_html($item['name']); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
			<ul class="rivan-cat-nav__extras">
				<li>
					<a href="<?php echo esc_url(home_url('/piegade/')); ?>"><?php echo esc_html(t('delivery')); ?></a>
				</li>
				<li>
					<a href="<?php echo esc_url(home_url('/kontakti/')); ?>"><?php echo esc_html(t('contacts')); ?></a>
				</li>
			</ul>
		</nav>

		<div class="rivan-header__tools">
			<!-- <?php if (function_exists('wc_get_cart_url')) : ?>
				<a class="rivan-tool rivan-tool--cart" href="<?php echo esc_url(wc_get_cart_url()); ?>">
					<span class="rivan-tool__icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.7">
							<circle cx="9" cy="20" r="1.4"/>
							<circle cx="17" cy="20" r="1.4"/>
							<path d="M3 4h2l2.2 11.2a1.5 1.5 0 0 0 1.5 1.2h7.6a1.5 1.5 0 0 0 1.5-1.2L20 8H7"/>
						</svg>
						<?php cart_count_markup(); ?>
					</span>
					<span class="rivan-tool__label"><?php echo esc_html(t('cart')); ?></span>
				</a>
			<?php endif; ?> -->

			<?php if (function_exists('wc_get_page_permalink')) : ?>
				<details class="rivan-account">
					<summary class="rivan-tool rivan-tool--account">
						<span class="rivan-tool__icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
								<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
								<circle cx="12" cy="7" r="4"/>
							</svg>
						</span>
						<span class="rivan-tool__label"><?php echo esc_html(t('account')); ?></span>
					</summary>
					<ul class="rivan-account__menu">
						<li><a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>"><?php echo esc_html(t('account')); ?></a></li>
						<li><a href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>"><?php echo esc_html(t('orders')); ?></a></li>
						<li><a href="<?php echo esc_url(wc_get_account_endpoint_url('edit-address')); ?>"><?php echo esc_html(t('addresses')); ?></a></li>
						<li><a href="<?php echo esc_url(wc_get_account_endpoint_url('edit-account')); ?>"><?php echo esc_html(t('profile')); ?></a></li>
						<?php if (is_user_logged_in()) : ?>
							<li><a href="<?php echo esc_url(wc_logout_url()); ?>"><?php echo esc_html(t('logout')); ?></a></li>
						<?php else : ?>
							<li><a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>"><?php echo esc_html(t('login')); ?></a></li>
						<?php endif; ?>
					</ul>
				</details>
			<?php endif; ?>

			<details class="rivan-lang">
				<summary class="rivan-tool rivan-lang__summary">
					<span class="rivan-lang__name"><?php echo esc_html($lang_name); ?></span>
					<span class="rivan-tool__chev" aria-hidden="true"></span>
					<span class="screen-reader-text"><?php echo esc_html(t('language')); ?></span>
				</summary>
				<ul class="rivan-lang__menu">
					<?php foreach (lang_labels() as $code => $label) : ?>
						<li>
							<a href="<?php echo esc_url(switch_url($code)); ?>" <?php echo $lang_code === $code ? 'aria-current="true"' : ''; ?>>
								<?php echo esc_html($label); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</details>
		</div>
	</div>
</header>

<main id="content" class="rivan-main">
