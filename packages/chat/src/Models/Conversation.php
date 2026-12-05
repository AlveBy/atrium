<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\Chat\Models;

use Atrium\Admin\Models\AdminUser;
use Atrium\Admin\Traits\BelongsToSite;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * One visitor's conversation with the site. The visitor is known only by
 * the token their browser keeps; the table has its SHA-256.
 *
 * @property int $id
 * @property string $uuid
 * @property int $site_id
 * @property string $token_hash
 * @property string $status
 * @property string $handler
 * @property int|null $assigned_to
 * @property string|null $visitor_name
 * @property string|null $visitor_contact
 * @property string|null $locale
 * @property string|null $page_url
 * @property int|null $last_message_id
 * @property Carbon $last_message_at
 * @property int|null $visitor_read_id
 * @property int|null $operator_read_id
 * @property Carbon|null $blocked_at
 * @property Carbon|null $closed_at
 * @property Carbon $created_at
 * @property-read AdminUser|null $operator
 */
class Conversation extends Model
{
    use BelongsToSite;

    public const OPEN = 'open';

    public const CLOSED = 'closed';

    /** Nobody has taken it: a person is to answer. */
    public const WAITING = 'waiting';

    /** An operator has taken it. */
    public const OPERATOR = 'operator';

    protected $table = 'chat_conversations';

    protected $guarded = ['id'];

    protected $hidden = ['token_hash'];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
            'blocked_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    /**
     * @return HasMany<Message,$this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'chat_conversation_id');
    }

    /**
     * @return BelongsTo<AdminUser,$this>
     */
    public function operator(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'assigned_to');
    }

    public function isOpen(): bool
    {
        return $this->status === self::OPEN;
    }

    /** «Visitor #42» when they gave no name. */
    public function visitorLabel(): string
    {
        return $this->visitor_name ?? __('atrium-chat::chat.visitor', ['id' => $this->id]);
    }
}
