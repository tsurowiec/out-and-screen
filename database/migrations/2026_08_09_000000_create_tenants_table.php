<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A tenant is one tracked child. Everyone who logs in belongs to exactly one
 * tenant and sees only that tenant's data; the limits below are the tenant's
 * own allowance schedule, replacing what used to be one hardcoded config for
 * the whole app.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedSmallInteger('weekday_minutes');
            $table->unsignedSmallInteger('weekend_minutes');
            $table->unsignedSmallInteger('vacation_minutes');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
