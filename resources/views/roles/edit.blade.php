@extends('layouts.admin')

@section('title', 'تعديل الدور: ' . (__('permissions.' . $role->name) != 'permissions.' . $role->name ? __('permissions.' . $role->name) : $role->name))

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6 text-right">
                <h1 class="m-0 text-dark">
                    <i class="fas fa-shield-alt ml-2 text-primary"></i> تعديل صلاحيات: {{ __('permissions.' . $role->name) != 'permissions.' . $role->name ? __('permissions.' . $role->name) : $role->name }}
                </h1>
            </div>
            <div class="col-sm-6 text-left">
                <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary shadow-sm">
                    <i class="fas fa-arrow-right ml-1"></i> العودة للقائمة
                </a>
            </div>
        </div>
    </div>
@stop

@section('content')
    <div class="container-fluid" dir="rtl">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card card-outline card-primary shadow-lg border-0">
                    <div class="card-header bg-navy py-3">
                        <h3 class="card-title float-right font-weight-bold text-white mb-0">
                            <i class="fas fa-edit ml-2"></i> بيانات وتعديل تخصيص الدور
                        </h3>
                    </div>

                    <form action="{{ route('roles.update', $role->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-body text-right">
                            
                            {{-- اسم الدور البمجي --}}
                            <div class="form-group mb-4">
                                <label for="name" class="text-navy font-weight-bold">
                                    اسم الدور (باللغة الإنجليزية) <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="name" id="name" 
                                       class="form-control form-control-lg shadow-sm @error('name') is-invalid @enderror" 
                                       placeholder="مثلاً: hr-manager" value="{{ old('name', $role->name) }}" required
                                       {{ $role->name == 'super-admin' ? 'readonly' : '' }}>
                                <small class="text-muted d-block mt-2">
                                    <i class="fas fa-info-circle ml-1"></i> يعتمد النظام على هذا الاسم برمجياً لربط حماية المسارات والميدل وير (Middleware).
                                </small>
                                @error('name')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <hr class="my-4">

                            {{-- عنوان قسم الصلاحيات --}}
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <label class="text-navy font-weight-bold mb-0 text-lg">
                                    <i class="fas fa-key ml-2 text-warning"></i> توزيع الصلاحيات المتقدمة:
                                </label>
                                <button type="button" id="checkAllMaster" class="btn btn-sm btn-outline-primary shadow-sm font-weight-bold">
                                    <i class="fas fa-check-double ml-1"></i> تحديد كافة صلاحيات النظام
                                </button>
                            </div>

                            @error('permissions')
                                <div class="alert alert-danger p-2 small font-weight-bold"><i class="fas fa-exclamation-triangle ml-2"></i> {{ $message }}</div>
                            @enderror

                            {{-- مصفوفة المجموعات المنظمة برمجياً الموحدة --}}
                            @php
                                $groups = [
                                    'الهيكل التنظيمي والإداري العام 🏢' => ['companies', 'branches', 'roles', 'users', 'settings'],
                                    'إدارة الأقسام والمسميات الوظيفية 📂' => ['departments', 'titles', 'job titles'],
                                     '   الشفتات ⏱️'  => ['shifts', ],
                                    'شؤون الموظفين والموارد البشرية 👥'  => ['manage employees', 'employees', 'create employee account', 'employee card', 'sales employees','show employee card'],
                                     'نظام الحضور والانصراف والبصمة ⏱️'  => [ 'manage attendance', 'view attendances report','view financial reports','export attendance excel','manage early exits','sync attendance device', 'move all to penalty list'],
                                    'إدارة الإجازات السنوية والمرضية 📅' => ['leaves'],
                                    'الشؤون المالية وهيكل المرتبات 💵'  => ['salaries', 'payroll', 'records'],
                                    'إدارة السلف والقروض المالية 💸'   => ['loans'],
                                    'إدارة العهد والأصول 📦'          => ['custodies', 'custody'],
                                    'المكافآت، العقوبات والمراسلات ✉️'  => ['correspondence', 'rewards', 'penalties'],
                                    'نظام التذاكر والتقارير العامة 🎫'   => ['tickets', 'ticket']
                                ];
                            @endphp

                            <div class="row">
                                @foreach($groups as $groupTitle => $keywords)
                                    @php
                                        $filteredPerms = $permissions->filter(function($p) use ($keywords) {
                                            foreach($keywords as $word) {
                                                if (str_contains($p->name, $word)) return true;
                                            }
                                            return false;
                                        });
                                    @endphp

                                    @if($filteredPerms->count() > 0)
                                        <div class="col-12 mb-4 role-section-card">
                                            <div class="card card-outline card-secondary shadow-sm border p-card">
                                                <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                                                    <h5 class="card-title text-navy font-weight-bold text-md mb-0">
                                                        {{ $groupTitle }}
                                                    </h5>
                                                    <div class="card-tools m-0">
                                                        <button type="button" class="btn btn-xs btn-secondary select-group-btn font-weight-bold px-2">
                                                            <i class="fas fa-check ml-1"></i> تحديد المجموعة
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="card-body p-3 bg-white">
                                                    <div class="row">
                                                        @foreach($filteredPerms as $permission)
                                                            <div class="col-lg-3 col-md-4 col-sm-6 mb-2">
                                                                <div class="custom-control custom-checkbox p-2 rounded border custom-perm-box w-100">
                                                                    <input type="checkbox" name="permissions[]" 
                                                                           value="{{ $permission->name }}" 
                                                                           id="perm_{{ $permission->id }}" 
                                                                           class="custom-control-input perm-checkbox"
                                                                           {{ in_array($permission->name, $rolePermissions) ? 'checked' : '' }}>
                                                                    <label class="custom-control-label pr-4 text-gray-800 font-weight-normal cursor-pointer text-sm select-none" for="perm_{{ $permission->id }}">
                                                                        {{ __('permissions.' . $permission->name) ?? $permission->name }}
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            @php 
                                                                $permissions = $permissions->reject(fn($item) => $item->id == $permission->id); 
                                                            @endphp
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach

                                {{-- مجموعة احتياطية لأي صلاحيات إضافية متبقية غير مصنفة --}}
                                @if($permissions->count() > 0)
                                    <div class="col-12 mb-4 role-section-card">
                                        <div class="card card-outline card-warning shadow-sm border p-card">
                                            <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                                                <h5 class="card-title text-warning-dark font-weight-bold text-md mb-0">صلاحيات وعمليات أخرى حرة ⚙️</h5>
                                                <div class="card-tools m-0">
                                                    <button type="button" class="btn btn-xs btn-secondary select-group-btn font-weight-bold px-2">
                                                        <i class="fas fa-check ml-1"></i> تحديد المجموعة
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="card-body p-3 bg-white">
                                                <div class="row">
                                                    @foreach($permissions as $permission)
                                                        <div class="col-lg-3 col-md-4 col-sm-6 mb-2">
                                                            <div class="custom-control custom-checkbox p-2 rounded border custom-perm-box w-100">
                                                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="perm_{{ $permission->id }}" class="custom-control-input perm-checkbox" {{ in_array($permission->name, $rolePermissions) ? 'checked' : '' }}>
                                                                <label class="custom-control-label pr-4 text-sm" for="perm_{{ $permission->id }}">
                                                                    {{ __('permissions.' . $permission->name) ?? $permission->name }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                        </div>

                        {{-- أزرار التحكم السفلى --}}
                        <div class="card-footer bg-light border-top py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('roles.index') }}" class="btn btn-link text-muted font-weight-bold text-decoration-none">
                                    <i class="fas fa-undo ml-1"></i> إلغاء والتراجع
                                </a>
                                <button type="submit" class="btn btn-primary px-5 shadow-sm font-weight-bold">
                                    <i class="fas fa-save ml-2"></i> حفظ وتحديث الصلاحيات
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        body { font-family: 'Cairo', sans-serif !important; }
        .bg-navy { background-color: #001f3f !important; }
        .text-navy { color: #001f3f !important; }
        .card-title { float: right !important; }
        .card-tools { float: left !important; }
        
        /* علب الصلاحيات المحسنة */
        .custom-perm-box {
            background-color: #fdfdfd;
            border: 1px solid #e3e6f0 !important;
            transition: all 0.2s ease-in-out;
        }
        .custom-perm-box:hover { 
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            border-color: #007bff !important;
            background-color: #f8f9fa;
        }
        
        .custom-control-label {
            width: 100%;
            cursor: pointer;
            user-select: none;
        }
        
        /* تعديل الأبعاد والتحكم العكسي لـ Checkboxes في الـ RTL */
        .custom-control-input { right: 8px; left: auto; }
        .custom-control-label::before, .custom-control-label::after {
            right: 8px;
            left: auto;
        }
        
        .shadow-inner { box-shadow: inset 0 1px 3px rgba(0,0,0,0.05); }
        .btn-xs { padding: .125rem .25rem; font-size: .75rem; line-height: 1.5; border-radius: .15rem; }
    </style>
@stop


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const checkAllMaster = document.getElementById('checkAllMaster');
            const allCheckboxes = document.querySelectorAll('.perm-checkbox');

            // دالة ذكية لتحديث مظهر أزرار الأقسام بناءً على حالة الـ Checkboxes الحالية (عند التحميل وبعد الضغط)
            function updateGroupButtonStatus(card) {
                const groupCheckboxes = card.querySelectorAll('.perm-checkbox');
                const btn = card.querySelector('.select-group-btn');
                
                if(groupCheckboxes.length > 0 && btn) {
                    const allGroupChecked = Array.from(groupCheckboxes).every(cb => cb.checked);
                    if(allGroupChecked) {
                        btn.innerHTML = '<i class="fas fa-times ml-1"></i> إلغاء القسم';
                        btn.classList.replace('btn-secondary', 'btn-danger');
                    } else {
                        btn.innerHTML = '<i class="fas fa-check ml-1"></i> تحديد المجموعة';
                        btn.classList.replace('btn-danger', 'btn-secondary');
                    }
                }
            }

            // فحص وتحديث كرت كل مجموعة عند تحميل الصفحة أول مرة لتطابق بيانات الداتا بيز قيد التعديل
            document.querySelectorAll('.p-card').forEach(card => {
                updateGroupButtonStatus(card);
            });

            // تحديث حالة الزر الرئيسي (تحديد الكل / إلغاء الكل) للنظام كاملاً
            function updateMasterButtonStatus() {
                if(checkAllMaster) {
                    const allMasterChecked = Array.from(allCheckboxes).every(cb => cb.checked);
                    if(allMasterChecked) {
                        checkAllMaster.innerHTML = '<i class="fas fa-times-circle ml-1"></i> إلغاء تحديد الكل';
                        checkAllMaster.classList.replace('btn-outline-primary', 'btn-outline-danger');
                    } else {
                        checkAllMaster.innerHTML = '<i class="fas fa-check-double ml-1"></i> تحديد كافة صلاحيات النظام';
                        checkAllMaster.classList.replace('btn-outline-danger', 'btn-outline-primary');
                    }
                }
            }
            updateMasterButtonStatus();

            // 1. زر الماستر الرئيسي
            if(checkAllMaster) {
                checkAllMaster.addEventListener('click', function() {
                    const allChecked = Array.from(allCheckboxes).every(cb => cb.checked);
                    allCheckboxes.forEach(cb => {
                        cb.checked = !allChecked;
                    });
                    
                    document.querySelectorAll('.p-card').forEach(card => {
                        updateGroupButtonStatus(card);
                    });
                    updateMasterButtonStatus();
                });
            }

            // 2. أزرار المجموعات الفرعية الذكية
            const groupButtons = document.querySelectorAll('.select-group-btn');
            groupButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const card = this.closest('.p-card');
                    const groupCheckboxes = card.querySelectorAll('.perm-checkbox');
                    const allGroupChecked = Array.from(groupCheckboxes).every(cb => cb.checked);
                    
                    groupCheckboxes.forEach(cb => {
                        cb.checked = !allGroupChecked;
                    });

                    updateGroupButtonStatus(card);
                    updateMasterButtonStatus();
                });
            });

            // تحديث الأزرار ديناميكياً عند الضغط اليدوي على أي Checkbox فردي
            allCheckboxes.forEach(cb => {
                cb.addEventListener('change', function() {
                    const card = this.closest('.p-card');
                    updateGroupButtonStatus(card);
                    updateMasterButtonStatus();
                });
            });
        });
    </script>
