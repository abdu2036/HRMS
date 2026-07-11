<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;



class Attendance extends Model
{
 protected $fillable = [
    'employee_id', 
    'employee_code', // تأكد من إضافة هذا الحقل هنا لكي يسمح لارافيل بحفظه
    'date', 
    'check_in', 
    'check_out', 
    'status', 
    'late_minutes', 
    'overtime_minutes', 
    'note',
    'lat', 
    'lng', 
    'distance_from_branch', 
    'early_out_minutes'
];

    // ربط الحضور بالموظف
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}