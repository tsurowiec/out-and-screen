<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Every row now has a tenant_id from the backfill, so tighten the columns to
 * NOT NULL and restore the per-tenant uniqueness on limit overrides.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable(false)->change();
        });

        Schema::table('screen_time_entries', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable(false)->change();
        });

        Schema::table('screen_time_limit_overrides', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable(false)->change();
        });

        Schema::table('screen_time_limit_overrides', function (Blueprint $table) {
            $table->unique(['tenant_id', 'date']);
        });

        Schema::table('trip_entries', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('trip_entries', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable()->change();
        });

        Schema::table('screen_time_limit_overrides', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'date']);
        });

        Schema::table('screen_time_limit_overrides', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable()->change();
        });

        Schema::table('screen_time_entries', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable()->change();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable()->change();
        });
    }
};
