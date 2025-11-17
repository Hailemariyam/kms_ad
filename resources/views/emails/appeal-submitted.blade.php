<!DOCTYPE html>
<html lang="am">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>የአቤቱታ ማረጋገጫ</title>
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
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }

        .content {
            padding: 30px 20px;
        }

        .tracking-code {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            border: 2px solid #3b82f6;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }

        .info-box {
            background-color: #f0f9ff;
            border-left: 4px solid #0ea5e9;
            padding: 15px;
            margin: 15px 0;
            border-radius: 0 8px 8px 0;
        }

        .footer {
            background-color: #f1f5f9;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            margin: 10px 0;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            background-color: #fef3c7;
            color: #92400e;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1 style="margin: 0; font-size: 24px;">🎯 የአቤቱታ ማረጋገጫ</h1>
            <p style="margin: 10px 0 0 0; opacity: 0.9;">Appeal Confirmation</p>
        </div>

        <div class="content">
            <h2 style="color: #1e40af;">ውድ {{ $employee->first_name }} {{ $employee->last_name }}፣</h2>

            <p>የእርስዎ አቤቱታ በተሳካ ሁኔታ ተቀብሎ ተመዝግቧል። የመከታተያ ኮድዎን በጥንቃቄ ይያዙ።</p>

            <div class="tracking-code">
                <h3 style="margin: 0 0 10px 0; color: #1e40af;">የመከታተያ ኮድዎ</h3>
                <div style="font-size: 28px; font-weight: bold; color: #1e40af; letter-spacing: 3px;">
                    {{ $appeal->tracking_code }}
                </div>
                <p style="margin: 10px 0 0 0; font-size: 14px; color: #475569;">
                    ይህንን ኮድ ለመከታተል ይጠቀሙበት
                </p>
            </div>

            <div class="info-box">
                <h4 style="margin: 0 0 10px 0; color: #0369a1;">📋 የአቤቱታ ዝርዝሮች</h4>
                <p><strong>ርዕስ:</strong> {{ $appeal->appeal_title }}</p>
                <p><strong>የወቅቱ መምሪያ:</strong> {{ $appeal->current_department }}</p>
                <p><strong>የወቅቱ ሥራ ቦታ:</strong> {{ $appeal->current_position }}</p>
                <p><strong>ሁኔታ:</strong> <span class="status">በመጠባበቅ ላይ</span></p>
                <p><strong>የተላከበት ቀን:</strong> {{ $appeal->created_at->format('F d, Y \a\t h:i A') }}</p>
            </div>

            <div class="info-box">
                <h4 style="margin: 0 0 10px 0; color: #0369a1;">⏱️ ቀጣይ እርምጃዎች</h4>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>የአቤቱታዎ በ24-48 ሰዓት ውስጥ በሥርዓት አስተዳዳሪዎች ይገመገማል</li>
                    <li>ውጤቱ በዚህ ኢሜል አድራሻ ይላክልዎታል</li>
                    <li>የመከታተያ ኮድዎን ያስታውሱ: <strong>{{ $appeal->tracking_code }}</strong></li>
                    <li>ተጨማሪ ጥያቄዎች ካሉዎት ሥርዓት አስተዳዳሪውን ያነጋግሩ</li>
                </ul>
            </div>

            <p><strong>ማሳሰቢያ:</strong> የአቤቱታዎ ሂደት እስኪጠናቀቅ ድረስ ተጨማሪ አቤቱታ ማስገባት አይችሉም።</p>
        </div>

        <div class="footer">
            <p><strong>{{ $appName }}</strong></p>
            <p>ይህ መልዕክት በራስ-ሰር የተላከ ነው። እባክዎ መልስ አይላኩ።</p>
            <p style="margin-top: 15px;">
                📧 ለድጋፍ: <a href="mailto:{{ config('mail.support_email', 'support@company.com') }}" style="color: #3b82f6;">{{ config('mail.support_email', 'support@company.com') }}</a>
            </p>
        </div>
    </div>
</body>

</html>