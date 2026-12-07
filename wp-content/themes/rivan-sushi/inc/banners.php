<?php
/**
 * Hero banner carousel: admin UI + front render.
 *
 * @package RivanSushi
 */

declare(strict_types=1);

namespace Rivan\Banners;

if (!defined('ABSPATH')) {
	exit;
}

const OPTION_KEY = 'rivan_banners';
const PAGE_SLUG = 'rivan-banners';

function bootstrap(): void {
	add_action('admin_menu', __NAMESPACE__ . '\\register_menu');
	add_action('admin_init', __NAMESPACE__ . '\\handle_save');
	add_action('admin_enqueue_scripts', __NAMESPACE__ . '\\enqueue_admin');
}

function register_menu(): void {
	add_menu_page(
		__('Rivan Sushi', 'rivan-sushi'),
		__('Rivan Sushi', 'rivan-sushi'),
		'manage_options',
		PAGE_SLUG,
		__NAMESPACE__ . '\\render_admin_page',
		'dashicons-images-alt2',
		58
	);

	add_submenu_page(
		PAGE_SLUG,
		__('Banners', 'rivan-sushi'),
		__('Banners', 'rivan-sushi'),
		'manage_options',
		PAGE_SLUG,
		__NAMESPACE__ . '\\render_admin_page'
	);
}

function enqueue_admin(string $hook): void {
	if ($hook !== 'toplevel_page_' . PAGE_SLUG) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style(
		'rivan-admin-banners',
		RIVAN_THEME_URI . '/assets/css/admin-banners.css',
		[],
		RIVAN_THEME_VERSION
	);
	wp_enqueue_script(
		'rivan-admin-banners',
		RIVAN_THEME_URI . '/assets/js/admin-banners.js',
		['jquery'],
		RIVAN_THEME_VERSION,
		true
	);
	wp_localize_script('rivan-admin-banners', 'rivanBannersAdmin', [
		'i18n' => [
			'choose'  => __('Choose image', 'rivan-sushi'),
			'use'     => __('Use image', 'rivan-sushi'),
			'change'  => __('Change image', 'rivan-sushi'),
			'remove'  => __('Remove image', 'rivan-sushi'),
			'slide'   => __('Banner', 'rivan-sushi'),
			'confirm' => __('Remove this banner?', 'rivan-sushi'),
		],
		'langs' => [
			'lv' => 'Latviešu',
			'ru' => 'Русский',
			'en' => 'English',
		],
	]);
}

function handle_save(): void {
	if (!isset($_POST['rivan_banners_nonce'])) {
		return;
	}
	if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['rivan_banners_nonce'])), 'rivan_banners_save')) {
		return;
	}
	if (!current_user_can('manage_options')) {
		return;
	}

	$raw = isset($_POST['rivan_banners']) && is_array($_POST['rivan_banners'])
		? wp_unslash($_POST['rivan_banners'])
		: [];

	$slides = sanitize_slides($raw);
	update_option(OPTION_KEY, $slides, false);

	wp_safe_redirect(add_query_arg([
		'page'    => PAGE_SLUG,
		'updated' => '1',
	], admin_url('admin.php')));
	exit;
}

/**
 * @param mixed $raw
 * @return list<array<string, mixed>>
 */
function sanitize_slides($raw): array {
	if (!is_array($raw)) {
		return [];
	}

	$out = [];
	foreach ($raw as $row) {
		if (!is_array($row)) {
			continue;
		}

		$image_id = isset($row['image_id']) ? absint($row['image_id']) : 0;
		if ($image_id <= 0) {
			continue;
		}

		$out[] = [
			'image_id'      => $image_id,
			'title'         => sanitize_lang_map($row['title'] ?? []),
			'subtitle'      => sanitize_lang_map($row['subtitle'] ?? []),
			'button_text'   => sanitize_lang_map($row['button_text'] ?? []),
			'button_url'    => isset($row['button_url']) ? esc_url_raw((string) $row['button_url']) : '',
			'button_align'  => sanitize_button_align($row['button_align'] ?? 'left'),
		];
	}

	return $out;
}

function sanitize_button_align($value): string {
	$align = is_string($value) ? sanitize_key($value) : 'left';
	return in_array($align, ['left', 'center', 'right'], true) ? $align : 'left';
}

/**
 * @param mixed $map
 * @return array{lv: string, ru: string, en: string}
 */
function sanitize_lang_map($map): array {
	$map = is_array($map) ? $map : [];
	$result = ['lv' => '', 'ru' => '', 'en' => ''];
	foreach (array_keys($result) as $lang) {
		$result[$lang] = isset($map[$lang])
			? sanitize_text_field((string) $map[$lang])
			: '';
	}
	return $result;
}

