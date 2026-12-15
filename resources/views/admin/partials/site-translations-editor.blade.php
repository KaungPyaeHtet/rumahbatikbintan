<section id="tab-sec-translations" class="dashboard-tab-content" data-translation-editor data-open="{{ request('translations') || old('_translation_locale') ? 'true' : 'false' }}">
    <div class="card-custom">
        <div class="card-header-custom"><div><h5>Bahasa website</h5><p>Kelola terjemahan Inggris dan Mandarin tanpa menggandakan halaman atau foto.</p></div></div>
        <div class="card-body-custom translation-form">
            <p class="form-hint">Edit Bahasa Indonesia melalui menu biasa. Pilih bahasa dan bagian di sini untuk menyesuaikan terjemahannya. Foto, harga, kontak, dan nama yang dilindungi digunakan bersama.</p>
            <form action="{{ route('admin.dashboard') }}" method="GET" class="translation-selectors" data-translation-selectors>
                <input type="hidden" name="translations" value="1">
                <div><label for="translationLocale" class="form-label-custom">Bahasa terjemahan</label>
                    <select id="translationLocale" name="translation_locale" class="form-select">
                        @foreach(config('site-languages.supported') as $locale => $language)
                        @if($locale !== 'id')<option value="{{ $locale }}" @selected($translationLocale === $locale)>{{ $language['label'] }}</option>@endif
                        @endforeach
                    </select>
                </div>
                <div><label for="translationGroup" class="form-label-custom">Bagian konten</label>
                    <select id="translationGroup" name="translation_group" class="form-select">
                        @foreach(array_keys($translationGroups) as $group)<option @selected($translationGroup === $group)>{{ $group }}</option>@endforeach
                    </select>
                </div>
                <div class="align-self-end"><button class="btn-accent" type="submit">Tampilkan</button></div>
            </form>
            <p class="form-hint">Pilihan bahasa dan bagian langsung memuat konten yang dipilih. Simpan perubahan sebelum berpindah. Terjemahan bawaan sudah disiapkan. Teks Indonesia yang baru perlu diterjemahkan di sini; jika belum tersedia, teks aslinya tetap tampil dan dapat diterjemahkan melalui peramban. Kosongkan kolom untuk kembali ke terjemahan bawaan.</p>
            @php
                $restoreTranslationInput = old('_translation_locale') === $translationLocale && old('_translation_group') === $translationGroup;
            @endphp
            <form action="{{ route('admin.translations.update') }}" method="POST">
                @csrf
                <input type="hidden" name="_translation_locale" value="{{ $translationLocale }}">
                <input type="hidden" name="_translation_group" value="{{ $translationGroup }}">
                @foreach($translationGroups[$translationGroup] as $key => $source)
                @php
                    $savedKey = 'i18n:'.$translationLocale.':'.$key;
                    $saved = $translationSaved[$savedKey] ?? null;
                    $changed = $saved !== null && isset($translationSaved[$savedKey.':source']) && $translationSaved[$savedKey.':source'] !== hash('sha256', $source);
                    $translationValue = $saved ?? \App\Support\SiteLanguage::text($source, $translationLocale);
                    if ($restoreTranslationInput) $translationValue = old('translations.'.$key, $translationValue);
                @endphp
                <div class="translation-field">
                    <label for="translation-{{ $key }}" class="form-label-custom">{{ \Illuminate\Support\Str::limit(strip_tags($source), 75) }}</label>
                    <details class="translation-source"><summary>Teks Indonesia lengkap</summary>{{ strip_tags($source) }}</details>
                    @if($saved === null && !array_key_exists($source, $translationCatalogue))<p class="text-danger small">Belum diterjemahkan. Teks Indonesia akan ditampilkan sampai terjemahan diisi.</p>@endif
                    @if($changed)<p class="text-warning small">Teks Indonesia telah berubah. Periksa dan simpan ulang terjemahan ini.</p>@endif
                    <textarea id="translation-{{ $key }}" name="translations[{{ $key }}]" class="form-control" lang="{{ config('site-languages.supported.'.$translationLocale.'.html') }}" rows="3" maxlength="10000">{{ $translationValue }}</textarea>
                    @if($restoreTranslationInput)
                    @error('translations.'.$key)<p class="text-danger small">{{ $message }}</p>@enderror
                    @endif
                </div>
                @endforeach
                <button class="btn-primary-action mt-4" type="submit">Simpan terjemahan {{ config('site-languages.supported.'.$translationLocale.'.label') }}</button>
            </form>
        </div>
    </div>
</section>
