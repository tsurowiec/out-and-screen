<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

/**
 * Onboards a new tracked child. Users are then created against this tenant
 * with {@see CreateUser}.
 */
class CreateTenant extends Command
{
    protected $signature = 'screen-time:tenant
        {name : The child\'s name}
        {--weekday=150 : School-year weekday allowance, in minutes}
        {--weekend=180 : School-year weekend allowance, in minutes}
        {--vacation=180 : Summer-holidays allowance, in minutes}';

    protected $description = 'Create a tenant (a tracked child) with its own screen time allowances';

    public function handle(): int
    {
        $validator = Validator::make([
            'name' => $this->argument('name'),
            'weekday_minutes' => $this->option('weekday'),
            'weekend_minutes' => $this->option('weekend'),
            'vacation_minutes' => $this->option('vacation'),
        ], [
            'name' => ['required', 'string', 'max:255'],
            'weekday_minutes' => ['required', 'integer', 'min:0', 'max:1440'],
            'weekend_minutes' => ['required', 'integer', 'min:0', 'max:1440'],
            'vacation_minutes' => ['required', 'integer', 'min:0', 'max:1440'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $tenant = Tenant::create($validator->validated());

        $this->info("Created tenant #{$tenant->id} \"{$tenant->name}\".");

        return self::SUCCESS;
    }
}
