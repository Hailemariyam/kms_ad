<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>መለያ መረጃዎት</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 500px;
            margin: 40px auto;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px #e0e0e0;
            padding: 32px;
        }

        h2 {
            color: #2c3e50;
        }

        .credentials {
            background: #f1f8e9;
            padding: 16px;
            border-radius: 6px;
            margin: 20px 0;
        }

        .label {
            font-weight: bold;
            color: #34495e;
        }

        .value {
            font-family: monospace;
            color: #27ae60;
            font-size: 1.5em;
        }

        .employee-info {
            background: #e3f2fd;
            padding: 16px;
            border-radius: 6px;
            margin: 20px 0;
        }

        .footer {
            margin-top: 32px;
            font-size: 13px;
            color: #888;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>እንኳን ወደ ለሚ ኩራ ክፍለ ከተማ እውቀት አስተዳደር ሲስተም በደህና መጡ</h2>
        <p>ሰላም {{ $employee->first_name }} {{ $employee->last_name }}!</p>
        <p>መለያዎ ተፈጥሯል። እባክዎን የታቀዱትን መለያ መረጃዎች በመጠቀም ይግቡ፦</p>

        <div class="credentials">
            <div><span class="label">ኢሜይል:</span> <span class="value">{{ $email }}</span></div>
            <div><span class="label">የይለፍ ቃል:</span> <span class="value">{{ $password }}</span></div>
        </div>

        @if(isset($employee->employee_code))
        <div class="employee-info">
            <div><span class="label">የሰራተኛ መለያ ቁጥር:</span> <span class="value">{{ $employee->employee_code }}</span></div>
            <div><span class="label">የስራ ሃላፊነት:</span> {{ $employee->position }}</div>
            <div><span class="label">ክፍል:</span> {{ $employee->department->name ?? 'N/A' }}</div>
        </div>
        @endif

        <p>ለደህንነትዎ የመጀመሪያዎትን ከገቡ በኋላ የይለፍ ቃልዎን ይቀይሩ።</p>
        <p><strong>ማሳሰቢያ:</strong> እባክዎ ይህንን መረጃ በምስጢር ያስቀምጡት። ይህን ኢሜይል ካነበቡ በኋላ ይሰርዙት።</p>

        <div class="footer">
            &copy; {{ date('Y') }} ለሚ ኩራ ክፍለ ከተማ እውቀት አስተዳደር ሲስተም። መብት የተጠበቀ ነው።
        </div>
    </div>
</body>

</html>