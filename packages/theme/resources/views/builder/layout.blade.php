{{--
    This file is part of Atrium (https://github.com/AlveBy/atrium).
    Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
--}}
{{--
    A page made of blocks (LayoutRenderer): the styles of the block types it
    uses, the grid, and their scripts. The classes and the style of a node hold
    its settings per screen width.
--}}
<div class="atrium-layout">
    <style>{!! $styles !!}</style>
    @foreach ($sections as $section)
        <section class="b-section b-width-{{ $section['width'] }} b-tone-{{ $section['tone'] }}{{ $section['classes'] }}" data-section-id="{{ $section['id'] }}"@if ($section['style']) style="{{ $section['style'] }}"@endif>
            <div class="b-inner">
                @foreach ($section['columns'] as $column)
                    <div class="b-column b-span-{{ $column['span'] }}{{ $column['classes'] }}" data-column-id="{{ $column['id'] }}"@if ($column['style']) style="{{ $column['style'] }}"@endif>
                        @foreach ($column['blocks'] as $block)
                            <div class="b-block b-type-{{ $block['type'] }}{{ $block['classes'] }}" data-block-id="{{ $block['id'] }}"@if ($block['style']) style="{{ $block['style'] }}"@endif>{!! $block['html'] !!}</div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach
    @foreach ($scripts as $script)
        <script>{!! $script !!}</script>
    @endforeach
</div>
