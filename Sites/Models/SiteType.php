<?php

namespace App\Sites\Models;

use App\Models\Concerns\HasDefaultPrefix;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Pull\Support\Traits\HasDefaultSlug;

class SiteType extends Model
{
    use HasDefaultPrefix, HasDefaultSlug, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    public function sites(): BelongsToMany
    {
        return $this->belongsToMany(Site::class)->withTimestamps();
    }

    public function departmentTypes(): BelongsToMany
    {
        return $this->belongsToMany(DepartmentType::class)->withTimestamps();
    }
}
