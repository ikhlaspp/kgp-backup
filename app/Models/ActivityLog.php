<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;

/**
 * Class ActivityLog
 *
 * @package App\Models
 */
class ActivityLog extends Model
{
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array<string>|bool
     */
    protected $guarded = [];

    /**
     * Get the user that owns the activity log.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Record a single activity (audit) along with the time and IP address.
     *
     * @param string $action
     * @param string|null $description
     * @param int|null $userId
     * @param Request|null $request
     * @return self
     */
    public static function record(string $action, ?string $description = null, ?int $userId = null, ?Request $request = null): self
    {
        $request ??= request();

        return static::create([
            'user_id' => $userId,
            'action' => $action,
            'description' => $description,
            'ip_address' => $request?->ip(),
            'user_agent' => $request ? substr((string) $request->userAgent(), 0, 255) : null,
        ]);
    }
}
