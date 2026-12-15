<section class="batik-guide-section natural-dyes-section section-padding" id="natural-dyes" aria-labelledby="natural-dyes-title">
    <div class="container">
        <div class="batik-guide-heading">
            <p class="batik-guide-eyebrow">Mengenal pewarna alami</p>
            <h2 id="natural-dyes-title" class="about-main-title">{{ $content['natural_dyes_title'] }}</h2>
            <div class="about-title-underline"></div>
            <p class="batik-guide-intro">{{ $content['natural_dyes_intro'] }}</p>
        </div>
        <ul class="dye-plants" aria-label="Tumbuhan dan bagian yang digunakan sebagai pewarna">
            @foreach($dyePlants as $plant)
            <li class="dye-plant">
                @if($plant['image'])
                <img src="{{ $plant['image'] }}" alt="{{ $plant['image_alt'] }}" width="480" height="360" loading="lazy" decoding="async">
                @endif
                <h3>{{ $plant['name'] }}</h3>
                <p class="dye-plant-part">{{ $plant['part'] }}</p>
                @if(filled($plant['description']))
                <p class="dye-plant-description">{{ $plant['description'] }}</p>
                @endif
            </li>
            @endforeach
        </ul>
        <div class="dye-learning-notes">
            @foreach(['colours' => 'Warna yang dihasilkan', 'responsibility' => 'Menjaga lingkungan'] as $key => $title)
            <div>
                <h3>{{ $title }}</h3>
                <p>{{ $content['natural_dyes_' . $key] }}</p>
            </div>
            @endforeach
        </div>
        <div class="dye-next-links">
            <a href="{{ route('public.batik-information', ['guide' => 1]) }}#step-4" class="batik-guide-text-link" data-start-guide="4" data-guide-return="true">Lanjut ke panduan pewarnaan &rarr;</a>
            <a href="{{ url('/#workshop') }}" class="batik-guide-text-link">Pilih workshop membatik &rarr;</a>
        </div>
    </div>
</section>
