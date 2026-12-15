@php
    $isListField = in_array($field, ['materials', 'instructions', 'canting_instructions', 'stamping_instructions'], true);
@endphp
<div>
    <label for="{{ $key }}_{{ $field }}" class="form-label-custom">{{ $detailLabels[$field] }}</label>
    <textarea id="{{ $key }}_{{ $field }}" name="{{ $key }}_{{ $field }}" class="form-control" rows="3" maxlength="3000" @if($isListField) aria-describedby="{{ $key }}_{{ $field }}_help" @endif>{{ old($key . '_' . $field, $item[$field]) }}</textarea>
    @if($isListField)
    <p id="{{ $key }}_{{ $field }}_help" class="form-hint mt-2 mb-0">
        @if($field === 'materials')
        Setiap baris menjadi satu poin alat atau bahan. Tanda poin ditambahkan otomatis.
        @else
        Dua baris atau lebih menjadi langkah bernomor otomatis. Satu baris ditampilkan sebagai paragraf tanpa nomor.
        @endif
    </p>
    @endif
</div>
