<div class="batik-editor-heading"><h6>Pewarna Alami</h6><p>Ringkasan ini tampil di halaman Belajar Batik dalam kedua mode: bahan tumbuhan, nuansa warna, dan lingkungan. Keterangan penggunaan pewarna dipakai bersama pada pengantar paket workshop dan tahap pewarnaan.</p></div>
<form action="{{ route('admin.content.update') }}" method="POST" enctype="multipart/form-data" data-batik-form>
    @csrf
    <input type="hidden" name="_batik_editor_tab" value="dyes">
    @foreach([
        'natural_dyes_title' => 'Judul bagian pewarna alami',
        'natural_dyes_workshop_note' => 'Keterangan penggunaan pewarna di seluruh workshop',
        'natural_dyes_intro' => 'Pengantar singkat di halaman Belajar Batik',
    ] as $key => $label)
        @include('admin.partials.batik-content-field')
    @endforeach
    <h6 class="fw-bold mt-4">Bahan tumbuhan</h6>
    <p class="form-hint">Judul dan pengantar menjelaskan bahwa tumbuhan diolah menjadi pewarna batik. Daftar di bawahnya menampilkan nama dan bagian tumbuhan yang digunakan. Catatan singkat dan foto boleh kosong. Tidak perlu menetapkan warna tertentu untuk setiap bahan.</p>
    @foreach($dyePlants as $plant)
        @php
            $item = $plant + ['title' => $plant['name']];
            $key = $plant['key'];
            $currentImage = old($key . '_image', $plant['image']);
        @endphp
        <details class="batik-motif-row" data-batik-photo @if($errors->has($key . '*')) open @endif>
            <summary><span>{{ $plant['name'] }}</span><span class="batik-motif-edit">Edit bahan</span></summary>
            <div class="pb-3">
                @foreach(['name' => 'Nama tumbuhan', 'part' => 'Bagian tumbuhan untuk membuat pewarna', 'description' => 'Catatan singkat (opsional)'] as $field => $label)
                <div class="mb-3"><label for="{{ $key }}_{{ $field }}" class="form-label-custom">{{ $label }}</label><textarea id="{{ $key }}_{{ $field }}" name="{{ $key }}_{{ $field }}" class="form-control" rows="{{ $field === 'description' ? 3 : 2 }}" maxlength="{{ $field === 'name' ? 80 : ($field === 'part' ? 150 : 3000) }}" @if($field !== 'description') required @endif>{{ old($key . '_' . $field, $plant[$field]) }}</textarea></div>
                @endforeach
                <details class="mt-3"><summary class="fw-semibold small">Foto bahan atau sampel (opsional)</summary><div class="mt-3" style="max-width: 380px">@include('admin.partials.batik-photo-fields')</div></details>
            </div>
        </details>
    @endforeach
    <h6 class="fw-bold mt-4 pt-3 border-top">Inti pembelajaran</h6>
    <p class="form-hint">Dua penjelasan singkat di bawah daftar tumbuhan. Gunakan satu paragraf pendek untuk setiap topik.</p>
    @foreach(['natural_dyes_colours' => 'Warna yang dihasilkan', 'natural_dyes_responsibility' => 'Menjaga lingkungan'] as $key => $label)
        @include('admin.partials.batik-content-field')
    @endforeach
    <div class="batik-editor-save"><button type="submit" class="btn-primary-action">Simpan pewarna alami</button><a href="{{ route('public.batik-information') }}#natural-dyes" target="_blank" rel="noopener noreferrer">Lihat pembelajaran pewarna &rarr;</a></div>
</form>
