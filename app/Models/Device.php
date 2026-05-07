<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Device extends Model
{
    use HasFactory;

    protected $fillable = ['employee_id', 'mac_address', 'device_name'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}