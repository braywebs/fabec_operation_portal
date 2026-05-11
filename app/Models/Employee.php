<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class Employee extends Model
{
    use HasFactory;

    protected $primaryKey = 'employee_id';
    protected $table = 'employees';
    
    protected $fillable = [
        'department_name',
        'fullname',
        'email',
        'phone',
        'gender',
        'position',
        'salary',
        'dob',
        'joined_date'
    ];
    
    protected $casts = [
        'dob' => 'date',
        'joined_date' => 'date',
        'salary' => 'decimal:2'
    ];
}