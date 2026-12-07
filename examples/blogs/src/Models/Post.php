<?php

namespace Pull\Blogs\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Pull\Support\Traits\HasDefaultSlug;
use Pull\Support\Traits\LoadsOptionalRelations;

class Post extends Model
{
    use HasDefaultSlug, LoadsOptionalRelations, SoftDeletes;

    protected $table = '__blogs_posts';

    protected $fillable = [
        'blog_id',
        'user_id',
        'title',
        'slug',
        'content',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function blog(): BelongsTo
    {
        return $this->belongsTo(Blog::class);
    }
}
