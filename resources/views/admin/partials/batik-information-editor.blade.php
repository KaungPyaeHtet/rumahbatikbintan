@php
    $editorTab = old('_batik_editor_tab', session('batik_editor_tab', 'introduction'));
    $editorTab = in_array($editorTab, ['introduction', 'motifs', 'workshop', 'dyes'], true) ? $editorTab : 'introduction';
    $editorStage = (string) old('_batik_editor_stage', session('batik_editor_stage', $guideSteps[0]['id']));
    $stageIds = array_map(fn ($step) => (string) $step['id'], $guideSteps);
    $editorStage = in_array($editorStage, $stageIds, true) ? $editorStage : $stageIds[0];
    $restoreEditor = old('_batik_editor_tab') || session('batik_editor_tab');
    foreach (array_keys($errors->getMessages()) as $errorKey) {
        if (str_starts_with($errorKey, 'natural_dyes_') || str_starts_with($errorKey, 'dye_plant_')) {
            $editorTab = 'dyes';
            $restoreEditor = true;
            break;
        }
        if (str_starts_with($errorKey, 'stamp_')) {
            $editorTab = 'motifs';
            $restoreEditor = true;
            break;
        }
        if (preg_match('/^process_(\d+)_/', $errorKey, $matches)) {
            $editorTab = 'workshop';
            $editorStage = in_array($matches[1], $stageIds, true) ? $matches[1] : $editorStage;
            $restoreEditor = true;
            break;
        }
        if (array_key_exists($errorKey, config('batik-guide.content'))) {
            $editorTab = str_starts_with($errorKey, 'batik_process_') ? 'workshop' : 'introduction';
            $restoreEditor = true;
            break;
        }
    }
    $storyFields = [
        'batik_information_title' => 'Judul Halaman Tentang Batik',
        'batik_information_intro' => 'Pengantar Halaman',
        'manes_intro' => 'Pengantar Singkat Batik Manes (halaman Tentang Batik)',
        'manes_origin_title' => 'Judul Cerita Asal Batik Manes',
        'manes_origin_story' => 'Cerita Daun Ubi / Singkong',
        'manes_designs_title' => 'Judul Koleksi Lima Desain',
        'bintan_motifs_title' => 'Judul Seksi Motif Lainnya',
        'bintan_motifs_intro' => 'Pengantar Motif Lainnya',
    ];
    $processFields = [
        'batik_process_title' => 'Judul Seksi Proses Membatik (kedua tampilan)',
        'batik_process_intro' => 'Pengantar Proses Membatik (kedua tampilan)',
        'batik_process_canting' => 'Penjelasan Canting / Batik Tulis (kedua tampilan)',
        'batik_process_stamping' => 'Penjelasan Cap / Batik Cap (kedua tampilan)',
    ];
    $detailLabels = config('batik-guide.step_detail_fields');
