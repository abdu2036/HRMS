<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use App\Models\User;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. تنظيف التخزين المؤقت للصلاحيات (مهم جداً عند التعديل)
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. تعريف قائمة الصلاحيات الشاملة والمفككة بالكامل (المحدثة من طرفك)
        $permissions = [
            // 🌐 إدارة الهيكل التنظيمي والمسؤولين (لوحة التحكم العامة)
            'manage companies',               // إدارة ملف الشركات
            'manage branches',                // إدارة الفروع
            'manage roles',                   // إدارة الأدوار والصلاحيات
            'manage users',                   // إدارة المستخدمين (الحسابات)
            'manage settings',                // إدارة إعدادات النظام العامة

            // 📂 إدارة الأقسام والمسميات الوظيفية (مفككة بالكامل للـ Controller)
            'manage departments',             // إدارة الأقسام
            'view departments',               // استعراض الأقسام
            'create departments',             // إضافة قسم جديد
            'edit departments',               // تعديل بيانات قسم
            'delete departments',             // حذف قسم من النظام

            // إدارة الوحدات الوظيفية
            'manage job titles',               // إدارة المسميات الوظيفية
            'view job titles',                 // استعراض المسميات الوظيفية
            'create job titles',               // إضافة مسمى وظيفي جديد
            'edit job titles',                 // تعديل بيانات مسمى وظيفي
            'delete job titles',               // حذف مسمى وظيفي من النظام

            // الشفتات
            'manage shifts',                  // إدارة الفترات والورديات (Shifts)
            'view shifts',                    // استعراض الفترات والورديات
            'create shifts',                  // إضافة فترة أو وردية جديدة
            'edit shifts',                    // تعديل بيانات فترة أو وردية
            'delete shifts',                  // حذف فترة أو وردية من النظام

            // 👥 إدارة الموظفين والموارد البشرية (مفككة)
            'manage employees',               // إدارة بيانات الموظفين العامة
            'view employees',                 // استعراض قائمة وجداول الموظفين
            'create employees',               // إضافة موظف جديد
            'edit employees',                 // تعديل بيانات موظف
            'delete employees',               // حذف موظف من النظام
            'create employee account',        // إنشاء حساب مستخدم للموظف
            'print employees cards',          // طباعة بطاقة تعريف الموظف (ID Card)
            'view sales employees',           // عرض مرتب الموظفين في قسم الموظفين فقط (للمحاسب)
            'show employee card',                   // عرض بطاقة تعريف الموظف (ID Card) في صفحة الموظف


            // ⏱️ الحضور والانصراف والبصمة
            'manage attendance',              // إدارة سجلات الحضور والانصراف
            'view attendances report',        // عرض تقارير الحضور للإدارة
            'view financial reports',         // استعراض كشوفات الحضور والتقارير المالية المدمجة
            'export attendance excel',        // تصدير الحضور إلى ملف Excel
            'manage early exits',             // إدارة طلبات المغادرة المبكرة (الخروج المبكر)
            'sync attendance device',         // مزامنة وسحب بيانات جهاز البصمة
            'move all to penalty list',       // نقل جميع السجلات إلى قائمة العقوبات

            // 📅 إدارة طلبات الإجازات (مفككة)
            'view leaves requests',           // استعراض طلبات الإجازات الواردة
            'approve reject leaves',          // قبول أو رفض طلبات الإجازة
            'view leaves calendar',           // عرض تقويم الإجازات (Calendar)

            // 💰 شؤون الرواتب الأساسية (مفككة بالكامل للـ Controller)
            'view salaries',                  // عرض جدول الرواتب الأساسية
            'create salaries',                // إعداد راتب أساسي جديد لموظف
            'edit salaries',                  // تعديل راتب أساسي
            'delete salaries',                // حذف راتب أساسي

            // 🧮 مسيرات الرواتب وعمليات الصرف (Payroll)
            'view payroll index',              // عرض مسيرات الرواتب والشاشة المالية للرواتب
            'approve salaries payment',       // معالجة وإجراء عملية اعتماد وصرف المرتبات
            'print payroll receipt',          // طباعة إيصال صرف الراتب للموظف
            'view payroll reports',           // عرض تقارير وكشوفات المرتبات النهائية
            'store payroll reports',          // حفظ وترحيل تقارير المرتبات لشهر جديد
            'manage financial records',       // حذف أو إدارة المعاملات المالية السابقة
            'transfer monthly deductions',    // ترحيل الخصومات الشهرية من البصمة إلى الرواتب

            // 💸 إدارة السلف والقروض (مفككة بالكامل للـ Controller)
            'view loans',                     // استعراض جدول السلف والقروض
            'create loans',                   // إنشاء طلب سلفة جديد
            'edit loans',                     // تعديل بيانات سلفة
            'delete loans',                   // حذف سلفة
            'approve reject loans',           // اتخاذ قرار الاعتماد المالي بالقبول أو الرفض للسلف

            // 📦 إدارة العُهَد والأصول (مفككة بالكامل للـ Controller)
            'view custodies',                 // عرض سجلات وجداول العهد والأصول
            'create custodies',               // تسليم عهدة جديدة لموظف
            'edit custodies',                 // تعديل بيانات عهدة
            'delete custodies',               // حذف عهدة
            'update custody status',          // تحديث حالة العهدة (مستلمة/معلقة)
            'print custody receipt',          // طباعة إيصال استلام العهدة الرسمي
            'toggle custody status',          // تغيير حالة العهدة السريع (استلام/تسليم)

            // ✉️ المراسلات الإدارية الرسمية (مفككة بالكامل للـ Controller)
            'view correspondence',            // عرض المراسلات الإدارية (الوارد والصادر)
            'create correspondence',          // إنشاء وإرسال مراسلة جديدة
            'show correspondence details',    // قراءة وتصفح تفاصيل المراسلة والخطاب
            'print correspondence',           // طباعة المراسلة الرسمية بالفورم المخصص

            // 🎖️ إدارة المكافآت الماليّة (مفككة بالكامل للـ Controller)
            'view rewards',                   // عرض جدول المكافآت المالية
            'create rewards',                 // منح أو إضافة مكافأة جديدة
            'edit rewards',                   // تعديل مكافأة
            'delete rewards',                 // حذف مكافأة

            // 🛑 إدارة العقوبات والجزاءات (مفككة بالكامل للـ Controller)
            'view penalties',                 // عرض جدول العقوبات ولفت النظر
            'create penalties',               // إصدار عقوبة أو لفت نظر بحق موظف
            'edit penalties',                 // تعديل عقوبة صادرة
            'delete penalties',               // حذف عقوبة من السجل

            // 🎫 إدارة التذاكر والتقارير العامة
            'manage tickets',                 // إدارة ومعالجة التذاكر من قبل الإدارة
            'manage ticket transactions',     // إدارة معاملات التذاكر الداخلية للموظفين
            'view ticket reports',            // استعراض التقارير العامة والإحصائيات (تعديل الاسم هنا ليطابق)
        ];

        // 3. إنشاء أو تحديث الصلاحيات في قاعدة البيانات لمنع التكرار
        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // 4. إنشاء أو تحديث الأدوار الرئيسية في النظام وتوزيع الصلاحيات عليها

        // 👑 أ. دور "المدير العام" (super-admin) -> يملك التحكم المطلق في كل شيء
        $adminRole = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $adminRole->syncPermissions(Permission::all());

        // 🧮 ب. دور "المحاسب" (Accountant)
        $accountantRole = Role::firstOrCreate(['name' => 'Accountant', 'guard_name' => 'web']);

        $accountantPermissions = [
            'manage departments',
            'manage job titles',
            'manage shifts',
            'manage attendance',
            'view employees',
            'create employees',
            'edit employees',
            'delete employees',
            'create employee account',
            'print employees cards',
            'view attendances report',
            'view financial reports',
            'export attendance excel',
            'manage early exits',
            'sync attendance device',
            'view leaves requests',
            'approve reject leaves',
            'view leaves calendar',
            'view salaries',
            'create salaries',
            'edit salaries',
            'delete salaries',
            'view payroll index',
            'approve salaries payment',
            'print payroll receipt',
            'view payroll reports',
            'store payroll reports',
            'manage financial records',
            'transfer monthly deductions',
            'view loans',
            'create loans',
            'edit loans',
            'delete loans',
            'approve reject loans',
            'view custodies',
            'create custodies',
            'edit custodies',
            'delete custodies',
            'update custody status',
            'print custody receipt',
            'toggle custody status',
            'view correspondence',
            'create correspondence',
            'show correspondence details',
            'print correspondence',
            'view rewards',
            'create rewards',
            'edit rewards',
            'delete rewards',
            'view penalties',
            'create penalties',
            'edit penalties',
            'delete penalties',
            'manage tickets',
            'manage ticket transactions',
            'view ticket reports' // تم تحديثها هنا إلى view ticket reports ليتخلص من الخطأ
        ];
        $accountantRole->syncPermissions($accountantPermissions);

        // 🧑‍💼 ج. دور "الموظف المشترك" (employee)
        $employeeRole = Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'web']);
        $employeeRole->syncPermissions([
            'view correspondence',
            'manage ticket transactions'
        ]);

        // 5. منح دور الـ super-admin لحسابك المسؤول تلقائياً
        $user = User::where('email', 'abdsalaam@ly')->first();
        if ($user) {
            $user->syncRoles([$adminRole->name]);
        }
    }
}
