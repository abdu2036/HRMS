<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * تطبيق الصلاحيات المفككة لحماية الكنترول بالكامل
     */
    public function __construct()
    {
        // 1. صلاحية استعراض الأقسام
        $this->middleware('permission:view departments')->only(['index', 'show']);

        // 2. صلاحية إضافة قسم جديد
        $this->middleware('permission:create departments')->only(['create', 'store']);

        // 3. صلاحية تعديل بيانات قسم
        $this->middleware('permission:edit departments')->only(['edit', 'update']);

        // 4. صلاحية حذف قسم من النظام
        $this->middleware('permission:delete departments')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // تحميل بيانات المدير فوراً (Eager Loading) وترتيب الأقسام
        $departments = Department::with('manager')
            ->orderByRaw('parent_id IS NOT NULL')
            ->orderBy('order', 'asc')
            ->get();

        // جلب الموظفين النشطين
        $employees = Employee::where('status', 1)->orderBy('full_name', 'asc')->get();

        return view('departments.index', compact('departments', 'employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // جلب الأقسام لتكون أقساماً أب (Parents)
        $parents = Department::whereNull('parent_id')->get();
        
        // جلب الموظفين النشطين لاختيار أحدهم كمدير للقسم
        $employees = Employee::whereIn('status', [1, 'active'])
            ->orderBy('full_name', 'asc')
            ->get();

        return view('departments.create', compact('parents', 'employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'code'      => 'required|string|unique:departments,code', 
            'parent_id' => 'nullable|exists:departments,id',         
            'order'     => 'nullable|integer',
            'description' => 'nullable|string',
            'status'    => 'required|boolean',                    
        ]);

        Department::create($validated);

        return redirect()->route('departments.index')->with('success', 'تم إضافة القسم بنجاح! 🎉');
    }

    /**
     * Display the specified resource.
     */
    public function show(Department $department)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Department $department)
    {
        // تم الاعتماد هنا على الـ Route Model Binding تلقائياً بدلاً من findOrFail اليدوية
        $parents = Department::where('id', '!=', $department->id)->get();

        $employees = Employee::whereIn('status', [1, 'active'])
            ->orderBy('full_name', 'asc')
            ->get();

        return view('departments.edit', compact('department', 'parents', 'employees'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Department $department)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'code'       => 'required|string|unique:departments,code,' . $department->id,
            'manager_id' => 'nullable|exists:employees,id', 
            'status'     => 'required|boolean',
        ]);

        // تحديث البيانات بأمان عبر كائن الموديل مباشرة
        $department->update($request->all());

        return redirect()->route('departments.index')->with('success', 'تم تحديث بيانات القسم بنجاح. ✨');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department)
    {
        $department->delete();

        return redirect()->route('departments.index')->with('success', 'تم حذف القسم بنجاح! 🗑️');
    }
}