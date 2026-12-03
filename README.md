# HandiBloom — Laravel 10 Storefront

A fully dynamic rebuild of the HandiBloom handmade-goods storefront, converted from a
static HTML design into a real **Laravel 10** application backed by **MySQL**.

Every page from the original design is here, now driven by a database, server-side
rendering (Blade), and a session-backed cart — instead of `localStorage`.

## What changed from the static design

| Area | Static original | This app |
|------|-----------------|----------|
| Catalog | `assets/catalog.js` | `categories`, `makers`, `products`, `reviews` tables |
| Cart | `localStorage` | Session-backed `App\Support\Cart` |
| Wishlist | `localStorage` | Session-backed `App\Support\Wishlist` |
| Orders | `localStorage` | `orders` + `order_items` tables |
| Checkout | client-only fake | Server validation + persisted order + confirmation |
| Contact | client-only fake | Saved to `contact_messages` |
| Search | client filter | `GET /search` JSON endpoint |
| Header/Footer | injected by `layout.js` | Blade partials |

## Pages

Home, Shop (filter/sort), Product detail, Collections, Story, Contact, FAQ, Shipping,
Returns, Privacy, Terms, Cart, Wishlist, Checkout, Order confirmation, Track order,
Account, and a styled 404.

## Requirements

- PHP 8.1+
- Composer
- MySQL 8

## Setup

```bash
composer install
cp .env.example .env          # then set DB_* values
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Configure `.env` for the database (name used during development was `handibloom`):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=handibloom
DB_USERNAME=root
DB_PASSWORD=
```

## Design assets

The original styling is preserved verbatim in `public/assets/`:

- `app.css` — design tokens, buttons, fields, cards, drawers, toasts
- `home.css` — hero, category rail, grids, promo, trust strip
- `pages.css` — interior pages, cart, checkout, account, track, story, contact
- `product.css` — product detail gallery, swatches, reviews
- `sprite.js` — all SVG icons + product artwork
- `store.css` / `store.js` — thin glue layer for Laravel (header helpers,
  server-driven cart/wishlist/search AJAX, drawers, toast, reveal animations)

The product card, header, footer, cart drawer and search drawer are Blade partials
under `resources/views/partials/`.

## Key structure

```
app/
  Http/Controllers/     Home, Shop, Product, Cart, Wishlist, Checkout, Order, Search, Page
  Models/               Category, Maker, Product, Review, Order, OrderItem, ContactMessage
  Support/              Cart, Wishlist, helpers.php (money())
database/
  migrations/           catalog + order + contact schema
  seeders/CatalogSeeder.php   18 products, 3 makers, 5 categories, reviews
resources/views/
  layouts/app.blade.php
  partials/             header, footer, product-card, cart-drawer, search-drawer, policy-nav
  *.blade.php           every page
routes/web.php
```

## Promo codes

`BLOOM10` (10% off) and `FIRSTBLOOM` (15% off) — configured in `config/store.php`.

## Notes

- This is a demo: no payment is taken and no goods ship.
- Shipping rules: free over ৳999, else ৳60; express ৳140; studio pickup free; COD +৳40.
