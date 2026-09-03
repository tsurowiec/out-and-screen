<?php

namespace Tests\Feature\Settings;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Tests\TestCase;

class ScreenTimeSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/settings/screen-time')
            ->assertOk()
            ->assertSee("Screentime for {$user->tenant->name}")
            ->assertSee('Screen time');
    }

    public function test_the_form_is_pre_filled_with_the_tenants_current_limits(): void
    {
        $user = User::factory()->create();
        $user->tenant->update(['weekday_minutes' => 100, 'weekend_minutes' => 200, 'vacation_minutes' => 240]);

        Volt::actingAs($user)
            ->test('settings.screen-time')
            ->assertSet('weekdayMinutes', 100)
            ->assertSet('weekendMinutes', 200)
            ->assertSet('vacationMinutes', 240);
    }

    public function test_a_parent_can_change_the_tenants_limits(): void
    {
        $user = User::factory()->create();

        Volt::actingAs($user)
            ->test('settings.screen-time')
            ->set('weekdayMinutes', 90)
            ->set('weekendMinutes', 150)
            ->set('vacationMinutes', 210)
            ->call('save')
            ->assertHasNoErrors();

        $tenant = $user->tenant->fresh();

        $this->assertSame(90, $tenant->weekday_minutes);
        $this->assertSame(150, $tenant->weekend_minutes);
        $this->assertSame(210, $tenant->vacation_minutes);
    }

    public function test_the_limits_must_be_sane_minute_values(): void
    {
        $user = User::factory()->create();

        Volt::actingAs($user)
            ->test('settings.screen-time')
            ->set('weekdayMinutes', -5)
            ->set('weekendMinutes', 2000)
            ->call('save')
            ->assertHasErrors(['weekdayMinutes', 'weekendMinutes']);

        $this->assertSame(150, $user->tenant->fresh()->weekday_minutes);
    }

    public function test_the_child_cannot_change_the_limits(): void
    {
        $child = User::factory()->child()->create();

        Volt::actingAs($child)
            ->test('settings.screen-time')
            ->set('weekdayMinutes', 90)
            ->call('save')
            ->assertForbidden();

        $this->assertSame(150, $child->tenant->fresh()->weekday_minutes);
    }

    public function test_the_child_does_not_see_a_save_button(): void
    {
        $child = User::factory()->child()->create();

        $this->actingAs($child)
            ->get('/settings/screen-time')
            ->assertOk()
            ->assertDontSee('Save');
    }

    public function test_a_change_only_affects_the_tenant_it_was_made_for(): void
    {
        $user = User::factory()->create();
        $otherTenant = Tenant::factory()->create(['weekday_minutes' => 150]);

        Volt::actingAs($user)
            ->test('settings.screen-time')
            ->set('weekdayMinutes', 45)
            ->call('save');

        $this->assertSame(45, $user->tenant->fresh()->weekday_minutes);
        $this->assertSame(150, $otherTenant->fresh()->weekday_minutes);
    }
}
