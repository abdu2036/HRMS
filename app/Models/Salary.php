<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBranch; // 1. استدعاء الـ Trait

class Salary extends Model
{
    use HasFactory;
    use BelongsToBranch; // 2. تفعيل الـ Trait داخل الموديل

protected $fillable = [
    'employee_id',// ربط الراتب بالموظف
    'basic_salary',// الراتب الأساسي
    'allowances',// إجمالي البدلات الثابتة
    'effective_date',// تاريخ بدء العمل بهذا الراتب
];

// علاقة الراتب بالموظف
public function employee()
{
    // تأكد أنها تشير لـ Employee::class
    return $this->belongsTo(Employee::class, 'employee_id'); 
}

}
