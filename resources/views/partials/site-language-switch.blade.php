<details class="site-language-menu" translate="no" data-nav-dropdown>
    <summary aria-label="Bahasa / Language / 语言: {{ config('site-languages.supported.'.app()->getLocale().'.label') }}" title="{{ config('site-languages.supported.'.app()->getLocale().'.label') }}">
        <svg class="site-language-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" focusable="false">
            <circle cx="12" cy="12" r="9"></circle>
            <path d="M3 12h18M12 3a17 17 0 0 1 0 18 17 17 0 0 1 0-18Z"></path>
        </svg>
        <span class="site-language-label">{{ config('site-languages.supported.'.app()->getLocale().'.label') }}</span>
        <span class="site-language-code">{{ config('site-languages.supported.'.app()->getLocale().'.short') }}</span>
        <span class="site-language-chevron" aria-hidden="true"></span>
    </summary>
    <nav aria-label="Bahasa / Language / 语言">
        @foreach(config('site-languages.supported') as $locale => $language)
        <a href="{{ \App\Support\SiteLanguage::switchUrl($locale) }}" lang="{{ $language['html'] }}" hreflang="{{ $language['html'] }}" @if(app()->getLocale() === $locale) aria-current="true" @endif data-language-link>{{ $language['label'] }}</a>
        @endforeach
    </nav>
</details>
