<div class="motifs-showcase-list">
    @foreach($designs as $design)
    <div class="row align-items-center motif-editorial-row">
        <div class="col-lg-6 {{ $loop->even ? 'order-lg-2' : 'order-lg-1' }} mb-4 mb-lg-0">
            <div class="motif-visual-wrapper">
                @if($zoomable ?? false)
                <a href="{{ $design['image'] }}" data-batik-image data-image-alt="{{ \App\Support\SiteLanguage::text($design['name']) }}" data-caption="{{ $design['name'] }}" aria-label="{{ __('Perbesar desain :name', ['name' => $design['name']]) }}">
                    <img src="{{ $design['image'] }}" alt="{{ \App\Support\SiteLanguage::text($design['name']) }}" width="480" height="360" loading="lazy" decoding="async">
                </a>
                @else
                <img src="{{ $design['image'] }}" alt="{{ \App\Support\SiteLanguage::text($design['name']) }}" width="480" height="360" loading="lazy" decoding="async">
                @endif
            </div>
        </div>
        <div class="col-lg-6 {{ $loop->even ? 'order-lg-1' : 'order-lg-2' }}">
            <div class="motif-content-box">
                @if($nestedHeadings ?? false)
                <h4 class="motif-item-title"@if(\App\Support\SiteLanguage::isProtectedTerm($design['name'])) translate="no"@endif>{{ \App\Support\SiteLanguage::text($design['name']) }}</h4>
                @else
                <h3 class="motif-item-title"@if(\App\Support\SiteLanguage::isProtectedTerm($design['name'])) translate="no"@endif>{{ \App\Support\SiteLanguage::text($design['name']) }}</h3>
                @endif
                <p class="motif-item-desc">{!! $design['philosophy'] !!}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>
