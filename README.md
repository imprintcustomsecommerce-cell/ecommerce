# Imprint Customs — Storefront

Riding-jersey e-commerce store: catalog, cart, coupons, checkout (cash on
delivery + PayMongo), a custom-design request form, and an admin panel.

Laravel 12 · React 19 · Inertia · Tailwind 4 · Vite.

---

## Run it

**Windows** — double-click **`start.bat`**

**macOS / Linux** — run **`./start.sh`**

That's it. The launcher creates your config, installs everything, sets up the
database, builds the front-end, starts the server, and opens your browser at
`http://127.0.0.1:8000`.

The **first run takes a few minutes** because it downloads the PHP and
JavaScript packages. Every run after that starts in a couple of seconds.

Leave the window open while you use the site. Closing it (or pressing
`Ctrl+C`) stops the server.

### You need these installed first

The launcher checks for them and tells you exactly what's missing, with a link.

| | Version | Where |
|---|---|---|
| PHP | 8.2 or newer | [XAMPP](https://www.apachefriends.org/download.html) is the easy option on Windows |
| Node.js | LTS | [nodejs.org](https://nodejs.org/en/download) |
| Composer | any | [getcomposer.org](https://getcomposer.org/download/) |

No database server needed — the app runs on SQLite out of the box.

---

## Signing in

The storefront itself is public. The admin panel is at **`/admin/login`**:

```
admin@imprintcustoms.ph
imprint1234
```

**Change that password before putting this anywhere public** — sign in, then go
to the change-password page in the admin panel.

The starter catalog (9 jerseys, 3 collaborations, 9 categories, 1 coupon) is
seeded automatically on first run.

---

## Using MySQL instead of SQLite

SQLite is the default because it needs no server. To point at MySQL/MariaDB,
edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ic
DB_USERNAME=root
DB_PASSWORD=
```

Create the empty database, then run `start.bat` / `./start.sh` again — the
migrations and seeders will build it.

---

## Payments and integrations

Both are optional and off by default. Cash on delivery works without either.

- **PayMongo** (card / e-wallet checkout) — set `PAYMONGO_SECRET_KEY` and
  `PAYMONGO_WEBHOOK_SECRET` in `.env`.
- **Pancake** (order sync webhook) — set `PANCAKE_WEBHOOK_SECRET` in `.env`.

---

## Working on the code

The launcher builds the front-end once. While editing React or CSS, run the
Vite dev server instead so changes hot-reload:

```bash
npm run dev
```

...and in a second terminal:

```bash
php artisan serve
```

Other useful commands:

```bash
php artisan app:setup       # migrate + seed a fresh database (what start.bat calls)
php artisan migrate         # apply new migrations only
npm run build               # rebuild production assets
npm run lint                # eslint
./vendor/bin/pint           # php formatting
php artisan test            # test suite
```

To force a front-end rebuild, delete `public/build` and start again.

### Layout

```
app/Http/Controllers/    storefront + admin controllers
app/Console/Commands/    app:setup, scheduled stock release
database/migrations/     schema
database/seeders/        starter catalog, categories, collaborations, admin
resources/js/            React + Inertia pages
resources/views/         Blade views (admin panel)
routes/web.php           all routes
public/                  product images and uploads
```
