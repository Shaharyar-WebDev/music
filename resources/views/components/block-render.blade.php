{{-- It is not the man who has too little, but the man who craves more, that is poor. - Seneca  --}}
{{-- <x-dynamic-component :component="$component" :data="$block['data']" /> --}}
@php
    $route = request()->fullUrl();
    $data = $block['data'];
    $role = auth()->check() && auth()->user()->hasRole('super_admin') ? 'super_admin' : 'user';

    $updatedAt = $data['updated_at'] ?? now()->timestamp; // fallback if no timestamp
    $cacheKey = "component:$component:$route:$updatedAt:$role";

    $html = cache()->rememberForever($cacheKey, function () use ($component, $data) {
        return view("components.$component", ['data' => $data])->render();
    });
@endphp

{!! $html !!}
