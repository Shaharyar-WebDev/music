@php
    $data = array_merge(
        [
            'intro_text' => 'Intro Text',
            'supporting_text' => 'Supporting Text',
            'cta_url' => '#',
            'cta_text' => 'Cta Button',
            'open_in_new_tab' => false,
            'image_left' => '',
            'image_right' => '',
        ],
        $data,
    );
@endphp

<section>
    <div class="service-content-wrapper section-spacing-top">
        <div class="container large">
            <div class="service-content">
                <div class="section-info-wrapper fade-anim" data-direction="left">
                    <div class="thumb parallax-view">
                        <img src="{{ asset('storage/' . $data['image_left']) }}" alt="left-image" data-speed="0.7" />
                    </div>
                    <div class="text-wrapper">
                        <p class="text text-invert">
                            {{ $data['intro_text'] }}
                        </p>
                        <p class="text text-invert">
                            {{ $data['supporting_text'] }}
                        </p>
                    </div>
                    @if ($data['cta_url'])
                        <div class="btn-wrapper">
                            <a href="{{ $data['cta_url'] }}" class="rr-btn btn-border-white" @smartTarget($data['open_in_new_tab'])>
                                <span class="btn-wrap">
                                    <span class="text-one">{{ $data['cta_text'] }}</span>
                                    <span class="text-two">{{ $data['cta_text'] }}</span>
                                </span>
                            </a>
                        </div>
                    @endif
                </div>
                <div class="section-thumb-wrapper fade-anim" data-delay="0.45" data-direction="right">
                    <div class="thumb parallax-view">
                        <img src="{{ asset('storage/' . $data['image_right']) }}" alt="right-image" data-speed="0.6" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
