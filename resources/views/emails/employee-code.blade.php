<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>የሰራተኛ መለያ ቁጥር - Employee Code</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            padding: 32px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e3f2fd;
        }

        h1 {
            color: #2c3e50;
            margin: 0;
            font-size: 24px;
        }

        .employee-code-box {
            background: linear-gradient(135deg, #4caf50 0%, #45a049 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
        }

        .code-display {
            font-family: 'Courier New', monospace;
            font-size: 24px;
            font-weight: bold;
            background: rgba(255, 255, 255, 0.2);
            padding: 12px 20px;
            border-radius: 6px;
            display: inline-block;
            min-width: 200px;
            margin: 10px 0;
        }

        .employee-info {
            background: #e8f5e8;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #4caf50;
        }

        .info-item {
            margin: 8px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .info-label {
            font-weight: bold;
            color: #2e7d32;
            flex: 1;
        }

        .info-value {
            flex: 2;
            text-align: right;
            color: #1b5e20;
        }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
            font-size: 13px;
            color: #666;
            text-align: center;
        }

        .button {
            display: inline-block;
            padding: 12px 24px;
            background: #4caf50;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
            font-weight: bold;
        }

        .button:hover {
            background: #45a049;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>🎉 የሰራተኛ መለያ ቁጥር ተሰጥቶዎታል!</h1>
            <p style="color: #666; margin: 10px 0 0 0;">Your Employee Code has been Assigned!</p>
        </div>

        <div class="welcome-text">
            <p><strong>ሰላም {{ $employee->first_name }} {{ $employee->last_name }}!</strong></p>
            <p>Hello {{ $employee->first_name }} {{ $employee->last_name }}!</p>
            <p>የሰራተኛ መለያ ቁጥርዎ በተሳካ ሁኔታ ተሰጥቶዎታል። እባክዎን ይህንን ቁጥር በጥንቃቄ ያስቀምጡት።</p>
            <p>Your employee code has been successfully assigned. Please keep this number safe for future reference.</p>
        </div>

        <div class="employee-code-box">
            <h2 style="margin: 0 0 20px 0;">🆔 የሰራተኛ መለያ ቁጥር / Employee Code</h2>
            <div class="code-display">{{ $employee->employee_code }}</div>
            <p style="margin: 15px 0 0 0; font-size: 14px;">ይህንን ቁጥር ለሁሉም የድርጅት አገልግሎቶች ይጠቀሙበት</p>
        </div>

        <div class="employee-info">
            <h3 style="margin: 0 0 15px 0; color: #2e7d32;">👤 የሰራተኛ መረጃ / Employee Information</h3>

            <div class="info-item">
                <span class="info-label">ሙሉ ስም / Full Name:</span>
                <span class="info-value"><strong>{{ $employee->first_name }} {{ $employee->last_name }}</strong></span>
            </div>

            <div class="info-item">
                <span class="info-label">የስራ ሃላፊነት / Position:</span>
                <span class="info-value">{{ $employee->position }}</span>
            </div>

            <div class="info-item">
                <span class="info-label">የስራ ክፍል / Department:</span>
                <span class="info-value">{{ $employee->department->name ?? 'N/A' }}</span>
            </div>

            <div class="info-item">
                <span class="info-label">የመቀላቀል ቀን / Date Joined:</span>
                <span class="info-value">{{ $employee->date_joined ?? 'N/A' }}</span>
            </div>

            <div class="info-item">
                <span class="info-label">ኢሜይል / Email:</span>
                <span class="info-value">{{ $employee->email }}</span>
            </div>
        </div>

        <div style="text-align: center;">
            <a href="{{ url('/login') }}" class="button">
                🚀 ወደ ሲስተሙ ግባ / Login to System
            </a>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} ለሚ ኩራ ክፍለ ከተማ እውቀት አስተዳደር ሲስተም</p>
            <p>Lemi Qura Sub City Knowledge Management System</p>
            <p style="margin-top: 10px; font-size: 11px;">This is an automated message. Please do not reply to this email.</p>
        </div>
    </div>
</body>

</html>