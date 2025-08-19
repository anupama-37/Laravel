<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class detmodel extends Model
{
    use HasFactory;
    protected $table="details_tb";
    protected $fillable=['sid','english','maths'];
}
