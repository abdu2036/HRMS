@extends('layouts.admin')

@section('title', 'إضافة دور جديد')

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6 text-right">
                <h1 class="m-0 text-dark">
                    <i class="fas fa-plus-circle ml-2 text-primary"></i> إضافة دور جديد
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
                            <i class="fas fa-shield-alt ml-2"></i> بيانات وتخصيص الدور الجديد
                        </h3>
                    </div>

                    <form action="{{ route('roles.store') }}" method="POST">
                        @csrf
                        <div class="card-body text-right">
                            
                            {{-- اسم الدور --}}
                            <div class="form-group mb-4">
                                <label for="name" class="text-navy font-weight-bold">
                                    اسم الدور (باللغة الإنجليزية) <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="name" id="name" 
                                       class="form-control form-control-lg shadow-sm @error('name') is-invalid @enderror" 
                                       placeholder="مثلاً: hr-manager" value="{{ old('name') }}" required>
                                <small class="text-muted d-block mt-2">
                                    <i class="fas fa-info-circle ml-1"></i> يفضل كتابة الاسم بالإنجليزية لضمان استقرار النظام والمطابقة البرمجية (مثل: accountant, hr-assistant).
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

                            {{-- مصفوفة المجموعات المنظمة برمجياً تلقائياً لتطابق الـ Seeder --}}
                            @php
                                $groups = [
                                    'الهيكل التنظيمي والإداري العام 🏢' => ['companies', 'branches', 'roles', 'users', 'settings'],
                                    'إدارة الأقسام والمسميات الوظيفية 📂' => ['departments', 'titles', 'job titles'],
                                    'شؤون الموظفين والموارد البشرية 👥'  => ['employees', 'employee card', 'sales employees'],
                                    'نظام الحضور والانصراف والبصمة ⏱️'  => ['shifts', 'attendance', 'exits', 'device'],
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
                                        // تصفية دقيقة بناءً على نهايات وبدايات الكلمات المحددة من طرفك
                                        $filteredPerms = $permissions->filter(function($p) use ($keywords) {
                                            foreach($keywords as $word) {
                                                if (str_contains($p->name, $word)) return true;
                                            }
                                            return false;
                                        });
                                    @endphp

                                    @if($filteredPerms->count() > 0)
                                        <div class="col-12 mb-4 role-section-card">
                                            <div class="card card-outline card-secondary shadow-sm border">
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
                                                                           class="custom-control-input perm-checkbox">
                                                                    <label class="custom-control-label pr-4 text-gray-800 font-weight-normal cursor-pointer text-sm select-none" for="perm_{{ $permission->id }}">
                                                                        {{ __('permissions.' . $permission->name) ?? $permission->name }}
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            @php 
                                                                // سحب الصلاحية الموزعة من المجموعة الكلية لمنع ظهورها بالقسم الاحتياطي المتبقي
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
                                    <div class="col-12 mb-4">
                                        <div class="card card-outline card-warning shadow-sm border">
                                            <div class="card-header bg-light py-2">
                                                <h5 class="card-title text-warning-dark font-weight-bold text-md mb-0">صلاحيات وعمليات أخرى حرة ⚙️</h5>
                                            </div>
                                            <div class="card-body p-3">
                                                <div class="row">
                                                    @foreach($permissions as $permission)
                                                        <div class="col-lg-3 col-md-4 col-sm-6 mb-2">
                                                            <div class="custom-control custom-checkbox p-2 rounded border custom-perm-box w-100">
                                                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="perm_{{ $permission->id }}" class="custom-control-input perm-checkbox">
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
                                <button type="reset" class="btn btn-link text-muted font-weight-bold text-decoration-none">
                                    <i class="fas fa-undo ml-1"></i> إعادة ضبط الحقول
                                </button>
                                <button type="submit" class="btn btn-primary px-5 shadow-sm font-weight-bold">
                                    <i class="fas fa-save ml-2"></i> حفظ الدور الجديد والصلاحيات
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
            // 1. زر التحكم الرئيسي والأقوى: تحديد وإلغاء تحديد النظام كاملاً
            const checkAllMaster = document.getElementById('checkAllMaster');
            const allCheckboxes = document.querySelectorAll('.perm-checkbox');

            if(checkAllMaster) {
                checkAllMaster.addEventListener('click', function() {
                    const allChecked = Array.from(allCheckboxes).every(cb => cb.checked);
                    allCheckboxes.forEach(cb => {
                        cb.checked = !allChecked;
                    });
                    
                    if(!allChecked) {
                        this.innerHTML = '<i class="fas fa-times-circle ml-1"></i> إلغاء تحديد الكل';
                        this.classList.replace('btn-outline-primary', 'btn-outline-danger');
                    } else {
                        this.innerHTML = '<i class="fas fa-check-double ml-1"></i> تحديد كافة صلاحيات النظام';
                        this.classList.replace('btn-outline-danger', 'btn-outline-primary');
                    }
                });
            }

            // 2. تفعيل أزرار المجموعات الفرعية الذكية
            const groupButtons = document.querySelectorAll('.select-group-btn');
            
            groupButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const cardBody = this.closest('.card').querySelector('.card-body');
                    const groupCheckboxes = cardBody.querySelectorAll('.perm-checkbox');
                    const allGroupChecked = Array.from(groupCheckboxes).every(cb => cb.checked);
                    
                    groupCheckboxes.forEach(cb => {
                        cb.checked = !allGroupChecked;
                    });

                    if(!allGroupChecked) {
                        this.innerHTML = '<i class="fas fa-times ml-1"></i> إلغاء القسم';
                        this.classList.replace('btn-secondary', 'btn-danger');
                    } else {
                        this.innerHTML = '<i class="fas fa-check ml-1"></i> تحديد المجموعة';
                        this.classList.replace('btn-danger', 'btn-secondary');
                    }
                });
            });
        });
    </script>
