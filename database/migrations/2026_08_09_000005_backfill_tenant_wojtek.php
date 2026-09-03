<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Moves the app's hardcoded limits (weekday 150 / weekend 180 / vacation 180,
 * from the old config/screen-time.php) into a real tenant row, and assigns
 * every existing user and every existing row of screen-time/trip data to it —
 * this app has only ever tracked one child, Wojtek.
 */
return new class extends Migration
{
    public function up(): void
    {
        $tenantId = DB::table('tenants')->insertGetId([
            'name' => 'Wojtek',
            'weekday_minutes' => 150,
            'weekend_minutes' => 180,
            'vacation_minutes' => 180,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('users')->update(['tenant_id' => $tenantId]);
        DB::table('screen_time_entries')->update(['tenant_id' => $tenantId]);
        DB::table('screen_time_limit_overrides')->update(['tenant_id' => $tenantId]);
        DB::table('trip_entries')->update(['tenant_id' => $tenantId]);
    }

    public function down(): void
    {
        DB::table('users')->update(['tenant_id' => null]);
        DB::table('screen_time_entries')->update(['tenant_id' => null]);
        DB::table('screen_time_limit_overrides')->update(['tenant_id' => null]);
        DB::table('trip_entries')->update(['tenant_id' => null]);

        DB::table('tenants')->where('name', 'Wojtek')->delete();
    }
};
