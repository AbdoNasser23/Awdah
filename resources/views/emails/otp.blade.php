<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: Tahoma, Arial, sans-serif; background:#f4f4f4; padding:24px;">
    <div style="max-width:480px; margin:auto; background:#ffffff; border-radius:8px; padding:24px; text-align:center;">
        <h2 style="margin-top:0;">كود التحقق</h2>
        <p>استخدم الكود ده لإكمال العملية:</p>
        <p style="font-size:32px; letter-spacing:6px; font-weight:bold; margin:24px 0;">{{ $code }}</p>
        <p style="color:#777;">الكود صالح لمدة {{ $expiresInMinutes }} دقايق. لو أنت ماطلبتوش، تجاهل الإيميل ده.</p>
    </div>
</body>
</html>
