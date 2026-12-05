<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Notifications\Http;

use Atrium\Admin\Models\AdminUser;
use Atrium\Notifications\Drivers\Drivers;
use Atrium\Notifications\Links;
use Atrium\Notifications\Models\Identity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * "My messengers": an administrator links their own Telegram and Slack
 * accounts, so that what they answer the bot there counts as theirs.
 */
final class MessengersController
{
    public const PERMISSION = 'notifications.reply';

    public function index(Request $request): Response
    {
        $admin = $this->admin($request);

        return Inertia::render('Admin/Notifications/Messengers', [
            't' => trans('atrium-notifications::notifications.messengers'),
            'code' => $request->session()->get('atrium-notifications.code'),
            'minutes' => Links::MINUTES,
            'linked' => Identity::query()->where('admin_user_id', $admin->id)->orderBy('id')->get()
                ->map(static fn (Identity $identity): array => [
                    'id' => $identity->id,
                    'driver' => $identity->driver,
                    'label' => app(Drivers::class)->find($identity->driver)?->label() ?? $identity->driver,
                    'who' => $identity->external_id,
                    'unlink_url' => route('admin.notifications.messengers.unlink', ['identity' => $identity->id]),
                ])->values(),
        ]);
    }

    public function code(Request $request, Links $links): RedirectResponse
    {
        return redirect()->route('admin.notifications.messengers')
            ->with('atrium-notifications.code', $links->code($this->admin($request)));
    }

    public function unlink(Request $request, int $identity): RedirectResponse
    {
        Identity::query()->where('admin_user_id', $this->admin($request)->id)->findOrFail($identity)->delete();

        return redirect()->route('admin.notifications.messengers');
    }

    private function admin(Request $request): AdminUser
    {
        $admin = $request->user((string) config('atrium.auth.guard', 'admin'));
        abort_unless($admin instanceof AdminUser && $admin->hasAdminPermission(self::PERMISSION), 403);

        return $admin;
    }
}
