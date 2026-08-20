<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    @php
        // تحديد خلفية الهيدر واللون الرئيسي حسب اسم الفرع
        $branchName = $employee->branch->name ?? '';

        if (str_contains($branchName, 'طرابلس')) {
            // تدرج شعار حدائق طرابلس (أصفر -> وردي/بنفسجي -> أخضر)
            $headerBackground = 'linear-gradient(135deg, #ffd000 0%, #d80073 45%, #00a65a 100%)';
            $mainColor = '#00a65a';
            $titleColor = '#2d1537';
        } else {
            // التدرج الأزرق الافتراضي لفرع غنيمة وباقي الفروع
            $headerBackground = 'linear-gradient(135deg, #00c6ff 0%, #007bff 100%)';
            $mainColor = '#007bff';
            $titleColor = '#007bff';
        }
    @endphp

    <style>
        * { box-sizing: border-box; }
        body { 
            font-family: 'Cairo', sans-serif; 
            display: flex; 
            justify-content: center; 
            background: #f0f2f5; 
            padding: 10px; 
        }
        
        .id-card {
            width: 350px;
            height: 600px;
            background: #fdfbf7; /* خلفية عاجية مثل التصميم */
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
            display: flex;
            flex-direction: column;
        }

        /* الهيدر الملون بتدرج شعار الشفافة/الحدائق */
        .card-top {
            background: {{ $headerBackground }};
            height: 190px;
            color: white;
            text-align: center;
            padding-top: 15px;
            position: relative;
        }
        .card-top h2 { 
            margin: 0; 
            font-size: 24px; 
            font-weight: 700; 
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        .card-top .sub-title { 
            margin: 5px 0; 
            font-size: 14px; 
            font-weight: 400;
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(5px);
            display: inline-block;
            padding: 3px 18px;
            border-radius: 12px;
        }

        /* المنحنى السكني/العاجي الأسفل */
        .card-top::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 45px;
            background: #fdfbf7;
            clip-path: ellipse(60% 100% at 50% 100%);
        }

        /* إطار الصورة الملون بأسلوب الشعار */
        .profile-container {
            width: 135px;
            height: 135px;
            margin: -70px auto 0;
            position: relative;
            z-index: 10;
            border-radius: 50%;
            padding: 4px;
            background: {{ $headerBackground }}; /* حدود متدرجة ملونة حول الصورة */
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }
        .profile-container img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 3px solid #fdfbf7;
            object-fit: cover;
            background: #fff;
        }

        /* منطقة بيانات الموظف */
        .card-body {
            flex-grow: 1;
            padding: 5px 30px;
            text-align: center;
        }
        .emp-name { 
            font-size: 22px; 
            font-weight: 700; 
            color: {{ $titleColor }}; 
            margin: 8px 0 2px; 
        }
        .emp-job { 
            color: {{ $mainColor }}; 
            font-weight: 700; 
            font-size: 16px; 
            margin-bottom: 15px; 
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
            padding-bottom: 6px;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        .info-row .label { color: #555; font-size: 13px; font-weight: 600; }
        .info-row .value { color: {{ $mainColor }}; font-size: 14px; font-weight: 700; }
        .info-row i { color: {{ $mainColor }}; margin-left: 6px; }

        /* الجزء السفلي والـ QR Code */
        .card-footer {
            height: 95px;
            background: rgba(0, 0, 0, 0.02);
            border-top: 1px dashed {{ $mainColor }};
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
        }
        .qr-img img { width: 60px; height: 60px; }
        .expiry-info { font-size: 10px; color: #777; text-align: right; line-height: 1.5; font-weight: 600; }

        @media print {
            body { background: none; padding: 0; }
            .id-card { box-shadow: none; border: 1px solid #ccc; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="id-card">
    <div class="card-top">
        <h2> {{ $employee->branch->name ?? 'حدائق طرابلس' }} </h2>
        <div class="sub-title">بطاقة تعريف موظف - {{ $employee->department->name ?? 'المشرف العام' }}</div>
    </div>

    <div class="profile-container">
        <img src="{{ asset('storage/' . $employee->profile_photo) }}" alt="صورة الموظف">
    </div>

    <div class="card-body">
        <div class="emp-name">{{ $employee->full_name }}</div>
        <div class="emp-job">{{ $employee->jobTitle->name ?? 'الشؤون الإدارية' }}</div>

        <div class="info-row">
            <span class="label"><i class="fas fa-id-badge"></i> كود الموظف:</span>
            <span class="value" style="color: #333;">{{ $employee->employee_code }}</span>
        </div>

        <div class="info-row">
            <span class="label"><i class="fas fa-map-marker-alt"></i> الفرع:</span>
            <span class="value">{{ $employee->branch->name ?? 'حدائق طرابلس' }}</span>
        </div>

        <div class="info-row">
            <span class="label"><i class="fas fa-phone-alt"></i> رقم الهاتف:</span>
            <span class="value" dir="ltr" style="color: #333;">{{ $employee->phone ?? '0910000000' }}</span>
        </div>
    </div>

    <div class="card-footer">
        <div class="expiry-info">
            تاريخ الإصدار: {{ date('Y-m-d') }}<br>
            صلاحية البطاقة: 5 شهور من تاريخ الإصدار
        </div>
        <div class="qr-img">
            {!! QrCode::size(60)->generate($employee->employee_code) !!}
        </div>
    </div>
</div>

</body>
</html>