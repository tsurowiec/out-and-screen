<?php

namespace App\Models;

use App\Enums\ScreenType;
use Database\Factories\ScreenTimeEntryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class ScreenTimeEntry extends Model
{
    /** @use HasFactory<ScreenTimeEntryFactory> */
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'type',
        'minutes',
        'started_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => ScreenType::class,
            'minutes' => 'integer',
            'started_at' => 'datetime',
            'notified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function endedAt(): Carbon
    {
        return $this->started_at->copy()->addMinutes($this->minutes);
    }

    /**
     * Restricts the query to one tenant's entries. Every query against this
     * model must call this — screen-time data is never global any more.
     */
    public function scopeForTenant(Builder $query, int|Tenant $tenant): Builder
    {
        return $query->where('tenant_id', $tenant instanceof Tenant ? $tenant->id : $tenant);
    }

    /**
     * Entries that start within the given day. An entry that runs past midnight
     * still belongs to the day it started on.
     */
    public function scopeOnDay(Builder $query, Carbon $day): Builder
    {
        return $query->whereBetween('started_at', [
            $day->copy()->startOfDay(),
            $day->copy()->endOfDay(),
        ]);
    }

    public function scopeBetweenDays(Builder $query, Carbon $from, Carbon $to): Builder
    {
        return $query->whereBetween('started_at', [
            $from->copy()->startOfDay(),
            $to->copy()->endOfDay(),
        ]);
    }
}
