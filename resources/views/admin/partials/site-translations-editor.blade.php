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
                        @foreach(array_keys($translationGroups) as $group)<option value="{{ $group }}" @selected($translationGroup === $group)>{{ $group }}</option>@endforeach
                    </select>
                </div>
                <div class="align-self-end"><button class="btn-accent" type="submit">Tampilkan</button></div>
            </form>
            <p class="form-hint">Pilihan bahasa dan bagian langsung memuat konten yang dipilih. Simpan perubahan sebelum berpindah. Terjemahan bawaan sudah disiapkan. Teks Indonesia yang baru perlu diterjemahkan di sini; jika belum tersedia, teks aslinya tetap tampil dan dapat diterjemahkan melalui peramban. Kosongkan kolom untuk kembali ke terjemahan bawaan.</p>
            <p class="form-hint">Menyimpan bagian ini tidak menandai teks lama sebagai sudah diperiksa. Ubah terjemahan yang perlu diperbarui, atau centang konfirmasi jika teks lama masih sesuai.</p>
            @php
                $restoreTranslationInput = old('_translation_locale') === $translationLocale && old('_translation_group') === $translationGroup;
            @endphp
            <form action="{{ route('admin.translations.update') }}" method="POST">
                @csrf
                <input type="hidden" name="_translation_locale" value="{{ $translationLocale }}">
                <input type="hidden" name="_translation_group" value="{{ $translationGroup }}">
                @foreach($translationGroups[$translationGroup] as $key => $source)
                @php
                    $translationDraft = \App\Support\SiteLanguage::translationDraft($key, $source, $translationLocale, $translationSaved, $translationCatalogue, $translationDefaults);
                    $translationStatus = $translationDraft['status'];
                    $translationValue = $translationDraft['value'];
                    if ($restoreTranslationInput) $translationValue = old('translations.'.$key, $translationValue);
                    $sourceHash = $restoreTranslationInput ? old('source_hashes.'.$key, hash('sha256', $source)) : hash('sha256', $source);
                @endphp
                <div class="translation-field">
                    <input type="hidden" name="source_hashes[{{ $key }}]" value="{{ $sourceHash }}">
                    <label for="translation-{{ $key }}" class="form-label-custom">{{ \Illuminate\Support\Str::limit(strip_tags($source), 75) }}</label>
                    <details class="translation-source"><summary>Teks Indonesia lengkap</summary>{{ strip_tags($source) }}</details>
                    @if($translationStatus !== 'current')
                    <div class="translation-notice" id="translation-status-{{ $key }}" role="note">
                        <i class="fas fa-circle-exclamation" aria-hidden="true"></i>
                        <div>
                            @if($translationStatus === 'missing')
                            <strong>Terjemahan diperlukan</strong>
                            <p>Belum diterjemahkan. Teks Indonesia akan ditampilkan sampai terjemahan diisi.</p>
                            @else
                            <p>The previous translation is displayed for review. Please review this translation and save before using it again.</p>
                            @endif
                        </div>
                    </div>
                    @endif
                    <textarea id="translation-{{ $key }}" name="translations[{{ $key }}]" class="form-control" lang="{{ config('site-languages.supported.'.$translationLocale.'.html') }}" rows="3" maxlength="10000" @if($translationStatus !== 'current') aria-describedby="translation-status-{{ $key }}" @endif>{{ $translationValue }}</textarea>
                    @if($translationStatus === 'outdated')
                    <label class="d-flex align-items-start gap-2 small mt-2" for="reviewed-{{ $key }}">
                        <input class="form-check-input mt-1" type="checkbox" id="reviewed-{{ $key }}" name="reviewed[{{ $key }}]" value="1" @checked($restoreTranslationInput && old('reviewed.'.$key))>
                        <span>Sudah saya periksa; terjemahan ini masih sesuai dengan teks Indonesia terbaru.</span>
                    </label>
                    @endif
                    @if($sourceHash !== hash('sha256', $source))
                    <p class="text-danger small">Teks Indonesia berubah sejak formulir dibuka. Muat ulang halaman dan periksa kembali terjemahannya.</p>
                    @elseif($restoreTranslationInput)
                    @error('translations.'.$key)<p class="text-danger small">{{ $message }}</p>@enderror
                    @endif
                </div>
                @endforeach
                <button class="btn-primary-action mt-4" type="submit">Simpan terjemahan {{ config('site-languages.supported.'.$translationLocale.'.label') }}</button>
            </form>
        </div>
    </div>
</section>
