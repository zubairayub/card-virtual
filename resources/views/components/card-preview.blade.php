@props(['design', 'width' => 1050, 'height' => 600, 'class' => ''])
@php
    $bg = $design['background'] ?? '#ffffff';
    $w = $design['width'] ?? $width;
    $h = $design['height'] ?? $height;
@endphp
<div {{ $attributes->merge(['class' => "relative overflow-hidden $class"]) }}
     style="background:{{ $bg }};aspect-ratio:{{ $w }}/{{ $h }};">
    <div class="absolute inset-0" style="transform-origin: top left; transform: scale(var(--scale, 1)); width: {{ $w }}px; height: {{ $h }}px;">
        @foreach (($design['objects'] ?? []) as $obj)
            @php
                $left = $obj['left'] ?? 0;
                $top = $obj['top'] ?? 0;
                $opacity = $obj['opacity'] ?? 1;
                $type = $obj['type'] ?? 'text';
            @endphp
            @if ($type === 'rect')
                <div style="position:absolute;left:{{ $left }}px;top:{{ $top }}px;width:{{ $obj['width'] ?? 100 }}px;height:{{ $obj['height'] ?? 100 }}px;background:{{ $obj['fill'] ?? '#000' }};opacity:{{ $opacity }};"></div>
            @elseif ($type === 'circle')
                <div style="position:absolute;left:{{ $left }}px;top:{{ $top }}px;width:{{ ($obj['radius'] ?? 50) * 2 }}px;height:{{ ($obj['radius'] ?? 50) * 2 }}px;background:{{ $obj['fill'] ?? '#000' }};border-radius:50%;opacity:{{ $opacity }};"></div>
            @elseif ($type === 'image')
                <img src="{{ $obj['src'] ?? '' }}" alt="" style="position:absolute;left:{{ $left }}px;top:{{ $top }}px;width:{{ $obj['width'] ?? 100 }}px;height:{{ $obj['height'] ?? 100 }}px;object-fit:cover;opacity:{{ $opacity }};">
            @else
                <div style="position:absolute;left:{{ $left }}px;top:{{ $top }}px;width:{{ $obj['width'] ?? 400 }}px;font-family:'{{ $obj['fontFamily'] ?? 'Inter' }}', Inter, sans-serif;font-size:{{ $obj['fontSize'] ?? 24 }}px;font-weight:{{ $obj['fontWeight'] ?? '400' }};color:{{ $obj['fill'] ?? '#000' }};text-align:{{ $obj['textAlign'] ?? 'left' }};letter-spacing:{{ $obj['letterSpacing'] ?? 0 }}px;line-height:{{ $obj['lineHeight'] ?? 1.2 }};opacity:{{ $opacity }};">{{ $obj['text'] ?? '' }}</div>
            @endif
        @endforeach
    </div>
</div>
