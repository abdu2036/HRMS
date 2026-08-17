<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBranch; // 1. استدعاء الـ Trait

class Penalty extends Model
{
    // السماح بتعبئة الحقول (Mass Assignment)
    use BelongsToBranch; // 2. تفعيل الـ Trait داخل الموديل
   
protected $fillable = [
    'employee_id',
    'amount',
    'description',
    'date',        // تأكد من إضافة هذا
    'days_count',  // تأكد من إضافة هذا
    'type',        // تأكد من إضافة هذا
    'status',
];
    // علاقة الجزاء بالموظف
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}