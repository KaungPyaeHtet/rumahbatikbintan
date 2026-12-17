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
works too. All PHP tests pass (60, including new tests for the FAQ and the translation
editor); 2 booking tests and the home page test failed before.

### Translation editor (Admin > Bahasa Website)

The site is translated in the admin, so this is where most of the work went.

- **You could not tell where the work was.** The banner said "English: 64
  teks", but the editor always opened the first section ("Beranda"), which had
  nothing to do. Every section in the dropdown now shows how many texts still
  need work, for example "Produk, kegiatan & galeri (56)" or "Beranda (selesai)".
  The editor opens on the first section that has work.
- **Finished texts buried the unfinished ones.** A section could list 58 texts
  with only a few needing attention. A summary line ("56 dari 58 teks di bagian
  ini perlu dikerjakan") and a "Hanya tampilkan yang perlu dikerjakan" switch
  (on by default) now show only those that need work.
- **No status per text.** Each text now has a label: "Belum diterjemahkan",
  "Perlu diperiksa" or "Sudah diterjemahkan". The full Indonesian source is
  shown open for texts that need work, and hidden when it is short enough to
  fit in the title.
- **Typed translations were lost without warning.** Changing the language or
  section reloads the page immediately. The editor now notes "Ada perubahan yang
  belum disimpan", asks before switching, and the browser warns before you
  leave the page. The Save button sticks to the bottom of the screen.
- **An English message in the Indonesian admin.** The "outdated translation"
  notice was in English. It is now in Indonesian ("Teks Indonesia sudah
  berubah") and explains what visitors see until it is fixed.
- **Shorter instructions.** Two dense paragraphs became three numbered steps.
- **The "Periksa terjemahan" links in the yellow banner open the translation
  editor again,** instead of the last section you had open.

### FAQ on the home page

- **Clicking a question opened the first one instead.** Each answer panel was
  named after the FAQ's database id. When ids are blank or repeated, every
  question points at the same panel, so the browser always opens the first one.
  Panels are now numbered by position, so they can never clash. The first
  question opens on page load again, in all three languages.
  Confirmed on rumahbatikbintan.com (17 December 2026): three of the seven live
  FAQs have id `0`, so the 1st, 6th and 7th questions all pointed at
  `#faqCollapse0`.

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

**Duplicate FAQ ids in the live database.** Three live FAQs share id `0`
("Apa itu program Batik Experience…", "Apakah perlu melakukan reservasi…" and
"Apakah Rumah Batik Bintan menerima pesanan khusus…"). The page now displays
them correctly, but the data should be fixed by whoever manages the database:
- In admin, Edit or Delete on any of them acts on whichever id-0 row the
  database returns first, which may not be the one you clicked.
- Their translations share one slot (`faq_0_question`, `faq_0_answer`). Today
  they use the built-in translations and look right. Once someone saves a
  translation for one of them in Bahasa Website, it will show on all three.

The admin login and password reset have security weaknesses: hard-coded
fallback passwords, and a password reset that only asks for the admin email.
These were out of scope for this round and should be reviewed separately.
