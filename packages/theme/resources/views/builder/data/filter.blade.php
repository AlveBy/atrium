{{--
    This file is part of Atrium (https://github.com/AlveBy/atrium).
    Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
--}}
<form class="b-filter" id="{{ $id }}" method="get" action="{{ $action }}" aria-label="{{ __('atrium-theme::builder.types.filter') }}">
    @foreach ($hidden as [$name, $value])
        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
    @endforeach
    @foreach ($controls as $control)
        <fieldset>
            <legend>{{ $control['label'] }}</legend>
            @if ($control['type'] === 'choice')
                <div class="b-filter-options">
                    @foreach ($control['options'] as $value => $label)
                        <label><input type="checkbox" name="{{ $control['field'] }}[]" value="{{ $value }}" @checked(in_array((string) $value, $control['selected'], true))> {{ $label }}</label>
                    @endforeach
                </div>
            @elseif ($control['type'] === 'flag')
                @foreach (['' => __('atrium-theme::builder.data.any'), '1' => __('atrium-theme::builder.data.yes'), '0' => __('atrium-theme::builder.data.no')] as $value => $label)
                    <label><input type="radio" name="{{ $control['field'] }}" value="{{ $value }}" @checked(($control['selected'][0] ?? '') === (string) $value)> {{ $label }}</label>
                @endforeach
            @else
                <div class="b-filter-range">
                    @foreach (['min' => __('atrium-theme::builder.data.range_from'), 'max' => __('atrium-theme::builder.data.range_to')] as $bound => $label)
                        <label>{{ $label }} <input type="{{ $control['type'] }}" name="{{ $control['field'] }}[{{ $bound }}]" value="{{ $control[$bound] }}"@if ($control['type'] === 'number') step="any"@endif></label>
                    @endforeach
                </div>
            @endif
        </fieldset>
    @endforeach
    <p class="b-filter-actions">
        <button type="submit">{{ __('atrium-theme::builder.data.apply') }}</button>
        @if ($reset)
            <a href="{{ $reset }}">{{ __('atrium-theme::builder.data.reset') }}</a>
        @endif
    </p>
</form>
