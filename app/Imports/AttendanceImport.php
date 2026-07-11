<?php

namespace App\Imports;

use App\Models\AttendanceRawLog;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Carbon\Carbon;

class AttendanceImport implements ToModel, WithStartRow
{
    // البدء من السطر الثاني أو الثالث للتأكد من المرور على البيانات
    public function startRow(): int
    {
        return 2;
    }

    public function model(array $row)
    {
        // 1. التحقق إذا كان السطر فارغاً أو يحتوي على العناوين النصية لتخطيها
        if (empty($row[0]) || $row[0] == 'Person ID' || $row[3] == 'Time') {
            return null;
        }

        try {
            // 2. تنظيف رقم الموظف من العلامة النقطية ( '4 تصبح 4 )
            $employeeCode = str_replace("'", "", $row[0]);

            // 3. التحقق من صلاحية التاريخ قبل تحويله لمنع خطأ الـ Parse
            if (!strtotime($row[3])) {
                return null; 
            }

            $punchTime = Carbon::parse($row[3]);

            // 4. حفظ أو تحديث السجل الخام في قاعدة البيانات
            return AttendanceRawLog::updateOrCreate(
                [
                    'employee_code' => $employeeCode,
                    'punch_time'    => $punchTime
                ],
                [
                    'employee_name' => $row[1] ?? null,
                    'device_name'   => $row[5] ?? null,
                ]
            );

        } catch (\Exception $e) {
            // في حال حدوث أي مشكلة غريبة في سطر معين يتخطاه ولا يوقف بقية الملف
            return null; 
        }
    }
}