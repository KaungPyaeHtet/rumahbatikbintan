<div class="workshop-section-heading">
    <p class="batik-guide-eyebrow">Workshop bersama perajin</p>
    <h2>{{ $content['workshops_title'] }}</h2>
    <p>{{ $content['workshops_intro'] }}</p>
    <p class="workshop-natural-note">{{ $content['natural_dyes_workshop_note'] }}</p>
</div>
<div class="workshop-package-grid">
    @foreach($workshopPackages as $package)
    <article class="workshop-package" aria-labelledby="package-{{ $package['id'] }}">
        <div class="workshop-package-copy">
            <p class="workshop-package-audience">{{ $package['audience'] }}</p>
            <h3 id="package-{{ $package['id'] }}">{{ $package['name'] }}</h3>
            <dl class="workshop-facts">
                <div><dt>Durasi</dt><dd>{{ $package['duration'] }}</dd></div>
                <div><dt>Kain</dt><dd>{{ $package['fabric'] }}</dd></div>
                @if($package['max_participants'])
                <div><dt>Peserta</dt><dd>Maksimal {{ $package['max_participants'] }} orang</dd></div>
                @endif
                @if(trim($package['price']) !== '')
                <div><dt>Harga</dt><dd>{{ $package['price'] }}</dd></div>
                @endif
            </dl>
            <p class="workshop-package-description">{{ $package['description'] }}</p>
            <a href="https://wa.me/{{ $cleanWa }}?text={{ rawurlencode('Halo Rumah Batik Bintan, saya tertarik dengan ' . $package['name'] . '. Mohon informasi harga dan jadwal.') }}" target="_blank" rel="noopener noreferrer" class="workshop-reserve" data-book-workshop="{{ $package['id'] }}">Reservasi {{ $package['name'] }} &rarr;</a>
        </div>
    </article>
    @endforeach
</div>
<p class="workshop-booking-note">Harga, jadwal, ukuran kain bersama, dan pengaturan hasil karya kelompok dikonfirmasi bersama tim saat reservasi.</p>
<a href="{{ route('public.batik-design') }}" class="workshop-text-link">Rancang desain batik Anda &rarr;</a>
