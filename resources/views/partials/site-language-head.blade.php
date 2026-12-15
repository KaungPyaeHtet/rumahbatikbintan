<link rel="canonical" href="{{ \App\Support\SiteLanguage::switchUrl(app()->getLocale(), false) }}">
@foreach(config('site-languages.supported') as $locale => $language)
<link rel="alternate" hreflang="{{ $language['html'] }}" href="{{ \App\Support\SiteLanguage::switchUrl($locale, false) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ \App\Support\SiteLanguage::switchUrl('id', false) }}">
<link rel="stylesheet" href="{{ asset('css/site-language.css') }}">
@php
    $languagePayload = [
        'locale' => app()->getLocale(),
        'messages' => collect(config('site-javascript'))->mapWithKeys(fn ($source) => [$source => __($source)])->all(),
        'terms' => config('site-languages.protected_terms'),
    ];
@endphp
<script id="siteLanguageData" type="application/json">@json($languagePayload, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)</script>
<script src="{{ asset('js/site-language.js') }}"></script>
