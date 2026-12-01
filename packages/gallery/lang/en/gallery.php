<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'modules' => [
        'albums' => 'Albums',
    ],
    'create' => 'Add an album',
    'tabs' => [
        'items' => 'Photos and videos',
    ],
    'fields' => [
        'name' => 'Name',
        'cover' => 'Cover',
        'description' => 'Description',
        'items' => 'Photos and videos',
        'items_count' => 'Items',
    ],
    'hints' => [
        'cover' => 'Without a cover the first picture of the album is shown.',
    ],
    'block' => [
        'album' => 'Album',
        'hint' => 'Shows the photos and videos of an album. Leave empty to show the pictures below.',
    ],
    'site' => [
        'title' => 'Gallery',
        'count' => 'Photos and videos: :count',
        'video' => 'Video',
        'viewer' => 'Photo and video viewer',
        'close' => 'Close',
        'previous' => 'Previous',
        'next' => 'Next',
        'photo_alt' => ':album — photo :number',
        'video_alt' => ':album — video :number',
    ],
    'errors' => [
        'item' => 'Item :number: the data cannot be read.',
        'image' => 'Item :number: the picture address is not valid.',
        'video_url' => 'Item :number: a link to a YouTube, VK Video or Rutube video is expected.',
        'video_file' => 'Item :number: an mp4 or webm video file is expected.',
        'two_videos' => 'Item :number: give a video link or a video file, not both.',
        'empty' => 'Item :number: add a picture, a video link or a video file.',
        'caption' => 'Item :number: a caption is a text of up to 1000 characters in each language.',
    ],
    'items' => [
        'add_photos' => 'Add photos',
        'add_video_file' => 'Upload a video',
        'link_label' => 'Link to a video (YouTube, VK Video, Rutube)',
        'add_link' => 'Add the link',
        'drop_hint' => 'Drop photos and videos here. Drag a picture to change the order.',
        'empty' => 'There are no photos or videos yet.',
        'photo' => 'Photo',
        'video_link' => 'Video link',
        'video_file' => 'Video file',
        'caption' => 'Caption',
        'preview_upload' => 'Upload a preview',
        'preview_replace' => 'Replace the preview',
        'preview_remove' => 'Remove the preview',
        'preview_pending' => 'The preview is fetched after saving',
        'no_preview' => 'No preview',
        'up' => 'Move earlier',
        'down' => 'Move later',
        'remove' => 'Remove',
        'count' => 'Added: :count of :max',
        'uploading' => 'Uploading: :done of :total',
        'upload_failed' => 'The file ":name" was not uploaded.',
        'too_big' => 'The file ":name" is larger than :max MB.',
        'limit' => 'An album holds at most :max photos and videos.',
    ],
];
