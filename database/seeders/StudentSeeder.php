<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['name' => 'Lucía', 'surname' => 'García', 'email' => 'lucia@test.com', 'phone' => '611000001', 'date_of_birth' => '2001-03-12'],
            ['name' => 'Pedro', 'surname' => 'Martínez', 'email' => 'pedro@test.com', 'phone' => '611000002', 'date_of_birth' => '1999-07-25'],
            ['name' => 'Carmen', 'surname' => 'Ruiz', 'email' => 'carmen@test.com', 'phone' => null, 'date_of_birth' => '2003-11-02'],
            ['name' => 'Javier', 'surname' => 'López', 'email' => 'javier@test.com', 'phone' => '611000004', 'date_of_birth' => '2000-01-18'],
            ['name' => 'Sara', 'surname' => 'Fernández', 'email' => 'sara@test.com', 'phone' => '611000005', 'date_of_birth' => '2002-05-30'],
        ];

        foreach ($students as $student) {
            Student::firstOrCreate(['email' => $student['email']], $student);
        }
    }
}