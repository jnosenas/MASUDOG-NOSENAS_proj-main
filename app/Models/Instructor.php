<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instructor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bio',
        'experience_years',
        'specializations',
        'certification',
        'profile_image',
        'available_days',
        'available_start_time',
        'available_end_time',
        'hourly_rate',
        'is_available',
        'achievements',
        'contact_info',
    ];

    protected $casts = [
        'specializations' => 'array',
        'available_days' => 'array',
        'available_start_time' => 'datetime:H:i',
        'available_end_time' => 'datetime:H:i',
        'hourly_rate' => 'decimal:2',
        'is_available' => 'boolean',
    ];

    /**
     * Relationships
     */

    // Belongs to user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Has many training programs
    public function trainingPrograms(): HasMany
    {
        return $this->hasMany(TrainingProgram::class, 'instructor_id');
    }

    /**
     * Helper methods
     */

    public function getFullName(): string
    {
        return $this->user->name;
    }

    public function getSpecializationString(): string
    {
        return is_array($this->specializations) 
            ? implode(', ', $this->specializations) 
            : '';
    }

    public function getAvailableDaysString(): string
    {
        return is_array($this->available_days) 
            ? implode(', ', $this->available_days) 
            : '';
    }

    public function getAvailableTimeString(): string
    {
        if ($this->available_start_time && $this->available_end_time) {
            return $this->available_start_time->format('H:i') . ' - ' . $this->available_end_time->format('H:i');
        }
        return 'Not specified';
    }

    public function getFormattedHourlyRate(): string
    {
        return $this->hourly_rate ? '₱' . number_format($this->hourly_rate, 2) : 'Not set';
    }

    /**
     * Scope methods
     */

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    public function scopeSpecializesIn($query, $specialization)
    {
        return $query->whereJsonContains('specializations', $specialization);
    }

    public function scopeAvailableOnDay($query, $day)
    {
        return $query->whereJsonContains('available_days', $day);
    }

    public function scopeActive($query)
    {
        return $query->whereHas('user', function ($q) {
            $q->where('is_active', true);
        });
    }
}