<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\CompanyProfile;

class BranchController extends Controller
{
    /**
     * حماية الكنترول بالكامل باستخدام مصفوفة الصلاحيات المعتمدة
     */
    public function __construct()
    {
        // حماية كافة دالات الكنترول بصلاحية إدارة الفروع الرسمية لديك
        $this->middleware('permission:manage branches');
    }

    /**
     * 1. عرض قائمة الفروع
     */
    public function index()
    {
        // جلب الفروع مع الشركة عبر الـ Eager Loading لتسريع استعلامات قاعدة البيانات
        $branches = Branch::with('company')->get();
        return view('settings.branches.index', compact('branches'));
    }

    /**
     * 2. عرض نموذج إضافة فرع جديد
     */
    public function create()
    {
        // جلب الشركة لربط الفرع الجديد بها مباشرة
        $company = CompanyProfile::first(); 
        return view('settings.branches.create', compact('company'));
    }

    /**
     * 3. حفظ الفرع الجديد في قاعدة البيانات
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'company_profile_id' => 'required|exists:company_profiles,id',
        ]);

        Branch::create($request->all());

        return redirect()->route('branches.index')
                         ->with('success', 'تم إضافة الفرع بنجاح! 🎉');
    }

    /**
     * 4. عرض تفاصيل فرع معين (اختياري)
     */
    public function show(Branch $branch)
    {
        // يترك فارغاً في حال عدم وجود واجهة مستقلة للعرض
    }

    /**
     * 5. عرض صفحة التعديل (تم تحديثها بالكامل لـ Route Model Binding)
     */
    public function edit(Branch $branch)
    {
        // لارافيل يجلب كائن الفرع تلقائياً بناءً على الـ ID الممرر في الرابط
        $company = CompanyProfile::first(); 
        
        return view('settings.branches.edit', compact('branch', 'company'));
    }

    /**
     * 6. تحديث البيانات في قاعدة البيانات
     */
    public function update(Request $request, Branch $branch)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'radius_meters' => 'nullable|integer',
        ]);

        $branch->update($data);

        return redirect()->route('branches.index')
                         ->with('success', 'تم تحديث بيانات الفرع والموقع الجغرافي بنجاح. ✨');
    }

    /**
     * 7. حذف الفرع من قاعدة البيانات
     */
    public function destroy(Branch $branch)
    {
        // حذف الفرع مباشرة دون الحاجة لاستعلام يدوّي إضافي
        $branch->delete();

        return redirect()->route('branches.index')
                         ->with('success', 'تم حذف الفرع بنجاح! 🗑️');
    }
}