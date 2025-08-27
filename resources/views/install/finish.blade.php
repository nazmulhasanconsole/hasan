<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Installer • Finished</title>
    <style>body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,Noto Sans,sans-serif;background:#f6f7f8;margin:0} .wrap{max-width:760px;margin:40px auto;background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:28px} h1{margin:8px 0 20px;font-size:24px} .btn{display:inline-block;background:#10b981;color:#fff;text-decoration:none;padding:10px 16px;border-radius:8px} .code{background:#111827;color:#e5e7eb;padding:12px;border-radius:6px;overflow:auto}</style>
</head>
<body>
<div class="wrap">
    <h1>Installation Complete</h1>
    <p>Admin user created. You can now log in.</p>
    <p><a class="btn" href="{{ route('login') }}">Go to Login</a></p>
    <h3>Set up Cron</h3>
    <div class="code">{{ $cron }}</div>
    <p class="muted">Add this cron in your hosting panel to run scheduled tasks.</p>
</div>
</body>
</html>


