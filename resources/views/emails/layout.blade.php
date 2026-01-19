<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? 'DavetLink' }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333333;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        .email-wrapper {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
        }
        .header {
            background: linear-gradient(135deg, #f43f5e 0%, #ec4899 100%);
            padding: 30px 20px;
            text-align: center;
        }
        .logo {
            font-size: 32px;
            font-weight: bold;
            color: #ffffff;
            text-decoration: none;
        }
        .logo-emoji {
            font-size: 40px;
            display: inline-block;
            margin-right: 5px;
        }
        .content {
            padding: 40px 30px;
        }
        .content h1 {
            color: #1f2937;
            font-size: 24px;
            margin: 0 0 20px 0;
        }
        .content p {
            color: #4b5563;
            margin: 0 0 15px 0;
        }
        .button {
            display: inline-block;
            padding: 14px 28px;
            background: linear-gradient(135deg, #f43f5e 0%, #ec4899 100%);
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin: 20px 0;
        }
        .info-box {
            background-color: #fef2f2;
            border-left: 4px solid #f43f5e;
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .info-box h3 {
            margin: 0 0 10px 0;
            color: #991b1b;
            font-size: 16px;
        }
        .info-box p {
            margin: 5px 0;
            color: #7f1d1d;
        }
        .footer {
            background-color: #f9fafb;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
        }
        .footer p {
            color: #6b7280;
            font-size: 14px;
            margin: 5px 0;
        }
        .footer a {
            color: #f43f5e;
            text-decoration: none;
        }
        .social-links {
            margin: 15px 0;
        }
        .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: #6b7280;
            text-decoration: none;
        }
        @media only screen and (max-width: 600px) {
            .content {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <!-- Header -->
        <div class="header">
            <a href="{{ config('app.url') }}" class="logo">
                <span class="logo-emoji">💕</span>
                DavetLink
            </a>
        </div>

        <!-- Content -->
        <div class="content">
            @yield('content')
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>DavetLink</strong> - Özel Anlarınız İçin Dijital Davetiyeler</p>
            
            <div class="social-links">
                <a href="{{ config('app.url') }}">Web Sitesi</a> |
                <a href="{{ route('public.contact') }}">İletişim</a> |
                <a href="{{ route('public.faq') }}">SSS</a>
            </div>

            <p style="font-size: 12px; color: #9ca3af; margin-top: 20px;">
                Bu email {{ config('mail.from.address') }} adresinden gönderilmiştir.<br>
                © {{ date('Y') }} DavetLink. Tüm hakları saklıdır.
            </p>

            <p style="font-size: 11px; color: #9ca3af; margin-top: 10px;">
                <a href="{{ route('public.privacy') }}" style="color: #9ca3af;">Gizlilik Politikası</a> |
                <a href="{{ route('public.terms') }}" style="color: #9ca3af;">Kullanım Koşulları</a>
            </p>
        </div>
    </div>
</body>
</html>
