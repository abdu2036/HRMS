<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBranch; // 1. استدعاء الـ Trait
class FinancialTransaction extends Model
{
    use HasFactory;
    use BelongsToBranch; // 2. تفعيل الـ Trait داخل الموديل
    protected $fillable = [
        'employee_id',
        'type',
        'amount',
        'description',
        'transaction_date',
        'custody_id'
    ];

    // علاقة مع الموظف
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}