<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Schema;

class BranchScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        // التحقق من تسجيل دخول المستخدم
        if (auth()->check()) {
            $user = auth()->user();

            // تطبيق العزل فقط إذا لم يكن المستخدم Super Admin (مدير عام للمنظومة)
            $isSuperAdmin = method_exists($user, 'hasRole') && $user->hasRole('super-admin');

            if (!$isSuperAdmin) {
                // جلب رقم الفرع الخاص بالموظف المرتبط بالحساب الحالي
                $userBranchId = $user->employee->branch_id ?? null;

                if ($userBranchId) {
                    $table = $model->getTable();

                    // 1. إذا كان الجدول يحتوي على حقل branch_id مباشرة (مثل جدول الموظفين)
                    if (Schema::hasColumn($table, 'branch_id')) {
                        $builder->where($table . '.branch_id', $userBranchId);
                    } 
                 // 2. إذا كان الجدول يرتبط بالموظف فقط عبر employee_id وتوجد علاقة employee معرفة برمجياً
elseif (Schema::hasColumn($table, 'employee_id') && method_exists($model, 'employee')) {
    $builder->whereHas('employee', function ($q) use ($userBranchId) {
        $q->where('branch_id', $userBranchId);
    });
}
                }
            }
        }
    }
}