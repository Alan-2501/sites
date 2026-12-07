<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * STUB (the real trait lives in the host app, not in sites/).
 * Inferred from the migrations: app-module tables and their pivots are prefixed with "_".
 */
trait HasDefaultPrefix
{
    public function getTable()
    {
        return $this->table ?? '_' . Str::snake(Str::pluralStudly(class_basename($this)));
    }

    public function joiningTable($related, $instance = null)
    {
        return '_' . parent::joiningTable($related, $instance);
    }
}
