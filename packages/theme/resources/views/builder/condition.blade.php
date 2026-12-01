{{--
    This file is part of Atrium (https://github.com/AlveBy/atrium).
    Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
--}}
{{--
    The page editor's preview only (LayoutRenderer): a block a visitor does not
    get, because its condition cannot be worked out.
--}}
<div class="b-condition-error" lang="{{ $language }}">
    <p><span aria-hidden="true">⚠</span> {{ $heading }}</p>
    @if ($messages !== [])
        <ul>
            @foreach ($messages as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    @endif
</div>