@endphp
<div id="tab-sec-batik-information" class="dashboard-tab-content" data-batik-editor data-initial-tab="{{ $editorTab }}" data-initial-stage="{{ $editorStage }}" data-restore-editor="{{ $restoreEditor ? 'true' : 'false' }}" data-error-fields="{{ json_encode(array_keys($errors->getMessages())) }}">
    <div class="card-custom">
        <div class="card-header-custom">
            <div>
                <h5>Halaman Tentang Batik</h5>
                <p>Edit cerita, motif cap, pewarna alami, dan panduan workshop melalui tab di bawah.</p>
            </div>
            <a href="{{ route('public.batik-information') }}" target="_blank" rel="noopener noreferrer" class="btn-accent">Lihat halaman &rarr;</a>
        </div>
        <div class="card-body-custom">
            <div class="batik-editor-tabs" role="tablist" aria-label="Bagian halaman Tentang Batik" data-batik-tabs hidden>
                @foreach(['introduction' => 'Pengantar & Cerita', 'motifs' => 'Motif Cap', 'dyes' => 'Pewarna Alami', 'workshop' => 'Panduan Workshop'] as $tab => $label)
                <button type="button" role="tab" id="batik-tab-{{ $tab }}" aria-controls="batik-panel-{{ $tab }}" aria-selected="{{ $editorTab === $tab ? 'true' : 'false' }}" data-batik-tab="{{ $tab }}">{{ $label }}</button>
                @endforeach
            </div>
            <div class="batik-shared-designs">
                <div><strong>Lima desain kain Batik Manes</strong><p>Perubahan koleksi ini tampil di beranda dan halaman Tentang Batik.</p></div>
                <button type="button" class="batik-editor-link" data-batik-shared-designs>Edit lima desain Batik Manes &rarr;</button>
            </div>

            <section id="batik-panel-introduction" role="tabpanel" aria-labelledby="batik-tab-introduction" data-batik-panel="introduction" tabindex="0">
                <div class="batik-editor-heading"><h6>Pengantar &amp; Cerita</h6><p>Atur pengantar halaman, cerita asal Batik Manes, dan judul bagian.</p></div>
                <form action="{{ route('admin.content.update') }}" method="POST" data-batik-form>
                    @csrf
                    <input type="hidden" name="_batik_editor_tab" value="introduction">
                    @foreach($storyFields as $key => $label)
                        @include('admin.partials.batik-content-field')
                    @endforeach
                    <div class="batik-editor-save"><button type="submit" class="btn-primary-action">Simpan pengantar &amp; cerita</button><a href="{{ route('public.batik-information') }}#batik-manes" target="_blank" rel="noopener noreferrer">Lihat cerita &rarr;</a></div>
                </form>
            </section>

            <section id="batik-panel-motifs" role="tabpanel" aria-labelledby="batik-tab-motifs" data-batik-panel="motifs" tabindex="0">
                <div class="batik-editor-heading"><h6>Motif Cap</h6><p>Buka motif untuk mengubah nama, penjelasan, atau fotonya.</p></div>
                <form action="{{ route('admin.content.update') }}" method="POST" enctype="multipart/form-data" data-batik-form>
                    @csrf
                    <input type="hidden" name="_batik_editor_tab" value="motifs">
                    @foreach($guideMotifs as $item)
                        @php
                            $key = $item['key'];
                            $currentImage = old($key . '_image', $item['image']);
                        @endphp
                        <details class="batik-motif-row" data-batik-photo @if($errors->has($key . '*')) open @endif>
                            <summary><img data-batik-photo-preview @if($currentImage) src="{{ $currentImage }}" @else hidden @endif alt=""><span>{{ old($key . '_title', $item['title']) }}</span><span class="batik-motif-edit">Edit motif</span></summary>
                            <div class="batik-editor-overview">
                                <div>
                                    <div class="mb-3"><label for="{{ $key }}_title" class="form-label-custom">Nama motif</label><input id="{{ $key }}_title" type="text" name="{{ $key }}_title" class="form-control fw-bold" value="{{ old($key . '_title', $item['title']) }}" maxlength="150" required></div>
                                    @if($key !== 'stamp_manes')
                                    <div class="mb-3"><label for="{{ $key }}_description" class="form-label-custom">Penjelasan</label><textarea id="{{ $key }}_description" name="{{ $key }}_description" class="form-control" rows="4" maxlength="3000">{{ old($key . '_description', $item['description']) }}</textarea></div>
                                    @else
                                    <p class="form-hint">Cerita asal Batik Manes dikelola melalui tab Pengantar &amp; Cerita.</p>
                                    @endif
                                </div>
                                @include('admin.partials.batik-photo-fields')
                            </div>
                        </details>
                    @endforeach
                    <div class="batik-editor-save"><button type="submit" class="btn-primary-action">Simpan motif cap</button><a href="{{ route('public.batik-information') }}#bintan-motifs" target="_blank" rel="noopener noreferrer">Lihat motif &rarr;</a></div>
                </form>
            </section>

            <section id="batik-panel-dyes" role="tabpanel" aria-labelledby="batik-tab-dyes" data-batik-panel="dyes" tabindex="0">
                @include('admin.partials.natural-dyes-editor')
            </section>
            <section id="batik-panel-workshop" role="tabpanel" aria-labelledby="batik-tab-workshop" data-batik-panel="workshop" tabindex="0">
                <div class="batik-editor-heading"><h6>Panduan Workshop</h6><p>Ringkasan tahap digunakan bersama di halaman utama Tentang Batik dan mode panduan. Detail tambahan hanya muncul di mode panduan. Pilih satu tahap untuk diedit; semua tahap disimpan bersama.</p></div>
                <form action="{{ route('admin.content.update') }}" method="POST" enctype="multipart/form-data" data-batik-form>
                    @csrf
                    <input type="hidden" name="_batik_editor_tab" value="workshop">
                    <input type="hidden" name="_batik_editor_stage" value="{{ $editorStage }}" data-batik-stage-value>
                    <details class="batik-workshop-intro" @if($errors->has('batik_process_*')) open @endif>
                        <summary>Pengantar bersama &amp; penjelasan teknik</summary>
                        <div class="mt-3">
                            <p class="form-hint">Judul, pengantar, dan penjelasan teknik tampil sebelum tahapan membatik, di halaman utama Tentang Batik dan mode panduan.</p>
                            @foreach($processFields as $key => $label)
                                @include('admin.partials.batik-content-field')
                            @endforeach
                        </div>
                    </details>
                    <div class="batik-stage-picker" data-batik-stage-picker hidden>
                        <label for="batik-editor-stage" class="form-label-custom">Tahap yang diedit</label>
                        <select id="batik-editor-stage" class="form-select" data-batik-stage-select>
                            @foreach($guideSteps as $item)
                            <option value="{{ $item['id'] }}" @selected((string) $item['id'] === $editorStage)>{{ $item['id'] }}. {{ old($item['key'] . '_title', $item['title']) }}</option>
                            @endforeach
                        </select>
                    </div>
                    @foreach($guideSteps as $item)
                        @php
                            $key = $item['key'];
                            $currentImage = old($key . '_image', $item['image']);
                            $techniqueFields = ['canting_instructions', 'stamping_instructions'];
                            $hasTechniques = in_array($item['id'], config('batik-guide.editor.technique_steps'), true);
                            $instructorStage = in_array($item['id'], config('batik-guide.editor.instructor_steps'), true);
                            $practicalFields = array_merge(['materials', 'instructions'], $hasTechniques ? $techniqueFields : []);
                            $optionalFields = ['goal', 'duration', 'checkpoint', 'tips'];
                            if (!$instructorStage) $optionalFields[] = 'roles';
                            $savedTechniqueFields = $hasTechniques ? [] : array_values(array_filter($techniqueFields, fn ($field) => filled($item[$field]) || filled(old($key . '_' . $field)) || $errors->has($key . '_' . $field)));
                            $optionalFields = array_merge($optionalFields, $savedTechniqueFields);
                        @endphp
                        <section data-batik-stage="{{ $item['id'] }}" data-batik-photo aria-labelledby="{{ $key }}_heading" class="batik-stage-editor">
                            <h6 id="{{ $key }}_heading">Tahap {{ $item['id'] }} &middot; {{ old($key . '_title', $item['title']) }}</h6>
                            <fieldset class="batik-editor-group">
                                <legend>Ringkasan tahap</legend>
                                <p class="form-hint">Tampil di kedua tampilan: halaman utama Tentang Batik dan mode panduan. Judul, deskripsi utama, foto, dan deskripsi foto cukup diedit sekali di sini.</p>
                                <div class="batik-editor-overview">
                                    <div>
                                        <div class="mb-3"><label for="{{ $key }}_title" class="form-label-custom">Judul tahap</label><input id="{{ $key }}_title" type="text" name="{{ $key }}_title" class="form-control fw-bold" value="{{ old($key . '_title', $item['title']) }}" maxlength="150" required></div>
                                        <div class="mb-3"><label for="{{ $key }}_description" class="form-label-custom">Deskripsi utama (kedua tampilan)</label><textarea id="{{ $key }}_description" name="{{ $key }}_description" class="form-control" rows="3" maxlength="3000" aria-describedby="{{ $key }}_description_help">{{ old($key . '_description', $item['description']) }}</textarea><p id="{{ $key }}_description_help" class="form-hint mt-2 mb-0">Tulis ringkasan singkat tentang tahap ini. Simpan alat, langkah praktik, dan tips pada bagian khusus mode panduan di bawah.</p></div>
                                    </div>
                                    @include('admin.partials.batik-photo-fields')
                                </div>
                            </fieldset>
                            <fieldset class="batik-editor-group">
                                <legend>Instruksi praktik · mode panduan</legend>
                                <p class="form-hint">Bagian ini hanya tampil di mode panduan. Tekan <strong>Enter</strong> untuk membuat item baru. Jangan mengetik nomor atau tanda poin; website menambahkannya otomatis. Teks yang turun baris sendiri saat diketik tetap satu item. Baris kosong diabaikan, dan kolom kosong tidak ditampilkan.</p>
                                @if($instructorStage)
                                <div class="mb-4">
                                    @php $field = 'roles'; @endphp
                                    @include('admin.partials.batik-stage-detail-field')
                                    <p class="form-hint mt-2 mb-0">Jelaskan tugas perajin dan peran peserta pada tahap ini.</p>
                                </div>
                                @endif
                                <div class="batik-editor-fields">
                                    @foreach($practicalFields as $field)
                                        @include('admin.partials.batik-stage-detail-field')
                                    @endforeach
                                </div>
                            </fieldset>
                            <details class="batik-editor-support">
                                <summary>Detail tambahan (opsional)</summary>
                                <p class="form-hint mt-3 mb-0">Tujuan, waktu, cek hasil, tips, dan pendampingan hanya tampil di mode panduan sebagai teks biasa. Pindah baris di kolom ini tidak membuat daftar. Kolom kosong tidak ditampilkan kepada pengunjung.</p>
                                @if($savedTechniqueFields)
                                <p class="form-hint mt-2 mb-0">Instruksi teknik yang sudah diisi untuk tahap ini tetap dapat diedit di bawah.</p>
                                @endif
                                <div class="batik-editor-fields mt-3">
                                    @foreach($optionalFields as $field)
                                        @include('admin.partials.batik-stage-detail-field')
                                    @endforeach
                                </div>
                            </details>
                        </section>
                    @endforeach
                    <div class="batik-editor-save"><button type="submit" class="btn-primary-action">Simpan panduan workshop</button><a href="{{ route('public.batik-information') }}#batik-process" target="_blank" rel="noopener noreferrer">Lihat ringkasan &rarr;</a><a href="{{ route('public.batik-information', ['guide' => 1]) }}#batik-process" target="_blank" rel="noopener noreferrer">Lihat panduan lengkap &rarr;</a></div>
                </form>
            </section>
        </div>
    </div>
</div>
