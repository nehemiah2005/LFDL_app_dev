# GitHub Copilot Instructions — Live Fast, Die Last (`LFDL`)

## 1. Tech Stack & Environment
- **Backend:** PHP 8.2.12, Laravel 12 (local XAMPP MySQL database: `lfdlapp_dev`).
- **Frontend:** Blade templates, Tailwind CSS v4 (`@tailwindcss/vite` via `resources/css/app.css`), Alpine.js (`resources/js/app.js`).
- **Session & Storage:** `SESSION_DRIVER=file` (do NOT use `database` sessions; there is no `sessions` table). Public uploads live in `storage/app/public` (`asset('storage/...')`).

## 2. Database Schema & Eloquent Rules (CRITICAL)
- **No Laravel Migrations for Core Tables:** Tables were created directly in MySQL (`docs/schema.sql`). Never run `php artisan migrate:fresh` or assume standard Laravel plural table names.
- **Singular Table Names & Custom Primary Keys:** Every model explicitly sets `$table` and `$primaryKey`:
  - `account` (`account_id`) — Auth model is `App\Models\Account` (never use `App\Models\User` or `user_id`). Columns: `account_id`, `name`, `email`, `password`, `role` (`'USER'` | `'ADMIN'`), `phone_number`, `account_status` (`'ACTIVE'` | `'INACTIVE'`).
  - `address` (`address_id`) — FK `account_id`
  - `category` (`category_id`) — `category_name`
  - `product` (`product_id`) — FK `category_id`, `created_by` (references `account.account_id`), `product_name`, `description`, `image`, `status` (`'AVAILABLE'` | `'UNAVAILABLE'`)
  - `product_variant` (`variant_id`) — FK `product_id`, `size`, `sku`, `price`, `stock_quantity`
  - `cart` (`cart_id`) — FK `account_id`
  - `cart_item` (`cart_item_id`) — FK `cart_id`, `variant_id`, `quantity`
  - `order` (`order_id`) — FK `customer_id`, `address_id`
  - `order_item` (`order_item_id`) — FK `order_id`, `variant_id`, `quantity`, `price`
  - `payment` (`payment_id`) — FK `order_id`
  - `shipment` (`shipment_id`) — FK `order_id`
  - `notification` (`notification_id`) — FK `account_id`
  - `community_post` (`post_id`) — FK `account_id`, `image`, `caption`, `likes_count`
  - `community_comment` (`comment_id`) — FK `post_id`, `account_id`, `body`
  - `lookbook` (`lookbook_id`) — FK `account_id`, `image`, `caption`
- **Transactions:** Wrap multi-table writes (checkout orders, stock decrements, registration + address creation) inside `DB::transaction()`. Always eager-load relationships (`with(...)`) to prevent N+1 queries.

## 3. Authentication & Role Authorization
- `config/auth.php` uses `App\Models\Account::class` as the `users` Eloquent provider.
- Auth controllers live in `app/Http/Controllers/Auth/` (`AuthenticatedSessionController`, `RegisteredUserController`).
- Check admin privileges via `auth()->user()->isAdmin()` (checks `role === 'ADMIN'`). Only admins may create/edit/delete products, lookbook photos, community posts, and manage orders.

## 4. Directory Structure & Routing Conventions
- **Layouts:**
  - `resources/views/layouts/app.blade.php` — Master storefront layout (includes `<x-navbar />`, `<x-footer />`, and slide-over `<x-cart-drawer />`).
  - `resources/views/layouts/auth.blade.php` — 50/50 split-screen auth layout (no navbar/footer).
- **Views:**
  - Storefront views live in `resources/views/storefront/` (`home.blade.php`, `shop.blade.php`, `product-show.blade.php`, `contact.blade.php`, `community.blade.php`, `community-comments.blade.php`, `lookbook.blade.php`, `checkout.blade.php`, `order-confirmation.blade.php`).
  - Auth views live in `resources/views/auth/` (`login.blade.php`, `register.blade.php`).
  - Admin views live in `resources/views/admin/`.
  - Customer profile/orders live in `resources/views/user/`.
- **Cart Architecture:** Cart is a right-side Alpine.js slide-over drawer (`@open-cart.window`) backed by `cart`/`cart_item` tables for authenticated users and `session('guest_cart')` for guests. Do not build a standalone `/cart` page unless explicitly requested.
- **Routes:** Always use named routes (`route('home')`, `route('shop')`, `route('shop.show', ...)`, `route('cart.add')`, `route('checkout')`, etc.).

## 5. Design System & Tailwind CSS v4 Tokens
- **Aesthetic:** High-contrast monochrome streetwear / fixed-gear cycling apparel (`#000000` canvas, `#FFFFFF` primary text/borders, sharp rectangular edges, uppercase monospaced labels, PHP currency formatted as `₱1,750.00 PHP`).
- **Custom `@theme` Tokens (`resources/css/app.css`):**
  - Colors: `bg-lfdl-black` (`#000000`), `bg-lfdl-surface` (`#111111`), `border-lfdl-border` (`#262626`), `text-lfdl-white` (`#FFFFFF`), `text-lfdl-muted` (`#A3A3A3`).
  - Fonts: `font-display` (`Archivo Black` for stacked `LIVE FAST, DIE LAST.` branding), `font-mono` (`Space Mono` for navigation, prices, inputs, buttons, and captions), `font-sans` (`Inter` for body copy).
- **UI Conventions:** Use outlined rectangular buttons (`border border-lfdl-white hover:bg-lfdl-white hover:text-lfdl-black`) for primary storefront actions and Alpine.js (`x-data`, `x-show`, `@click`) for interactive UI states.