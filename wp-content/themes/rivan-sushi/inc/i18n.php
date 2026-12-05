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

/** @var array<string, array<string, string>>|null */
$null_strings = null;

function bootstrap(): void {
	add_action('plugins_loaded', __NAMESPACE__ . '\\boot_lang_from_uri', 1);
	add_action('init', __NAMESPACE__ . '\\add_rewrite_rules', 5);
	add_filter('query_vars', __NAMESPACE__ . '\\query_vars');
	add_filter('request', __NAMESPACE__ . '\\strip_lang_from_request');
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

/** @var string|null */
$GLOBALS['rivan_current_lang'] = $GLOBALS['rivan_current_lang'] ?? null;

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
 * Early URI detection so language is known before template load.
 */
function boot_lang_from_uri(): void {
	$uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$path = (string) parse_url($uri, PHP_URL_PATH);
	$home_path = (string) parse_url((string) get_option('home'), PHP_URL_PATH);
	if ($home_path && $home_path !== '/' && str_starts_with($path, rtrim($home_path, '/'))) {
		$path = substr($path, strlen(rtrim($home_path, '/'))) ?: '/';
	}

	if (preg_match('#^/(ru|en)(/|$)#', $path, $m)) {
		set_lang($m[1]);
		return;
	}

	set_lang(DEFAULT_LANG);
}

/**
 * Remove /ru|/en prefix from WP request matching.
 *
 * @param array<string, mixed> $query_vars
 * @return array<string, mixed>
 */
function strip_lang_from_request(array $query_vars): array {
	$lang = current_lang();
	$query_vars['rivan_lang'] = $lang;

	if (empty($query_vars['pagename']) || !is_string($query_vars['pagename'])) {
		return $query_vars;
	}

	$query_vars['pagename'] = preg_replace('#^(ru|en)/#', '', $query_vars['pagename']) ?: $query_vars['pagename'];
	return $query_vars;
}

function flush_rewrites(): void {
	add_rewrite_rules();
	flush_rewrite_rules();
}

/**
 * @param string[] $vars
 * @return string[]
 */
function query_vars(array $vars): array {
	$vars[] = 'rivan_lang';
	return $vars;
}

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
	// Avoid recursion / admin / REST noise.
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

	// Already prefixed.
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
	$home = untrailingslashit(home_url('/'));
	// Strip current language prefix from "real" home for building.
	$base = untrailingslashit(get_option('home'));

	$request = trim((string) get_query_var('pagename'), '/');
	if ($request === '' && !empty($GLOBALS['wp']->request)) {
		$request = (string) $GLOBALS['wp']->request;
		$request = preg_replace('#^(ru|en)/#', '', $request) ?: $request;
	}

	$path = $request !== '' ? '/' . $request . '/' : '/';

	if ($target === DEFAULT_LANG) {
		return $base . $path;
	}

	return $base . '/' . $target . $path;
}

function output_hreflang(): void {
	$base = untrailingslashit(get_option('home'));
	$path = '/';

	if (is_singular()) {
		$path = wp_make_link_relative(get_permalink()) ?: '/';
		$path = preg_replace('#^/(ru|en)#', '', $path) ?: $path;
	} elseif (function_exists('is_shop') && is_shop()) {
		$shop_id = (int) wc_get_page_id('shop');
		$path = $shop_id > 0 ? (wp_make_link_relative(get_permalink($shop_id)) ?: '/') : '/';
		$path = preg_replace('#^/(ru|en)#', '', $path) ?: $path;
	}

	foreach (LANGS as $lang) {
		$url = $lang === DEFAULT_LANG ? $base . $path : $base . '/' . $lang . $path;
		$hreflang = $lang === 'lv' ? 'lv' : $lang;
		printf(
			'<link rel="alternate" hreflang="%s" href="%s" />' . "\n",
			esc_attr($hreflang),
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
