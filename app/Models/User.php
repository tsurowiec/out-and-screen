<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable // implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'tenant_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    /**
     * The child this user tracks. Every user belongs to exactly one tenant.
     *
     * @return BelongsTo<Tenant, $this>
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Entries this user logged. Screen time is shared by everyone who logs in,
     * so this is a record of who added what — never a filter for reading it.
     *
     * @return HasMany<ScreenTimeEntry, $this>
     */
    public function recordedScreenTimeEntries(): HasMany
    {
        return $this->hasMany(ScreenTimeEntry::class);
    }

    /**
     * Whether this user may change screen time, rather than just look at it.
     */
    public function canManageScreenTime(): bool
    {
        return $this->role->canManage();
    }

    /**
     * Whether this user may log and change trips.
     */
    public function canManageTrips(): bool
    {
        return $this->role->canManage();
    }

    /**
     * Trips this user logged. Like screen time, trips are shared by everyone
     * who logs in, so this records who added what and never filters reads.
     *
     * @return HasMany<TripEntry, $this>
     */
    public function recordedTripEntries(): HasMany
    {
        return $this->hasMany(TripEntry::class);
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn (string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }
}
