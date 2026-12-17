# Website languages

Public pages share one set of Blade templates, images, CSS and JavaScript.
Indonesian uses the existing URLs; English uses `/en` and Simplified Chinese
uses `/zh`. There is no translation API, subscription or frontend build step.

## Editing content

Use the existing admin sections for Indonesian and shared settings. The
**Bahasa Website** section provides one language selector and one content-group
selector for English/Chinese text. Images, contact details, prices, package IDs
and protected names are shared and are not editable through the translation form.
Design names that are not protected can be translated in the same editor.

The current default content has English and Chinese translations. This is not
an automatic translation service: new wording needs a translation. Missing
translations fall back to the current Indonesian text and are marked in admin.

Translations are stored in the existing `site_contents` table using keys such
as `i18n:en:hero_title`. A sibling `:source` entry stores the source-text hash.
If Indonesian changes, the old translation is marked for review and public
pages fall back to the current source rather than publish an outdated meaning.
Saving an empty translation removes its override and restores the default.
Existing Indonesian records and uploaded assets are preserved; no database
migration is needed.

### Working through translations in admin

Each section in the **Bagian konten** list shows how many texts still need work
in the chosen language. The editor opens on the first section with work and shows
only those texts; untick "Hanya tampilkan yang perlu dikerjakan" to see all.
Each text is labelled "Belum diterjemahkan" (missing), "Perlu diperiksa"
(Indonesian changed since it was translated) or "Sudah diterjemahkan". The editor
warns before switching language or section with unsaved changes.

## Code organisation

- `config/site-languages.php`: supported languages, HTML language codes and
  protected names. Indonesian remains the source language.
- `lang/en.json`, `lang/zh.json`: Laravel source-string translation catalogues
  for public text and default content. `__('Indonesian source')` selects wording
  at request time; no locale-dependent strings are evaluated inside config files.
- `lang/id/validation.php`, `lang/zh/validation.php`: form validation messages.
  Laravel supplies its English validation messages.
- `config/site-content.php`, `config/batik-guide.php`,
  `config/batik-workshops.php`, `config/site-faqs.php`: original default content
  and shared structure. Home and admin reuse the same defaults.
- `SiteLanguage`: resolves saved overrides and defaults, localizes displayed
  records, constructs public links and supplies translation-editor groups.
- `SetSiteLanguage`: chooses the language from the URL, resets ordinary and
  admin requests to Indonesian, and localizes API errors using `X-Site-Locale`.
- `config/site-javascript.php`: messages needed by browser interactions. Only
  this small subset is embedded in each page, not the full translation catalogue.
- `public/js/site-language.js`: message interpolation, language-link hash
  preservation and selective protection of original names during browser translation.

## Extending languages or content

1. Add a language entry to `config/site-languages.php` and its `lang/<code>.json`
   translations. Public routes, language links, metadata and admin language
   choices follow that registry. Add validation messages when needed.
2. Wrap new fixed Blade text in `__()` and add both translations to the JSON files.
   Use named placeholders such as `:name` instead of concatenating sentences.
3. Add new browser messages to `config/site-javascript.php` and the catalogues;
   use the existing `t(source, parameters)` helper at display points.
4. New content fields must be classified as translatable or shared in
   `SiteLanguage::isText()`. Public model fields also belong in `editorSources()`
   and their corresponding `records()` call.
5. Keep operational values (package IDs, statuses, numbers and database IDs)
   independent from their displayed translations. Reservation records retain
   the original package label and group fabric format.

Canonical and reciprocal `hreflang` links identify the public language versions.
Language links retain guide/motif query parameters and the current hash. They
do not automatically redirect visitors based on browser settings.

## Browser translation and original names

There is no page-wide `notranslate` directive. Browsers can translate supported
public pages into other languages. Headings that exactly match a protected name are marked
`translate="no"`; the small language script also protects names embedded in
paragraphs and subsequently inserted messages. The exact list is maintained in
`config/site-languages.php`, currently Rumah Batik Bintan, Batik Manes, Manes,
Mangrove, Dugong, Gonggong, Strombus canarium, canting and melorod.
The published collection names—Batik Manes Lestari, Batik Manes Anculai,
Batik Manes Surya Kencana, Batik Manes Kembang Sari and Batik Manes Sulur
Kembar—also stay original. Their descriptions are translated. The collection
text in `config/batik-guide.php` is shared by Home and Learn Batik, with the
existing image defaults retained. Existing admin overrides still take priority.
Older catalogue entries are retained for content previously saved through admin.
Protecting a name inside a longer phrase leaves the surrounding explanation translatable.

## Verification

```sh
php artisan test --compact tests/Feature/SiteLanguageTest.php tests/Feature/BatikInformationTest.php tests/Feature/BatikDesignTest.php
node --test tests/JavaScript/*.test.mjs
```

Before release, also check the language menu on a narrow phone viewport, guide
progress when changing language, canvas dropdowns/drafts, translated reservation
feedback and browser translation in a browser that supports the source language.
