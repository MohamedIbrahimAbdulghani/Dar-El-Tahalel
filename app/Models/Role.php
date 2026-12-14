<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Permission\Models\Role as SpatieRole;

/**
 * Custom Spatie role model using UUID primary keys.
 */
class Role extends SpatieRole
{
    use HasUuids;
}
