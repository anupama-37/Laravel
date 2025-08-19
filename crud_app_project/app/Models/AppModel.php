<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppModel extends Model
{
    use HasFactory;
    protected $table="work_tb";
    protected $fillable=['name','age','place','phone','email','password'];
}
