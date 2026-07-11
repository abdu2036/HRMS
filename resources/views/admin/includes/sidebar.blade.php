<aside class="main-sidebar sidebar-dark-primary elevation-4">
    {{-- شعار المنظومة --}}
    <a href="{{ url('/') }}" class="brand-link">
        <img src="{{ asset('assets/admin/dist/img/2027.png') }}"
             alt="Logo" 
             class="brand-image img-circle elevation-3" 
             style="opacity: .8; width: 33px; height: 33px; object-fit: cover;">
        <span class="brand-text font-weight-light">نظام إدارة الموظفين</span>
    </a>

    <div class="sidebar">
        {{-- بيانات المستخدم الحالي --}}
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ auth()->user()->employee && auth()->user()->employee->profile_photo ? asset('storage/' . auth()->user()->employee->profile_photo) : asset('assets/admin/dist/img/user2-160x160.jpg') }}" 
                     class="img-circle elevation-2" 
                     alt="User Image"
                     style="width: 2.1rem; height: 2.1rem; object-fit: cover;">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ auth()->user()->name ?? 'المسؤول' }}</a>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                {{-- 1. لوحة تحكم الموظف الشخصية (تظهر لجميع الموظفين بحكم دورهم أو صلاحية مخصصة) --}}
                {{-- ملحوظة: يمكنك تركها مفتوحة للجميع أو ربطها بصلاحية معينة إن وجدت --}}
                <li class="nav-item">
                    <a href="{{ route('employee.dashboard') }}" 
                       class="nav-link {{ request()->is('employee/dashboard*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-tie text-primary"></i>
                        <p>
                            لوحة تحكم الموظف 
                            <span class="right badge badge-info">خاص</span>
                        </p>
                    </a>
                </li>
                <hr style="border-top: 1px solid #4f5962; margin: 5px 10px;">

                {{-- 2. لوحة التحكم العامة للإدارة --}}
                @can('manage settings')
                    <li class="nav-item">
                        <a href="{{ url('/home') }}" class="nav-link {{ request()->is('home') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>لوحة التحكم الإدارية</p>
                        </a>
                    </li>
                @endcan

                {{-- 3. قسم الصلاحيات والأدوار --}}
                @canany(['manage roles', 'manage users'])
                    <li class="nav-item has-treeview {{ request()->is('roles*') || request()->is('users*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->is('roles*') || request()->is('users*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-shield"></i>
                            <p>
                                الصلاحيات والأدوار
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @can('manage roles')
                                <li class="nav-item">
                                    <a href="{{ route('roles.index') }}" class="nav-link {{ request()->is('roles*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon text-warning"></i>
                                        <p>إدارة الأدوار 🔑</p>
                                    </a>
                                </li>
                            @endcan
                            @can('manage users')
                                <li class="nav-item">
                                    <a href="{{ route('users.index') }}" class="nav-link {{ request()->is('users*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon text-info"></i>
                                        <p>إدارة المستخدمين 👥</p>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endcanany

                {{-- 4. قسم الإعدادات العامة --}}
                @canany(['manage settings', 'manage branches', 'manage companies'])
                    <li class="nav-item has-treeview {{ request()->is('settings*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->is('settings*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cogs"></i>
                            <p>
                                الإعدادات العامة
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @can('manage companies')
                                <li class="nav-item">
                                    <a href="{{ route('company-profile.index') }}" class="nav-link {{ request()->is('settings/company-profile*') ? 'active' : '' }}">
                                        <i class="far fa-building nav-icon"></i>
                                        <p>بيانات الشركة</p>
                                    </a>
                                </li>
                            @endcan
                            @can('manage branches')
                                <li class="nav-item">
                                    <a href="{{ route('branches.index') }}" class="nav-link {{ request()->is('settings/branches*') ? 'active' : '' }}">
                                        <i class="far fa-building nav-icon"></i>
                                        <p>بيانات الفروع</p>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endcanany

                {{-- 5. قسم إدارة الموارد البشرية (HR) --}}
                @canany(['manage departments', 'manage job titles', 'manage shifts', 'manage employees', 'manage attendance', 'view leaves requests', 'view rewards', 'view penalties'])
                    <li class="nav-item has-treeview {{ request()->is('admin/departments*') || request()->is('admin/job-titles*') || request()->is('admin/shifts*') || request()->is('admin/employees*') || request()->is('admin/attendances*') || request()->is('admin/leaves*') || request()->is('admin/rewards*') || request()->is('admin/penalties*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->is('admin/departments*') || request()->is('admin/job-titles*') || request()->is('admin/shifts*') || request()->is('admin/employees*') || request()->is('admin/attendances*') || request()->is('admin/leaves*') || request()->is('admin/rewards*') || request()->is('admin/penalties*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users-cog"></i>
                            <p>
                                إدارة الموارد البشرية
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @can('manage departments')
                                <li class="nav-item">
                                    <a href="{{ route('departments.index') }}" class="nav-link {{ request()->is('admin/departments*') ? 'active' : '' }}">
                                        <i class="fas fa-folder-open nav-icon text-blue"></i><p>الأقسام</p>
                                    </a>
                                </li>
                            @endcan
                            @can('manage job titles')
                                <li class="nav-item">
                                    <a href="{{ route('job-titles.index') }}" class="nav-link {{ request()->is('admin/job-titles*') ? 'active' : '' }}">
                                        <i class="fas fa-sitemap nav-icon text-warning"></i><p>الوحدات الوظيفية</p>
                                    </a>
                                </li>
                            @endcan
                            @can('manage shifts')
                                <li class="nav-item">
                                    <a href="{{ route('shifts.index') }}" class="nav-link {{ request()->is('admin/shifts*') ? 'active' : '' }}">
                                        <i class="fas fa-history nav-icon text-success"></i><p>الشفتات</p>
                                    </a>
                                </li>
                            @endcan
                            @can('manage employees')
                                <li class="nav-item">
                                    <a href="{{ route('employees.index') }}" class="nav-link {{ request()->is('admin/employees*') ? 'active' : '' }}">
                                        <i class="fas fa-users nav-icon text-info"></i><p>بيانات الموظفين</p>
                                    </a>
                                </li>
                            @endcan
                            @can('manage attendance')
                                <li class="nav-item">
                                    <a href="{{ route('admin.attendances.index') }}" class="nav-link {{ request()->is('admin/attendances*') ? 'active' : '' }}">
                                        <i class="fas fa-clock nav-icon text-danger"></i><p>الحضور والانصراف</p>
                                    </a>
                                </li>
                            @endcan
                            @can('view leaves requests')
                                <li class="nav-item">
                                    <a href="{{ route('admin.leaves.index') }}" class="nav-link {{ request()->is('admin/leaves') ? 'active' : '' }}">
                                        <i class="fas fa-calendar-check nav-icon text-info"></i><p>إدارة طلبات الإجازات</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.leaves.calendar') }}" class="nav-link {{ request()->is('admin/leaves/calendar*') ? 'active' : '' }}">
                                        <i class="far fa-calendar-alt nav-icon text-primary"></i><p>تقويم الإجازات 📅</p>
                                    </a>
                                </li>
                            @endcan
                            @canany(['view rewards', 'view penalties'])
                                <li class="nav-item">
                                    <a href="{{ route('admin.rewards.index') }}" class="nav-link {{ request()->is('admin/rewards*') ? 'active' : '' }}">
                                        <i class="nav-icon fas fa-gift text-warning"></i><p>المكافآت <span class="badge badge-info right">جديد</span></p>
                                    </a>
                                </li>
                                 @can('view penalties')
                                <li class="nav-item">
                                    <a href="{{ route('admin.penalties.index') }}" class="nav-link {{ request()->is('admin/penalties*') ? 'active' : '' }}">
                                        <i class="nav-icon fas fa-gavel text-danger"></i><p>العقوبات والخصومات <span class="badge badge-danger right">جديد</span></p>
                                    </a>
                                </li>
                                @endcan
                            @endcanany
                        </ul>
                    </li>
                @endcanany

                {{-- 6. قسم الحسابات والمالية --}}
                @canany(['view salaries', 'view loans', 'view custodies', 'view payroll index', 'manage financial', 'disburse payroll'])
                    <li class="nav-item has-treeview {{ request()->is('admin/finance*') || request()->is('admin/salaries*') || request()->is('admin/payroll*') || request()->is('admin/custodies*') || request()->is('admin/financial*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->is('admin/finance*') || request()->is('admin/salaries*') || request()->is('admin/payroll*') || request()->is('admin/custodies*') || request()->is('admin/financial*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-calculator"></i>
                            <p>
                                الحسابات والتقارير
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @can('view salaries')
                                <li class="nav-item">
                                    <a href="{{ route('admin.salaries.index') }}" class="nav-link {{ request()->is('admin/salaries*') ? 'active' : '' }}">
                                        <i class="fas fa-money-check-alt nav-icon text-success"></i><p>الرواتب الأساسية</p>
                                    </a>
                                </li>
                            @endcan
                            @can('view loans')
                                <li class="nav-item">
                                    <a href="{{ route('admin.loans.index') }}" class="nav-link {{ request()->is('admin/loans*') ? 'active' : '' }}">
                                        <i class="fas fa-hand-holding-usd nav-icon text-warning"></i><p>السلف والقروض</p>
                                    </a>
                                </li>
                            @endcan
                            @can('view custodies')
                                <li class="nav-item">
                                    <a href="{{ route('admin.custodies.index') }}" class="nav-link {{ request()->is('admin/custodies*') || request()->is('custodies*') ? 'active' : '' }}">
                                        <i class="nav-icon fas fa-boxes"></i><p>إدارة عهد الموظفين <span class="right badge badge-info">جديد</span></p>
                                    </a>
                                </li>
                            @endcan
                            @can('manage financial')
                                <li class="nav-item">
                                    <a href="{{ route('admin.financial.index') }}" class="nav-link {{ request()->routeIs('admin.financial.*') ? 'active' : '' }}">
                                        <i class="nav-icon fas fa-file-invoice-dollar text-warning"></i><p>السجل المالي الموحد <span class="right badge badge-danger">جديد</span></p>
                                    </a>
                                </li>
                            @endcan
                            @can('disburse payroll')
                                <li class="nav-item">
                                    <a href="{{ route('admin.payroll.index') }}" class="nav-link {{ request()->is('admin/payroll*') && !request()->is('admin/payroll/reports*') ? 'active' : '' }}">
                                        <i class="nav-icon fas fa-money-check text-success"></i><p>صرف المرتبات النهائية <span class="right badge badge-success">💰</span></p>
                                    </a>
                                </li>
                            @endcan
                            @can('view payroll reports')
                                <li class="nav-item">
                                    <a href="{{ route('admin.payroll.reports.index') }}" class="nav-link {{ request()->routeIs('admin.payroll.reports.index') || request()->is('admin/payroll/reports*') ? 'active' : '' }}">
                                        <i class="nav-icon fas fa-file-invoice-dollar text-primary"></i><p>كشف مرتبات الموظفين <span class="right badge badge-primary">📊</span></p>
                                    </a>
                                </li>
                            @endcan
                            @can('manage attendance')
                                <li class="nav-item">
                                    <a href="{{ route('admin.attendances.monthly_summary') }}" class="nav-link {{ request()->is('admin/attendances/monthly-summary*') ? 'active' : '' }}">
                                        <i class="nav-icon fas fa-file-invoice-dollar text-info"></i><p>ملخص الخصومات الشهري</p>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endcanany

                {{-- 7. المراسلات الإدارية --}}
                @php
                    $unreadCount = \App\Models\Correspondence::where('read_at', null)
                                    ->where(function($q) {
                                        $q->where('receiver_id', auth()->id())
                                          ->orWhere('receiver_department_id', auth()->user()->department_id);
                                    })->count();
                @endphp
                @can('view correspondence')
                    <li class="nav-item">
                        <a href="{{ route('correspondence.index') }}" class="nav-link {{ request()->is('admin/correspondence*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-envelope-open-text"></i>
                            <p>
                                المراسلات الإدارية
                                @if($unreadCount > 0)
                                    <span class="badge badge-danger right">{{ $unreadCount }}</span>
                                @else
                                    <span class="badge badge-info right">جديد</span>
                                @endif
                            </p>
                        </a>
                    </li>
                @endcan

                {{-- 8. الرابط الخارجي (منظومة الشركات) --}}
                @can('manage companies')
                    <li class="nav-item">
                        <a href="https://alhadayiqcs.ly/" target="_blank" class="nav-link">
                            <i class="nav-icon fas fa-building text-info"></i>
                            <p>
                                منظومة الشركات
                                <span class="right badge badge-danger">خارجي</span>
                            </p>
                        </a>
                    </li>
                @endcan

                <hr style="border-top: 1px solid #4f5962;">

                {{-- 9. تسجيل الخروج --}}
                <li class="nav-item">
                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="nav-link">
                        <i class="nav-icon fas fa-sign-out-alt text-danger"></i>
                        <p>تسجيل الخروج</p>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>

            </ul>
        </nav>
    </div>
</aside>