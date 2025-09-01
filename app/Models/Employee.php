<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;
    protected $table = "employees";
    protected $fillable = ['id','name','manager_id'];

    public function manager(){
        return $this->belongsTo(Employee::class);
    }
    
}
