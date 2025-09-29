@php
    $data = array_merge(
        [
            'heading' => 'What services <br />
                we provide you <br />
                actually',
        ],
        $data,
    );
@endphp

<!-- actually-area area start  -->
<section class="actually-area">
    <div class="actually-area-inner section-spacing">
        <div class="container">
            <div class="bg-area"></div>
            <h2 class="section-title font-sequelsans-romanbody t_line">
                {!! $data['heading'] !!}
            </h2>
        </div>
    </div>
</section>
<!-- actually-area area end  -->
