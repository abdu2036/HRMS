<?php

namespace App\Traits;

use App\Models\Scopes\BranchScope;
use Illuminate\Database\Eloquent\Model;

trait BelongsToBranch
{
    /**
     * Boot the BelongsToBranch trait for the model.
     */
    protected static function bootBelongsToBranch(): void
    {
        /** @var Model $this */
        static::addGlobalScope(new BranchScope());
    }
}