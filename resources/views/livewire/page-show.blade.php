<div>
    {{-- Be like water. --}}
    @foreach ($page->content as $block)
        <x-block-render :block="$block" />
    @endforeach
</div>
