<?php

namespace App\Models;

use App\Support\ScreenTimeLimit;
use Database\Factories\ScreenTimeLimitOverrideFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A manual, one-off allowance for a single day that replaces the scheduled
 * default from {@see ScreenTimeLimit}.
 */
class ScreenTimeLimitOverride extends Model
{
    /** @use HasFactory<ScreenTimeLimitOverrideFactory> */
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'date',
        'minutes',
    ];

    protected function casts(): array
    {
        return [
            // Pinned to Y-m-d so the stored value matches the plain date strings
            // used to look a day's override up.
            'date' => 'date:Y-m-d',
            'minutes' => 'integer',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Restricts the query to one tenant's overrides. Every query against this
     * model must call this — overrides are unique per tenant, not global.
     */
    public function scopeForTenant(Builder $query, int|Tenant $tenant): Builder
    {
        return $query->where('tenant_id', $tenant instanceof Tenant ? $tenant->id : $tenant);
    }

    public function scopeBetweenDays(Builder $query, Carbon $from, Carbon $to): Builder
    {
        return $query->whereBetween('date', [$from->toDateString(), $to->toDateString()]);
    }
}
