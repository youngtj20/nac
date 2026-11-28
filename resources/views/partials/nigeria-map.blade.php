@php
    $mapSvg = file_get_contents(public_path('images/nigeria-states-map.svg'));
@endphp

<div class="relative">
    <div class="mx-auto max-w-[560px]">
        {!! $mapSvg !!}
    </div>
</div>

<style>
    @foreach ($states as $state)
        #map-{{ $state->slug }} { --state-fill: {{ $state->status_color }}; }
    @endforeach
    .state-path:focus-visible { stroke: #006B3F; stroke-width: 3; }
</style>
