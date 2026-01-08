<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['id','department_name','description','created_at','updated_at','deleted_at'];
}
