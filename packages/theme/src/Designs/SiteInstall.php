<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Theme\Designs;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A theme or a site template installed on a site from the panel, with what
 * it changed there:
 *
 *     theme     {from: the site's theme before (null: the configured one), to}, or null
 *     records   [{model, id, label, hash}], in the order they were made
 *     settings  [{module, field, label, hash}]
 *     trashed   after an undo: the trash entries it made, which the next
 *               install of the same records brings back
 *
 * @property int $id
 * @property int $site_id
 * @property string $kind "theme" or "template"
 * @property string $name
 * @property string $title
 * @property array{theme:array{from:?string,to:string}|null,records:list<array{model:class-string<Model>,id:int,label:string,hash:string}>,settings:list<array{module:string,field:string,label:string,hash:string}>,trashed?:list<int>} $changes
 * @property int|null $admin_user_id
 * @property string|null $admin_name
 * @property Carbon|null $undone_at
 * @property Carbon|null $created_at
 */
class SiteInstall extends Model
{
    protected $table = 'atrium_site_installs';

    protected $fillable = ['site_id', 'kind', 'name', 'title', 'changes', 'admin_user_id', 'admin_name', 'undone_at'];

    protected function casts(): array
    {
        return ['site_id' => 'integer', 'changes' => 'array', 'admin_user_id' => 'integer', 'undone_at' => 'datetime'];
    }
}
