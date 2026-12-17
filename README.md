# Rumah Batik Bintan

Website and admin panel for Rumah Batik Bintan, a batik workshop and studio in
Desa Ekang Anculai, Bintan. Built with Laravel 13 (PHP 8.3+), Blade templates and
plain JavaScript/CSS in `public/`.

- Public site: home page, "Learn batik" guide (`/learn-batik`), batik design canvas
  (`/design-batik`), in Indonesian, English (`/en`) and Chinese (`/zh`).
- Admin panel: `/admin` (content, products, events, gallery, FAQ, visitor reviews,
  translations, reservations and messages).

## Running locally

```bash
composer install
npm ci                      # only needed for the JavaScript tests
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed  # creates a local SQLite database with sample data
php artisan serve           # http://127.0.0.1:8000
```

Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` to log in to
`http://127.0.0.1:8000/admin/login`.

Tests:

```bash
php artisan test                    # PHP feature tests
node --test tests/JavaScript/*.mjs  # JavaScript tests
```

More docs: `docs/localization.md` (translations) and `docs/visitor-feedback.md`
(visitor review highlights).

## Changes in this round (December 2026)

None of these changes alter the live database: there are no new migrations and
no data changes.

### Fresh installs could not save anything

The models for FAQs, gallery photos, messages and reservations were written for
the live database, which has text ids (`faq-1787…`) and Indonesian mirror
columns (`pertanyaan`, `kode_reservasi`, `nama_pemesan`, …). The migrations in
this repository create neither. On any fresh database (a new developer, a new
server, the test suite):

- `php artisan migrate --seed` crashed.
- The public **workshop booking form** and **contact form** returned a server error.
- Adding a FAQ or gallery photo in the admin failed.

The models now use `app/Models/Concerns/AdaptsToTableSchema.php`. It looks at the
real table and writes the mirror columns and text ids only when the table has
them. The live database behaves exactly as before, and a fresh database now
works too. All 58 PHP tests pass; 2 booking tests and the home page test failed
before.

### Admin panel

- **Editing a product reset its status to "Tersedia".** The edit form had a
  hidden, hard-coded status, so a "Pre-Order" product silently became
  "Tersedia". Both product forms now have a **Status** dropdown: Tersedia,
  Pre-Order, or Habis. Habis hides the product from the website while at least
  one other product is on sale.
- **Editing a product could change its category.** The dropdown only listed four
  categories, so any other category was replaced with "Kemeja Pria" on save. The
  product's current category is now kept and added to the list.
- **FAQ, product and gallery Edit buttons could do nothing.** Their data was
  pasted into JavaScript by hand. An FAQ answer with a line break, or any text
  id from the live database, broke the button. They now use Laravel's `@js()`
  helper, which escapes values correctly.
- **After saving, the panel jumped back to "Ringkasan Overview".** You had to find
  the section again to check the result. The panel now reopens the section you
  were editing (remembered for the browser tab).
- **Save messages were hidden on two pages.** On "Bahasa Website" and "Ulasan
  Pengunjung", the green/red banners were placed below the whole editor. They now
  appear at the top like everywhere else.

### Public site: fonts and text

- **16 failed font downloads on every home page visit.** The CSS asked for the
  Lutfino font at 14 different file paths, but the font files were never added
  to the repo (Lutfino is a licensed font). Lutfino is now loaded only with
  `local()`, so there are no failed requests. The site looks the same, using the
  Google Fonts fallbacks. See `public/fonts/README.md` to self-host Lutfino later.
- **Hero text was hard to read.** The two paragraphs under the main title used
  Cinzel Decorative, an ornate all-capitals display font, in italic gold. They now
  use Cormorant Garamond, which matches the style but reads as normal
  sentences, and are slightly larger on phones. The title keeps the decorative font.
- **Missing spaces in buttons: "PELAJARIBATIK MANES".** The language script wraps
  protected names like "Batik Manes" in a separate element so Google Translate
  skips them. Inside flex buttons the space next to that element disappeared. It
  now keeps the text together, which fixes every button and row with a
  protected name.

### Known issues not changed in this round

The admin login and password reset have security weaknesses: hard-coded
fallback passwords, and a password reset that only asks for the admin email.
These were out of scope for this round and should be reviewed separately.
