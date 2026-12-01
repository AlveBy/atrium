{{--
    This file is part of Atrium (https://github.com/AlveBy/atrium).
    Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
--}}
{{-- The "Gallery" block: an album's photos and videos, or pictures of its own. --}}
@isset($tiles)
    @include('atrium-gallery::partials.tiles')
@else
    @include('atrium-theme::builder.blocks.gallery')
@endisset
