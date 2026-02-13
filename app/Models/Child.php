<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Child extends BaseModel
{
    protected $table = 'children';

    /**
     * @return BelongsTo<Parent_, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Parent_::class, 'parent_id');
    }
}
