<?php

namespace App\Models;

use Database\Factories\StudyProgramFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'degree', 'description', 'accreditation', 'is_active'])]
class StudyProgram extends Model
{
    /** @use HasFactory<StudyProgramFactory> */
    use HasFactory;

    public function researchers(): HasMany
    {
        return $this->hasMany(Researcher::class);
    }

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class);
    }
}
