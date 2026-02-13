<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\DirectUuidModel;
use App\Models\Parent_;

class ReproController
{
    public function broken(Parent_ $parent, Child $child): void
    {
        abort_if($child->parent_id !== $parent->id, 404);
    }

    public function works(DirectUuidModel $direct, Child $child): void
    {
        abort_if($child->parent_id !== $direct->id, 404);
    }
}
