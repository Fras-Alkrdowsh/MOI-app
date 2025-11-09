<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Branch::create([
            'name' => 'قيادة الأمن الداخلي',
            'boss' => 'قيادة الأمن الداخلي',
            'trName' => 'Internal Security Command',
        ]);
    }
}

