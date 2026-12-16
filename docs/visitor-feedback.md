# Visitor review highlights

The homepage section after Workshop shows selected editorial summaries, with reviewer credit and a link to each original review. These are not quotations, a live Google feed, or an aggregate rating.

The three initial summaries in `config/visitor-feedback.php` were checked against the public Google Maps listing on 17 December 2026:

- TK O: patient teaching and willingness to share skills.
- Bee: learning to recognise hand-drawn batik and printed fabrics.
- Fitria 4186: learning in a comfortable village setting.

Each entry contains its original review URL. The listing is https://maps.app.goo.gl/tRsrG5QJBeQVhRGE6.

## Editing and storage

Use **Admin → Ulasan Pengunjung** to edit the heading, introduction and Google link; add/edit highlights; change their order; hide them; or delete them. Lower order numbers come first. Hiding/deleting every entry hides the section. New entries should accurately summarise genuine visitor feedback and identify the source.

Default entries come from `config/visitor-feedback.php`. The first entry change saves the complete collection as JSON under `visitor_feedback_entries` in the existing `site_contents` table. An empty saved array deliberately overrides the defaults. No migration, API key, external widget or runtime Google request is required.

Headings use ordinary site-content keys. Each entry has a stable ID, so translations use `feedback_{id}_title` and `feedback_{id}_summary`. Names and source links are shared. Use **Bahasa Website → Ulasan pengunjung** for English and Chinese; existing missing/outdated review alerts apply. Known default wording remains available for review after edits. Deleting an entry also removes its saved translations.

The admin editor uses server forms, and the public section uses a responsive grid without additional JavaScript. `public/css/visitor-feedback.css` styles the section; `resources/views/partials/visitor-feedback.blade.php` renders it. The project serves these public assets directly without Vite.
