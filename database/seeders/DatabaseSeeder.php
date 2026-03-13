<?php

namespace Database\Seeders;

use App\Enums\UnitStatus;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('test123')
        ]);

        Unit::query()->create([
            'unit_code' => 'A-101',
            'name' => 'Kamar Standar A',
            'price' => 500000,
            'status' => UnitStatus::AVAILABLE
        ]);

        Unit::query()->create([
            'unit_code' => 'A-102',
            'name' => 'Kamar Standar B',
            'price' => 500000,
            'status' => UnitStatus::AVAILABLE
        ]);
        
        Unit::query()->create([
            'unit_code' => 'B-201',
            'name' => 'Kamar VIP',
            'price' => 1000000,
            'status' => UnitStatus::AVAILABLE
        ]);
    }
}
