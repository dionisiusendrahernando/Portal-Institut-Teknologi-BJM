<?php

namespace App\Models;

use Database\Factories\PublicationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['study_program_id', 'title', 'slug', 'abstract', 'type', 'year', 'doi', 'publisher', 'published_at', 'file_path', 'keywords', 'status', 'citation_count'])]
class Publication extends Model
{
    /** @use HasFactory<PublicationFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'published_at' => 'date',
            'keywords' => 'array',
            'citation_count' => 'integer',
        ];
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function researchers(): BelongsToMany
    {
        return $this->belongsToMany(Researcher::class)
            ->using(PublicationResearcher::class)
            ->withPivot('author_order')
            ->withTimestamps()
            ->orderByPivot('author_order');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }
}
