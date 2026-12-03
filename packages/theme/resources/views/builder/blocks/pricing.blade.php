{{--
    This file is part of Atrium (https://github.com/AlveBy/atrium).
    Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
--}}
<div class="b-pricing">
    @foreach ($plans as $plan)
        <article @class(['b-plan', 'b-plan-marked' => $plan['badge'] !== ''])>
            @if ($plan['badge'] !== '')
                <p class="b-plan-badge">{{ $plan['badge'] }}</p>
            @endif
            <h3 class="b-plan-name">{{ $plan['name'] }}</h3>
            @if ($plan['price'] !== '')
                <p class="b-plan-price"><strong>{{ $plan['price'] }}</strong>@if ($plan['period'] !== '') <span>{{ $plan['period'] }}</span>@endif</p>
            @endif
            @if ($plan['features'] !== [])
                <ul class="b-plan-features">
                    @foreach ($plan['features'] as $feature)
                        <li>{{ $feature }}</li>
                    @endforeach
                </ul>
            @endif
            @if ($plan['href'] !== null)
                <p class="b-plan-action"><a class="b-button-link b-button-{{ $plan['badge'] !== '' ? 'primary' : 'secondary' }}" href="{{ $plan['href'] }}">{{ $plan['button'] }}</a></p>
            @endif
        </article>
    @endforeach
</div>
