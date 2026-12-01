<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Gallery\Http\Controllers;

use Atrium\Admin\Auth\Permissions;
use Atrium\Admin\Support\MediaUrl;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Symfony\Component\Mime\MimeTypes;

/**
 * A video file for an album. The panel's own upload takes pictures and
 * documents only, and its size limit is made for them.
 */
final class VideoUploadController
{
    private const TYPES = ['mp4' => 'video/mp4', 'webm' => 'video/webm'];

    public function __invoke(Request $request, Permissions $permissions): JsonResponse
    {
        abort_unless(
            $permissions->currentMay('gallery_albums', Permissions::CREATE) === true
                || $permissions->currentMay('gallery_albums', Permissions::UPDATE) === true,
            403,
        );

        $max = config()->integer('atrium-gallery.video_max_size');

        $request->validate(['file' => ['required', 'file', 'max:'.$max]], [
            'file.required' => __('atrium::files.errors.required'),
            'file.file' => __('atrium::files.errors.upload_broken'),
            'file.max' => __('atrium::files.errors.too_big', ['max' => round($max / 1024, 1)]),
        ]);

        /** @var UploadedFile $file */
        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());

        if (! isset(self::TYPES[$extension])) {
            return response()->json([
                'message' => __('atrium::files.errors.type_not_allowed', ['types' => implode(', ', array_keys(self::TYPES))]),
            ], 422);
        }

        // The content, not the name, says what the file is.
        if (MimeTypes::getDefault()->guessMimeType($file->getRealPath()) !== self::TYPES[$extension]) {
            return response()->json([
                'message' => __('atrium::files.errors.content_mismatch', ['type' => $extension]),
            ], 422);
        }

        $disk = config()->string('atrium.uploads.disk', 'public');
        $path = $file->storeAs('gallery/videos/'.now()->format('Y/m'), Str::uuid().'.'.$extension, $disk);

        // A disk that cannot write says so instead of an address of nothing.
        abort_if($path === false, 500, __('atrium::files.errors.upload_broken'));

        return response()->json(['path' => MediaUrl::forStored($disk, $path), 'filename' => $file->getClientOriginalName()]);
    }
}
