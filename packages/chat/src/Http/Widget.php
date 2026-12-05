<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Http;

use Atrium\Admin\Facades\Setting;
use Atrium\Chat\ChatSettings;
use Atrium\Chat\Models\Message;
use Atrium\Chat\Realtime;
use Illuminate\Support\Js;

/**
 * The tag put before </body>: an empty element carrying what the script
 * needs (its address and the owner's texts in the page's language), and
 * the script itself, loaded after the page. Nothing in it changes from
 * visitor to visitor, so a page with it may still be cached.
 */
final class Widget
{
    public const SCRIPT = __DIR__.'/../../resources/widget/chat.js';

    public function tag(): string
    {
        $config = Js::encode($this->config());
        $script = route('atrium-chat.script', ['v' => self::version()]);

        return '<div id="atrium-chat" data-config="'.e($config).'"></div>'
            .'<script src="'.e($script).'" defer></script>';
    }

    /**
     * @return array<string,mixed>
     */
    private function config(): array
    {
        $setting = static fn (string $key): string => trim((string) Setting::get('chat.'.$key, ''));

        return [
            'endpoint' => route('atrium-chat.start'),
            'locale' => app()->getLocale(),
            'corner' => $setting('corner') === 'left' ? 'left' : 'right',
            'ask' => in_array($ask = $setting('ask_contact'), [ChatSettings::NEVER, ChatSettings::ALWAYS], true) ? $ask : ChatSettings::OFFLINE,
            'button' => $setting('button') !== '' ? $setting('button') : __('atrium-chat::chat.widget.button'),
            'greeting' => $setting('greeting') !== '' ? $setting('greeting') : __('atrium-chat::chat.widget.greeting'),
            'offline' => $setting('offline_text') !== '' ? $setting('offline_text') : __('atrium-chat::chat.widget.offline'),
            'privacy' => $setting('privacy'),
            'max' => Message::MAX_LENGTH,
            'socket' => app(Realtime::class)->server()['socket'] ?? null,
            't' => trans('atrium-chat::chat.widget'),
        ];
    }

    /** Changes with the script, so a browser may keep it for a year. */
    public static function version(): string
    {
        return substr((string) hash_file('sha256', self::SCRIPT), 0, 12);
    }
}
