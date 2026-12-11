<?php
/**
 * Rivan Sushi theme bootstrap.
 *
 * @package RivanSushi
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

define('RIVAN_THEME_VERSION', '0.9.12');
define('RIVAN_THEME_DIR', get_template_directory());
define('RIVAN_THEME_URI', get_template_directory_uri());

require_once RIVAN_THEME_DIR . '/inc/setup.php';
require_once RIVAN_THEME_DIR . '/inc/i18n.php';
require_once RIVAN_THEME_DIR . '/inc/assets.php';
require_once RIVAN_THEME_DIR . '/inc/woocommerce.php';
require_once RIVAN_THEME_DIR . '/inc/woocommerce-i18n.php';
require_once RIVAN_THEME_DIR . '/inc/seo.php';
require_once RIVAN_THEME_DIR . '/inc/product-meta.php';
require_once RIVAN_THEME_DIR . '/inc/category-meta.php';
require_once RIVAN_THEME_DIR . '/inc/product-modal.php';
require_once RIVAN_THEME_DIR . '/inc/banners.php';

Rivan\Setup\bootstrap();
Rivan\I18n\bootstrap();
Rivan\Assets\bootstrap();
Rivan\WooCommerce\bootstrap();
Rivan\WooCommerceI18n\bootstrap();
Rivan\Seo\bootstrap();
Rivan\ProductMeta\bootstrap();
Rivan\CategoryMeta\bootstrap();
Rivan\ProductModal\bootstrap();
Rivan\Banners\bootstrap();
