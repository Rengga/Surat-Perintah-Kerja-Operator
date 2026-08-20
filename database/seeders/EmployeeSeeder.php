<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        Employee::insert([[
            'entry_date' => now(),
            'nama' => 'Andi',
            'rank' => 'Operator',
            'gender' => 'L',
        ], [
            'entry_date' => now(),
            'nama' => 'Budi',
            'rank' => 'Operator',
            'gender' => 'L',
        ], [
            'entry_date' => now(),
            'nama' => 'Citra',
            'rank' => 'Operator',
            'gender' => 'P',
        ]]);
    }
}
