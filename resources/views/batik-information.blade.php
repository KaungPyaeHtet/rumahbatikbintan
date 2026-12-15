<!DOCTYPE html>
<html lang="id" class="batik-information-document">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $content['batik_information_title'] }} — Rumah Batik Bintan</title>
    <meta name="description" content="Kenali Batik Manes, kisah motif daun ubi, motif cap khas Bintan, dan tujuh tahap proses pembuatan batik di Rumah Batik Bintan.">
    <link rel="canonical" href="{{ route('public.batik-information') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('css/batik-guide.css') }}">
    <link rel="stylesheet" href="{{ asset('css/workshop-learning.css') }}">
    <script src="{{ asset('js/site-navigation.js') }}" defer></script>
    <script src="{{ asset('js/batik-guide.js') }}" defer></script>
</head>
<body class="batik-information-page">
    <a class="batik-skip-link" href="#batik-content">Langsung ke isi</a>
    @include('partials.site-header', ['onBatikPage' => true])

    <main id="batik-content">
        <div class="batik-page-intro">
            <div class="container">
                <p class="batik-guide-eyebrow">Cerita, Motif &amp; Proses</p>
                <h1>{{ $content['batik_information_title'] }}</h1>
                <p>{{ $content['batik_information_intro'] }}</p>
                <a class="batik-guide-button batik-guide-start" href="{{ route('public.batik-information', ['guide' => 1]) }}#batik-process" data-start-guide @if($guidedMode) hidden @endif>Mulai Panduan Membatik <span aria-hidden="true">&rarr;</span></a>
                <nav class="batik-page-jump-links" aria-label="Bagian halaman batik">
                    <a href="#batik-manes">Batik Manes</a>
                    <a href="#bintan-motifs">Motif Bintan Lainnya</a>
                    <a href="#natural-dyes">Pewarna Alami</a>
                    <a href="#batik-process">Bagaimana Batik Dibuat</a>
                </nav>
            </div>
        </div>

        <section class="batik-guide-section section-padding" id="batik-manes" aria-labelledby="manes-title">
            <div class="container">
                <div class="batik-guide-heading">
                    <p class="batik-guide-eyebrow">Motif Andalan Rumah Batik Bintan</p>
                    <h2 class="about-main-title" id="manes-title">{{ $manesMotif['title'] }}</h2>
                    <div class="about-title-underline"></div>
                    @if(trim($content['manes_intro']) !== '')
                    <p class="batik-guide-intro">{{ $content['manes_intro'] }}</p>
                    @endif
                </div>

                <div class="manes-story-layout">
                    <figure class="manes-motif-photo">
                        @if($manesMotif['image'])
                        <a href="{{ $manesMotif['image'] }}" class="bintan-motif-image" data-batik-image data-image-alt="{{ $manesMotif['image_alt'] ?: $manesMotif['title'] }}" data-caption="Batik Manes — Motif Daun Ubi" aria-label="Perbesar foto gambar motif Batik Manes">
                            <img src="{{ $manesMotif['image'] }}" alt="{{ $manesMotif['image_alt'] ?: $manesMotif['title'] }}" width="512" height="512" decoding="async">
                            <span class="batik-image-expand" aria-hidden="true">&#x2922;</span>
                        </a>
                        @endif
                        <figcaption>Motif daun ubi atau singkong pada gambar motif cap Batik Manes.</figcaption>
                    </figure>
                    <div class="manes-origin-story">
                        <h3>{{ $content['manes_origin_title'] }}</h3>
                        <p>{{ $content['manes_origin_story'] }}</p>
                        <a href="{{ route('public.batik-design', ['motif' => $manesMotif['id']]) }}" class="batik-guide-text-link">Gunakan motif {{ $manesMotif['title'] }} di kanvas &rarr;</a>
                    </div>
                </div>

                <h3 class="manes-designs-heading">{{ $content['manes_designs_title'] }}</h3>
                @include('partials.batik-manes-designs', ['designs' => $designs, 'zoomable' => true, 'nestedHeadings' => true])
            </div>
        </section>

        <section class="batik-guide-section bintan-motifs-section section-padding" id="bintan-motifs" aria-labelledby="bintan-motifs-title">
            <div class="container">
                <div class="batik-guide-heading">
                    <p class="batik-guide-eyebrow">Alam Bintan dalam Sebuah Motif</p>
                    <h2 class="about-main-title" id="bintan-motifs-title">{{ $content['bintan_motifs_title'] }}</h2>
                    <div class="about-title-underline"></div>
                    <p class="batik-guide-intro">{{ $content['bintan_motifs_intro'] }}</p>
                </div>

                <div class="bintan-motif-grid">
                    @foreach($stampMotifs as $stamp)
                    <article class="bintan-motif-card">
                        @if($stamp['image'])
                        <a href="{{ $stamp['image'] }}" class="bintan-motif-image" data-batik-image data-image-alt="{{ $stamp['image_alt'] ?: $stamp['title'] }}" data-caption="{{ $stamp['title'] }} — Gambar Motif Cap" aria-label="Perbesar gambar motif {{ $stamp['title'] }}">
                            <img src="{{ $stamp['image'] }}" alt="{{ $stamp['image_alt'] ?: $stamp['title'] }}" width="480" height="480" loading="lazy" decoding="async">
                            <span class="batik-image-expand" aria-hidden="true">&#x2922;</span>
                        </a>
                        @endif
                        <div class="bintan-motif-copy">
                            <p class="batik-guide-label">Gambar Motif Cap</p>
                            <h3>{{ $stamp['title'] }}</h3>
                            <p>{{ $stamp['description'] }}</p>
                            <a href="{{ route('public.batik-design', ['motif' => $stamp['id']]) }}" class="batik-guide-text-link">Gunakan motif {{ $stamp['title'] }} di kanvas &rarr;</a>
                        </div>
                    </article>
                    @endforeach
                </div>

                <div class="batik-guide-section-link">
                    <a href="#batik-process" class="batik-guide-text-link">Lihat bagaimana motif menjadi batik <span aria-hidden="true">&darr;</span></a>
                </div>
            </div>
        </section>
        @include('partials.natural-dye-learning')
        <section class="batik-guide-section batik-process-section section-padding" id="batik-process" aria-labelledby="batik-process-title">
            <div class="container">
                <div class="batik-guide-heading">
                    <p class="batik-guide-eyebrow">Proses Membatik</p>
                    <h2 class="about-main-title" id="batik-process-title" tabindex="-1">{{ $content['batik_process_title'] }}</h2>
                    <div class="about-title-underline"></div>
                    <p class="batik-guide-intro">{{ $content['batik_process_intro'] }}</p>
                    @if(trim($content['batik_process_canting']) !== '' || trim($content['batik_process_stamping']) !== '')
                    <div class="batik-technique-intro">
                        <h3>Kenali Batik Tulis &amp; Batik Cap</h3>
                        <div class="batik-wax-methods">
                            @if(trim($content['batik_process_canting']) !== '')
                            <div>
                                <h4>Canting <span>• Batik Tulis</span></h4>
                                <p>{{ $content['batik_process_canting'] }}</p>
                            </div>
                            @endif
                            @if(trim($content['batik_process_stamping']) !== '')
                            <div>
                                <h4>Cap <span>• Batik Cap</span></h4>
                                <p>{{ $content['batik_process_stamping'] }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
                    <a href="{{ route('public.batik-information', ['guide' => 1]) }}#batik-process" class="batik-guide-text-link" data-start-guide @if($guidedMode) hidden @endif>Buka mode panduan &rarr;</a>
                </div>

                <div class="guided-layout" id="guideLayout">
                <aside class="guided-controls" id="guideControls" aria-label="Alur panduan membatik" hidden>
                    <div class="guided-heading-row">
                        <div><p class="batik-guide-eyebrow">Alur Workshop</p><p id="guidePosition" aria-live="polite" aria-atomic="true"></p></div>
                        <span class="guided-workshop-mark" aria-hidden="true">✦</span>
                    </div>
                    <p class="guided-intro">Panduan pendamping workshop bersama perajin.</p>
                    <div class="guided-progress-row"><label for="guideProgress" id="guideProgressLabel">Kemajuan belajar</label></div>
                    <progress id="guideProgress" value="0" max="{{ count($processSteps) }}" aria-labelledby="guideProgressLabel"></progress>
                    <nav class="guided-desktop-outline" aria-label="Pilih tahap panduan">
                        <ol class="guided-step-nav" role="list">
                            @foreach($processSteps as $step)
                            <li><button type="button" data-guide-step="{{ $step['id'] }}"><span class="guided-step-badge" aria-hidden="true">{{ str_pad($step['id'], 2, '0', STR_PAD_LEFT) }}</span><span class="guided-step-name">{{ $step['title'] }}<span class="guided-done-label" hidden>Sudah dipelajari</span></span></button></li>
                            @endforeach
                        </ol>
                    </nav>
                    <div class="guided-mobile-outline">
                        <label for="guideJump">Pindah ke tahap</label>
                        <select id="guideJump">
                            @foreach($processSteps as $step)
                            <option value="{{ $step['id'] }}">{{ str_pad($step['id'], 2, '0', STR_PAD_LEFT) }} — {{ $step['title'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="guided-sidebar-footer"><button type="button" id="guideOverview" class="guided-overview-button" aria-label="Kembali ke Mode Biasa untuk melihat ringkasan semua tahap"><span aria-hidden="true">&larr;</span> Mode Biasa</button><span id="guideStorageStatus" role="status"></span></div>
                </aside>

                <div class="guided-stage-area">
                <ol class="batik-process-list" id="batikProcessList" role="list">
                    @foreach($processSteps as $step)
                    <li id="step-{{ $step['id'] }}" data-process-step="{{ $step['id'] }}" class="batik-process-step {{ $step['image'] ? 'batik-process-step-with-image' : '' }}">
                        <div class="batik-process-step-heading">
                            <span class="batik-process-number" aria-hidden="true">{{ str_pad($step['id'], 2, '0', STR_PAD_LEFT) }}</span>
                            <div><p class="process-stage-label">Tahap {{ str_pad($step['id'], 2, '0', STR_PAD_LEFT) }} <span aria-hidden="true">/</span> {{ str_pad(count($processSteps), 2, '0', STR_PAD_LEFT) }}</p><h3 tabindex="-1">{{ $step['title'] }}</h3><p class="process-stage-summary">{{ $step['description'] }}</p></div>
                        </div>
                        @if($step['image'])
                        <a href="{{ $step['image'] }}" class="batik-process-image" data-batik-image data-image-alt="{{ $step['image_alt'] ?: $step['title'] }}" data-caption="{{ $step['title'] }}" aria-label="Perbesar foto {{ $step['title'] }}">
                            <img src="{{ $step['image'] }}" alt="{{ $step['image_alt'] ?: $step['title'] }}" width="640" height="480" loading="lazy" decoding="async">
                            <span class="batik-image-expand" aria-hidden="true">&#x2922;</span>
                        </a>
                        @endif
                        <div class="batik-process-copy">
                            <a href="{{ route('public.batik-information', ['guide' => 1]) }}#step-{{ $step['id'] }}" class="batik-guide-text-link" data-start-guide="{{ $step['id'] }}" aria-label="Lihat panduan tahap {{ $step['id'] }}: {{ $step['title'] }}" @if($guidedMode) hidden @endif>Lihat detail tahap ini di panduan &rarr;</a>
                            <div data-guide-only @if(!$guidedMode) hidden @endif>
                                <div class="guided-details">
                                    @foreach(config('batik-guide.step_detail_fields') as $field => $label)
                                    @if(trim($step[$field]) !== '')
                                    <div class="guided-detail guided-detail-{{ str_replace('_', '-', $field) }}">
                                        <h4>{{ $label }}</h4>
                                        @if(in_array($field, ['materials', 'instructions', 'canting_instructions', 'stamping_instructions']))
                                        @php
                                            $lines = array_values(array_filter(array_map('trim', preg_split('/\R/u', $step[$field])), fn ($line) => $line !== ''));
                                        @endphp
                                        @if($field === 'materials' || count($lines) > 1)
                                        <{{ $field === 'materials' ? 'ul' : 'ol' }}>
                                            @foreach($lines as $line)
                                            <li>{{ $line }}</li>
                                            @endforeach
                                        </{{ $field === 'materials' ? 'ul' : 'ol' }}>
                                        @else
                                        <p>{{ $lines[0] ?? '' }}</p>
                                        @endif
                                        @else
                                        <p>{{ $step[$field] }}</p>
                                        @endif
                                    </div>
                                    @endif
                                    @endforeach
                                </div>
                                @if($step['id'] === 4)
                                <p class="guided-dye-note">{{ $content['natural_dyes_workshop_note'] }} Pilihan warna mengikuti bahan yang disiapkan perajin untuk sesi Anda. <a href="#natural-dyes" class="batik-guide-text-link">Kenali bahan pewarna alami &uarr;</a></p>
                                @endif
                                @if(in_array($step['id'], [2, 4]))
                                <a href="{{ route('public.batik-design') }}" class="batik-guide-text-link guided-canvas-link">{{ $step['id'] === 2 ? 'Coba susun pola di kanvas' : 'Coba pilihan warna di kanvas' }} &rarr;</a>
                                @endif
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ol>

                <div class="guided-footer" id="guideFooter" hidden>
                    <label class="guided-complete"><input id="guideComplete" type="checkbox"><span><strong>Sudah memahami tahap ini?</strong><span>Tandai tahap ini sudah dipelajari</span></span></label>
                    <div class="guided-navigation"><button type="button" id="guidePrevious" class="guided-secondary">&larr; Sebelumnya</button><button type="button" id="guideNext" class="batik-guide-button">Berikutnya &rarr;</button></div>
                    <p class="guided-finish" id="guideFinish" role="status" hidden>Semua tahap sudah dipelajari. Lanjutkan ide Anda di kanvas atau jelajahi workshop bersama perajin.</p>
                    <a href="{{ route('public.batik-design') }}" class="batik-guide-text-link">Buka Kanvas Desain Batik &rarr;</a>
                </div>
                </div>
                </div>

                <div class="batik-process-cta">
                    <div>
                        <p class="batik-guide-eyebrow">Berkarya Bersama Perajin</p>
                        <h3>Ingin Mencoba Membatik Sendiri?</h3>
                        <p>Kenali pilihan kegiatan dan reservasi pengalaman membatik Anda.</p>
                    </div>
                    <div class="d-flex flex-column gap-3 align-items-start">
                        <a href="{{ route('public.batik-design') }}" class="batik-guide-button">Rancang Desain Batik <span aria-hidden="true">&rarr;</span></a>
                        <a href="{{ url('/#workshop') }}" class="batik-guide-text-link">Jelajahi Workshop &rarr;</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('partials.site-footer', ['onBatikPage' => true])

    <dialog class="batik-image-dialog" id="batikImageDialog" aria-labelledby="batikImageCaption">
        <div class="batik-image-dialog-header">
            <h2 id="batikImageCaption"></h2>
            <form method="dialog">
                <button type="submit" aria-label="Tutup gambar" autofocus>&times;</button>
            </form>
        </div>
        <img id="batikImagePreview" alt="">
    </dialog>
    @include('partials.workshop-booking')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="{{ asset('js/workshop-booking.js') }}" defer></script>
</body>
</html>
