@php
    $data = array_merge(
        [
            'headline' => 'Creating virtual emotion in the universe, for the largest brands & market since',
            'year_since' => '2017',
            'year_to' => '2025',
            'last_text' => 'Our Work',
            'description' => 'We help brands and people be part of the solution...',
            'cta_text' => 'Learn More',
            'cta_url' => '#',
        ],
        $data,
    );
    // dd($data);
@endphp

<!-- about area start  -->
<section class="about-area-2">
    <div class="container large">
        <div class="about-area-2-inner section-spacing-top">
            <div class="section-header">
                <div class="section-title-wrapper">
                    <div class="title-wrapper">
                        <h2 class="section-title font-sequelsans-romanbody rr_title_anim">
                            {{ $data['headline'] }}
                        </h2>
                    </div>
                </div>
            </div>
            <div class="section-content section-spacing-top">
                <div class="year-wrapper">
                    <h2 class="year-since">
                        <span class="is-fading">
                            <span class="first-text">
                                {{ $data['year_since'] }}
                            </span>
                            - {{ $data['year_to'] }}
                        </span>
                        @if (!empty($data['last_text']))
                            <span class="last-text">{{ $data['last_text'] }}</span>
                        @endif
                    </h2>
                </div>
                <div class="text-wrapper">
                    <p class="text">
                        {!! $data['description'] !!}
                    </p>
                </div>
                @if ($data['cta_url'])
                    <div class="btn-wrapper">
                        <a @if ($data['open_in_new_tab']) target="_blank" @else @spaLink @endif
                            href="{{ $data['cta_url'] }}" class="rr-btn">
                            <span class="btn-wrap">
                                <span class="text-one">{{ $data['cta_text'] }}</span>
                                <span class="text-two">{{ $data['cta_text'] }}</span>
                            </span>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
