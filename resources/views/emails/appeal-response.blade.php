<!DOCTYPE html>
<html lang="am" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>የአቤቱታ ምላሽ</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8fafc;
        }

        .container {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #e5e7eb;
        }

        .logo {
            width: 60px;
            height: 60px;
            margin: 0 auto 15px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            color: white;
        }

        .approved {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .rejected {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }

        .title {
            font-size: 24px;
            font-weight: bold;
            margin: 0;
            color: #1f2937;
        }

        .subtitle {
            color: #6b7280;
            margin: 5px 0 0 0;
            font-size: 16px;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
            margin: 20px 0;
        }

        .approved-badge {
            background-color: #d1fae5;
            color: #065f46;
        }

        .rejected-badge {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .content-section {
            margin: 25px 0;
            padding: 20px;
            background-color: #f9fafb;
            border-radius: 8px;
            border-left: 4px solid;
        }

        .approved-section {
            border-left-color: #10b981;
        }

        .rejected-section {
            border-left-color: #ef4444;
        }

        .label {
            font-weight: bold;
            color: #374151;
            margin-bottom: 5px;
        }

        .value {
            color: #6b7280;
            margin-bottom: 15px;
        }

        .response-box {
            background-color: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 15px;
            margin-top: 10px;
        }

        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 14px;
        }

        .footer p {
            margin: 5px 0;
        }

        .track-button {
            display: inline-block;
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
            color: white;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: bold;
            margin: 20px 0;
            transition: all 0.3s ease;
        }

        .track-button:hover {
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
        }

        .important-note {
            background-color: #fef3c7;
            border: 1px solid #f59e0b;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }

        .important-note .icon {
            color: #d97706;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo {{ $appeal->status === 'approved' ? 'approved' : 'rejected' }}">
                {{ $appeal->status === 'approved' ? '✓' : '✗' }}
            </div>
            <h1 class="title">የአቤቱታ ምላሽ</h1>
            <p class="subtitle">አራዳ ክፍለ ከተማ የእውቀት አስተዳድር</p>

            <div class="status-badge {{ $appeal->status === 'approved' ? 'approved-badge' : 'rejected-badge' }}">
                {{ $appeal->status === 'approved' ? '✅ አቤቱታዎ ጸድቋል' : '❌ አቤቱታዎ ውድቅ ሆኗል' }}
            </div>
        </div>

        <!-- Greeting -->
        <p>ውድ {{ $appeal->employee_name }}፣</p>

        <p>
            @if($appeal->status === 'approved')
            በ{{ $appeal->reviewed_at->format('M d, Y') }} የላከዎት አቤቱታ ተገምግሞ ጸድቋል። ዝርዝሩን ከዚህ በታች ይመልከቱ።
            @else
            በ{{ $appeal->reviewed_at->format('M d, Y') }} የላከዎት አቤቱታ ተገምግሞ ውድቅ ሆኗል። ዝርዝሩን ከዚህ በታች ይመልከቱ።
            @endif
        </p>

        <!-- Appeal Details -->
        <div class="content-section {{ $appeal->status === 'approved' ? 'approved-section' : 'rejected-section' }}">
            <div class="label">የአቤቱታ መረጃ</div>

            <div class="label">መከታተያ ኮድ:</div>
            <div class="value">{{ $appeal->tracking_code }}</div>

            <div class="label">አቤቱታ ርዕስ:</div>
            <div class="value">{{ $appeal->appeal_title }}</div>

            <div class="label">የተላከበት ቀን:</div>
            <div class="value">{{ $appeal->created_at->format('M d, Y \a\t h:i A') }}</div>

            <div class="label">የተገመገመበት ቀን:</div>
            <div class="value">{{ $appeal->reviewed_at->format('M d, Y \a\t h:i A') }}</div>
        </div>

        <!-- Admin Response -->
        <div class="content-section {{ $appeal->status === 'approved' ? 'approved-section' : 'rejected-section' }}">
            <div class="label">የአስተዳዳሪ ምላሽ</div>
            <div class="response-box">
                {{ $appeal->admin_response }}
            </div>
        </div>

        @if($appeal->status === 'approved')
        <!-- Success Message -->
        <div class="important-note">
            <span class="icon">🎉</span>
            <strong>እንኳን ደስ አለዎት!</strong> አቤቱታዎ ጸድቋል። የሚያስፈልጉ ለውጦች በቅርብ ጊዜ ውስጥ ይተገበራሉ።
        </div>
        @else
        <!-- Rejection Message -->
        <div class="important-note">
            <span class="icon">ℹ️</span>
            <strong>ተጨማሪ መረጃ:</strong> አቤቱታዎ ውድቅ ቢሆንም፣ ተጨማሪ ጥያቄዎች ካሉዎት የሰው ሃብት ክፍልን ማነጋገር ይችላሉ።
        </div>
        @endif

        <!-- Action Button -->
        <div style="text-align: center;">
            <a href="{{ url('/track-appeal') }}" class="track-button">
                🔍 የአቤቱታ ዝርዝር ይመልከቱ
            </a>
        </div>

        <!-- Next Steps -->
        <div class="content-section {{ $appeal->status === 'approved' ? 'approved-section' : 'rejected-section' }}">
            <div class="label">ቀጣይ እርምጃዎች</div>
            @if($appeal->status === 'approved')
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>የአቤቱታ መከታተያ ኮድዎን ይዘው ይጠብቁ</li>
                <li>የሰው ሃብት ክፍል ተጨማሪ መረጃ ካስፈለገ ያናግሮታል</li>
                <li>የሚያስፈልጉ ለውጦች በ2-5 የስራ ቀናት ውስጥ ይተገበራሉ</li>
            </ul>
            @else
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>ተጨማሪ ጥያቄዎች ካሉዎት የሰው ሃብት ክፍልን ማነጋገር ይችላሉ</li>
                <li>የተሻሻለ አቤቱታ ማስገባት ይችላሉ</li>
                <li>ዝርዝር ማብራሪያ ለማግኘት በቀጥታ መገናኘት ይችላሉ</li>
            </ul>
            @endif
        </div>

        <!-- Contact Information -->
        <div class="content-section approved-section">
            <div class="label">የእኛ መገናኛ መረጃ</div>
            <p style="margin: 5px 0;"><strong>ስልክ:</strong> +251-11-XXX-XXXX</p>
            <p style="margin: 5px 0;"><strong>ኢሜል:</strong> hr@arada.gov.et</p>
            <p style="margin: 5px 0;"><strong>ቢሮ:</strong> አራዳ ክፍለ ከተማ ዋና ቢሮ</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>አራዳ ክፍለ ከተማ የእውቀት አስተዳድር ሥርዓት</strong></p>
            <p>ይህ ኢሜል በራስ-ሰር የተላከ ነው። እባክዎ ምላሽ አይስጡ።</p>
            <p style="color: #9ca3af; font-size: 12px;">
                © {{ date('Y') }} አራዳ ክፍለ ከተማ። ሁሉም መብቶች የተጠበቁ ናቸው።
            </p>
        </div>
    </div>
</body>

</html>