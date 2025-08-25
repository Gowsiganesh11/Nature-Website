<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    use HasFactory;
    protected $table = 'user_class_timetable';
       protected $fillable = [
        'class_name',
        'no_of_days',
        'start_time',
        'no_of_periods',
        'duration_minutes',
        'no_of_breaks',
        'created_by',
    ];
}