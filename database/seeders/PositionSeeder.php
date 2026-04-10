<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $IT         = Department::where('name', 'Information Technology')->first();
        $HR         = Department::where('name', 'Human Resources')->first();
        $Finance    = Department::where('name', 'Finance')->first();
        $Marketing  = Department::where('name', 'Marketing')->first();
        $Sales      = Department::where('name', 'Sales')->first();
        $CS         = Department::where('name', 'Customer Support')->first();

        $positions = [
            // IT Department
            ['department' => $IT, 'name' => 'Team Leader', 'base_salary' => 45000],
            ['department' => $IT, 'name' => 'Supervisor', 'base_salary' => 50000],
            ['department' => $IT, 'name' => 'Manager', 'base_salary' => 60000],
            ['department' => $IT, 'name' => 'Developer', 'base_salary' => 40000],

            // HR Department
            ['department' => $HR, 'name' => 'Team Leader', 'base_salary' => 25000],
            ['department' => $HR, 'name' => 'Supervisor', 'base_salary' => 30000],
            ['department' => $HR, 'name' => 'Manager', 'base_salary' => 40000],
            ['department' => $HR, 'name' => 'Recruiter', 'base_salary' => 20000],

            // Finance Department
            ['department' => $Finance, 'name' => 'Team Leader', 'base_salary' => 30000],
            ['department' => $Finance, 'name' => 'Supervisor', 'base_salary' => 35000],
            ['department' => $Finance, 'name' => 'Manager', 'base_salary' => 60000],
            ['department' => $Finance, 'name' => 'Accountant', 'base_salary' => 25000],

            // Marketing Department
            ['department' => $Marketing, 'name' => 'Team Leader', 'base_salary' => 30000],
            ['department' => $Marketing, 'name' => 'Supervisor', 'base_salary' => 35000],
            ['department' => $Marketing, 'name' => 'Manager', 'base_salary' => 50000],
            ['department' => $Marketing, 'name' => 'Content Creator', 'base_salary' => 25000],

            // Sales Department
            ['department' => $Sales, 'name' => 'Team Leader', 'base_salary' => 30000],
            ['department' => $Sales, 'name' => 'Supervisor', 'base_salary' => 35000],
            ['department' => $Sales, 'name' => 'Manager', 'base_salary' => 50000],
            ['department' => $Sales, 'name' => 'Sales Executive', 'base_salary' => 22000],

            // Customer Support Department
            ['department' => $CS, 'name' => 'Team Leader', 'base_salary' => 25000],
            ['department' => $CS, 'name' => 'Supervisor', 'base_salary' => 30000],
            ['department' => $CS, 'name' => 'Manager', 'base_salary' => 45000],
            ['department' => $CS, 'name' => 'Support Agent', 'base_salary' => 20000],
        ];

        foreach ($positions as $pos) {
            Position::firstOrCreate([
                'department_id' => $pos['department']->id,
                'name' => $pos['name']
            ], [
                'base_salary' => $pos['base_salary']
            ]);
        }

        $this->command->info('Positions seeded successfully!');
    }
}
