<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Overrides were unique per date across the whole app; that now needs to be
 * per tenant instead. The old constraint is dropped here and the new one is
 * added once tenant_id is backfilled and required (see
 * make_tenant_id_required), to avoid a transient state where every row's
 * tenant_id is still null and would violate a unique(tenant_id, date).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('screen_time_limit_overrides', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });

        Schema::table('screen_time_limit_overrides', function (Blueprint $table) {
            $table->dropUnique(['date']);
        });
    }

    public function down(): void
    {
        Schema::table('screen_time_limit_overrides', function (Blueprint $table) {
            $table->unique('date');
            $table->dropForeign(['tenant_id']);
            $table->dropColumn('tenant_id');
        });
    }
};
