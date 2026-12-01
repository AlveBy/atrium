{{--
    This file is part of Atrium (https://github.com/AlveBy/atrium).
    Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
--}}
{{--
    A calculator (CalculatorBlock): drawn with the results of the starting
    values, then worked out again by calculator.js with every change.
--}}
<div class="b-calculator" data-atrium-calculator="{{ $config }}">
    @if ($problems !== [])
        {{-- The page editor's preview only. --}}
        <div class="b-calculator-problems" lang="{{ $editorLanguage }}">
            <p><span aria-hidden="true">⚠</span> {{ $heading }}</p>
            <ul>
                @foreach ($problems as $problem)
                    <li>{{ $problem }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if ($inputs !== [])
        <div class="b-calculator-inputs">
            @foreach ($inputs as $input)
                <p class="b-calculator-input">
                    <label for="{{ $input['id'] }}">{{ $input['label'] }}</label>
                    @if ($input['options'] === null)
                        <input id="{{ $input['id'] }}" type="text" inputmode="decimal" autocomplete="off" value="{{ $input['value'] }}" data-calculator-input="{{ $input['key'] }}" aria-describedby="{{ $input['id'] }}-hint">
                        <small id="{{ $input['id'] }}-hint" class="b-calculator-hint" @if ($input['limited']) data-limited @else hidden @endif>{{ $input['hint'] }}</small>
                    @else
                        <select id="{{ $input['id'] }}" data-calculator-input="{{ $input['key'] }}">
                            @foreach ($input['options'] as $option)
                                <option value="{{ $option['value'] }}" @selected($option['value'] === $input['value'])>{{ $option['label'] }}</option>
                            @endforeach
                        </select>
                    @endif
                </p>
            @endforeach
        </div>
    @endif
    @if ($results !== [])
        <dl class="b-calculator-results">
            @foreach ($results as $index => $result)
                <div>
                    <dt>{{ $result['label'] }}</dt>
                    <dd>
                        <output data-calculator-result="{{ $index }}">{{ $result['value'] }}</output>
                        @if ($result['problem'] !== null)
                            <small class="b-calculator-problem" lang="{{ $editorLanguage }}"><span aria-hidden="true">⚠</span> {{ $result['problem'] }}</small>
                        @endif
                    </dd>
                </div>
            @endforeach
        </dl>
    @endif
</div>
