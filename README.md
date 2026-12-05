# Rivan Sushi (WordPress + WooCommerce)

Кастомная тема интернет-магазина суши по референсу sushicrab.lv: WooCommerce, кабинет, SEO-база, **3 языка без платных плагинов** (LV / RU / EN).

## Стек

| Часть | Решение |
|---|---|
| CMS | WordPress 6.x |
| Магазин | WooCommerce (бесплатно) |
| Тема | `rivan-sushi` (с нуля) |
| Языки | Самописный i18n в теме (`/`, `/ru/`, `/en/`) |
| SEO | meta + Open Graph + JSON-LD + hreflang в теме |
| Зоны доставки | позже (заглушка не блокирует запуск) |

## Быстрый старт (рекомендуется Laragon на Windows)

Сейчас в системе нет Docker / PHP / WSL. Самый простой путь:

1. Установи [Laragon](https://laragon.org/) (`winget install LeNgocKhoa.Laragon`).
2. Через Laragon → Menu → Quick add → создай сайт `rivansushi` (или укажи эту папку как document root / `www`).
3. Скачай WordPress в корень сайта Laragon, а папку `wp-content/themes/rivan-sushi` из этого репозитория положи в `wp-content/themes/`.
4. Установи WordPress → плагин **WooCommerce** → активируй тему **Rivan Sushi**.
5. WooCommerce → Settings: валюта EUR, страницы shop/cart/checkout/my-account.
6. Permalinks → Post name, затем Save (нужно для `/ru/`, `/en/`).

### Альтернатива: Docker

```bash
# нужен Docker Desktop (+ WSL2)
docker compose up -d
```

Сайт: http://localhost:8080  
phpMyAdmin: http://localhost:8081  

Тема уже смонтирована в `./wp-content/themes/rivan-sushi`.

## Мультиязычность (бесплатно)

- UI-строки: `wp-content/themes/rivan-sushi/languages/strings.php`
- Товары: в карточке товара метабокс **Rivan — translations & badge** (title + short description для LV/RU/EN)
- Переключатель языка в шапке
- `hreflang` в `<head>`

Дефолтный язык: **латышский** (`/`). Русский и английский: `/ru/…`, `/en/…`.

## Что сделать после первого запуска

1. Создать категории: Seti, Mini seti, Rolli, Maki, Siltie, Pusdienām, Zupas, Uzkodas, Nigiri, Dzērieni, Piedevas, Akcija.
2. Добавить 5–10 тестовых товаров с фото, ценой и переводами.
3. Включить регистрацию: Settings → General → Anyone can register + WooCommerce account creation on checkout.
4. Rank Math / Yoast — опционально (SEO-база уже в теме).
5. Карта зон доставки — отдельным этапом.

## Структура темы

```
wp-content/themes/rivan-sushi/
  assets/css|js|img
  inc/setup.php assets.php i18n.php woocommerce.php seo.php product-meta.php
  languages/strings.php
  woocommerce/content-product.php
  front-page.php header.php footer.php …
```
