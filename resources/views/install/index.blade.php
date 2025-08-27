<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Installer • Welcome</title>
    <style>body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,Noto Sans,sans-serif;background:#f6f7f8;margin:0} .wrap{max-width:760px;margin:40px auto;background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:28px} h1{margin:8px 0 20px;font-size:24px} .btn{display:inline-block;background:#10b981;color:#fff;text-decoration:none;padding:10px 16px;border-radius:8px} .muted{color:#6b7280}</style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
<div class="wrap">
    <h1>Welcome to TDFX Installer</h1>
    <p class="muted">This wizard will guide you through setting up the application.</p>
    <p>
        <a class="btn" href="{{ route('install.requirements') }}">Start Installation</a>
    </p>
</div>
</body>
</html>


