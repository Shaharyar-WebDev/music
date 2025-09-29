@php
    $data = array_merge(
        [
            'line_1' => 'Design',
            'line_2' => 'Edge',
            'line_3' => 'creative',
            'line_4' => 'Agency',
            'shape_image' => 'assets/imgs/shape/shape-7.webp',
            'video_image' => 'https://rrdevs.net/project-video/antoni.gif',
            'info_text' => 'An <span> award winning </span> creative agency, working based in Pakistan',
            'about_text' =>
                config('app.name') .
                'is the first and only creative agency for your real exploration. It’s one private place to save everything you can realize about digital beautifully design.',
            'hero_image' => 'assets/imgs/gallery/image-9.webp',
        ],
        $data,
    );
    // dd($data);
@endphp
<!-- hero area start  -->
<section class="hero-area-2">
    <div class="container large">
        <div class="hero-area-2-inner">
            <div class="section-header">
                <div class="section-title-wrapper">
                    <div class="title-wrapper">
                        <h1 class="section-title font-sequelsans-romanbody char-anim" data-delay="0.45"
                            data-direction="left">
                            {{ $data['line_1'] }}
                            <br>
                            {{ $data['line_2'] }}
                            <img class="title-shape-1 fade-anim" data-delay="1.9" data-offset="100" data-direction="left"
                                src="{{ asset("storage/$data[shape_image]") }}" alt="img">
                            <br>
                            <img class="title-video fade-anim" data-delay="1.9" data-offset="100" data-direction="right"
                                src="{{ asset("storage/$data[video_image]") }}" alt="image">
                            {{ $data['line_3'] }}
                            <br>
                            {{ $data['line_4'] }}
                        </h1>
                    </div>
                </div>
            </div>
            <div class="section-content">
                <div class="text-wrapper">
                    <p class="text info-text fade-anim" data-delay="2.15" data-offset="100" data-direction="right">
                        {!! $data['info_text'] !!}
                    </p>
                    <p class="text about-text rr_title_anim">
                        {!! $data['about_text'] !!}
                    </p>
                </div>
                <div class="hero-thumb fade-anim parallax-view">
                    @if ($data['hero_image'])
                        <img src="{{ asset("storage/$data[hero_image]") }}" alt="image" data-speed="0.6">
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
<!-- hero area end  -->
