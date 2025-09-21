<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory, SoftDeletes;


    protected $fillable = [
    'employee_code','name','gender','date_of_birth','email','phone',
    'department_id','position_id','hire_date','status','address'
    ];


    protected $casts = [
    'date_of_birth' => 'date',
    'hire_date' => 'date',
    ];


    public function department(){
    return $this->belongsTo(Department::class);
    }
    public function position(){
    return $this->belongsTo(Position::class);
    }
}
