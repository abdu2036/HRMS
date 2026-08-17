<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBranch; // 1. استدعاء الـ Trait

class TicketTransaction extends Model
{
    use HasFactory;
    use BelongsToBranch; // 2. تفعيل الـ Trait داخل الموديل
    protected $fillable = [
    'employee_id',
    'amount_spent',
    'reference_code',
    'spent_at',
    'notes'
];

public function employee()
{
    return $this->belongsTo(Employee::class);
}
}
