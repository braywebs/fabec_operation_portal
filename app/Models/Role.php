<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends Model
{
    use HasFactory;

    protected $primaryKey = 'role_id';
    protected $table = 'roles';
    
    protected $fillable = [
        'role_name', 
        'description'
    ];
    
    public $timestamps = true;
    
    // Relationship with User model
    public function users()
    {
        return $this->hasMany(User::class, 'role_id', 'role_id');
    }
}