<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\View;

/**
 * Structured data (schema.org) as the text of a JSON-LD script.
 */
final class Schema
{
    /**
     * Safe to print unescaped: no text of the editor's can close the script.
     *
     * @param  array<string,mixed>  $data
     */
    public static function script(array $data): string
    {
        return json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
    }
}
