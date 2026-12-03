{{--
    This file is part of Atrium (https://github.com/AlveBy/atrium).
    Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
--}}
<p class="b-button b-button-{{ $align }}">
    <a class="b-button-link b-button-{{ $style }}" href="{{ $href }}" @if ($newTab) target="_blank" rel="noopener" @endif>{{ $label }}</a>
</p>
