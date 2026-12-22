<?php

namespace App\Models;

use Database\Factories\ResearcherFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['study_program_id', 'name', 'slug', 'academic_title', 'position', 'nidn', 'email', 'bio', 'photo_path', 'expertise', 'education', 'is_active'])]
class Researcher extends Model
{
    /** @use HasFactory<ResearcherFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'expertise' => 'array',
            'education' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function publications(): BelongsToMany
    {
        return $this->belongsToMany(Publication::class)
            ->using(PublicationResearcher::class)
            ->withPivot('author_order')
            ->withTimestamps()
            ->orderByPivot('author_order');
    }
}
