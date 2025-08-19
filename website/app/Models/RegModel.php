<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegModel extends Model
{
    use HasFactory;
    protected $table="reg_tb";
    protected $fillable=['name','age','place','image'];
}
