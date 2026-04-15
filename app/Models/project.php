<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'project_title',
        'project_type',
        'client_name',
        'role',
        'start_date',
        'end_date',
        'is_ongoing',
        'description',
        'technologies',
        'project_url',
        'github_url',
        'thumbnail',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_ongoing' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP
    |--------------------------------------------------------------------------
    */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */
    public function scopeOngoing($query)
    {
        return $query->where('is_ongoing', true);
    }

    public function scopeCompleted($query)
    {
        return $query->where('is_ongoing', false);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('project_type', $type);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getStatusLabelAttribute(): string
    {
        return $this->is_ongoing ? 'Ongoing' : 'Completed';
    }

    public function getDurationAttribute(): string
    {
        $start = $this->start_date?->format('M Y');

        $end = $this->is_ongoing
            ? 'Present'
            : ($this->end_date?->format('M Y') ?? '-');

        return $start ? "{$start} - {$end}" : '-';
    }

    public function getTechnologiesArrayAttribute(): array
    {
        if (!$this->technologies) {
            return [];
        }

        return array_map('trim', explode(',', $this->technologies));
    }

    public function getProjectUrlAttribute($value): ?string
    {
        return $this->formatUrl($value);
    }

    public function getGithubUrlAttribute($value): ?string
    {
        return $this->formatUrl($value);
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail
            ? asset('storage/' . $this->thumbnail)
            : null;
    }

    /*
    |--------------------------------------------------------------------------
    | MUTATORS
    |--------------------------------------------------------------------------
    */
    public function setTechnologiesAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['technologies'] = implode(', ', $value);
        } else {
            $this->attributes['technologies'] = $value;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | BOOT (AUTO SET user_id)
    |--------------------------------------------------------------------------
    */
    protected static function booted()
    {
        static::creating(function ($project) {
            if (!$project->user_id && auth()->check()) {
                $project->user_id = auth()->id();
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */
    private function formatUrl(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        return Str::startsWith($url, ['http://', 'https://'])
            ? $url
            : 'https://' . $url;
    }
}