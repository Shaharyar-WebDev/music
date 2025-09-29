@php
    $data = array_merge(
        [
            'image' => 'assets/imgs/shape/shape-8.svg',
        ],
        $data,
    );
@endphp

<!-- circular shape area start  -->
<div class="mb--1">
    <div class="circular-shape-wrapper">
        <div class="shape-thumb">
            <img src="{{ asset('storage/' . $data['image']) }}" alt="decorative-image" />
        </div>
    </div>
</div>
<!-- circular shape area end  -->
