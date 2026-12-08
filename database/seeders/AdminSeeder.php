<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::firstOrCreate(['email' => env('ADMIN_EMAIL', 'admin@kinotower.local')], ['name' => env('ADMIN_NAME', 'Kinotower Admin'), 'password' => env('ADMIN_PASSWORD', 'ChangeMe123!')]);
    }
}
