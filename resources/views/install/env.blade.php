<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Installer • Environment</title>
    <style>body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,Noto Sans,sans-serif;background:#f6f7f8;margin:0} .wrap{max-width:760px;margin:40px auto;background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:28px} h1{margin:8px 0 20px;font-size:24px} .btn{display:inline-block;background:#10b981;color:#fff;text-decoration:none;padding:10px 16px;border-radius:8px} .muted{color:#6b7280} label{display:block;margin:10px 0 4px} input{width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px}</style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
<div class="wrap">
    <h1>Environment Setup</h1>
    <form method="post" action="{{ route('install.env.save') }}">
        @csrf
        <label>App Name</label>
        <input name="app_name" value="{{ old('app_name','TDFX') }}" required>

        <label>App URL</label>
        <input name="app_url" value="{{ old('app_url', url('/') ) }}" required>

        <label>DB Host</label>
        <input name="db_host" value="{{ old('db_host','127.0.0.1') }}" required>

        <label>DB Port</label>
        <input name="db_port" value="{{ old('db_port','3306') }}" required>

        <label>DB Name</label>
        <input name="db_name" value="{{ old('db_name') }}" required>

        <label>DB Username</label>
        <input name="db_user" value="{{ old('db_user') }}" required>

        <label>DB Password</label>
        <input name="db_pass" value="{{ old('db_pass') }}" type="password">

        <p style="margin-top:14px"><button class="btn" type="submit">Save & Continue</button></p>
    </form>
</div>
</body>
</html>


