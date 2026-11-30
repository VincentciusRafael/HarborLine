<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['user_id', 'token_hash', 'invited_by', 'expires_at'])]
class Invitation extends Model
{
    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'accepted_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function invitedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    /**
     * Issue a pending invitation for an already-created user and return the plaintext token.
     * The plaintext token is never stored — only a sha256 hash — so a DB leak can't be used to
     * activate accounts. sha256 (not bcrypt) is used because the token is a high-entropy random
     * string, not a low-entropy password, so a fast deterministic hash is safe and allows direct
     * lookup by hash instead of scanning every pending invitation.
     */
    public static function issueFor(User $user, ?User $invitedBy = null): string
    {
        $plainToken = Str::random(40);

        static::create([
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $plainToken),
            'invited_by' => $invitedBy?->id,
            'expires_at' => now()->addDays(7),
        ]);

        return $plainToken;
    }

    public static function findValidByToken(string $plainToken): ?self
    {
        return static::query()
            ->where('token_hash', hash('sha256', $plainToken))
            ->whereNull('accepted_at')
            ->whereNull('revoked_at')
            ->where('expires_at', '>', now())
            ->first();
    }

    /**
     * Revoke any still-pending invitations for this user and issue a fresh one —
     * the old link stops working the moment a new one is sent (spec 8.1 E6).
     */
    public static function resendFor(User $user, ?User $invitedBy = null): string
    {
        static::query()
            ->where('user_id', $user->id)
            ->whereNull('accepted_at')
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);

        return static::issueFor($user, $invitedBy);
    }

    public function markAccepted(): void
    {
        $this->forceFill(['accepted_at' => now()])->save();
    }
}
