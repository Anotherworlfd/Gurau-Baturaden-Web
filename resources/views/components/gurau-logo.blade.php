@props(['style' => ''])

<span {{ $attributes->merge(['class' => 'logo-box']) }} @if($style) style="{{ $style }}" @endif>
    <img src="{{ asset('images/gurau/logo-gurau.png') }}" alt="Gurau Baturraden">
</span>
