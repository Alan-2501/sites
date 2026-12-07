<?php

namespace Pull\Comments\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use SoftDeletes;

    protected $table = '__comments';

    protected $fillable = [
        'parent_id',
        'commentable_type',
        'commentable_id',
        'user_id',
        'content',
    ];

    protected $with = [
        'user',
    ];

    protected static function booted(): void
    {
        // Cascade soft delete to replies — FK nullOnDelete only fires on force delete.
        static::deleting(function (Comment $comment) {
            if ($comment->isForceDeleting()) {
                return;
            }

            $comment->replies->each(fn (Comment $reply) => $reply->delete());
        });
    }

    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }
}
