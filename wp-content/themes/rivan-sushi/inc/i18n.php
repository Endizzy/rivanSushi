<?php
/**
 * Free custom multilingual layer: LV / RU / EN.
 * URL prefixes: / (lv default), /ru/, /en/
 *
 * @package RivanSushi
 */

declare(strict_types=1);

namespace Rivan\I18n;

if (!defined('ABSPATH')) {
	exit;
}

const LANGS = ['lv', 'ru', 'en'];
const DEFAULT_LANG = 'lv';
const COOKIE = 'rivan_lang';

function bootstrap(): void {
	// Theme loads after plugins_loaded — run immediately so language is known
	// before WP/WooCommerce parse the request.
	boot_lang_from_uri();

	add_action('init', __NAMESPACE__ . '\\add_rewrite_rules', 5);
	add_action('init', __NAMESPACE__ . '\\maybe_flush_rewrites', 20);
	add_filter('query_vars', __NAMESPACE__ . '\\query_vars');
	add_filter('request', __NAMESPACE__ . '\\inject_lang_query_var');
	add_filter('home_url', __NAMESPACE__ . '\\filter_home_url', 10, 4);
	add_action('wp_head', __NAMESPACE__ . '\\output_hreflang', 2);
	add_action('after_switch_theme', __NAMESPACE__ . '\\flush_rewrites');
}

/**
 * @return array<string, string>
 */
function lang_labels(): array {
	return [
		'lv' => 'Latviešu',
		'ru' => 'Русский',
		'en' => 'English',
	];
}

function current_lang(): string {
	if (!empty($GLOBALS['rivan_current_lang']) && in_array($GLOBALS['rivan_current_lang'], LANGS, true)) {
		return $GLOBALS['rivan_current_lang'];
	}

	$requested = get_query_var('rivan_lang');
	if (is_string($requested) && in_array($requested, LANGS, true)) {
		$GLOBALS['rivan_current_lang'] = $requested;
		return $requested;
	}

	if (isset($_COOKIE[COOKIE]) && in_array($_COOKIE[COOKIE], LANGS, true)) {
		$GLOBALS['rivan_current_lang'] = $_COOKIE[COOKIE];
		return $_COOKIE[COOKIE];
	}

	$GLOBALS['rivan_current_lang'] = DEFAULT_LANG;
	return DEFAULT_LANG;
}

function set_lang(string $lang): void {
	if (!in_array($lang, LANGS, true)) {
		$lang = DEFAULT_LANG;
	}

	$GLOBALS['rivan_current_lang'] = $lang;

	if (!headers_sent()) {
		setcookie(COOKIE, $lang, [
			'expires'  => time() + YEAR_IN_SECONDS,
			'path'     => '/',
			'secure'   => is_ssl(),
			'httponly' => false,
			'samesite' => 'Lax',
		]);
	}
	$_COOKIE[COOKIE] = $lang;
}

/**
 * Detect /ru|/en from the URL, set language, and strip the prefix so
 * WordPress + WooCommerce resolve the page as usual.
 */
function boot_lang_from_uri(): void {
	$uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$path = (string) parse_url($uri, PHP_URL_PATH);
	$query = parse_url($uri, PHP_URL_QUERY);

	$home_path = (string) parse_url((string) get_option('home'), PHP_URL_PATH);
	$home_path = $home_path !== '' ? rtrim($home_path, '/') : '';

	$relative = $path;
	if ($home_path !== '' && $home_path !== '/' && str_starts_with($path, $home_path)) {
		$relative = substr($path, strlen($home_path)) ?: '/';
	}
	if ($relative === '' || $relative[0] !== '/') {
		$relative = '/' . ltrim($relative, '/');
	}

	if (preg_match('#^/(ru|en)(/.*)?$#', $relative, $m)) {
		set_lang($m[1]);
		$rest = isset($m[2]) && $m[2] !== '' ? $m[2] : '/';
		$new_path = ($home_path !== '' ? $home_path : '') . $rest;
		$_SERVER['REQUEST_URI'] = $new_path . ($query ? '?' . $query : '');
		return;
	}

	set_lang(DEFAULT_LANG);
}

/**
 * Keep rivan_lang in the main query without overwriting a detected language.
 *
 * @param array<string, mixed> $query_vars
 * @return array<string, mixed>
 */
function inject_lang_query_var(array $query_vars): array {
	$query_vars['rivan_lang'] = current_lang();
	return $query_vars;
}

function flush_rewrites(): void {
	add_rewrite_rules();
	flush_rewrite_rules(false);
	update_option('rivan_i18n_rewrite_ver', RIVAN_THEME_VERSION, false);
}

function maybe_flush_rewrites(): void {
	if ((string) get_option('rivan_i18n_rewrite_ver') === RIVAN_THEME_VERSION) {
		return;
	}
	flush_rewrites();
}

/**
 * @param string[] $vars
 * @return string[]
 */
function query_vars(array $vars): array {
	$vars[] = 'rivan_lang';
	return $vars;
}

