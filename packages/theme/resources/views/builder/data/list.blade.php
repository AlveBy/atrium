{{--
    This file is part of Atrium (https://github.com/AlveBy/atrium).
    Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
--}}
<div class="b-list" id="{{ $id }}">
    @if ($items)
        <ul class="cards">
            @foreach ($items as $item)
                @include('atrium-theme::builder.data.item')
            @endforeach
        </ul>
    @else
        <p class="data-empty">{{ $filtered ? __('atrium-theme::builder.data.nothing_found') : __('atrium-theme::builder.data.empty') }}</p>
    @endif
    @if ($paginator)
        @include('atrium-theme::partials.pagination')
    @endif
</div>
