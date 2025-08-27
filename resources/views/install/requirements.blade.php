<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Installer • Requirements</title>
    <style>body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,Noto Sans,sans-serif;background:#f6f7f8;margin:0} .wrap{max-width:760px;margin:40px auto;background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:28px} h1{margin:8px 0 20px;font-size:24px} .ok{color:#059669} .bad{color:#dc2626} .btn{display:inline-block;background:#10b981;color:#fff;text-decoration:none;padding:10px 16px;border-radius:8px} .muted{color:#6b7280} ul{list-style: none; padding:0} li{margin:6px 0}</style>
</head>
<body>
<div class="wrap">
    <h1>Server Requirements</h1>
    <p class="muted">PHP {{ $requirements['php_version'] }} (need 8.1+): <strong class="{{ $requirements['php_ok'] ? 'ok' : 'bad' }}">{{ $requirements['php_ok'] ? 'OK' : 'Upgrade required' }}</strong></p>

    <h3>Extensions</h3>
    <ul>
        @foreach($requirements['extensions'] as $ext => $ok)
            <li>{{ $ext }}: <strong class="{{ $ok ? 'ok' : 'bad' }}">{{ $ok ? 'OK' : 'Missing' }}</strong></li>
        @endforeach
    </ul>

    <h3>Permissions</h3>
    <ul>
        @foreach($requirements['permissions'] as $path => $ok)
            <li>{{ $path }} writable: <strong class="{{ $ok ? 'ok' : 'bad' }}">{{ $ok ? 'OK' : 'Fix permissions' }}</strong></li>
        @endforeach
    </ul>

    <p>
        <a class="btn" href="{{ route('install.env') }}">Continue</a>
    </p>
</div>
</body>
</html>


