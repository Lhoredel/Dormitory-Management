<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · {{ config('app.name', 'Dormitory Manager') }}</title>
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;background:#f4f6fb;color:#172033;font-family:system-ui,-apple-system,"Segoe UI",sans-serif}.card{width:min(420px,calc(100% - 32px));background:white;border:1px solid #e6eaf1;border-radius:14px;padding:30px;box-shadow:0 14px 40px #17203312}h1{margin:0 0 8px;font-size:26px}.muted{color:#758198;margin:0 0 23px}label{display:block;font-weight:650;font-size:13px;margin:16px 0 7px}input{width:100%;padding:11px;border:1px solid #d8deea;border-radius:7px;font:inherit}.btn{width:100%;border:0;background:#315ee7;color:white;border-radius:7px;padding:12px;font:inherit;font-weight:650;margin-top:20px;cursor:pointer}.error{color:#b42318;font-size:13px;margin-top:6px}.remember{display:flex;align-items:center;gap:8px;font-size:13px;margin-top:14px}.remember input{width:auto}
    </style>
</head>
<body>
<main class="card">
    <h1>Welcome back</h1><p class="muted">Sign in to manage your dormitory.</p>
    <form method="post" action="{{ route('login.store') }}">
        @csrf
        <label for="email">Email address</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        @error('email')<div class="error">{{ $message }}</div>@enderror
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required autocomplete="current-password">
        @error('password')<div class="error">{{ $message }}</div>@enderror
        <label class="remember"><input type="checkbox" name="remember" value="1"> Remember me</label>
        <button class="btn" type="submit">Sign in</button>
    </form>
</main>
</body>
</html>
