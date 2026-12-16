@if(count($visitorFeedback))
<section id="visitor-feedback" class="visitor-feedback-section section-padding" aria-labelledby="visitor-feedback-title">
    <div class="container">
        <div class="visitor-feedback-heading">
            <div class="visitor-feedback-heading-copy">
                <p class="visitor-feedback-eyebrow">{{ __('Sorotan ulasan pengunjung') }}</p>
                <h2 id="visitor-feedback-title">{{ __($content['feedback_section_title']) }}</h2>
                <p>{{ __($content['feedback_section_intro']) }}</p>
            </div>
            <a class="visitor-feedback-all" href="{{ $content['feedback_reviews_url'] }}" target="_blank" rel="noopener noreferrer">{{ __('Baca ulasan di Google') }} <x-icons.arrow-up-right class="visitor-feedback-link-icon" /></a>
        </div>
        <div class="visitor-feedback-grid">
            @foreach($visitorFeedback as $feedback)
            @php($isGoogleSource = strcasecmp(trim($feedback['source_label']), 'Google') === 0)
            <article class="visitor-feedback-card" aria-labelledby="feedback-title-{{ $feedback['id'] }}">
                <h3 id="feedback-title-{{ $feedback['id'] }}">{{ __($feedback['title']) }}</h3>
                <p class="visitor-feedback-summary">{{ __($feedback['summary']) }}</p>
                <footer>
                    <span class="visitor-feedback-avatar" translate="no" aria-hidden="true">{{ mb_strtoupper(mb_substr($feedback['author'], 0, 2)) }}</span>
                    <div class="visitor-feedback-credit">
                        <span class="visitor-feedback-byline">{{ __('Dari ulasan') }}</span>
                        <span class="visitor-feedback-author" translate="no">{{ $feedback['author'] }}</span>
                        @if($feedback['source_url'])
                        <a class="visitor-feedback-source" href="{{ $feedback['source_url'] }}" target="_blank" rel="noopener noreferrer">
                            @if($isGoogleSource)
                            <x-icons.google class="visitor-feedback-google-icon" />
                            @else
                            <span translate="no">{{ $feedback['source_label'] }}</span>
                            @endif
                            <span>{{ __('Lihat ulasan asli') }}</span>
                            <x-icons.arrow-up-right class="visitor-feedback-link-icon" />
                        </a>
                        @else
                        <span class="visitor-feedback-source" translate="no">
                            @if($isGoogleSource)
                            <x-icons.google class="visitor-feedback-google-icon" />
                            @else
                            {{ $feedback['source_label'] }}
                            @endif
                        </span>
                        @endif
                    </div>
                </footer>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif
