<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class ChatConversation
 *
 * @package App\Models
 */
class ChatConversation extends Model
{
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array<string>|bool
     */
    protected $guarded = [];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'last_activity_at' => 'datetime',
        ];
    }

    /**
     * Get the chat logs for the conversation.
     *
     * @return HasMany<ChatLog, $this>
     */
    public function logs(): HasMany
    {
        return $this->hasMany(ChatLog::class);
    }
}
