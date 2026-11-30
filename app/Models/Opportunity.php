<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

#[Fillable([
    'title', 'description', 'category', 'organizer_id', 'source_url',
    'deadline_at', 'event_start_at', 'location', 'status', 'rejection_reason',
])]
class Opportunity extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'deadline_at' => 'datetime',
            'event_start_at' => 'datetime',
        ];
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function majors(): HasMany
    {
        return $this->hasMany(OpportunityMajor::class);
    }

    public function interests(): BelongsToMany
    {
        return $this->belongsToMany(Interest::class, 'opportunity_interests');
    }

    public function resources(): BelongsToMany
    {
        return $this->belongsToMany(Resource::class, 'opportunity_resource');
    }

    public function savedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'saved_opportunities')
            ->withPivot('created_at');
    }

    /**
     * Empty majors set means open to all majors (spec §5).
     */
    public function isOpenToAllMajors(): bool
    {
        return $this->majors->isEmpty();
    }

    public function matchesMajor(?string $major): bool
    {
        if ($major === null) {
            return false;
        }

        return $this->majors->pluck('major')->contains(
            fn ($m) => strcasecmp($m, $major) === 0
        );
    }

    /**
     * Expiry is always computed from `deadline_at` at query/render time, never from a job
     * (spec §7 — a late cron must not make old items look active).
     */
    public function isExpired(?Carbon $now = null): bool
    {
        $now ??= Carbon::now('UTC');

        return $this->deadline_at !== null && $this->deadline_at->lte($now);
    }
}
