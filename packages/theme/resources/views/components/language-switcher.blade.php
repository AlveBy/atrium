{{--
    This file is part of Atrium (https://github.com/AlveBy/atrium).
    Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
--}}
{{--
    Links to this page in the site's other languages.

    <x-atrium-theme::language-switcher :urls="['en' => $enUrl, 'de' => $deUrl]" />

    Give every language of the site: where the page has no version, link to
    that language's home page. Hidden on a site with one language. One
    button with the current language opens the list (a <details>, so it
    works without the script; the script only closes it on a click outside
    and on Escape).
--}}
@props(['urls' => []])
@php($languages = app(\Atrium\Admin\Support\ContentLanguages::class))
@php($current = $languages->find(app()->getLocale()))
@if (count($urls) > 1)
<nav class="languages" aria-label="{{ __('atrium-theme::theme.language') }}">
    <details class="languages-menu" data-languages-menu>
        <summary>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3.5 3 14.5 0 18M12 3c-3 3.5-3 14.5 0 18"/></svg>
            @if ($current)
                <span aria-hidden="true">{{ strtoupper(explode('-', $current->hreflang())[0]) }}</span>
                <span class="visually-hidden">{{ __('atrium-theme::theme.language') }}: {{ $current->name }}</span>
            @else
                <span>{{ __('atrium-theme::theme.language') }}</span>
            @endif
        </summary>
        <ul>
            @foreach ($urls as $code => $url)
                @php($language = $languages->find((string) $code))
                @if ($language)
                    <li><a href="{{ $url }}" hreflang="{{ $language->hreflang() }}" lang="{{ $language->hreflang() }}" @if ($code === app()->getLocale()) aria-current="true" @endif>{{ $language->name }}</a></li>
                @endif
            @endforeach
        </ul>
    </details>
</nav>
<script>
(function () {
    var menu = document.currentScript.previousElementSibling.querySelector('[data-languages-menu]');
    document.addEventListener('click', function (event) {
        if (menu.open && ! menu.contains(event.target)) { menu.open = false; }
    });
    menu.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && menu.open) { event.stopPropagation(); menu.open = false; menu.querySelector('summary').focus(); }
    });
})();
</script>
@endif
