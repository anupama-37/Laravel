<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ajmodel extends Model
{
    use HasFactory;
    protected $table="ajproject_tb";
    protected $fillable=['name','age','place'];
}
