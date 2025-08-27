<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Installer • Create Admin</title>
    <style>body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,Noto Sans,sans-serif;background:#f6f7f8;margin:0} .wrap{max-width:760px;margin:40px auto;background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:28px} h1{margin:8px 0 20px;font-size:24px} .btn{display:inline-block;background:#10b981;color:#fff;text-decoration:none;padding:10px 16px;border-radius:8px} label{display:block;margin:10px 0 4px} input{width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px}</style>
</head>
<body>
<div class="wrap">
    <h1>Create Admin Account</h1>
    <form method="post" action="{{ route('install.admin.save') }}">
        @csrf
        <label>Name</label>
        <input name="name" required>
        <label>Username</label>
        <input name="username" required>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" required>
        <p style="margin-top:14px"><button class="btn" type="submit">Create Admin</button></p>
    </form>
</div>
</body>
</html>


