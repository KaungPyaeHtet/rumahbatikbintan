<div class="workshop-section-heading">
    <p class="batik-guide-eyebrow">{{ __('Workshop bersama perajin') }}</p>
    <h2>{{ __($content['workshops_title']) }}</h2>
    <p>{{ __($content['workshops_intro']) }}</p>
    <p class="workshop-natural-note">{{ __($content['natural_dyes_workshop_note']) }}</p>
</div>
<div class="workshop-package-grid">
    @foreach($workshopPackages as $package)
    <article class="workshop-package" aria-labelledby="package-{{ $package['id'] }}">
        <div class="workshop-package-copy">
            <p class="workshop-package-audience">{{ __($package['audience']) }}</p>
            <h3 id="package-{{ $package['id'] }}">{{ __($package['name']) }}</h3>
            <dl class="workshop-facts">
                <div><dt>{{ __('Durasi') }}</dt><dd>{{ __($package['duration']) }}</dd></div>
                <div><dt>{{ __('Kain') }}</dt><dd>{{ __($package['fabric']) }}</dd></div>
                @if($package['max_participants'])
                <div><dt>{{ __('Peserta') }}</dt><dd>{{ __('Maksimal') }} {{ __($package['max_participants']) }} {{ __('orang') }}</dd></div>
                @endif
                @if(trim($package['price']) !== '')
                <div><dt>{{ __('Harga') }}</dt><dd>{{ __($package['price']) }}</dd></div>
                @endif
            </dl>
            <p class="workshop-package-description">{{ __($package['description']) }}</p>
            <a href="https://wa.me/{{ $cleanWa }}?text={{ rawurlencode('Halo Rumah Batik Bintan, saya tertarik dengan ' . $package['name'] . '. Mohon informasi harga dan jadwal.') }}" target="_blank" rel="noopener noreferrer" class="workshop-reserve" data-book-workshop="{{ $package['id'] }}">{{ __('Reservasi') }} {{ __($package['name']) }} &rarr;</a>
        </div>
    </article>
    @endforeach
</div>
<p class="workshop-booking-note">{{ __('Harga, jadwal, ukuran kain bersama, dan pengaturan hasil karya kelompok dikonfirmasi bersama tim saat reservasi.') }}</p>
<a href="{{ \App\Support\SiteLanguage::route('public.batik-design') }}" class="workshop-text-link">{{ __('Rancang desain batik Anda →') }}</a>
