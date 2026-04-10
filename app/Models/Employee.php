<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'user_id',
        'position_id',   // ✅ ADD THIS
        'manager_id',
        'employee_number',
        'salary',
        'hire_date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function manager()
    {
        return $this->belongsTo(Employee::class,'manager_id');
    }

    public function subordinates()
    {
        return $this->hasMany(Employee::class,'manager_id');
    }
}
