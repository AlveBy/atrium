<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Models;

use Atrium\Admin\Models\AdminUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A line of a conversation: plain text, shown as text everywhere.
 *
 * @property int $id
 * @property int $chat_conversation_id
 * @property string $author
 * @property int|null $admin_user_id
 * @property string $body
 * @property string $source
 * @property Carbon $created_at
 * @property-read AdminUser|null $admin
 */
class Message extends Model
{
    public const VISITOR = 'visitor';

    public const OPERATOR = 'operator';

    public const SYSTEM = 'system';

    public const UPDATED_AT = null;

    /** The longest message, in characters. */
    public const MAX_LENGTH = 4000;

    protected $table = 'chat_messages';

    protected $guarded = ['id'];

    /**
     * @return BelongsTo<AdminUser,$this>
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'admin_user_id');
    }

    /**
     * What both sides get: who wrote it, the operator by name, and the text.
     *
     * @return array{id:int,author:string,name:string|null,body:string,at:string}
     */
    public function toChat(): array
    {
        return [
            'id' => $this->id,
            'author' => $this->author,
            'name' => $this->admin?->name,
            'body' => $this->body,
            'at' => $this->created_at->toIso8601String(),
        ];
    }
}
