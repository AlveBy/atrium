{{--
    This file is part of Atrium (https://github.com/AlveBy/atrium).
    Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
--}}
<div class="b-faq">
    @foreach ($items as $item)
        <details class="b-faq-item" @if ($open && $loop->first) open @endif>
            <summary class="b-faq-question">{{ $item['question'] }}</summary>
            <div class="b-faq-answer"><p>{!! nl2br(e($item['answer'])) !!}</p></div>
        </details>
    @endforeach
</div>
