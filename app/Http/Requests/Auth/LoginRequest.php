<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate. One generic failure message covers wrong password, unknown email,
     * and deactivated/deleted accounts (spec 8.1 N5) — the thrown exception never says which.
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $user = User::withTrashed()->where('email', strtolower(trim($this->string('email'))))->first();

        $credentialsValid = $user
            && ! $user->trashed()
            && $user->isActive()
            && Auth::getProvider()->validateCredentials($user, ['password' => $this->string('password')]);

        if (! $credentialsValid) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        Auth::login($user);

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * 5 failed sign-ins per email+IP combination per window (spec 8.1 N6).
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
