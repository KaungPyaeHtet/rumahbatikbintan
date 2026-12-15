<section class="batik-guide-section natural-dyes-section section-padding" id="natural-dyes" aria-labelledby="natural-dyes-title">
    <div class="container">
        <div class="batik-guide-heading">
            <p class="batik-guide-eyebrow">{{ __('Mengenal pewarna alami') }}</p>
            <h2 id="natural-dyes-title" class="about-main-title">{{ __($content['natural_dyes_title']) }}</h2>
            <div class="about-title-underline"></div>
            <p class="batik-guide-intro">{{ __($content['natural_dyes_intro']) }}</p>
        </div>
        <ul class="dye-plants" aria-label="{{ __('Tumbuhan dan bagian yang digunakan sebagai pewarna') }}">
            @foreach($dyePlants as $plant)
            <li class="dye-plant">
                @if($plant['image'])
                <img src="{{ $plant['image'] }}" alt="{{ __($plant['image_alt']) }}" width="480" height="360" loading="lazy" decoding="async">
                @endif
                <h3>{{ __($plant['name']) }}</h3>
                <p class="dye-plant-part">{{ __($plant['part']) }}</p>
                @if(filled($plant['description']))
                <p class="dye-plant-description">{{ __($plant['description']) }}</p>
                @endif
            </li>
            @endforeach
        </ul>
        <div class="dye-learning-notes">
            @foreach(['colours' => 'Warna yang dihasilkan', 'responsibility' => 'Menjaga lingkungan'] as $key => $title)
            <div>
                <h3>{{ __($title) }}</h3>
                <p>{{ __($content['natural_dyes_' . $key]) }}</p>
            </div>
            @endforeach
        </div>
        <div class="dye-next-links">
            <a href="{{ \App\Support\SiteLanguage::route('public.batik-information', ['guide' => 1]) }}#step-4" class="batik-guide-text-link" data-start-guide="4" data-guide-return="true">{{ __('Lanjut ke panduan pewarnaan →') }}</a>
            <a href="{{ \App\Support\SiteLanguage::route('public.home').'#workshop' }}" class="batik-guide-text-link">{{ __('Pilih workshop membatik →') }}</a>
        </div>
    </div>
</section>
