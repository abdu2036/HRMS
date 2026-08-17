<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // تأكد من استيراد هذه
use App\Traits\BelongsToBranch; // 1. استدعاء الـ Trait

class Reward extends Model {
    
use BelongsToBranch; // 2. تفعيل الـ Trait داخل الموديل
    protected $fillable = ['employee_id', 'date', 'type', 'days_count', 'description', 'amount'];

    // --- أضف هذه الدالة هنا ---
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}