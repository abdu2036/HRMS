<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceRawLog extends Model
{
    protected $table = 'attendance_raw_logs';
    protected $fillable = ['employee_code', 'employee_name', 'punch_time', 'device_name'];
}