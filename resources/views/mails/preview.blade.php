<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $mail->subject }} — {{ config('brand.company_name', 'SalesVault') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        .ql-font-arial { font-family: Arial, Helvetica, sans-serif; }
        .ql-font-serif { font-family: Georgia, 'Times New Roman', serif; }
        .ql-font-monospace { font-family: 'Courier New', Courier, monospace; }
        .ql-font-poppins { font-family: 'Poppins', sans-serif; }
        .ql-font-georgia { font-family: Georgia, serif; }
        .ql-font-tahoma { font-family: Tahoma, Geneva, sans-serif; }
        .ql-font-trebuchet { font-family: 'Trebuchet MS', 'Lucida Grande', sans-serif; }
        .ql-font-verdana { font-family: Verdana, Geneva, sans-serif; }
        .ql-font-courier-new { font-family: 'Courier New', Courier, monospace; }
        .ql-font-impact { font-family: Impact, Haettenschweiler, sans-serif; }
        .ql-font-times-new-roman { font-family: 'Times New Roman', Times, serif; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #e5e7eb;
            color: #111827;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background: linear-gradient(135deg, {{ config('brand.primary_color', '#6366f1') }}, {{ config('brand.secondary_color', '#8b5cf6') }});
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }
        .topbar-brand {
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            letter-spacing: 0.5px;
        }
        .topbar-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #fff;
            background: rgba(255,255,255,0.2);
            padding: 4px 12px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .topbar-badge svg {
            width: 14px;
            height: 14px;
            fill: currentColor;
        }
        .meta-bar {
            max-width: 680px;
            margin: 24px auto 0;
            padding: 0 20px;
            width: 100%;
        }
        .meta-card {
            background: #fff;
            border-radius: 10px 10px 0 0;
            padding: 20px 28px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }
        .meta-field {
            display: flex;
            gap: 8px;
            font-size: 14px;
            line-height: 1.6;
        }
        .meta-field + .meta-field {
            margin-top: 4px;
        }
        .meta-label {
            color: #6b7280;
            min-width: 60px;
            flex-shrink: 0;
        }
        .meta-value {
            color: #111827;
            font-weight: 500;
            word-break: break-word;
        }
        .email-frame {
            max-width: 680px;
            margin: 0 auto 24px;
            padding: 0 20px;
            width: 100%;
        }
        .email-body {
            background: #fff;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            padding: 32px 28px;
            border-top: 1px solid #e5e7eb;
        }
        .email-body img { max-width: 100%; height: auto; }
        .email-body a { color: #4f46e5; text-decoration: underline; }
        .email-body a:hover { color: #4338ca; }
        .email-body h1, .email-body h2, .email-body h3, .email-body h4 { margin-top: 1.5em; margin-bottom: 0.5em; line-height: 1.3; font-weight: 600; }
        .email-body h1 { font-size: 24px; }
        .email-body h2 { font-size: 20px; }
        .email-body h3 { font-size: 18px; }
        .email-body p { margin-bottom: 1em; }
        .email-body ul, .email-body ol { margin-bottom: 1em; padding-left: 24px; }
        .email-body blockquote {
            border-left: 4px solid {{ config('brand.primary_color', '#6366f1') }};
            padding-left: 16px;
            margin: 1em 0;
            color: #6b7280;
        }
        .email-body table {
            width: 100%;
            border-collapse: collapse;
            margin: 1em 0;
        }
        .email-body table th, .email-body table td {
            border: 1px solid #e5e7eb;
            padding: 8px 12px;
            text-align: left;
        }
        .email-body table th {
            background-color: #f9fafb;
            font-weight: 600;
        }
        .footer {
            text-align: center;
            padding: 24px 20px 32px;
            font-size: 12px;
            color: #6b7280;
            max-width: 680px;
            margin: 0 auto;
            width: 100%;
        }
        @media (prefers-color-scheme: dark) {
            body { background-color: #0f172a; color: #f1f5f9; }
            .meta-card { background: #1e293b; }
            .meta-label { color: #94a3b8; }
            .meta-value { color: #f1f5f9; }
            .email-body { background: #1e293b; border-top-color: #334155; }
            .email-body a { color: #818cf8; }
            .email-body a:hover { color: #a5b4fc; }
            .email-body table th, .email-body table td { border-color: #334155; }
            .email-body table th { background-color: #0f172a; }
            .email-body blockquote { color: #94a3b8; }
            .footer { color: #64748b; }
        }
        @media (max-width: 600px) {
            .meta-card { padding: 16px 18px; border-radius: 0; }
            .email-body { padding: 20px 18px; border-radius: 0; }
            .topbar { padding: 12px 16px; }
            .meta-bar, .email-frame, .footer { padding-left: 0; padding-right: 0; }
        }
    </style>
</head>
<body>
    <div class="topbar">
        <span class="topbar-brand">{{ config('brand.company_name', 'SalesVault') }}</span>
        <span class="topbar-badge">
            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            Email Preview
        </span>
    </div>

    <div class="meta-bar">
        <div class="meta-card">
            <div class="meta-field">
                <span class="meta-label">{{ __('Subject:') }}</span>
                <span class="meta-value">{{ $mail->subject }}</span>
            </div>
            <div class="meta-field">
                <span class="meta-label">{{ __('From:') }}</span>
                <span class="meta-value">{{ config('brand.company_name', 'SalesVault') }}</span>
            </div>
        </div>
    </div>

    @php $isFullDocument = preg_match('/^\s*<(?:!DOCTYPE\s+html|html)/i', $mail->body ?? '') === 1; @endphp

    @if($isFullDocument)
        <div style="max-width: 100%; padding: 0 20px; margin: 0 auto 24px; width: 100%;">
            <iframe src="{{ route('mails.raw', $mail) }}" style="width: 100%; min-height: 80vh; background: #fff; border: 0; border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.08);"></iframe>
        </div>
    @else
        <div class="email-frame">
            <div class="email-body">
                {!! $mail->body !!}
            </div>
        </div>
    @endif

    <div class="footer">
        <p>&copy; {{ date('Y') }} {{ config('brand.company_name', 'SalesVault') }}. {{ __('All rights reserved.') }}</p>
        <p style="margin-top: 4px;">{{ __('This is a preview of your email template.') }}</p>
    </div>
</body>
</html>
