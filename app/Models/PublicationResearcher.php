<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[Fillable(['publication_id', 'researcher_id', 'author_order'])]
class PublicationResearcher extends Pivot
{
    protected $table = 'publication_researcher';

    public $incrementing = false;

    protected function casts(): array
    {
        return [
            'author_order' => 'integer',
        ];
    }
}
