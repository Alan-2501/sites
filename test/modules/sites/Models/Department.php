<?php

namespace App\Sites\Models;

use App\Models\Concerns\HasDefaultPrefix;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Pull\Support\Traits\HasDefaultSlug;

class Department extends Model
{
    use HasDefaultPrefix, HasDefaultSlug, SoftDeletes;

    protected $fillable = [
        'site_id',
        'department_type_id',
        'name',
        'slug',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function departmentType(): BelongsTo
    {
        return $this->belongsTo(DepartmentType::class);
    }

    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where('slug', $value)->orWhere('id', $value)->first();
    }
}
