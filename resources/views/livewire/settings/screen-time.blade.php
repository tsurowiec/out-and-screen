<?php

use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component
{
    public int $weekdayMinutes = 0;

    public int $weekendMinutes = 0;

    public int $vacationMinutes = 0;

    public function mount(): void
    {
        $tenant = Auth::user()->tenant;

        $this->weekdayMinutes = $tenant->weekday_minutes;
        $this->weekendMinutes = $tenant->weekend_minutes;
        $this->vacationMinutes = $tenant->vacation_minutes;
    }

    /**
     * Replace the tenant's allowance schedule. These are the defaults every
     * day falls back to; a single day can still be overridden from the
     * dashboard.
     */
    public function save(): void
    {
        $this->authorize('manage-screen-time');

        $validated = $this->validate([
            'weekdayMinutes' => ['required', 'integer', 'min:0', 'max:1440'],
            'weekendMinutes' => ['required', 'integer', 'min:0', 'max:1440'],
            'vacationMinutes' => ['required', 'integer', 'min:0', 'max:1440'],
        ]);

        Auth::user()->tenant->update([
            'weekday_minutes' => $validated['weekdayMinutes'],
            'weekend_minutes' => $validated['weekendMinutes'],
            'vacation_minutes' => $validated['vacationMinutes'],
        ]);

        $this->dispatch('limits-updated');
    }

    public function with(): array
    {
        return [
            'canManage' => Auth::user()->canManageScreenTime(),
        ];
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout>
        <form wire:submit="save" class="w-full space-y-6">
            <flux:input
                wire:model="weekdayMinutes"
                label="Weekday"
                description="School-year weekdays"
                type="number"
                min="0"
                max="1440"
                :disabled="! $canManage"
            />

            <flux:input
                wire:model="weekendMinutes"
                label="Weekend"
                description="School-year weekends"
                type="number"
                min="0"
                max="1440"
                :disabled="! $canManage"
            />

            <flux:input
                wire:model="vacationMinutes"
                label="Vacation"
                description="Summer holidays, every day"
                type="number"
                min="0"
                max="1440"
                :disabled="! $canManage"
            />

            @if ($canManage)
                <div class="flex items-center gap-4">
                    <div class="flex items-center justify-end">
                        <flux:button variant="primary" type="submit" class="w-full">Save</flux:button>
                    </div>

                    <x-action-message class="me-3" on="limits-updated">
                        Saved.
                    </x-action-message>
                </div>
            @endif
        </form>
    </x-settings.layout>
</section>
