<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [

    /*
     * The biggest video file an editor may upload, in kilobytes. PHP's own
     * upload_max_filesize and post_max_size (and the web server's limit) have
     * to allow it too. Longer videos are better kept on a video service and
     * added as a link.
     */
    'video_max_size' => (int) env('ATRIUM_GALLERY_VIDEO_MAX_SIZE', 102400),

];
