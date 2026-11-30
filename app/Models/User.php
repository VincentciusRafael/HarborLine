<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable([
    'name', 'email', 'password', 'major', 'year_of_study', 'program_track',
    'peer_visible', 'contact_method', 'contact_consent', 'locale', 'timezone',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements HasLocalePreference
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable, SoftDeletes;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'peer_visible' => 'boolean',
            'contact_consent' => 'boolean',
            'must_change_password' => 'boolean',
            'terms_accepted_at' => 'datetime',
            'deactivated_at' => 'datetime',
        ];
    }

    public function interests(): BelongsToMany
    {
        return $this->belongsToMany(Interest::class);
    }

    public function savedOpportunities(): BelongsToMany
    {
        return $this->belongsToMany(Opportunity::class, 'saved_opportunities')->withPivot('created_at');
    }

    public function opportunities(): HasMany
    {
        return $this->hasMany(Opportunity::class, 'organizer_id');
    }

    /**
     * Normalize email so "A@x.id" and "a@x.id" are treated as the same account (spec 8.1 E1).
     */
    protected function email(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => trim(strtolower($value)),
        );
    }

    public function isActive(): bool
    {
        return $this->deactivated_at === null;
    }

    public function preferredLocale(): ?string
    {
        return $this->locale;
    }
}
