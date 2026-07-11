<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    ProfileController, RoleController, UserController, BranchController,
    CompanyProfileController, DepartmentController, JobTitleController,
    ShiftController, EmployeeController, AttendanceController, EmployeeDashboardController,
    AttendanceDeviceController,
    LeaveController,
    PenaltyController, 
    SalaryController,
    LoanController,
    CustodyController,
    FinancialTransactionController,
    PayrollController,
    PayrollReportController,
    TicketTransactionController,
};
use App\Http\Controllers\CorrespondenceController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\Admin\AttendanceImportController;

// ==========================================
// 1. المسارات العامة والملف الشخصي
// ==========================================
Route::get('/', fn() => redirect()->route('login'));

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==========================================
// 2. مسارات الإدارة العليا (super-admin فقط)
// ==========================================
Route::middleware(['auth', 'role:super-admin'])->group(function () {
    Route::resource('company-profile', CompanyProfileController::class);
    Route::resource('branches', BranchController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
});

// ==========================================
// 3. مجموعة الموارد البشرية والهيكل الإداري (تم فك قيد manage الشامل)
// ==========================================
Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    // الأقسام والوظائف والورديات والموظفين (تُحمى تفصيلياً داخل الـ Controllers الخاصة بها)
    Route::resource('departments', DepartmentController::class);
    Route::resource('job-titles', JobTitleController::class);
    Route::resource('shifts', ShiftController::class);
    Route::resource('employees', EmployeeController::class);
    
    // إنشاء حساب للموظف (مؤمن بصلاحية دقيقة ومحددة)
    Route::get('/employees/{id}/create-account', [EmployeeController::class, 'createAccount'])
        ->name('employees.createAccount')
        ->middleware('permission:create employee account');
    
    
        // تقارير الحضور للمدير (مؤمنة بصلاحية دقيقة)
        Route::middleware(['auth',])->group(function () {
    Route::get('/attendances-report', [AttendanceController::class, 'adminIndex'])
        ->name('admin.attendances.index');
        });
        
});

// ==========================================
// 4. مجموعة مسارات الموظف الموحدة والطلبات (is_employee)
// ==========================================
Route::middleware(['auth',])->group(function () { 
    Route::get('/employee/dashboard', [EmployeeDashboardController::class, 'index'])->name('employee.dashboard');
    Route::get('/my-attendance', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::post('/attendances/store', [AttendanceController::class, 'store'])->name('attendances.store');
    Route::put('/attendances/update/{id}', [AttendanceController::class, 'update'])->name('attendances.update');
    Route::post('/employee/profile/update', [EmployeeDashboardController::class, 'updateProfile'])->name('employee.profile.update');
    
    // الموظف يرسل طلب تذكرة أو يقدم طلب إجازة
    Route::post('/leaves/store', [LeaveController::class, 'store'])->name('leaves.store');
    Route::post('/employee/tickets/request', [TicketTransactionController::class, 'storeRequest'])->name('tickets.request');
});

// ==========================================
// 5. مسارات الحضور، التقارير المالية والملخص الشهري
// ==========================================
Route::middleware(['auth', ])->group(function () {
    Route::get('/admin/attendances/monthly-summary', [AttendanceController::class, 'monthlySummary'])
         ->name('admin.attendances.monthly_summary');
});

// مسار تصدير الحضور المالي إلى إكسيل
Route::middleware(['auth', ])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/attendances/export', [AttendanceController::class, 'exportExcel'])->name('attendances.export');
});

// جهاز البصمة ومزامنته
Route::get('/device/test', [AttendanceDeviceController::class, 'testConnection']);
Route::get('/attendances/sync', [AttendanceDeviceController::class, 'syncAttendance'])
     ->name('admin.attendances.sync')
     ->middleware(['auth', ]);

// ==========================================
// 6. مجموعة إدارة الإجازات والتقويم للإدارة
// ==========================================
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/leaves', [LeaveController::class, 'index'])
         ->name('admin.leaves.index');
         

    Route::post('/leaves/update-status/{id}', [LeaveController::class, 'updateStatus'])
         ->name('leaves.updateStatus')
         ->middleware('permission:approve reject leaves');

    Route::get('/leaves/calendar', function() {
        return view('admin.leaves.calendar');
    })->name('admin.leaves.calendar')->middleware('permission:view leaves calendar');

    Route::get('/leaves/events', [LeaveController::class, 'getEvents'])
         ->name('admin.leaves.events')
         ->middleware('permission:view leaves calendar');
});

// طباعة بطاقة الموظف
Route::get('/admin/employees/{id}/id-card', [EmployeeController::class, 'idCard'])
     ->name('admin.employees.id_card')
     ->middleware(['auth', 'permission:print employees cards']);

// ==========================================
// 7. الأقسام التشغيلية والمالية (مفككة لتعمل تفصيلياً عبر الـ Controller)
// ==========================================

// أ. المكافآت المالية للموظفين
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/rewards', [RewardController::class, 'index'])->name('rewards.index');
    Route::get('/rewards/create', [RewardController::class, 'create'])->name('rewards.create');
    Route::post('/rewards/store', [RewardController::class, 'store'])->name('rewards.store');
    Route::get('/rewards/{reward}/edit', [RewardController::class, 'edit'])->name('rewards.edit');
    Route::put('/rewards/{reward}/update', [RewardController::class, 'update'])->name('rewards.update'); 
    Route::delete('/rewards/{reward}', [RewardController::class, 'destroy'])->name('rewards.destroy');
});

