# Custom fonts

The headings are designed for **Lutfino**, a licensed font that is not in this
repository. Without it the site falls back to Cinzel Decorative and Cormorant
Garamond from Google Fonts, which is what visitors see today.

`public/css/site.css` only uses Lutfino through `local()`, so a missing file never
causes failed downloads. To self-host it once you have the licence:

1. Put `lutfino.woff2` and `lutfino-bold.woff2` in this folder.
2. In `public/css/site.css`, add the file after the `local()` entries of each
   `@font-face`, for example:
   `src: local('Lutfino'), url('/fonts/lutfino.woff2') format('woff2');`
