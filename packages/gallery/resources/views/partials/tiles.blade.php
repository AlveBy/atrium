{{--
    This file is part of Atrium (https://github.com/AlveBy/atrium).
    Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
--}}
{{--
    Photos and videos as a grid, and the viewer they open in. Every tile is a
    link to the picture or the video, so it works without JavaScript too.
    Expects $tiles (Atrium\Gallery\Site\Gallery::tiles()).
--}}
<ul class="atrium-gallery" data-atrium-gallery>
    @foreach ($tiles as $tile)
        <li>
            <a href="{{ $tile['href'] }}" data-kind="{{ $tile['kind'] }}" data-alt="{{ $tile['alt'] }}"
               @if ($tile['caption'] !== null) data-caption="{{ $tile['caption'] }}" @endif
               @if ($tile['kind'] === 'photo' && ($tile['picture']['fullSrcset'] ?? null)) data-srcset="{{ $tile['picture']['fullSrcset'] }}" @endif
               @if ($tile['embed'] !== null) data-embed="{{ $tile['embed'] }}" @endif
               @if ($tile['video'] !== null) data-video="{{ $tile['video'] }}" @if ($tile['picture']) data-poster="{{ $tile['picture']['full'] }}" @endif @endif
               dusk="gallery-tile-{{ $loop->iteration }}">
                @if ($picture = $tile['picture'])
                    <img src="{{ $picture['src'] }}"
                         @if ($picture['srcset']) srcset="{{ $picture['srcset'] }}" sizes="(min-width: 72rem) 17rem, (min-width: 40rem) 25vw, 100vw" @endif
                         @if ($picture['width'] && $picture['height']) width="{{ $picture['width'] }}" height="{{ $picture['height'] }}" @endif
                         alt="{{ $tile['alt'] }}" loading="lazy" decoding="async">
                @else
                    <span class="atrium-gallery-blank">{{ $tile['alt'] }}</span>
                @endif
                @if ($tile['kind'] !== 'photo')
                    <span class="atrium-gallery-badge"><span aria-hidden="true">▶</span> {{ __('atrium-gallery::gallery.site.video') }}</span>
                @endif
            </a>
        </li>
    @endforeach
</ul>

@once
    <template id="atrium-gallery-viewer">
        <dialog class="atrium-viewer" aria-label="{{ __('atrium-gallery::gallery.site.viewer') }}" dusk="gallery-viewer">
            <div class="atrium-viewer-bar">
                <p class="atrium-viewer-counter" data-part="counter" aria-live="polite" dusk="gallery-counter"></p>
                <button type="button" data-action="close" dusk="gallery-close">{{ __('atrium-gallery::gallery.site.close') }}</button>
            </div>
            <button type="button" data-action="previous" aria-label="{{ __('atrium-gallery::gallery.site.previous') }}" dusk="gallery-previous"><span aria-hidden="true">‹</span></button>
            <div class="atrium-viewer-stage" data-part="stage" dusk="gallery-stage"></div>
            <button type="button" data-action="next" aria-label="{{ __('atrium-gallery::gallery.site.next') }}" dusk="gallery-next"><span aria-hidden="true">›</span></button>
            <p class="atrium-viewer-caption" data-part="caption" dusk="gallery-caption"></p>
        </dialog>
    </template>
@endonce
