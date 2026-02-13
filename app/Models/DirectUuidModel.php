<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * This model uses HasUuids directly — PHPStan correctly infers $id as string.
 */
class DirectUuidModel extends Model
{
    use HasUuids;

    protected $table = 'parents';

    /**
     * @return HasMany<Child, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(Child::class, 'parent_id');
    }
}