/**
 * @return list<array<string, mixed>>
 */
function get_raw_slides(): array {
	$stored = get_option(OPTION_KEY, []);
	return is_array($stored) ? array_values($stored) : [];
}

/**
 * Active slides with resolved image URLs for the front end.
 *
 * @return list<array<string, mixed>>
 */
function get_slides(): array {
	$slides = [];
	foreach (get_raw_slides() as $slide) {
		if (!is_array($slide)) {
			continue;
		}
		$image_id = isset($slide['image_id']) ? (int) $slide['image_id'] : 0;
		$url = $image_id > 0 ? wp_get_attachment_image_url($image_id, 'full') : false;
		if (!$url) {
			continue;
		}

		$slides[] = [
			'image_id'     => $image_id,
			'image_url'    => $url,
			'title'        => localized_field($slide, 'title'),
			'subtitle'     => localized_field($slide, 'subtitle'),
			'button_text'  => localized_field($slide, 'button_text'),
			'button_url'   => isset($slide['button_url']) ? (string) $slide['button_url'] : '',
			'button_align' => sanitize_button_align($slide['button_align'] ?? 'left'),
		];
	}

	return $slides;
}

/**
 * @param array<string, mixed> $slide
 */
function localized_field(array $slide, string $key): string {
	$map = isset($slide[$key]) && is_array($slide[$key]) ? $slide[$key] : [];
	$lang = \Rivan\I18n\current_lang();
	$value = isset($map[$lang]) ? trim((string) $map[$lang]) : '';
	if ($value !== '') {
		return $value;
	}
	return isset($map['lv']) ? trim((string) $map['lv']) : '';
}

/**
 * Render carousel or static fallback.
 */
function render_carousel(string $modifier = ''): void {
	$slides = get_slides();
	$classes = ['rivan-hero'];
	if ($modifier !== '') {
		$classes[] = $modifier;
	}

	if ($slides === []) {
		render_fallback($classes);
		return;
	}

	$classes[] = 'rivan-hero--carousel';
	$classes[] = 'rivan-hero--bleed';
	$count = count($slides);
	?>
	<section
		class="<?php echo esc_attr(implode(' ', $classes)); ?>"
		data-rivan-hero-carousel
		aria-roledescription="carousel"
		aria-label="<?php echo esc_attr__('Promotions', 'rivan-sushi'); ?>"
	>
		<div class="rivan-hero__viewport">
			<?php foreach ($slides as $index => $slide) :
				$has_button = $slide['button_text'] !== '' && $slide['button_url'] !== '';
				$has_copy = $slide['title'] !== '' || $slide['subtitle'] !== '' || $has_button;
				$label = $slide['title'] !== '' ? $slide['title'] : 'Rivan Sushi';
				$align = sanitize_button_align($slide['button_align'] ?? 'left');
				?>
				<article
					class="rivan-hero__slide<?php echo $index === 0 ? ' is-active' : ''; ?><?php echo $has_copy ? '' : ' rivan-hero__slide--media-only'; ?>"
					data-rivan-hero-slide
					<?php echo $index === 0 ? '' : ' hidden'; ?>
					aria-hidden="<?php echo $index === 0 ? 'false' : 'true'; ?>"
				>
					<div class="rivan-hero__media">
						<img
							src="<?php echo esc_url($slide['image_url']); ?>"
							alt="<?php echo esc_attr($label); ?>"
							decoding="async"
							<?php echo $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"'; ?>
						>
					</div>
					<?php if ($has_copy) : ?>
						<div class="rivan-hero__copy rivan-hero__copy--<?php echo esc_attr($align); ?>">
							<?php if ($slide['title'] !== '') : ?>
								<?php if ($index === 0) : ?>
									<h1 class="rivan-hero__title"><?php echo esc_html($slide['title']); ?></h1>
								<?php else : ?>
									<p class="rivan-hero__title"><?php echo esc_html($slide['title']); ?></p>
								<?php endif; ?>
							<?php endif; ?>
							<?php if ($slide['subtitle'] !== '') : ?>
								<p class="rivan-hero__sub"><?php echo esc_html($slide['subtitle']); ?></p>
							<?php endif; ?>
							<?php if ($has_button) : ?>
								<a class="rivan-btn rivan-btn--primary" href="<?php echo esc_url($slide['button_url']); ?>">
									<?php echo esc_html($slide['button_text']); ?>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>

		<?php if ($count > 1) : ?>
			<div class="rivan-hero__dots" role="tablist" aria-label="<?php echo esc_attr__('Banner slides', 'rivan-sushi'); ?>">
				<?php for ($i = 0; $i < $count; $i++) : ?>
					<button
						type="button"
						class="rivan-hero__dot<?php echo $i === 0 ? ' is-active' : ''; ?>"
						data-rivan-hero-dot="<?php echo (int) $i; ?>"
						aria-label="<?php echo esc_attr(sprintf(__('Go to banner %d', 'rivan-sushi'), $i + 1)); ?>"
						aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>"
					></button>
				<?php endfor; ?>
			</div>
		<?php endif; ?>
	</section>
	<?php
}

