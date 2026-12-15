@php
    $restoreWorkshop = old('_workshop_editor') || session('workshop_editor');
    foreach (array_keys($errors->getMessages()) as $errorKey) {
        if (str_starts_with($errorKey, 'workshop')) $restoreWorkshop = true;
    }
@endphp
<div class="card-custom" data-workshop-editor data-restore-workshop="{{ $restoreWorkshop ? 'true' : 'false' }}">
    <input type="hidden" name="_workshop_editor" value="1">
    <div class="card-header-custom"><div><h5>Paket Workshop</h5><p>Nama dan detail paket digunakan bersama pada kartu workshop dan formulir reservasi.</p></div><button type="submit" class="btn-primary-action">Simpan perubahan</button></div>
    <div class="card-body-custom">
        @foreach(['workshops_title' => 'Judul bagian workshop', 'workshops_intro' => 'Pengantar bagian workshop'] as $key => $label)
            @include('admin.partials.batik-content-field')
        @endforeach
        <details class="mt-3 mb-4">
            <summary class="fw-semibold small">Foto latar bagian workshop</summary>
            <div class="mt-3" style="max-width: 380px">
                <img id="workshop_bg_preview" src="{{ $content['media_workshop_bg'] ?? '/assets/activity_3.png' }}" alt="Foto latar bagian workshop" class="img-fluid rounded mb-3">
                <label for="media_workshop_bg_file" class="form-label-custom">Ganti foto latar</label>
                <input id="media_workshop_bg_file" type="file" name="media_workshop_bg_file" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp" onchange="previewImg(this, 'workshop_bg_preview')">
                <input type="hidden" name="media_workshop_bg" value="{{ $content['media_workshop_bg'] ?? '/assets/activity_3.png' }}">
            </div>
        </details>
        <p class="form-hint">Keterangan pewarna alami dikelola melalui Halaman Tentang Batik → Pewarna Alami. Harga dihitung per orang (per pax) dan ditampilkan pada kartu masing-masing paket.</p>
        @foreach($workshopPackages as $package)
            @php
                $key = $package['key'];
            @endphp
            <details class="batik-motif-row" @if($errors->has($key . '*')) open @endif>
                <summary><span>{{ $package['name'] }}</span><span class="batik-motif-edit">Edit paket</span></summary>
                <div class="py-3">
                    <div>
                        @foreach(['name' => 'Nama paket', 'duration' => 'Durasi', 'fabric' => 'Ukuran / format kain', 'audience' => 'Cocok untuk', 'description' => 'Deskripsi', 'price' => 'Harga per orang (per pax)'] as $field => $label)
                        <div class="mb-3">
                            <label for="{{ $key }}_{{ $field }}" class="form-label-custom">{{ $label }}</label>
                            @if($field === 'description')
                            <textarea id="{{ $key }}_{{ $field }}" name="{{ $key }}_{{ $field }}" class="form-control" rows="4" maxlength="3000">{{ old($key . '_' . $field, $package[$field]) }}</textarea>
                            @else
                            <input id="{{ $key }}_{{ $field }}" name="{{ $key }}_{{ $field }}" class="form-control" maxlength="{{ $field === 'name' ? 80 : 300 }}" value="{{ old($key . '_' . $field, $package[$field]) }}" @if($field === 'name') required @endif>
                            @endif
                        </div>
                        @endforeach
                        @if($package['max_participants'])
                        <p class="form-hint">Batas reservasi paket ini: maksimal {{ $package['max_participants'] }} peserta.</p>
                        @endif
                    </div>
                </div>
            </details>
        @endforeach
        <div class="mt-4 pt-4 border-top">
            <h6 class="fw-bold mb-3">Kemitraan &amp; kolaborasi</h6>
            <p class="form-hint">Ditampilkan terpisah dari tiga paket yang dapat dipesan.</p>
            @foreach(['partnership_card_title' => 'Judul kemitraan', 'partnership_card_desc' => 'Deskripsi kemitraan'] as $key => $label)
            <div class="mb-3"><label for="{{ $key }}" class="form-label-custom">{{ $label }}</label><textarea id="{{ $key }}" name="{{ $key }}" class="form-control" rows="3">{{ old($key, $content[$key] ?? '') }}</textarea></div>
            @endforeach
            <details class="mt-3">
                <summary class="fw-semibold small">Foto latar kartu kemitraan</summary>
                <div class="mt-3" style="max-width: 380px">
                    <img id="workshop_bg_2_preview" src="{{ $content['media_workshop_bg_2'] ?? '/assets/workshop_event.png' }}" alt="Foto latar kemitraan" class="img-fluid rounded mb-3">
                    <label for="media_workshop_bg_2_file" class="form-label-custom">Ganti foto latar</label>
                    <input id="media_workshop_bg_2_file" type="file" name="media_workshop_bg_2_file" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp" onchange="previewImg(this, 'workshop_bg_2_preview')">
                    <input type="hidden" name="media_workshop_bg_2" value="{{ $content['media_workshop_bg_2'] ?? '/assets/workshop_event.png' }}">
                </div>
            </details>
        </div>
        <a href="{{ url('/#workshop') }}" target="_blank" rel="noopener noreferrer">Lihat paket workshop &rarr;</a>
    </div>
</div>
