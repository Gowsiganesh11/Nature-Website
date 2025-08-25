<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserClassTimetableData extends Model
{
    use HasFactory;

            protected $fillable = ['timetable_id','day','period_number','subject','teacher_name'];
}
