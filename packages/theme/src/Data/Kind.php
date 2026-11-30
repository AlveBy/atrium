<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Data;

/**
 * What a field of a data source holds, as far as the data blocks of the site
 * builder care: how it is shown on a card, filtered and sorted by.
 */
enum Kind: string
{
    /** A line of text: shown, never filtered by. */
    case Text = 'text';
    case Number = 'number';
    case Date = 'date';
    case Flag = 'flag';
    /** One of the options. */
    case Choice = 'choice';
    /** Any number of the options. */
    case Choices = 'choices';
    /** A link to a record of another model. */
    case Link = 'link';
    /** Links to any number of records. */
    case Links = 'links';
    /** The section of the record: a filter takes the sections below it too. */
    case Section = 'section';

    /** Whether a condition on it is made of options, not of a range or a flag. */
    public function isChoice(): bool
    {
        return in_array($this, [self::Choice, self::Choices, self::Link, self::Links, self::Section], true);
    }

    /** Whether a condition on it is a range. */
    public function isRange(): bool
    {
        return $this === self::Number || $this === self::Date;
    }
}
