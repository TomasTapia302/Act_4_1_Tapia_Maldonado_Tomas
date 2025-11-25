<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            'Química',
            'Álgebra',
            'Física',
            'Cálculo',
            'Programación',
            'Literatura',
            'Historia',
            'Inglés'
        ];

        foreach ($departments as $department) {
            Department::create(['name' => $department]);
        }
    }
}
