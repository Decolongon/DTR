<?php

namespace App\Models;

use App\Models\Training;
use App\Observers\AttendanceObserver;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'training_id',
    'user_id',
    'attendance_date',
    'time_in',
    'time_out'
])]
#[ObservedBy(AttendanceObserver::class)]
class Attendance extends Model
 {
    use HasFactory;
    
    public function training():BelongsTo
    {
        return $this->belongsTo(Training::class, 'training_id');
    }
 }
