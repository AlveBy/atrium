{{--
    This file is part of Atrium (https://github.com/AlveBy/atrium).
    Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
--}}
{{--
    An engineering and construction company. The home page is the page
    "home" of the Pages module, put together from the site builder's blocks
    in the panel; without blocks its heading and text are shown.
--}}
@extends('atrium-theme::layout')

@php
    $page = $home->page('home');
    $sections = \Atrium\Admin\Builder\Layout::sections($page?->layout);
@endphp

@section('main-class', $sections === [] ? 'sk-home' : 'main-builder')

@section('content')
    @if ($sections !== [])
        <article class="page page-home">
            {!! app(\Atrium\Theme\Builder\LayoutRenderer::class)->render($sections, $page) !!}
        </article>
    @else
        <section class="sk-hero wrap" aria-labelledby="sk-hero-title">
            <div class="sk-hero__text">
                <h1 id="sk-hero-title">{{ $page?->name ?: $siteName }}</h1>
                @if ($page && filled($page->content))
                    <div class="sk-lead">@embeds($page->content)</div>
                @endif
            </div>
        </section>
    @endif
@endsection
