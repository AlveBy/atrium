{{--
    This file is part of Atrium (https://github.com/AlveBy/atrium).
    Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
--}}
{{-- One album: its description, then its photos and videos. --}}
@extends('atrium-theme::layout', [
    'metaTitle' => $page->seoTitle(),
    'metaDescription' => $page->seoDescription(),
    'metaKeywords' => $page->seoKeywords(),
    'ogImage' => $page->ogImage(),
])

@section('content')
    <article>
        <h1>{{ $page->title() }}</h1>

        @if ($body = $page->body())
            <div class="content">@embeds($body)</div>
        @endif

        @if ($tiles !== [])
            @include('atrium-gallery::partials.tiles')
            <script>{!! file_get_contents(\Atrium\Gallery\Site\Gallery::resource('js/gallery.js')) !!}</script>
        @else
            <p class="empty">{{ __('atrium-theme::theme.empty') }}</p>
        @endif
    </article>

    {{-- Other packages add their part under a record: reviews, comments, a form. --}}
    @foreach ((array) config('atrium-theme.record_views', []) as $recordView)
        @include($recordView, ['record' => $page->record, 'page' => $page])
    @endforeach

    @push('head')
        <style>{!! file_get_contents(\Atrium\Gallery\Site\Gallery::resource('css/gallery.css')) !!}</style>
        <script type="application/ld+json">{!! $schema !!}</script>
    @endpush
@endsection
