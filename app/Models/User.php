<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'student_id',
        'course',
        'year_level',
        'role',
        'required_hours',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function serviceRecords()
    {
        return $this->hasMany(ServiceRecord::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function verifiedRecords()
    {
        return $this->hasMany(ServiceRecord::class, 'verified_by');
    }

    // Accessors
    public function getVerifiedHoursAttribute()
    {
        return $this->serviceRecords()
            ->where('status', 'verified')
            ->sum('hours_rendered');
    }

    public function getPendingHoursAttribute()
    {
        return $this->serviceRecords()
            ->where('status', 'pending')
            ->sum('hours_rendered');
    }

    public function getTotalHoursAttribute()
    {
        return $this->serviceRecords()->sum('hours_rendered');
    }

    public function getProgressPercentageAttribute()
    {
        if ($this->required_hours == 0) return 100;
        return min(100, round(($this->verified_hours / $this->required_hours) * 100, 1));
    }

    public function getIsClearedAttribute()
    {
        return $this->verified_hours >= $this->required_hours;
    }

    public function getUnreadNotificationsCountAttribute()
    {
        return $this->notifications()->where('is_read', false)->count();
    }

    // Scopes
    public function scopeStudents($query)
    {
        return $query->where('role', 'student');
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeCleared($query)
    {
        return $query->students()->get()->filter(fn($user) => $user->is_cleared);
    }

    // Helper Methods
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isStudent()
    {
        return $this->role === 'student';
    }
}
