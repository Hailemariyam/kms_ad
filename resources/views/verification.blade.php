<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Verify Your Email Address</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f7f7f7; margin: 0; padding: 0; }
        .container { max-width: 500px; margin: 40px auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 8px #e0e0e0; padding: 32px; }
        h2 { color: #2c3e50; }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background: #27ae60;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 24px;
        }
        .footer { margin-top: 32px; font-size: 13px; color: #888; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Email Verification Required</h2>
        <p>Hello {{ $user->email }},</p>
        <p>Thank you for registering. Please verify your email address by clicking the button below:</p>
        <a href="{{ $verificationUrl }}" class="button">Verify Email</a>
        <p>If you did not create an account, no further action is required.</p>
        <div class="footer">
            &copy; {{ date('Y') }} Yeka Subcity Knowledge Management System. All rights reserved.
        </div>
    </div>
</body>
</html>
