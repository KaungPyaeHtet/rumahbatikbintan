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
                        @foreach(array_keys($translationGroups) as $group)<option value="{{ $group }}" @selected($translationGroup === $group)>{{ $group }}{{ ($translationCounts[$group] ?? 0) ? ' ('.$translationCounts[$group].')' : ' (selesai)' }}</option>@endforeach
                    </select>
                </div>
                <div class="align-self-end"><button class="btn-accent" type="submit">Tampilkan</button></div>
            </form>
            <ol class="translation-steps form-hint">
                <li>Pilih bahasa dan bagian. Angka dalam kurung menunjukkan jumlah teks yang masih perlu dikerjakan.</li>
                <li>Isi terjemahan yang bertanda <span class="translation-badge is-missing">Belum diterjemahkan</span> atau <span class="translation-badge is-outdated">Perlu diperiksa</span>. Selama belum diisi, pengunjung melihat teks Indonesia.</li>
                <li>Klik <strong>Simpan</strong>. Kosongkan kolom untuk kembali ke terjemahan bawaan.</li>
            </ol>
            @php $translationWork = $translationCounts[$translationGroup] ?? 0; @endphp
            <div class="translation-summary {{ $translationWork ? 'has-work' : 'is-done' }}">
                <span>
                    @if($translationWork)
                    <strong>{{ $translationWork }} dari {{ count($translationGroups[$translationGroup]) }} teks</strong> di bagian ini perlu dikerjakan.
                    @else
                    <strong>Semua {{ count($translationGroups[$translationGroup]) }} teks</strong> di bagian ini sudah diterjemahkan.
                    @endif
                </span>
                @if($translationWork)
                <label class="d-flex align-items-center gap-2 mb-0"><input type="checkbox" class="form-check-input mt-0" data-translation-filter checked> Hanya tampilkan yang perlu dikerjakan</label>
                @endif
            </div>
            @php
                $restoreTranslationInput = old('_translation_locale') === $translationLocale && old('_translation_group') === $translationGroup;
            @endphp
            <form action="{{ route('admin.translations.update') }}" method="POST" data-translation-form>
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
                <div class="translation-field" data-status="{{ $translationStatus }}">
                    <input type="hidden" name="source_hashes[{{ $key }}]" value="{{ $sourceHash }}">
                    <div class="d-flex align-items-start justify-content-between gap-3">
                        <label for="translation-{{ $key }}" class="form-label-custom">{{ \Illuminate\Support\Str::limit(strip_tags($source), 75) }}</label>
                        @if($translationStatus === 'missing')<span class="translation-badge is-missing">Belum diterjemahkan</span>
                        @elseif($translationStatus === 'outdated')<span class="translation-badge is-outdated">Perlu diperiksa</span>
                        @else<span class="translation-badge is-current">Sudah diterjemahkan</span>@endif
                    </div>
                    @if(mb_strlen(strip_tags($source)) > 75)<details class="translation-source" @if($translationStatus !== 'current') open @endif><summary>Teks Indonesia lengkap</summary>{{ strip_tags($source) }}</details>@endif
                    @if($translationStatus === 'outdated')
                    <div class="translation-notice" id="translation-status-{{ $key }}" role="note">
                        <i class="fas fa-circle-exclamation" aria-hidden="true"></i>
                        <div>
                            <strong>Teks Indonesia sudah berubah</strong>
                            <p>Terjemahan lama ditampilkan di bawah untuk diperiksa. Sampai Anda memperbaruinya atau mencentang konfirmasi lalu menyimpan, pengunjung melihat teks Indonesia.</p>
                        </div>
                    </div>
                    @endif
                    <textarea id="translation-{{ $key }}" name="translations[{{ $key }}]" class="form-control" lang="{{ config('site-languages.supported.'.$translationLocale.'.html') }}" rows="3" maxlength="10000" @if($translationStatus === 'outdated') aria-describedby="translation-status-{{ $key }}" @endif @if($translationStatus === 'missing') placeholder="Belum diterjemahkan. Teks Indonesia akan ditampilkan sampai terjemahan diisi." @endif>{{ $translationValue }}</textarea>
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
                <p class="form-hint mt-4 mb-0" data-translation-empty hidden>Tidak ada teks yang perlu dikerjakan di bagian ini. Hapus centang "Hanya tampilkan yang perlu dikerjakan" untuk melihat semua teks.</p>
                <div class="translation-save-bar">
                    <span class="small text-muted" data-translation-dirty hidden>Ada perubahan yang belum disimpan.</span>
                    <button class="btn-primary-action" type="submit">Simpan terjemahan {{ config('site-languages.supported.'.$translationLocale.'.label') }}</button>
                </div>
            </form>
        </div>
    </div>
</section>
