<?php

namespace App\Models;

use Database\Factories\TenantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One tracked child. Everyone who logs in belongs to exactly one tenant and
 * sees only that tenant's data — there is no switcher and no cross-tenant
 * visibility. A tenant owns its own screen-time allowance schedule.
 */
class Tenant extends Model
{
    /** @use HasFactory<TenantFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'weekday_minutes',
        'weekend_minutes',
        'vacation_minutes',
    ];

    protected function casts(): array
    {
        return [
            'weekday_minutes' => 'integer',
            'weekend_minutes' => 'integer',
            'vacation_minutes' => 'integer',
        ];
    }

    /**
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * @return HasMany<ScreenTimeEntry, $this>
     */
    public function screenTimeEntries(): HasMany
    {
        return $this->hasMany(ScreenTimeEntry::class);
    }

    /**
     * @return HasMany<ScreenTimeLimitOverride, $this>
     */
    public function screenTimeLimitOverrides(): HasMany
    {
        return $this->hasMany(ScreenTimeLimitOverride::class);
    }

    /**
     * @return HasMany<TripEntry, $this>
     */
    public function tripEntries(): HasMany
    {
        return $this->hasMany(TripEntry::class);
    }
}
