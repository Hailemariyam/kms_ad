<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Employee Appeal</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8fafc;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: white;
        }

        .header {
            background: linear-gradient(135deg, #dc2626 0%, #ea580c 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }

        .content {
            padding: 30px 20px;
        }

        .alert-box {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            border: 2px solid #ef4444;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 20px 0;
        }

        .info-item {
            background-color: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #3b82f6;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            margin: 10px 5px;
        }

        .footer {
            background-color: #f1f5f9;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
        }

        .priority {
            color: #dc2626;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1 style="margin: 0; font-size: 24px;">🚨 አዲስ የሰራተኛ አቤቱታ</h1>
            <p style="margin: 10px 0 0 0; opacity: 0.9;">New Employee Appeal Notification</p>
        </div>

        <div class="content">
            <div class="alert-box">
                <h3 style="margin: 0 0 10px 0; color: #dc2626;">⚠️ Action Required</h3>
                <p style="margin: 0;"><strong>A new employee appeal has been submitted and requires your review.</strong></p>
            </div>

            <h3 style="color: #1e40af;">Appeal Details:</h3>

            <div class="info-grid">
                <div class="info-item">
                    <strong>Tracking Code:</strong><br>
                    <span style="font-size: 18px; color: #1d4ed8; font-weight: bold;">{{ $appeal->tracking_code }}</span>
                </div>
                <div class="info-item">
                    <strong>Status:</strong><br>
                    <span class="priority">PENDING REVIEW</span>
                </div>
            </div>

            <div class="info-item" style="margin: 15px 0;">
                <h4 style="margin: 0 0 10px 0; color: #374151;">👤 Employee Information</h4>
                <p><strong>Name:</strong> {{ $employee->first_name }} {{ $employee->last_name }}</p>
                <p><strong>Employee Code:</strong> {{ $employee->employee_code }}</p>
                <p><strong>Current Department:</strong> {{ $appeal->current_department }}</p>
                <p><strong>Current Position:</strong> {{ $appeal->current_position }}</p>
                <p><strong>Contact Email:</strong> {{ $appeal->employee_email }}</p>
            </div>

            <div class="info-item" style="margin: 15px 0;">
                <h4 style="margin: 0 0 10px 0; color: #374151;">📝 Appeal Details</h4>
                <p><strong>Title:</strong> {{ $appeal->appeal_title }}</p>
                <p><strong>Description:</strong></p>
                <div style="background-color: #f9fafb; padding: 15px; border-radius: 6px; margin: 10px 0; border-left: 3px solid #6b7280;">
                    {{ $appeal->appeal_description }}
                </div>
                <p><strong>Submitted:</strong> {{ $appeal->created_at->format('F d, Y \a\t h:i A') }}</p>
            </div>

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ url('/management/appeals/' . $appeal->id) }}" class="btn">
                    🔍 Review Appeal
                </a>
                <a href="{{ url('/management/appeals') }}" class="btn" style="background: linear-gradient(135deg, #059669 0%, #047857 100%);">
                    📊 View All Appeals
                </a>
            </div>

            <div style="background-color: #fffbeb; border: 1px solid #f59e0b; border-radius: 8px; padding: 15px; margin: 20px 0;">
                <p style="margin: 0; color: #92400e;"><strong>⏰ Response Time:</strong> Please review and respond to this appeal within 24-48 hours to maintain service quality standards.</p>
            </div>
        </div>

        <div class="footer">
            <p><strong>{{ $appName }} - Admin Notification System</strong></p>
            <p>This is an automated notification. Please do not reply to this email.</p>
        </div>
    </div>
</body>

</html>