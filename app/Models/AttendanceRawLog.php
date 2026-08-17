<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBranch; // 1. استدعاء الـ Trait

class AttendanceRawLog extends Model
{
    use BelongsToBranch; // 2. تفعيل الـ Trait داخل الموديل
    protected $table = 'attendance_raw_logs';
    protected $fillable = ['employee_code', 'employee_name', 'punch_time', 'device_name'];
}