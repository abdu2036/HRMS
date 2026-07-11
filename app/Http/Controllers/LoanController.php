<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Employee;
use App\Models\FinancialTransaction;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    /**
     * عرض قائمة السلف
     */
    public function index()
    {
        // جلب السلف مع بيانات الموظف (Eager Loading) وترتيبها بحيث يظهر المعلق أولاً
        $loans = Loan::with('employee')
            ->orderByRaw("CASE WHEN status = 'pending' THEN 1 ELSE 2 END")
            ->latest()
            ->get();
        
        // جلب جميع الموظفين لخيارات الإضافة من لوحة التحكم
        $employees = Employee::all(); 
        
        // حساب إجمالي المبالغ المتبقية للسلف النشطة
        $totalPendingLoans = Loan::where('status', 'active')->sum('remaining_amount');

        return view('admin.loans.index', compact('loans', 'employees', 'totalPendingLoans'));
    }

    /**
     * تخزين طلب سلفة جديد (من الويب أو تطبيق الهاتف)
     */
    public function store(Request $request)
    {
        // 1. بناء قواعد التحقق ديناميكياً
        $rules = [
            'amount'      => 'required|numeric|min:1',
            'installment' => 'required|numeric|min:1|max:'.$request->amount,
            'reason'      => 'nullable|string|max:500',
        ];

        // إذا كان الطلب قادم من المتصفح (لوحة الإدارة)، فإن معرف الموظف مطلوب
        if (!$request->wantsJson()) {
            $rules['employee_id'] = 'required|exists:employees,id';
        }

        $request->validate($rules);

        try {
            // 2. تحديد معرف الموظف بناءً على المنصة
            $employeeId = $request->wantsJson() 
                ? (auth()->user()->employee ? auth()->user()->employee->id : null)
                : $request->employee_id;

            if (!$employeeId) {
                if ($request->wantsJson()) {
                    return response()->json(['message' => 'بيانات الموظف غير موجودة في النظام!'], 404);
                }
                return redirect()->back()->with('error', 'بيانات الموظف غير موجودة في النظام!');
            }

            // فحص إضافي: منع الموظف من رفع طلب جديد إذا كان لديه طلب آخر "قيد الانتظار"
            $hasPending = Loan::where('employee_id', $employeeId)->where('status', 'pending')->exists();
            if ($hasPending) {
                if ($request->wantsJson()) {
                    return response()->json(['message' => 'لديك طلب سلفة قيد الانتظار بالفعل! ⚠️'], 422);
                }
                return redirect()->back()->with('error', 'هذا الموظف لديه طلب سلفة قيد الانتظار بالفعل!');
            }

            // 3. إنشاء السلفة
            $loan = Loan::create([
                'employee_id'      => $employeeId,
                'amount'           => $request->amount,
                'installment'      => $request->installment,
                'remaining_amount' => $request->amount,
                'reason'           => $request->reason,
                'start_date'       => now()->addMonth()->startOfMonth(),
                'status'           => 'pending',
            ]);

            // 4. الرد بناءً على نوع المنصة
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'تم إرسال طلب السلفة بنجاح ✅',
                    'data' => $loan
                ], 201);
            }

            return redirect()->back()->with('success', 'تم تسجيل طلب السلفة بنجاح ✅');

        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'حدث خطأ في السيرفر: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'حدث خطأ أثناء الحفظ، يرجى المحاولة لاحقاً.');
        }
    }

    /**
     * الموافقة والترحيل المالي المباشر
     */
    public function approve(Request $request, $id)
    {
        $loan = Loan::findOrFail($id);

        if ($loan->status !== 'pending') {
            return redirect()->back()->with('error', 'هذه السلفة تم اتخاذ قرار بشأنها مسبقاً!');
        }

        try {
            DB::transaction(function () use ($loan, $request) {
                
                // 1. تحديث حالة السلفة لنشطة
                $loan->update([
                    'status'      => 'active',
                    'admin_reply' => $request->admin_reply,
                    'start_date'  => now(), 
                ]);

                // 2. الترحيل المباشر للحاوية المالية الموحدة
                FinancialTransaction::create([
                    'employee_id'      => $loan->employee_id,
                    'type'             => 'advance', 
                    'amount'           => $loan->amount,
                    'description'      => "سلفة معتمدة رقم: " . $loan->id . " - " . ($loan->reason ?? 'بدون وصف'),
                    'transaction_date' => now(),
                ]);
            });

            return redirect()->back()->with('success', 'تمت الموافقة والترحيل المالي للسجل الموحد بنجاح ✅');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'خطأ أثناء الترحيل المالي: ' . $e->getMessage());
        }
    }

    /**
     * رفض طلب السلفة
     */
    public function reject(Request $request, $id)
    {
        $loan = Loan::findOrFail($id);
        
        if ($loan->status !== 'pending') {
            return redirect()->back()->with('error', 'لا يمكن رفض سلفة غير معلقة!');
        }

        $loan->update([
            'status'      => 'rejected',
            'admin_reply' => $request->admin_reply,
        ]);

        return redirect()->back()->with('info', 'تم رفض طلب السلفة بنجاح.');
    }

    /**
     * تحديث بيانات السلفة (قبل التنشيط أو الصرف المحاسبي)
     */
    public function update(Request $request, string $id)
    {
        $loan = Loan::findOrFail($id);
        
        $request->validate([
            'amount'      => 'required|numeric|min:1',
            'installment' => 'required|numeric|min:1|max:'.$request->amount,
            'start_date'  => 'required|date',
        ]);

        // الحفاظ على الأمان المحاسبي: إذا تم تعديل المبلغ المالي الأساسي، نحسب المتبقي بناءً على ما سُدد فعلاً
        $alreadyPaid = $loan->amount - $loan->remaining_amount;
        $newRemaining = ($loan->status == 'paid') ? 0 : max(0, $request->amount - $alreadyPaid);

        $loan->update([
            'amount'           => $request->amount,
            'installment'      => $request->installment,
            'start_date'       => $request->start_date,
            'remaining_amount' => $newRemaining,
        ]);

        return redirect()->route('admin.loans.index')->with('success', 'تم تحديث بيانات السلفة بنجاح 💙');
    }

    /**
     * حذف السلفة نهائياً
     */
    public function destroy(string $id)
    {
        $loan = Loan::findOrFail($id);
        
        // منع الحذف لسلامة القيود المحاسبية في السجل المالي العام
        if (in_array($loan->status, ['active', 'paid'])) {
            return redirect()->back()->with('error', 'لا يمكن حذف سلفة نشطة أو مسددة لسلامة القيود المالية، يرجى تسويتها أولاً.');
        }

        $loan->delete();
        return redirect()->route('admin.loans.index')->with('success', 'تم حذف السلفة بنجاح');
    }

    /**
     * جلب سلف الموظف الحالي (لتطبيق الهاتف أو حساب الموظف)
     */
    public function myLoans()
    {
        $employee = auth()->user()->employee;
        
        if (!$employee) {
            return response()->json(['message' => 'الحساب الحالي غير مرتبط بملف موظف.'], 404);
        }

        $loans = Loan::where('employee_id', $employee->id)->latest()->get();
        
        // إضافة حقول مترجمة لتسهيل القراءة المباشرة داخل تطبيق الـ React Native
        $loans->transform(function($loan) {
            $loan->status_ar = match($loan->status) {
                'pending'  => 'انتظار',
                'active'   => 'نشطة',
                'paid'     => 'مسددة',
                'rejected' => 'مرفوض',
                default    => $loan->status
            };
            return $loan;
        });

        return response()->json($loans);
    }
}