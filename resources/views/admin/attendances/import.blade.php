@extends('layouts.admin')
@section('title', 'رفع ملف بصمة ماكينة الحضور')

@section('content')
<section class="content pt-4">
    <div class="container-fluid">
        
        {{-- رسائل النجاح أو الأخطاء --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <h5><i class="icon fas fa-check"></i> تم بنجاح!</h5>
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <h5><i class="icon fas fa-ban"></i> خطأ!</h5>
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="row">
            <div class="col-md-6 md-offset-3">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-file-excel mr-2"></i> استيراد سجلات البصمة الخام</h3>
                    </div>
                    
                    {{-- نموذج الرفع --}}
                    <form action="{{ route('admin.attendance.import.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <div class="form-group">
                                <label for="excel_file">اختر ملف الإكسيل (XLSX, XLS)</label>
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" name="excel_file" class="custom-file-input" id="excel_file" accept=".xlsx, .xls, .csv" required>
                                        <label class="custom-file-label text-left" for="excel_file" data-browse="تصفح">اختر الملف...</label>
                                    </div>
                                </div>
                                <small class="text-muted mt-2 d-block">
                                    * يرجى رفع ملف التقرير الخام المسحوب مباشرة من الماكينة (Original Records Report).
                                </small>
                            </div>
                        </div>

                        <div class="card-footer text-right">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload mr-1"></i> رفع ومعالجة الملف الآن
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            {{-- بطاقة إرشادات إضافية للمستخدم --}}
            <div class="col-md-6">
                <div class="card card-info card-outline">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-info-circle mr-2"></i> كيف تعمل آلية المعالجة الذكية؟</h3>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-unbordered">
                            <li class="list-group-item">
                                <b>تنظيف البيانات:</b> يقوم النظام تلقائياً بإزالة الرموز الإضافية من معرف الموظف المطابق لـ <code>Person ID</code>.
                            </li>
                            <li class="list-group-item">
                                <b>تحديد الدخول:</b> يتم اعتماد <b>أول حركة بصمة</b> للموظف في اليوم كـ <span class="badge badge-success">وقت الحضور</span>.
                            </li>
                            <li class="list-group-item">
                                <b>تحديد الانصراف:</b> يتم اعتماد <b>آخر حركة بصمة</b> للموظف في نفس اليوم كـ <span class="badge badge-danger">وقت الانصراف</span>.
                            </li>
                            <li class="list-group-item">
                                <b>الحركات المتعددة:</b> الحركات الوسيطة أثناء اليوم يتم الاحتفاظ بها في السجلات الخام للرجوع إليها ولا تؤثر على وقت الدخول والخروج النهائي.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection

@push('scripts')
{{-- كود جافاسكريبت بسيط لإظهار اسم الملف المختار داخل الحقل تلقائياً --}}
<script>
    $(document).ready(function () {
        $('.custom-file-input').on('change', function() {
            let fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').addClass("selected").html(fileName);
        });
    });
</script>
@endpush