<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'password', 'role'];

    public function devices()
    {
        return $this->hasMany(Device::class);
    }

    public function sessions()
    {
        return $this->hasMany(Session::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function monthlyAttendance()
    {
        return $this->hasOne(MonthlyAttendance::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}