<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'base_salary',
        'position_allowance',
        'meal_allowance'
    ];

    public $timestamps = false;
}
