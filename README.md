# CardVirtual

A complete production-ready e-commerce platform where users design custom cards from templates (or from scratch), pay securely, and receive a print-ready PDF in their inbox. Built with **Laravel 12**, **Filament 3** for the admin panel, **Tailwind CSS**, and **Stripe** for payments.

![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-3-FFAA33?style=flat-square)
![Tailwind](https://img.shields.io/badge/TailwindCSS-3-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

---

## ✨ Features

### Storefront

- Beautiful 2026-style modern UI with Tailwind CSS
- Browse templates by category, price, and popularity
- Search & filter (price, sort by newest/popular/price)
- **Live in-browser card designer** with:
  - Drag & drop elements
  - Editable text (font, size, weight, alignment, letter-spacing, color)
  - Add text, rectangles, circles, and uploaded images
  - Layers panel & properties inspector
  - Background color picker with palette
  - Undo/redo history (50 steps)
  - Zoom controls
- Build a card from scratch with a blank canvas
- Cart that persists across sessions (guest cart auto-merges on login)
- Checkout with Stripe (Visa/Mastercard/Amex) or manual/demo payments
- After successful payment, the system **automatically generates a PDF** of every card in the order and **emails it as an attachment** to the customer
- Customer account: dashboard, order history, downloadable PDFs, profile management

### Admin panel (Filament)

- Stats dashboard (revenue, orders, customers, templates) + 30-day chart + latest orders
- **Categories** CRUD with sort order, color, and active toggle
- **Templates** CRUD with pricing, dimensions, featured/premium flags, tags, design JSON
- **Orders** with status flow (pending → processing → paid / failed / refunded), per-order PDF status, re-send email action
- **Transactions** view (Stripe + manual)
- **Users** CRUD with role assignment (super-admin / admin / customer) via spatie/laravel-permission
- **Settings** (key-value, grouped by general / payment / social) with text/textarea/image/boolean/number types

### Engineering

- Laravel 12 + PHP 8.2
- Filament 3 admin panel
- spatie/laravel-permission for roles
- Stripe Checkout + webhooks for reliable payment confirmation
- DomPDF for high-quality PDF generation, sized to the card dimensions
- Queueable jobs for delivery (PDF + email)
- Cart service with guest/user merge
- SQLite by default (zero-config), MySQL-ready

---

## 🚀 Quick start

### Requirements

- PHP **8.2+**
- Composer 2.x
- Node.js 18+ and npm
- (optional) Stripe account if you want real payments

### Installation

```bash
git clone <your-repo-url> card-virtual
cd card-virtual

composer install
npm install

cp .env.example .env
php artisan key:generate

# Default uses SQLite. Create the database file and run migrations + seeders.
touch database/database.sqlite
php artisan migrate --seed

php artisan storage:link
npm run build

php artisan serve
```

Open [http://localhost:8000](http://localhost:8000).

### Default credentials

| Role        | Email                       | Password |
|-------------|-----------------------------|----------|
| Super admin | `admin@cardvirtual.test`    | `password` |
| Customer    | `customer@cardvirtual.test` | `password` |

The admin panel is at [/admin](http://localhost:8000/admin).

---

## 💳 Stripe configuration

1. Create a Stripe account and grab your test keys at <https://dashboard.stripe.com/apikeys>.
2. In `.env` set:

   ```env
   STRIPE_KEY=pk_test_xxx
   STRIPE_SECRET=sk_test_xxx
   STRIPE_WEBHOOK_SECRET=whsec_xxx
   ```

3. For local webhooks, use the Stripe CLI:

   ```bash
   stripe listen --forward-to http://localhost:8000/webhooks/stripe
   ```

4. The Stripe CLI prints a `whsec_...` signing secret — paste it into `STRIPE_WEBHOOK_SECRET`.

If `STRIPE_SECRET` is empty the storefront automatically falls back to a "Demo / Manual payment" option for testing.

---

## ✉️ Email & PDF delivery

- After a successful payment, the `ProcessOrderDeliveryJob` runs and:
  1. Renders each order item's design (stored as JSON) into HTML
  2. Generates a PDF using DomPDF, sized to the card dimensions
  3. Saves the PDF under `storage/app/orders/{order_number}/`
  4. Emails the buyer with all PDFs attached using the `OrderPaidMail` Mailable

- During development, `MAIL_MAILER=log` writes the email to `storage/logs/laravel.log` so you can copy/paste it for testing.
- For production, set `MAIL_MAILER=smtp` (or `resend`, `postmark`, `ses`, etc.) and configure the relevant credentials.
- Customers can also re-download their PDFs at any time from `/account/orders/{order}`.

### Queueing the job

By default `QUEUE_CONNECTION=sync` so the job runs immediately when the customer hits the success page. To process delivery in the background, set `QUEUE_CONNECTION=database` and run:

```bash
php artisan queue:work
```

---

## 🗄️ Database

- **users** – authentication + profile + role
- **roles / permissions** – spatie/laravel-permission tables
- **categories** – card categories (slug, color, sort)
- **templates** – designs (price, dimensions, JSON `design_data`, tags)
- **carts** – session/user-bound editable cart items with their design JSON
- **orders** + **order_items** – immutable order records (with stored design JSON & generated PDF path)
- **transactions** – Stripe / manual payment records
- **settings** – key/value site settings (cached)

You can swap to MySQL by setting `DB_CONNECTION=mysql` and the host/port/database/user/password values in `.env`, then `php artisan migrate:fresh --seed`.

---

## 🧱 Project layout

```
app/
├── Filament/Admin/          # Filament resources, pages, widgets
├── Http/Controllers/        # Storefront + account + webhook controllers
├── Jobs/                    # ProcessOrderDeliveryJob (PDF + email)
├── Mail/                    # OrderPaidMail (markdown mailable)
├── Models/                  # User, Category, Template, Cart, Order, …
├── Services/                # CartService, StripeService, CardRenderer
└── Providers/Filament/      # AdminPanelProvider

resources/views/
├── account/                 # Customer dashboard + orders + profile
├── auth/                    # Login, register, forgot, reset
├── cart/                    # Cart page
├── checkout/                # Index, success, cancel
├── components/              # Storefront navbar/footer, cards, sidebar
├── designer/                # Card designer (Alpine.js powered editor)
├── emails/orders/           # Order email markdown
├── pdf/                     # PDF blade templates
└── templates/               # Storefront templates listing + detail

routes/web.php               # All web routes (storefront + account + webhooks)
database/seeders/            # Roles, categories, templates, settings
```

---

## 🛠️ Development

```bash
# Run dev (Laravel + Vite + queue worker + Pail logs in one terminal):
composer dev

# Or individually:
php artisan serve
npm run dev
php artisan queue:listen
```

### Tests

```bash
php artisan test
```

---

## 🌐 Deployment notes

1. Server: PHP 8.2+, Composer, Node.js (only for build), Nginx/Apache.
2. Run `composer install --no-dev --optimize-autoloader && npm ci && npm run build`.
3. Set `APP_ENV=production`, `APP_DEBUG=false`, configure DB & Mail in `.env`.
4. `php artisan migrate --force --seed` (only seed on the very first deploy).
5. `php artisan optimize` to cache config/routes/views.
6. Configure a queue worker (`php artisan queue:work`) using `supervisord` or `systemd`.
7. Configure the Stripe webhook to point to `https://yourdomain.com/webhooks/stripe`.

---

## 📜 License

This project is open-sourced under the [MIT license](https://opensource.org/licenses/MIT).
