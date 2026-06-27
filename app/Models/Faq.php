<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Faq
 *
 * @package App\Models
 */
class Faq extends Model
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
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'hit_count' => 'integer',
        ];
    }

    /**
     * Get the chat logs associated with the FAQ.
     *
     * @return HasMany<ChatLog, $this>
     */
    public function chatLogs(): HasMany
    {
        return $this->hasMany(ChatLog::class);
    }
}
