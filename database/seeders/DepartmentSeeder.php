<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Information Technology',
                'description' => 'Handles software, infrastructure, and technical support.'
            ],
            [
                'name' => 'Human Resources',
                'description' => 'Manages recruitment, employee relations, and company policies.'
            ],
            [
                'name' => 'Finance',
                'description' => 'Responsible for accounting, payroll, and financial planning.'
            ],
            [
                'name' => 'Marketing',
                'description' => 'Handles advertising, branding, and promotions.'
            ],
            [
                'name' => 'Sales',
                'description' => 'Responsible for selling company products and services.'
            ],
            [
                'name' => 'Customer Support',
                'description' => 'Provides assistance to customers and handles inquiries.'
            ],
        ];

        foreach ($departments as $department) {
            Department::create($department);
        }
    }
}