/**
 * @param string[] $classes
 */
function render_fallback(array $classes): void {
	$classes[] = 'rivan-hero--bleed';
	$classes[] = 'rivan-hero--fallback';
	?>
	<section class="<?php echo esc_attr(implode(' ', $classes)); ?>">
		<div class="rivan-hero__media rivan-hero__media--fallback" role="img" aria-label="Rivan Sushi"></div>
		<div class="rivan-hero__copy rivan-hero__copy--left">
			<p class="rivan-hero__brand">Rivan Sushi</p>
			<h1 class="rivan-hero__title"><?php echo esc_html(\Rivan\I18n\t('hero_title')); ?></h1>
			<p class="rivan-hero__sub"><?php echo esc_html(\Rivan\I18n\t('hero_subtitle')); ?></p>
			<?php if (function_exists('wc_get_page_id')) : ?>
				<a class="rivan-btn rivan-btn--primary" href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>">
					<?php echo esc_html(\Rivan\I18n\t('all_products')); ?>
				</a>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

function render_admin_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}

	$slides = get_raw_slides();
	$langs = [
		'lv' => 'Latviešu',
		'ru' => 'Русский',
		'en' => 'English',
	];
	?>
	<div class="wrap rivan-banners-admin">
		<h1><?php esc_html_e('Hero banners', 'rivan-sushi'); ?></h1>
		<?php if (isset($_GET['updated'])) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e('Banners saved.', 'rivan-sushi'); ?></p></div>
		<?php endif; ?>
		<p class="description">
			<?php esc_html_e('Add one or more full-width banners. Only the image is required. Title, subtitle and button are optional overlays on top of the image.', 'rivan-sushi'); ?>
		</p>

		<form method="post" action="">
			<?php wp_nonce_field('rivan_banners_save', 'rivan_banners_nonce'); ?>

			<div id="rivan-banners-list" class="rivan-banners-list">
				<?php
				if ($slides === []) {
					render_admin_slide(0, empty_slide(), $langs);
				} else {
					foreach ($slides as $index => $slide) {
						render_admin_slide((int) $index, normalize_admin_slide($slide), $langs);
					}
				}
				?>
			</div>

			<p>
				<button type="button" class="button" id="rivan-banners-add"><?php esc_html_e('Add banner', 'rivan-sushi'); ?></button>
			</p>

			<?php submit_button(__('Save banners', 'rivan-sushi')); ?>
		</form>

		<template id="rivan-banner-tpl">
			<?php render_admin_slide('__INDEX__', empty_slide(), $langs); ?>
		</template>
	</div>
	<?php
}

/**
 * @return array{image_id: int, title: array{lv: string, ru: string, en: string}, subtitle: array{lv: string, ru: string, en: string}, button_text: array{lv: string, ru: string, en: string}, button_url: string, button_align: string}
 */
function empty_slide(): array {
	$empty = ['lv' => '', 'ru' => '', 'en' => ''];
	return [
		'image_id'     => 0,
		'title'        => $empty,
		'subtitle'     => $empty,
		'button_text'  => $empty,
		'button_url'   => '',
		'button_align' => 'left',
	];
}

/**
 * @param mixed $slide
 * @return array{image_id: int, title: array{lv: string, ru: string, en: string}, subtitle: array{lv: string, ru: string, en: string}, button_text: array{lv: string, ru: string, en: string}, button_url: string, button_align: string}
 */
function normalize_admin_slide($slide): array {
	$base = empty_slide();
	if (!is_array($slide)) {
		return $base;
	}
	$base['image_id'] = isset($slide['image_id']) ? (int) $slide['image_id'] : 0;
	$base['button_url'] = isset($slide['button_url']) ? (string) $slide['button_url'] : '';
	$base['button_align'] = sanitize_button_align($slide['button_align'] ?? 'left');
	foreach (['title', 'subtitle', 'button_text'] as $key) {
		$base[$key] = sanitize_lang_map($slide[$key] ?? []);
	}
	return $base;
}

/**
 * @param int|string $index
 * @param array{image_id: int, title: array{lv: string, ru: string, en: string}, subtitle: array{lv: string, ru: string, en: string}, button_text: array{lv: string, ru: string, en: string}, button_url: string, button_align: string} $slide
 * @param array<string, string> $langs
 */
