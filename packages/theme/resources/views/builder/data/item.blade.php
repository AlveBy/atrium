{{--
    This file is part of Atrium (https://github.com/AlveBy/atrium).
    Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
--}}
{{-- A record of a data block as a card: Atrium\Theme\Data\Item. --}}
<li class="card">
    @if ($item->image)
        <img src="{{ \Atrium\Admin\Support\Cdn::image($item->image, $picture['px']) }}" @if ($srcset = \Atrium\Admin\Support\Cdn::srcset($item->image, $picture['px'] * 2)) srcset="{{ $srcset }}" sizes="(min-width: 72rem) {{ $picture['rem'] }}rem, (min-width: 36rem) 50vw, 100vw" @endif alt="" loading="lazy">
    @endif
    <div class="card-body">
        @if ($item->date)
            <p class="date"><time datetime="{{ $item->date->toAtomString() }}">{{ $item->date->isoFormat('LL') }}</time></p>
        @endif
        <h3><a href="{{ $item->url }}">{{ $item->title }}</a></h3>
        @if ($item->text)
            <div class="card-text">@embeds($item->text)</div>
        @endif
        @if ($item->lines)
            <dl class="card-lines">
                @foreach ($item->lines as $line)
                    <div><dt>{{ $line['label'] }}</dt><dd>{{ $line['value'] }}</dd></div>
                @endforeach
            </dl>
        @endif
    </div>
</li>