// ب. العقوبات والجزاءات المالية
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('penalties', PenaltyController::class);
});

// ج. الرواتب والأجور الأساسية 
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('salaries', SalaryController::class);
    
    Route::post('salaries/approve/{id}', [SalaryController::class, 'approvePayment'])
         ->name('salaries.approve')
         ->middleware('permission:approve salary payment'); // الصلاحية الدقيقة المعتمدة في الـ Seeder الجديد
});

// د. السلف والقروض
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('loans', LoanController::class);
    
    Route::post('/loans/{id}/approve', [LoanController::class, 'approve'])->name('loans.approve')->middleware('permission:approve reject loans');
    Route::post('/loans/{id}/reject', [LoanController::class, 'reject'])->name('loans.reject')->middleware('permission:approve reject loans');
});

// هـ. العهد والأصول لموظفي المنشأة
Route::middleware(['auth'])->prefix('admin/custodies')->name('admin.custodies.')->group(function () {
    Route::get('/', [CustodyController::class, 'index'])->name('index');
    Route::get('/create', [CustodyController::class, 'create'])->name('create');
    Route::post('/', [CustodyController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [CustodyController::class, 'edit'])->name('edit');
    Route::put('/{id}/update', [CustodyController::class, 'update'])->name('update');
    Route::delete('/{id}', [CustodyController::class, 'destroy'])->name('destroy');
    
    Route::put('/{id}/update-status', [CustodyController::class, 'updateStatus'])->name('updateStatus')->middleware('permission:update custody status');
    Route::get('/{id}/print', [CustodyController::class, 'printReceipt'])->name('print')->middleware('permission:print custody receipt');
});

Route::middleware(['auth', 'permission:toggle custody status'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('/custodies/toggle-status/{id}', [CustodyController::class, 'toggleStatus'])->name('custodies.toggleStatus');
});

// ==========================================
// 8. مسيرات الرواتب، الصرف، والتقارير المالية (Payroll)
// ==========================================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index')->middleware('permission:view payroll index');
    Route::post('/payroll/process', [PayrollController::class, 'process'])->name('payroll.process')->middleware('permission:approve salaries payment');
    Route::get('/payroll/receipt/{id}', [PayrollController::class, 'showReceipt'])->name('payroll.receipt')->middleware('permission:print payroll receipt');
    Route::get('/payroll-reports/print', [PayrollReportController::class, 'print'])->name('payroll.reports.print')->middleware('permission:view payroll reports');
});

// تقارير كشوفات المرتبات النهائية وحفظ الأرشيف
Route::middleware(['auth', 'permission:view payroll reports'])->prefix('admin/payroll-reports')->name('admin.payroll.reports.')->group(function () {
    Route::get('/', [PayrollReportController::class, 'index'])->name('index');
    Route::post('/store', [PayrollReportController::class, 'store'])->name('store')->middleware('permission:store payroll reports');
    Route::get('/{id}', [PayrollReportController::class, 'show'])->name('show');
    Route::get('/receipt/{id}', [PayrollReportController::class, 'showReceipt'])->name('showReceipt');
});

// سجل الحركات المالية العامة لـ (الحاوية المالية)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('financial-transactions', [FinancialTransactionController::class, 'index'])->name('financial.index')->middleware('permission:view financial transactions');
    Route::delete('financial-transactions/{id}', [FinancialTransactionController::class, 'destroy'])->name('financial.destroy')->middleware('permission:delete financial transactions');
});

// ==========================================
// 9. المراسلات الإدارية، التذاكر، والإشعارات
// ==========================================

// المراسلات الإدارية (تم فك المجموعة لتخضع للصلاحيات التفصيلية بالـ Controller)
Route::middleware(['auth'])->prefix('admin/correspondence')->name('correspondence.')->group(function () {
    Route::get('/', [CorrespondenceController::class, 'index'])->name('index');
    Route::get('/create', [CorrespondenceController::class, 'create'])->name('create');
    Route::post('/store', [CorrespondenceController::class, 'store'])->name('store');
    Route::get('/{id}', [CorrespondenceController::class, 'show'])->name('show');
    Route::get('/{id}/print', [CorrespondenceController::class, 'print'])->name('print');
});

// معالجة التذاكر من قبل الإدارة
Route::post('/ticket-transactions', [TicketTransactionController::class, 'store'])
     ->name('ticket.transactions.store')
     ->middleware(['auth', 'permission:manage tickets']);

// الإشعارات العامة لجميع المستخدمين
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('notifications/{id}/read', [PenaltyController::class, 'readNotification'])->name('notifications.read');
    Route::get('/notifications/all', [PenaltyController::class, 'allNotifications'])->name('notifications.all');
});

// الحضور والانصراف وعمليات الترحيل المحاسبي
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('/early-exits/store', [AttendanceController::class, 'storeEarlyExit'])->name('early_exits.store');
    Route::post('/attendances/transfer-deductions', [AttendanceController::class, 'transferMonthlyDeductions'])
         ->name('attendances.transfer_deductions')
         ->middleware('permission:transfer monthly deductions');
});



// ==========================================
// 10. مسارات رفع ومعالجة بصمة الماكينة (Attendance Import)
// ==========================================
Route::prefix('admin')->name('admin.')->group(function () {
    // مسارات رفع ومعالجة بصمة الماكينة
    Route::get('attendance/import', [AttendanceImportController::class, 'index'])->name('attendance.import.index');
    Route::post('attendance/import', [AttendanceImportController::class, 'import'])->name('attendance.import.store');
});

require __DIR__.'/auth.php';