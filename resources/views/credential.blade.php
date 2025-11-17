<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>የመለያ መረጃዎች - Account Credentials</title>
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

        .welcome-text {
            color: #34495e;
            font-size: 16px;
            margin: 20px 0;
        }

        .credentials-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
        }

        .credential-item {
            margin: 15px 0;
            padding: 10px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }

        .label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            opacity: 0.9;
        }

        .value {
            font-family: 'Courier New', monospace;
            font-size: 18px;
            font-weight: bold;
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 12px;
            border-radius: 4px;
            display: inline-block;
            min-width: 200px;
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

        .security-notice {
            background: #fff8e1;
            border: 1px solid #ffcc02;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }

        .security-notice h3 {
            color: #f57f17;
            margin: 0 0 10px 0;
            font-size: 16px;
        }

        .security-notice p {
            color: #ef6c00;
            margin: 5px 0;
            font-size: 14px;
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
            <h1>🎉 እንኳን ወደ ለሚ ኩራ ክፍለ ከተማ እውቀት አስተዳደር ሲስተም በደህና መጡ</h1>
            <p style="color: #666; margin: 10px 0 0 0;">Welcome to Lemi Qura Sub City Knowledge Management System</p>
        </div>

        <div class="welcome-text">
            <p><strong>ሰላም {{ $employee->first_name }} {{ $employee->last_name }}!</strong></p>
            <p>Hello {{ $employee->first_name }} {{ $employee->last_name }}!</p>
            <p>መለያዎ በተሳካ ሁኔታ ተፈጥሯል። እባክዎን የሚከተሉትን መለያ መረጃዎች በመጠቀም ወደ ሲስተሙ ይግቡ።</p>
            <p>Your account has been successfully created. Please use the following credentials to access the system.</p>
        </div>

        <div class="credentials-box">
            <h2 style="margin: 0 0 20px 0;">🔐 የመለያ መረጃዎች / Login Credentials</h2>

            <div class="credential-item">
                <span class="label">📧 ኢሜይል አድራሻ / Email Address:</span>
                <div class="value">{{ $email }}</div>
            </div>

            <div class="credential-item">
                <span class="label">🔑 የይለፍ ቃል / Password:</span>
                <div class="value">{{ $password }}</div>
            </div>
        </div>

        @if(isset($employee->employee_code))
        <div class="employee-info">
            <h3 style="margin: 0 0 15px 0; color: #2e7d32;">👤 የሰራተኛ መረጃ / Employee Information</h3>

            <div class="info-item">
                <span class="info-label">የሰራተኛ መለያ ቁጥር / Employee Code:</span>
                <span class="info-value"><strong>{{ $employee->employee_code }}</strong></span>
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
        </div>
        @endif

        <div style="text-align: center;">
            <a href="{{ url('/login') }}" class="button">
                🚀 ወደ ሲስተሙ ግባ / Login to System
            </a>
        </div>

        <div class="security-notice">
            <h3>⚠️ የደህንነት ማሳሰቢያ / Security Notice</h3>
            <p><strong>አማርኛ:</strong> ለደህንነትዎ የመጀመሪያዎትን መግቢያ ከተደረገ በኋላ የይለፍ ቃልዎን ይቀይሩ። ይህንን መረጃ በምስጢር ያስቀምጡት እና ይህን ኢሜይል ካነበቡ በኋላ ይሰርዙት።</p>
            <p><strong>English:</strong> For your security, please change your password after your first login. Keep this information confidential and delete this email after reading.</p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} ለሚ ኩራ ክፍለ ከተማ እውቀት አስተዳደር ሲስተም</p>
            <p>Lemi Qura Sub City Knowledge Management System</p>
            <p style="margin-top: 10px; font-size: 11px;">This is an automated message. Please do not reply to this email.</p>
        </div>
    </div>
</body>

</html>