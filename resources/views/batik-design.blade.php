<!DOCTYPE html>
<html lang="{{ config('site-languages.supported.'.app()->getLocale().'.html') }}">
<head>
    <meta charset="UTF-8">
    @include('partials.site-language-head')
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#161a21">
    <meta name="description" content="{{ __('Rencanakan desain batik workshop Anda: susun motif cap khas Bintan, warnai setiap bidang, dan unduh hasil desain.') }}">
    <title>{{ __('Kanvas Desain Batik — Rumah Batik Bintan') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('css/workshop-learning.css') }}">
    <link rel="stylesheet" href="{{ asset('css/batik-canvas.css') }}">
    <script src="{{ asset('js/site-navigation.js') }}" defer></script>
    <script id="designerMotifs" type="application/json">@json($motifs, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)</script>
    <script src="{{ asset('js/batik-canvas.js') }}" type="module"></script>
</head>
<body class="batik-design-page">
    @include('partials.site-header', ['onDesignPage' => true])
    <main class="designer" id="designer" aria-busy="true">
        <div class="designer-intro">
            <div><p class="eyebrow">{{ __('Rancang sebelum membatik') }}</p><h1>{{ __('Kanvas Desain Batik') }}</h1><p>{{ __('Kain') }} <strong>{{ __('30 × 30 cm') }}</strong> {{ __('· Cap') }} <strong>{{ __('20 × 20 cm') }}</strong></p></div>
        </div>
        <details class="designer-help" id="canvasInstructions" open>
            <summary>{{ __('Cara menggunakan kanvas') }}</summary>
            <ol>
                <li>{{ __('Tambahkan salah satu motif. Anda boleh menggabungkan beberapa cap.') }}</li>
                <li>{{ __('Gunakan') }} <strong>{{ __('Pindah') }}</strong> {{ __('untuk menggeser cap. Seluruh cap tetap berada di dalam kain.') }}</li>
                <li>{{ __('Pilih warna, lalu gunakan') }} <strong>{{ __('Warna') }}</strong> {{ __('untuk mengisi bidang tertutup atau area terbuka dengan sekali ketuk. Seluruh area kain yang terhubung akan terisi. Garis pembatas tetap dilindungi. Pilih') }} <strong>{{ __('Kain putih') }}</strong> {{ __('untuk menghapus warna.') }}</li>
                <li>{{ __('Untuk membuat pola sendiri, pilih') }} <strong>{{ __('Wax line') }}</strong> {{ __('dan gambar bidang tertutup.') }}</li>
                <li>{{ __('Aktifkan') }} <strong>{{ __('Hasil akhir') }}</strong> {{ __('untuk melihat garis pembatas menjadi putih, lalu unduh PNG.') }}</li>
            </ol>
            <p>{{ __('Desain tersimpan otomatis di browser perangkat ini. Unduh gambar untuk menyimpan salinan. Ini adalah alat perencanaan visual; warna hasil membatik dapat berbeda.') }} <a href="{{ \App\Support\SiteLanguage::route('public.batik-information', ['guide' => 1]) }}#batik-process">{{ __('Pelajari proses membatik →') }}</a></p>
        </details>
        <section class="motif-entry" id="motifEntry" aria-labelledby="motifEntryTitle" hidden>
            <div><h2 id="motifEntryTitle">{{ __('Lanjutkan dengan motif') }} <span id="motifEntryName" translate="no"></span></h2><p>{{ __('Desain tersimpan Anda tetap terbuka. Tambahkan motif pilihan Anda ke desain ini, atau lanjutkan tanpa menambahkannya.') }}</p></div>
            <div class="motif-entry-actions"><button type="button" id="addLinkedMotif">{{ __('Tambahkan ke desain') }}</button><button type="button" id="dismissLinkedMotif">{{ __('Lanjutkan desain tersimpan') }}</button></div>
        </section>
        <div class="designer-layout">
            <section class="workspace" aria-label="{{ __('Kanvas desain') }}">
                <div class="workspace-actions">
                    <div class="history-actions" role="group" aria-label="{{ __('Riwayat perubahan') }}">
                        <button id="undo" type="button" disabled aria-label="{{ __('Undo') }}" title="{{ __('Undo (Ctrl/⌘ Z)') }}">↶ <span>{{ __('Undo') }}</span></button>
                        <button id="redo" type="button" disabled aria-label="{{ __('Redo') }}" title="{{ __('Redo (Ctrl/⌘ Shift Z)') }}">↷ <span>{{ __('Redo') }}</span></button>
                    </div>
                    <label class="preview-toggle"><input id="finalPreview" type="checkbox"><span>{{ __('Hasil akhir') }}</span></label>
                </div>
                <div class="workspace-toolbar">
                    <div class="tool-buttons" role="group" aria-label="{{ __('Alat desain') }}">
                        <button type="button" data-tool="move" aria-pressed="true"><span aria-hidden="true">✥</span> {{ __('Pindah') }}</button>
                        <button type="button" data-tool="paint" aria-pressed="false"><span aria-hidden="true">◒</span> {{ __('Warna') }}</button>
                        <button type="button" data-tool="brush" aria-pressed="false"><span aria-hidden="true">◌</span> {{ __('Kuas') }}</button>
                        <button type="button" data-tool="draw" aria-pressed="false"><span aria-hidden="true">✎</span> {{ __('Wax line') }}</button>
                    </div>
                </div>
                <div class="tool-settings" id="toolSettings" role="group" aria-label="{{ __('Pengaturan alat') }}" hidden>
                    <div class="tool-setting" id="brushControls" hidden>
                        <div class="designer-select-field">
                            <label for="brushSize">{{ __('Ukuran kuas') }}</label>
                            <select id="brushSize" class="designer-select" aria-describedby="brushSizeHelp"><option value="0.3">{{ __('Kecil') }}</option><option value="0.6" selected>{{ __('Sedang') }}</option><option value="1.2">{{ __('Besar') }}</option></select>
                        </div>
                        <p class="tool-setting-hint" id="brushSizeHelp">{{ __('Area terbuka saja · Kain putih untuk menghapus') }}</p>
                    </div>
                    <div class="tool-setting" id="drawControls" hidden>
                        <div class="designer-select-field">
                            <label for="penWidth">{{ __('Ketebalan garis') }}</label>
                            <select id="penWidth" class="designer-select" aria-describedby="penWidthHelp"><option value="0.08">{{ __('Tipis') }}</option><option value="0.12" selected>{{ __('Sedang') }}</option><option value="0.18">{{ __('Tebal') }}</option></select>
                        </div>
                        <p class="tool-setting-hint" id="penWidthHelp">{{ __('Sambungkan ujung garis untuk membentuk bidang tertutup.') }}</p>
                    </div>
                </div>
                <div id="quickPalette" class="quick-palette palette" role="group" aria-label="{{ __('Pilihan warna') }}"></div>
                <div class="zoom-controls" role="group" aria-label="{{ __('Perbesaran tampilan') }}">
                    <span>{{ __('Tampilan') }}</span><button id="zoomOut" type="button" aria-label="{{ __('Perkecil tampilan') }}" disabled>−</button><button id="zoomReset" type="button" aria-label="{{ __('Kembali ke perbesaran 100 persen') }}">100%</button><button id="zoomIn" type="button" aria-label="{{ __('Perbesar tampilan') }}">＋</button><button id="panView" type="button" aria-pressed="false" disabled>{{ __('Geser tampilan') }}</button>
                </div>
                <div class="cloth-area">
                    <div class="cloth-dimension" aria-hidden="true"><span>{{ __('30 cm') }}</span></div>
                    <span class="cloth-side-dimension" aria-hidden="true">{{ __('30 cm') }}</span>
                    <div class="cloth-viewport" id="clothViewport"><div class="cloth-wrap" id="clothWrap">
                        <canvas id="designCanvas" width="1200" height="1200" tabindex="0" aria-label="{{ __('Kanvas kain 30 kali 30 sentimeter. Pilih motif untuk menambahkan cap. Gunakan Pindah untuk menggeser, Warna untuk mengisi bidang tertutup atau area terbuka yang terhubung, Kuas untuk mewarnai bebas pada area terbuka, atau Wax line untuk menggambar.') }}">{{ __('Browser Anda perlu mendukung Canvas untuk menggunakan editor.') }}</canvas>
                        <div class="empty-canvas" id="emptyCanvas"><span aria-hidden="true">✧</span><strong>{{ __('Mulai dari selembar kain') }}</strong><span>{{ __('Pilih motif cap, lalu susun desain Anda.') }}</span></div>
                    </div></div>
                </div>
                <p id="toolHint" class="tool-hint">{{ __('Pilih motif untuk menambahkan cap berukuran 20 × 20 cm.') }}</p>
                <div class="canvas-status"><span id="canvasStatus" role="status" aria-live="polite">{{ __('Menyiapkan kanvas…') }}</span><span id="draftStatus">{{ __('Disimpan di perangkat ini') }}</span></div>
            </section>

            <aside class="design-controls" aria-label="{{ __('Pengaturan desain') }}">
                <section class="control-section motif-controls">
                    <div class="control-heading"><h2>{{ __('1. Pilih motif cap') }}</h2><span>{{ __('20 × 20 cm') }}</span></div>
                    <div class="motif-options">
                        @foreach($motifs as $id => $motif)
                        <button type="button" class="motif-option" data-motif="{{ $id }}" aria-label="Tambahkan cap {{ __($motif['title']) }} berukuran 20 kali 20 sentimeter" disabled>
                            <img src="{{ $motif['image'] }}" alt="" width="64" height="64" decoding="async"><span translate="no">{{ __($motif['title']) }}</span>
                        </button>
                        @endforeach
                    </div>
                    <p class="control-note">{{ __('Ketuk motif untuk menambahkannya. Ukuran cap tetap, sesuai alat workshop.') }}</p>
                </section>
                <section class="control-section palette-controls">
                    <div class="control-heading"><h2>{{ __('2. Warnai bidang') }}</h2><span id="colorName">{{ __('Hijau tua') }}</span></div>
                    <div id="palette" class="palette" role="group" aria-label="{{ __('Pilihan warna') }}"></div>
                    <p class="control-note">{{ __('Lima warna workshop: hijau, kuning, biru, merah, dan hitam. Gunakan Warna untuk mengisi bidang tertutup atau area terbuka dengan sekali ketuk. Area yang saling terhubung akan mendapat warna yang sama, termasuk pola yang masih memiliki celah. Garis pembatas tetap dilindungi. Pilih Kain putih untuk menghapus warna.') }}</p>
                </section>
                <section class="control-section selection-controls">
                    <div class="control-heading"><h2>{{ __('3. Susun cap') }}</h2><span id="stampCount">{{ __('0 cap') }}</span></div>
                    <div class="designer-select-field">
                        <label for="stampSelect">{{ __('Cap yang ingin disusun') }}</label>
                        <select id="stampSelect" class="designer-select layer-select" aria-describedby="selectionName" disabled><option value="">{{ __('Pilih cap') }}</option></select>
                    </div>
                    <p id="selectionName" class="selection-name">{{ __('Belum ada cap terpilih.') }}</p>
                    <div class="selection-actions">
                        <button id="rotateStamp" type="button" disabled>{{ __('↻ Putar 90°') }}</button><button id="duplicateStamp" type="button" disabled>{{ __('＋ Duplikat') }}</button><button id="frontStamp" type="button" disabled>{{ __('Ke depan') }}</button><button id="deleteStamp" type="button" disabled>{{ __('Hapus cap') }}</button>
                    </div>
                    <div class="position-controls">
                        <span id="positionLabel">{{ __('Geser dengan jari atau tombol arah.') }}</span>
                        <div role="group" aria-label="{{ __('Geser cap setengah sentimeter') }}">
                            <button type="button" data-nudge="-0.5,0" aria-label="{{ __('Geser ke kiri 0,5 cm') }}" disabled><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5m7-7-7 7 7 7"/></svg></button>
                            <button type="button" data-nudge="0,-0.5" aria-label="{{ __('Geser ke atas 0,5 cm') }}" disabled><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5m-7 7 7-7 7 7"/></svg></button>
                            <button type="button" data-nudge="0,0.5" aria-label="{{ __('Geser ke bawah 0,5 cm') }}" disabled><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14m-7-7 7 7 7-7"/></svg></button>
                            <button type="button" data-nudge="0.5,0" aria-label="{{ __('Geser ke kanan 0,5 cm') }}" disabled><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-7-7 7 7-7 7"/></svg></button>
                        </div>
                    </div>
                </section>
                <section class="control-section export-controls">
                    <button type="button" class="download-button" id="downloadDesign" disabled>{{ __('↓ Unduh Desain PNG') }}</button>
                    <p class="control-note">{{ __('Hasil unduhan berlatar kain putih, dengan bekas garis pembatas berwarna putih dan garis tepi tipis. Tanpa tanda pilihan.') }}</p>
                    <button type="button" class="reset-button" id="resetDesign"><span aria-hidden="true">↻</span> {{ __('Mulai desain baru') }}</button>
                </section>
            </aside>
        </div>

        <noscript><p class="error-message">{{ __('Aktifkan JavaScript untuk menggunakan kanvas desain.') }}</p></noscript>
    </main>
    @include('partials.site-footer', ['onDesignPage' => true])
    @include('partials.workshop-booking')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="{{ asset('js/workshop-booking.js') }}" defer></script>
</body>
</html>
