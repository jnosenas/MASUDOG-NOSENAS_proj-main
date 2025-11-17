<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingProgram extends Model
{

    protected $fillable = [
        'title',
        'description', // Holds the JSON-encoded program details
        'level',
        'duration_weeks',
        'workout_counts',
        'equipment_required',
        'is_active',
        'instructor_id',
    ];


    protected $casts = [
        'description' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get the instructor that owns the training program
     */
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(UserProgress::class, 'program_id');
    }
}
