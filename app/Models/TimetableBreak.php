<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimetableBreak extends Model
{
    use HasFactory;
    protected $fillable = ['timetable_id','break_after','break_duration'];
}
