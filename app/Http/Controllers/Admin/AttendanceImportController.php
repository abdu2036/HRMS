<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Imports\AttendanceImport;
use App\Models\AttendanceRawLog;
use App\Models\Attendance;
use App\Models\Employee;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceImportController extends Controller
{
    
    // عرض صفحة رفع ملف البصمة
    public function index()
    {
        return view('admin.attendances.import');
    }

    // استقبال ملف الإكسيل ورفعه
    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            DB::beginTransaction();

            // 1. رفع وحفظ البيانات في جدول الحركات الخام (Raw Logs)
            Excel::import(new AttendanceImport, $request->file('excel_file'));

            // 2. استدعاء خوارزمية المعالجة فوراً بعد الرفع لقراءة الحركات
            $this->processRawLogs();

            DB::commit();
            return redirect()->back()->with('success', 'تم رفع ملف البصمة ومعالجته بنجاح لاستخراج الحضور والانصراف!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'حدث خطأ أثناء الرفع والمعالجة: ' . $e->getMessage());
        }
    }

    // خوارزمية المعالجة واستخراج أول/آخر بصمة
   private function processRawLogs()
{
    // 1. جلب الحركات الخام وتجميعها برمز الموظف والتاريخ
    $rawLogs = AttendanceRawLog::orderBy('punch_time')->get()->groupBy(function($log) {
        return $log->employee_code . '_' . Carbon::parse($log->punch_time)->format('Y-m-d');
    });

    foreach ($rawLogs as $key => $logs) {
        $firstLog = $logs->first(); 
        $lastLog  = $logs->last();  

        $punchCode = trim($firstLog->employee_code); 
        $date = Carbon::parse($firstLog->punch_time)->format('Y-m-d');

        // 2. البحث عن الموظف من خلال حقل كود البصمة (fingerprint_code) المسجل في المنظومة
        $employee = Employee::where('fingerprint_code', $punchCode)
            ->orWhere('fingerprint_code', (int)$punchCode) 
            ->first();

        // إذا لم نجد موظفاً يحمل هذا الكود، نتخطى السجل
        if (!$employee) {
            continue; 
        }

        $checkIn = Carbon::parse($firstLog->punch_time)->format('H:i:s');
        $checkOut = ($logs->count() > 1) ? Carbon::parse($lastLog->punch_time)->format('H:i:s') : null;

        // 3. حساب ساعات العمل
        $workHours = 0;
        if ($checkOut) {
            $start = Carbon::parse($firstLog->punch_time);
            $end = Carbon::parse($lastLog->punch_time);
            $workHours = $end->diffInMinutes($start) / 60;
        }

        // 4. حفظ البيانات في الحقول لضمان ظهورها في الواجهة فوراً
        Attendance::updateOrCreate(
            [
                'employee_id'   => $employee->id,
                'date'          => $date
            ],
            [
                'employee_code' => $employee->employee_code,
                'check_in'      => $checkIn,
                'check_out'     => $checkOut,
                'signin_time'   => $checkIn,  
                'signout_time'  => $checkOut, 
                'status'        => 'حاضر'
            ]
        );
    }

    // 5. التنظيف الآمن المتوافق مع الـ DB Transaction
    AttendanceRawLog::query()->delete();
}
}