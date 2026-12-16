<section id="tab-sec-feedback" class="dashboard-tab-content">
    <div class="card-custom">
        <div class="card-header-custom"><div><h5>Ulasan Pengunjung</h5><p>Kelola sorotan pengalaman pengunjung yang tampil setelah bagian workshop di beranda.</p></div></div>
        <div class="card-body-custom">
            <p class="form-hint">Tiga sorotan awal dirangkum dari ulasan Google yang diperiksa pada 17 Desember 2026. Konten dikelola manual; ulasan baru tidak diimpor otomatis.</p>
            <p class="form-hint">Terjemahan judul dan ringkasan dapat dikelola melalui <a href="{{ route('admin.dashboard', ['translations' => 1, 'translation_locale' => 'en', 'translation_group' => 'Ulasan pengunjung']) }}">Bahasa Website → Ulasan pengunjung</a>. Nama pengulas dan tautan sumber digunakan bersama.</p>
            <form action="{{ route('admin.feedback.settings') }}" method="POST">
                @csrf
                <input type="hidden" name="_feedback_editor" value="1">
                <input type="hidden" name="_feedback_entry" value="settings">
                <div class="mb-3">
                    <label class="form-label-custom" for="feedback-section-title">Judul bagian</label>
                    <input id="feedback-section-title" name="feedback_section_title" class="form-control" value="{{ old('_feedback_entry') === 'settings' ? old('feedback_section_title', $content['feedback_section_title']) : $content['feedback_section_title'] }}" maxlength="120" required>
                </div>
                <div class="mb-3">
                    <label class="form-label-custom" for="feedback-section-intro">Pengantar bagian</label>
                    <textarea id="feedback-section-intro" name="feedback_section_intro" class="form-control" rows="2" maxlength="600" required>{{ old('_feedback_entry') === 'settings' ? old('feedback_section_intro', $content['feedback_section_intro']) : $content['feedback_section_intro'] }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label-custom" for="feedback-reviews-url">Tautan tombol ke Google Reviews</label>
                    <input id="feedback-reviews-url" type="url" name="feedback_reviews_url" class="form-control" value="{{ old('_feedback_entry') === 'settings' ? old('feedback_reviews_url', $content['feedback_reviews_url']) : $content['feedback_reviews_url'] }}" maxlength="2048" required>
                </div>
                <button class="btn-primary-action" type="submit">Simpan pengaturan bagian</button>
            </form>
        </div>
    </div>

    @forelse($feedbackEntries as $entry)
    <details class="card-custom feedback-editor-card" @if(old('_feedback_entry') === $entry['id']) open @endif>
        <summary class="card-header-custom"><span class="fw-semibold">{{ $entry['title'] }}</span><span class="small text-secondary">{{ $entry['is_visible'] ? 'Tampil' : 'Disembunyikan' }} · Urutan {{ $entry['sort_order'] }} · Edit <span aria-hidden="true">⌄</span></span></summary>
        <div class="card-body-custom">
            <form action="{{ route('admin.feedback.update', $entry['id']) }}" method="POST">
                @csrf
                @method('PUT')
                @include('admin.partials.visitor-feedback-fields')
                <button class="btn-primary-action mt-3" type="submit">Simpan sorotan</button>
            </form>
            <form action="{{ route('admin.feedback.delete', $entry['id']) }}" method="POST" class="mt-3" onsubmit="return confirm('Hapus sorotan ulasan ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-outline-danger" type="submit">Hapus sorotan</button>
            </form>
        </div>
    </details>
    @empty
    <p class="text-muted small">Belum ada sorotan. Bagian ulasan disembunyikan dari beranda sampai ada sorotan yang ditampilkan.</p>
    @endforelse

    <div class="card-custom">
        <div class="card-header-custom"><h5>Tambah sorotan ulasan</h5></div>
        <div class="card-body-custom">
            @php
                $entry = ['id' => 'new', 'title' => '', 'summary' => '', 'author' => '', 'source_label' => 'Google', 'source_url' => '', 'sort_order' => min(9999, (collect($feedbackEntries)->max('sort_order') ?? 0) + 10), 'is_visible' => true];
            @endphp
            <form action="{{ route('admin.feedback.store') }}" method="POST">
                @csrf
                @include('admin.partials.visitor-feedback-fields')
                <button class="btn-primary-action mt-3" type="submit">Tambah sorotan</button>
            </form>
        </div>
    </div>
</section>
