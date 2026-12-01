{{--
    This file is part of Atrium (https://github.com/AlveBy/atrium).
    Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
--}}
<figure class="b-map">
    @isset($pins)
        <x-atrium::map class="b-map-places" :records="$pins" :provider="$provider" :zoom="$zoom" :label="$address !== '' ? $address : null" />
    @else
        <iframe class="b-map-frame" src="{{ $src }}" title="{{ $address !== '' ? $address : __('atrium-theme::builder.map.title') }}" loading="lazy"></iframe>
    @endisset
    @if ($address !== '' || isset($href))
        <figcaption>
            @if ($address !== '')
                <span class="b-map-address">{{ $address }}</span>
            @endif
            @isset($href)
                <a href="{{ $href }}" rel="noopener">{{ __('atrium-theme::builder.map.open') }}</a>
            @endisset
        </figcaption>
    @endif
</figure>
