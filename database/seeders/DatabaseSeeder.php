<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\{Department, Position, Employee};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
    $it = Department::firstOrCreate(['name'=>'IT'], ['code'=>'IT']);
    $hcga= Department::firstOrCreate(['name'=>'HCGA'], ['code'=>'HCGA']);


    $dev = Position::firstOrCreate(['department_id'=>$it->id,'name'=>'Programmer']);
    $sys = Position::firstOrCreate(['department_id'=>$it->id,'name'=>'System Admin']);
    $hr = Position::firstOrCreate(['department_id'=>$hcga->id,'name'=>'HR Staff']);


    Employee::firstOrCreate(['employee_code'=>'EMP001'], [
    'name'=>'Budi', 'email'=>'budi@example.com','department_id'=>$it->id,'position_id'=>$dev->id,
    'status'=>'active'
    ]);
    }
}
