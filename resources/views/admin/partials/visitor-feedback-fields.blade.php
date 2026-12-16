@php
    $restoreFeedback = old('_feedback_entry') === $entry['id'];
    $feedbackValue = fn ($field) => $restoreFeedback ? old($field, $entry[$field]) : $entry[$field];
    $feedbackVisible = $restoreFeedback ? old('is_visible', false) : $entry['is_visible'];
    $feedbackPrefix = 'feedback-'.$entry['id'].'-';
@endphp
<input type="hidden" name="_feedback_editor" value="1">
<input type="hidden" name="_feedback_entry" value="{{ $entry['id'] }}">
<div class="row g-3">
    <div class="col-12">
        <label class="form-label-custom" for="{{ $feedbackPrefix }}title">Judul sorotan</label>
        <input id="{{ $feedbackPrefix }}title" name="title" class="form-control" value="{{ $feedbackValue('title') }}" maxlength="100" required>
    </div>
    <div class="col-12">
        <label class="form-label-custom" for="{{ $feedbackPrefix }}summary">Ringkasan ulasan (Bahasa Indonesia)</label>
        <textarea id="{{ $feedbackPrefix }}summary" name="summary" class="form-control" rows="3" maxlength="600" required>{{ $feedbackValue('summary') }}</textarea>
        <p class="form-hint mb-0">Ringkas pengalaman pengunjung dengan akurat. Ringkasan ditampilkan sebagai sorotan, bukan kutipan langsung.</p>
    </div>
    <div class="col-md-6">
        <label class="form-label-custom" for="{{ $feedbackPrefix }}author">Nama pengulas</label>
        <input id="{{ $feedbackPrefix }}author" name="author" class="form-control" value="{{ $feedbackValue('author') }}" maxlength="100" required>
    </div>
    <div class="col-md-6">
        <label class="form-label-custom" for="{{ $feedbackPrefix }}source_label">Sumber ulasan</label>
        <input id="{{ $feedbackPrefix }}source_label" name="source_label" class="form-control" value="{{ $feedbackValue('source_label') }}" maxlength="40" required>
    </div>
    <div class="col-12">
        <label class="form-label-custom" for="{{ $feedbackPrefix }}source_url">Tautan ulasan asli (opsional)</label>
        <input id="{{ $feedbackPrefix }}source_url" name="source_url" type="url" class="form-control" value="{{ $feedbackValue('source_url') }}" maxlength="2048">
    </div>
    <div class="col-md-4">
        <label class="form-label-custom" for="{{ $feedbackPrefix }}sort_order">Urutan tampil</label>
        <input id="{{ $feedbackPrefix }}sort_order" name="sort_order" type="number" class="form-control" value="{{ $feedbackValue('sort_order') }}" min="0" max="9999" required>
        <p class="form-hint mb-0">Angka lebih kecil ditampilkan lebih dahulu.</p>
    </div>
    <div class="col-md-8 d-flex align-items-center">
        <label class="d-flex align-items-center gap-2 small" for="{{ $feedbackPrefix }}visible">
            <input id="{{ $feedbackPrefix }}visible" name="is_visible" type="checkbox" value="1" @checked($feedbackVisible)>
            Tampilkan di website
        </label>
    </div>
</div>
