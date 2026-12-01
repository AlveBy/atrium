{{--
    This file is part of Atrium (https://github.com/AlveBy/atrium).
    Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
--}}
{{-- The albums: a cover, a name and the number of photos and videos. --}}
@extends('atrium-theme::layout', ['metaTitle' => $title])

@section('content')
    <h1>{{ $title }}</h1>

    @if ($text)
        <div class="content">@embeds($text)</div>
    @endif

    @if ($albums !== [])
        <ul class="atrium-albums">
            @foreach ($albums as $album)
                <li>
                    <a href="{{ $album['url'] }}" dusk="gallery-album-{{ $loop->iteration }}">
                        @if ($cover = $album['cover'])
                            <img src="{{ $cover['src'] }}"
                                 @if ($cover['srcset']) srcset="{{ $cover['srcset'] }}" sizes="(min-width: 72rem) 23rem, (min-width: 40rem) 33vw, 100vw" @endif
                                 @if ($cover['width'] && $cover['height']) width="{{ $cover['width'] }}" height="{{ $cover['height'] }}" @endif
                                 alt="" loading="lazy" decoding="async">
                        @else
                            <span class="atrium-gallery-blank" aria-hidden="true"></span>
                        @endif
                        <span class="atrium-album-title">{{ $album['title'] }}</span>
                        <span class="atrium-album-count">{{ __('atrium-gallery::gallery.site.count', ['count' => $album['count']]) }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @else
        <p class="empty">{{ __('atrium-theme::theme.empty') }}</p>
    @endif

    @if ($records !== null)
        @include('atrium-theme::partials.pagination', ['paginator' => $records])
    @endif

    @push('head')
        <style>{!! file_get_contents(\Atrium\Gallery\Site\Gallery::resource('css/gallery.css')) !!}</style>
        @if ($schema)
            <script type="application/ld+json">{!! $schema !!}</script>
        @endif
    @endpush
@endsection
