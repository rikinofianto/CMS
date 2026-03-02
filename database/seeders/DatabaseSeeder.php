<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            \Modules\Core\Database\Seeders\DefaultSettingsSeeder::class,
        ]);
    }
}
