<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\MoedPlan::query()->updateOrCreate(
            ['festival_name' => 'Festival 1'],
            [
                'festival_name' => 'Festival 1',
                'starts_on' => '2026-12-02',
                'candles' => 'Candles 1',
                'shul_name' => 'Shul 1',
                'meal' => 'Meal 1',
                'guests' => 'Guests 1',
                'ready' => true,
                'plan' => 'Notes for plan on record 1.'
            ]
        );
        \App\Models\MoedPlan::query()->updateOrCreate(
            ['festival_name' => 'Festival 2'],
            [
                'festival_name' => 'Festival 2',
                'starts_on' => '2026-12-03',
                'candles' => 'Candles 2',
                'shul_name' => 'Shul 2',
                'meal' => 'Meal 2',
                'guests' => 'Guests 2',
                'ready' => false,
                'plan' => 'Notes for plan on record 2.'
            ]
        );
        \App\Models\MoedPlan::query()->updateOrCreate(
            ['festival_name' => 'Festival 3'],
            [
                'festival_name' => 'Festival 3',
                'starts_on' => '2026-12-04',
                'candles' => 'Candles 3',
                'shul_name' => 'Shul 3',
                'meal' => 'Meal 3',
                'guests' => 'Guests 3',
                'ready' => true,
                'plan' => 'Notes for plan on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Moedplan Shul',
                'reach' => 'desk1@jewish-festival-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'rabbi',
                'place_name' => 'Moedplan Shul',
                'reach' => 'desk2@jewish-festival-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'gabbai',
                'place_name' => 'Moedplan Shul',
                'reach' => 'desk3@jewish-festival-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
    }
}
