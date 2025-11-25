<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Tutor;
use Illuminate\Database\Seeder;

class TutorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tutors = [
            // Química
            ['name' => 'Dr. Carlos Mendoza', 'department' => 'Química', 'avatar' => 'https://ui-avatars.com/api/?name=Carlos+Mendoza&background=667eea&color=fff'],
            ['name' => 'Dra. Ana García', 'department' => 'Química', 'avatar' => 'https://ui-avatars.com/api/?name=Ana+Garcia&background=f093fb&color=fff'],
            
            // Álgebra
            ['name' => 'Prof. Luis Martínez', 'department' => 'Álgebra', 'avatar' => 'https://ui-avatars.com/api/?name=Luis+Martinez&background=4facfe&color=fff'],
            ['name' => 'Dra. María Rodríguez', 'department' => 'Álgebra', 'avatar' => 'https://ui-avatars.com/api/?name=Maria+Rodriguez&background=43e97b&color=fff'],
            
            // Física
            ['name' => 'Dr. Roberto Sánchez', 'department' => 'Física', 'avatar' => 'https://ui-avatars.com/api/?name=Roberto+Sanchez&background=fa709a&color=fff'],
            ['name' => 'Prof. Elena Torres', 'department' => 'Física', 'avatar' => 'https://ui-avatars.com/api/?name=Elena+Torres&background=fee140&color=000'],
            
            // Cálculo
            ['name' => 'Dr. Jorge Ramírez', 'department' => 'Cálculo', 'avatar' => 'https://ui-avatars.com/api/?name=Jorge+Ramirez&background=30cfd0&color=fff'],
            ['name' => 'Dra. Patricia López', 'department' => 'Cálculo', 'avatar' => 'https://ui-avatars.com/api/?name=Patricia+Lopez&background=a8edea&color=000'],
            
            // Programación
            ['name' => 'Ing. Miguel Hernández', 'department' => 'Programación', 'avatar' => 'https://ui-avatars.com/api/?name=Miguel+Hernandez&background=667eea&color=fff'],
            ['name' => 'Ing. Laura Castro', 'department' => 'Programación', 'avatar' => 'https://ui-avatars.com/api/?name=Laura+Castro&background=764ba2&color=fff'],
            
            // Literatura
            ['name' => 'Prof. Fernando Díaz', 'department' => 'Literatura', 'avatar' => 'https://ui-avatars.com/api/?name=Fernando+Diaz&background=f093fb&color=fff'],
            ['name' => 'Dra. Carmen Ruiz', 'department' => 'Literatura', 'avatar' => 'https://ui-avatars.com/api/?name=Carmen+Ruiz&background=4facfe&color=fff'],
        ];

        foreach ($tutors as $tutorData) {
            $department = Department::where('name', $tutorData['department'])->first();
            
            if ($department) {
                Tutor::create([
                    'name' => $tutorData['name'],
                    'avatar' => $tutorData['avatar'],
                    'department_id' => $department->id,
                ]);
            }
        }
    }
}
