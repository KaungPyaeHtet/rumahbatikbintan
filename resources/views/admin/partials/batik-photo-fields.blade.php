<div class="batik-editor-photo">
    <div class="visual-preview-frame mb-2">
        <img id="{{ $key }}_preview" data-batik-photo-preview @if($currentImage) src="{{ $currentImage }}" @else hidden @endif alt="{{ $item['image_alt'] ?: $item['title'] }}">
    </div>
    <label for="{{ $key }}_image_file" class="form-label-custom">Ganti foto</label>
    <input id="{{ $key }}_image_file" data-batik-photo-file type="file" name="{{ $key }}_image_file" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp">
    <input type="hidden" name="{{ $key }}_image" value="{{ $currentImage }}" data-batik-photo-path>
    <p class="form-hint mt-2">JPG, PNG, atau WebP; maksimal 10 MB. Foto diterapkan setelah disimpan.</p>
    <details class="mt-3">
        <summary class="fw-bold">Accessibility (optional)</summary>
        <div class="mt-3">
            <label for="{{ $key }}_image_alt" class="form-label-custom">Photo description (for screen readers)</label>
            <input id="{{ $key }}_image_alt" type="text" name="{{ $key }}_image_alt" class="form-control" value="{{ old($key . '_image_alt', $item['image_alt']) }}" maxlength="300" aria-describedby="{{ $key }}_image_alt_help">
            <p id="{{ $key }}_image_alt_help" class="form-hint mt-2 mb-0">Briefly describe what the photo shows to help visitors using screen readers.</p>
        </div>
    </details>
</div>