function render_admin_slide($index, array $slide, array $langs): void {
	$image_id = (int) $slide['image_id'];
	$thumb = $image_id > 0 ? wp_get_attachment_image_url($image_id, 'medium') : '';
	$name = 'rivan_banners[' . $index . ']';
	$align = sanitize_button_align($slide['button_align'] ?? 'left');
	?>
	<div class="rivan-banner-card" data-rivan-banner-card>
		<div class="rivan-banner-card__head">
			<strong class="rivan-banner-card__title"><?php esc_html_e('Banner', 'rivan-sushi'); ?> <span data-rivan-banner-num></span></strong>
			<div class="rivan-banner-card__actions">
				<button type="button" class="button" data-rivan-banner-up title="<?php esc_attr_e('Move up', 'rivan-sushi'); ?>">↑</button>
				<button type="button" class="button" data-rivan-banner-down title="<?php esc_attr_e('Move down', 'rivan-sushi'); ?>">↓</button>
				<button type="button" class="button button-link-delete" data-rivan-banner-remove><?php esc_html_e('Remove', 'rivan-sushi'); ?></button>
			</div>
		</div>

		<div class="rivan-banner-card__grid">
			<div class="rivan-banner-card__media">
				<input type="hidden" name="<?php echo esc_attr($name); ?>[image_id]" value="<?php echo esc_attr((string) $image_id); ?>" data-rivan-banner-image-id>
				<div class="rivan-banner-card__preview" data-rivan-banner-preview>
					<?php if ($thumb) : ?>
						<img src="<?php echo esc_url($thumb); ?>" alt="">
					<?php else : ?>
						<span class="rivan-banner-card__placeholder"><?php esc_html_e('No image', 'rivan-sushi'); ?></span>
					<?php endif; ?>
				</div>
				<p>
					<button type="button" class="button" data-rivan-banner-pick><?php esc_html_e('Choose image', 'rivan-sushi'); ?></button>
					<button type="button" class="button" data-rivan-banner-clear <?php disabled(!$image_id); ?>><?php esc_html_e('Remove image', 'rivan-sushi'); ?></button>
				</p>
			</div>

			<div class="rivan-banner-card__fields">
				<?php foreach ($langs as $code => $label) : ?>
					<fieldset class="rivan-banner-card__lang">
						<legend><?php echo esc_html($label); ?> (<?php echo esc_html($code); ?>)</legend>
						<p>
							<label><?php esc_html_e('Title (optional)', 'rivan-sushi'); ?></label><br>
							<input type="text" class="widefat" name="<?php echo esc_attr($name); ?>[title][<?php echo esc_attr($code); ?>]" value="<?php echo esc_attr($slide['title'][$code]); ?>">
						</p>
						<p>
							<label><?php esc_html_e('Subtitle (optional)', 'rivan-sushi'); ?></label><br>
							<input type="text" class="widefat" name="<?php echo esc_attr($name); ?>[subtitle][<?php echo esc_attr($code); ?>]" value="<?php echo esc_attr($slide['subtitle'][$code]); ?>">
						</p>
						<p>
							<label><?php esc_html_e('Button text (optional)', 'rivan-sushi'); ?></label><br>
							<input type="text" class="widefat" name="<?php echo esc_attr($name); ?>[button_text][<?php echo esc_attr($code); ?>]" value="<?php echo esc_attr($slide['button_text'][$code]); ?>">
						</p>
					</fieldset>
				<?php endforeach; ?>

				<p>
					<label><?php esc_html_e('Button URL (optional)', 'rivan-sushi'); ?></label><br>
					<input type="text" class="widefat" name="<?php echo esc_attr($name); ?>[button_url]" value="<?php echo esc_attr($slide['button_url']); ?>" placeholder="/ or https://">
				</p>
				<p>
					<label for="rivan-banner-align-<?php echo esc_attr((string) $index); ?>"><?php esc_html_e('Button / text position', 'rivan-sushi'); ?></label><br>
					<select id="rivan-banner-align-<?php echo esc_attr((string) $index); ?>" name="<?php echo esc_attr($name); ?>[button_align]">
						<option value="left" <?php selected($align, 'left'); ?>><?php esc_html_e('Left', 'rivan-sushi'); ?></option>
						<option value="center" <?php selected($align, 'center'); ?>><?php esc_html_e('Center', 'rivan-sushi'); ?></option>
						<option value="right" <?php selected($align, 'right'); ?>><?php esc_html_e('Right', 'rivan-sushi'); ?></option>
					</select>
				</p>
			</div>
		</div>
	</div>
	<?php
}
