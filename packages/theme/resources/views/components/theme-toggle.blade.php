{{--
    This file is part of Atrium (https://github.com/AlveBy/atrium).
    Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
--}}
{{--
    Light or dark. Follows the system until the visitor chooses; the choice
    is kept in localStorage and applied before the page is drawn (see the
    script in the layout's <head>). An icon: the words are for screen
    readers and the tooltip.
--}}
<button type="button" class="theme-toggle" data-theme-toggle aria-pressed="false">
    <svg class="when-light" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 14.5A8 8 0 1 1 9.5 4a6.5 6.5 0 0 0 10.5 10.5z"/></svg>
    <svg class="when-dark" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
    <span class="when-light visually-hidden">{{ __('atrium-theme::theme.dark') }}</span>
    <span class="when-dark visually-hidden">{{ __('atrium-theme::theme.light') }}</span>
</button>
<script>
(function () {
    var root = document.documentElement;
    var button = document.currentScript.previousElementSibling;
    function current() {
        return root.dataset.theme || (window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    }
    function show() {
        root.dataset.theme = current();
        button.setAttribute('aria-pressed', current() === 'dark' ? 'true' : 'false');
        button.title = button.querySelector(current() === 'dark' ? 'span.when-dark' : 'span.when-light').textContent;
    }
    button.addEventListener('click', function () {
        root.dataset.theme = current() === 'dark' ? 'light' : 'dark';
        try { localStorage.setItem('atrium-theme', root.dataset.theme); } catch (e) {}
        show();
    });
    show();
})();
</script>