/**
 * Fallback rewrite rules (URI stripping is the primary mechanism).
 */
function add_rewrite_rules(): void {
	foreach (['ru', 'en'] as $lang) {
		add_rewrite_rule(
			'^' . $lang . '/?$',
			'index.php?rivan_lang=' . $lang,
			'top'
		);
		add_rewrite_rule(
			'^' . $lang . '/(.+)/?$',
			'index.php?rivan_lang=' . $lang . '&pagename=$matches[1]',
			'top'
		);
	}
}

/**
 * Prefix non-default language URLs.
 *
 * @param string      $url
 * @param string      $path
 * @param string|null $scheme
 * @param int|null    $blog_id
 */
function filter_home_url(string $url, string $path, $scheme, $blog_id): string {
	if (is_admin() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST)) {
		return $url;
	}

	$lang = current_lang();
	if ($lang === DEFAULT_LANG) {
		return $url;
	}

	$home = untrailingslashit(get_option('home'));
	if (strpos($url, $home) !== 0) {
		return $url;
	}

	$rest = substr($url, strlen($home));
	if ($rest === false) {
		$rest = '';
	}

	if (preg_match('#^/(ru|en)(/|$)#', $rest)) {
		return $url;
	}

	return $home . '/' . $lang . $rest;
}

/**
 * Translate UI string. Falls back to LV, then key.
 */
function t(string $key): string {
	$strings = catalog();
	$lang = current_lang();

	if (isset($strings[$lang][$key])) {
		return $strings[$lang][$key];
	}
	if (isset($strings[DEFAULT_LANG][$key])) {
		return $strings[DEFAULT_LANG][$key];
	}

	return $key;
}

/**
 * @return array<string, array<string, string>>
 */
function catalog(): array {
	static $cache = null;
	if ($cache !== null) {
		return $cache;
	}

	$file = RIVAN_THEME_DIR . '/languages/strings.php';
	$cache = file_exists($file) ? require $file : [];
	return $cache;
}

/**
 * Build URL for switching language while staying on same path.
 */
function switch_url(string $target): string {
	$target = in_array($target, LANGS, true) ? $target : DEFAULT_LANG;
	$base = untrailingslashit(get_option('home'));

	$uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$path = (string) parse_url($uri, PHP_URL_PATH);
	$home_path = (string) parse_url((string) get_option('home'), PHP_URL_PATH);
	$home_path = $home_path !== '' ? rtrim($home_path, '/') : '';

	if ($home_path !== '' && $home_path !== '/' && str_starts_with($path, $home_path)) {
		$path = substr($path, strlen($home_path)) ?: '/';
	}

	// REQUEST_URI is already stripped of /ru|/en by boot_lang_from_uri.
	$path = '/' . trim($path, '/');
	if ($path !== '/') {
		$path .= '/';
	}

	if ($target === DEFAULT_LANG) {
		return $base . ($path === '/' ? '/' : $path);
	}

	return $base . '/' . $target . ($path === '/' ? '/' : $path);
}

function output_hreflang(): void {
	$base = untrailingslashit(get_option('home'));
	$path = '/';

	if (is_singular()) {
		$path = wp_make_link_relative(get_permalink()) ?: '/';
		$path = preg_replace('#^/(ru|en)#', '', $path) ?: $path;
	} elseif (function_exists('is_product_taxonomy') && is_product_taxonomy()) {
		$term = get_queried_object();
		if ($term instanceof \WP_Term) {
			$link = get_term_link($term);
			$path = !is_wp_error($link) ? (wp_make_link_relative($link) ?: '/') : '/';
			$path = preg_replace('#^/(ru|en)#', '', $path) ?: $path;
		}
	} elseif (function_exists('is_shop') && is_shop()) {
		$shop_id = (int) wc_get_page_id('shop');
		$path = $shop_id > 0 ? (wp_make_link_relative(get_permalink($shop_id)) ?: '/') : '/';
		$path = preg_replace('#^/(ru|en)#', '', $path) ?: $path;
	}

	foreach (LANGS as $lang) {
		$url = $lang === DEFAULT_LANG ? $base . $path : $base . '/' . $lang . $path;
		printf(
			'<link rel="alternate" hreflang="%s" href="%s" />' . "\n",
			esc_attr($lang),
			esc_url($url)
		);
	}

	printf(
		'<link rel="alternate" hreflang="x-default" href="%s" />' . "\n",
		esc_url($base . $path)
	);
}

/**
 * Localized product field (title/description) with fallback.
 */
function product_text(int $product_id, string $field): string {
	$lang = current_lang();
	$meta_key = '_rivan_' . $field . '_' . $lang;
	$value = (string) get_post_meta($product_id, $meta_key, true);

	if ($value !== '') {
		return $value;
	}

	if ($field === 'title') {
		return get_the_title($product_id);
	}
	if ($field === 'short_description') {
		$product = wc_get_product($product_id);
		return $product ? $product->get_short_description() : '';
	}

	$post = get_post($product_id);
	return $post ? (string) $post->post_content : '';
}
