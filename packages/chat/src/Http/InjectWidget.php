<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Http;

use Atrium\Admin\Facades\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Puts the chat before the last </body> of every page of the site, so it
 * works with any theme: never into the panel, an Inertia visit, a
 * download, a redirect or an error page, and only on a site that has the
 * chat switched on.
 */
final class InjectWidget
{
    public function __construct(private readonly Widget $widget) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->isAdmin($request) || ! $this->isHtmlPage($request, $response) || ! Setting::get('chat.enabled')) {
            return $response;
        }

        $content = $response->getContent();

        if (! is_string($content) || ($end = strripos($content, '</body>')) === false) {
            return $response;
        }

        $response->setContent(substr($content, 0, $end).$this->widget->tag()."\n".substr($content, $end));

        return $response;
    }

    private function isAdmin(Request $request): bool
    {
        $prefix = trim((string) config('atrium.prefix', 'admin'), '/');

        return $request->is($prefix, $prefix.'/*');
    }

    private function isHtmlPage(Request $request, Response $response): bool
    {
        return $response->getStatusCode() < 300
            && ! $request->headers->has('X-Inertia')
            && str_contains((string) $response->headers->get('Content-Type'), 'text/html')
            && ! $response->headers->has('Content-Disposition');
    }
}
