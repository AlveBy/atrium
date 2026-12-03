{{--
    This file is part of Atrium (https://github.com/AlveBy/atrium).
    Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
--}}
<ol class="b-steps b-steps-{{ $layout }}">
    @foreach ($steps as $step)
        <li class="b-step">
            <span class="b-step-number" aria-hidden="true">{{ $loop->iteration }}</span>
            <div class="b-step-body">
                <h3 class="b-step-title">{{ $step['title'] }}</h3>
                @if ($step['text'] !== '')
                    <p class="b-step-text">{!! nl2br(e($step['text'])) !!}</p>
                @endif
            </div>
        </li>
    @endforeach
</ol>
