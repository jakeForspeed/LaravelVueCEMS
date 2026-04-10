<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['name','description'];

    public function positions()
    {
        return $this->hasMany(Position::class);
    }

    public function employees()
    {
        return $this->hasManyThrough(
            Employee::class,
            Position::class,
            'department_id', // Foreign key on positions table
            'position_id',   // Foreign key on employees table
            'id',            // Local key on departments table
            'id'             // Local key on positions table
        );
    }
}
