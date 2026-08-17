<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBranch; // 1. استدعاء الـ Trait

class TicketAllowance extends Model
{
    use HasFactory;
    use BelongsToBranch; // 2. تفعيل الـ Trait داخل الموديل
    protected $fillable = [
    'employee_id',
    'monthly_limit',
    'current_balance',
    'year',
    'month'
];
}
