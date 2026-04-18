<?php

namespace App\Models;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'training_name',
    'slug',
    'training_description',
    'start_date',
    'end_date',
    'required_hours',
    'completed_hours',
    'remaining_hours',
    'created_by'
])]
class Training extends Model
{
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'training_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
