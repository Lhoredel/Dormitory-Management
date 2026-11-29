<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard' }} · {{ config('app.name', 'Dormitory Manager') }}</title>
    <style>
        :root{font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;color:#172033;background:#f4f6fb;font-synthesis:none}
        *{box-sizing:border-box}body{margin:0}.topbar{background:#15243a;color:white;padding:0 4vw;display:flex;align-items:center;justify-content:space-between;min-height:68px}
        .brand{font-weight:750;color:white;text-decoration:none;font-size:18px}.nav{display:flex;align-items:center;gap:4px;flex-wrap:wrap}.nav a,.nav button{color:#d8e0ec;text-decoration:none;background:none;border:0;padding:12px 10px;font:inherit;font-size:14px;cursor:pointer}.nav a:hover,.nav button:hover{color:white}
        .userbar{display:flex;align-items:center;gap:10px;font-size:13px;color:#d8e0ec}.container{max-width:1220px;margin:34px auto;padding:0 24px}.page-head{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:22px}
        h1{font-size:27px;margin:0 0 6px}h2{font-size:18px;margin:0 0 16px}.muted{color:#758198}.card{background:white;border:1px solid #e6eaf1;border-radius:12px;padding:22px;box-shadow:0 2px 6px #17203308}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;background:#315ee7;color:white;text-decoration:none;border:0;border-radius:7px;padding:10px 15px;font:inherit;font-weight:650;font-size:14px;cursor:pointer}.btn:hover{background:#244bc5}.btn-secondary{background:#edf1f8;color:#354159}.btn-danger{background:#fff0f0;color:#b42318}.btn-small{padding:7px 10px;font-size:13px}
        .table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;text-align:left}th,td{padding:13px 12px;border-bottom:1px solid #edf0f5;font-size:14px;white-space:nowrap}th{font-size:12px;text-transform:uppercase;letter-spacing:.04em;color:#768196;background:#fbfcfe}tr:last-child td{border-bottom:0}.actions{display:flex;align-items:center;gap:7px}
        label{display:block;font-weight:650;font-size:13px;margin:0 0 7px}input,select,textarea{width:100%;border:1px solid #d8deea;border-radius:7px;padding:10px 11px;font:inherit;font-size:14px;background:white;color:#172033}textarea{min-height:105px;resize:vertical}input:focus,select:focus,textarea:focus{outline:2px solid #315ee733;border-color:#315ee7}.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}.field-full{grid-column:1/-1}.field-error{font-size:12px;color:#b42318;margin-top:5px}.form-actions{display:flex;gap:9px;margin-top:22px}
        .alert{padding:13px 16px;border-radius:8px;margin-bottom:18px}.alert-success{background:#e8f7ed;color:#176b37}.alert-error{background:#fff0f0;color:#a42323}.pagination{display:flex;justify-content:space-between;align-items:center;padding-top:16px;font-size:14px}.pagination a{color:#315ee7;text-decoration:none;padding:6px}
        .stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:20px}.stat{background:white;border:1px solid #e6eaf1;border-radius:12px;padding:18px}.stat-label{color:#758198;font-size:13px}.stat-value{font-size:26px;font-weight:750;margin-top:8px}.two-col{display:grid;grid-template-columns:1fr 1fr;gap:18px}.inline-form{display:flex;align-items:end;gap:12px;flex-wrap:wrap}.inline-form .field{min-width:180px}.right{margin-left:auto}.tag{padding:4px 8px;border-radius:20px;background:#eef2ff;color:#344cc4;font-size:12px}
        @media(max-width:850px){.topbar{align-items:flex-start;flex-direction:column;padding:14px 20px}.nav{margin-top:8px}.userbar{padding:8px 0}.stats{grid-template-columns:repeat(2,minmax(0,1fr))}.two-col{grid-template-columns:1fr}}
        @media(max-width:560px){.container{padding:0 14px;margin:22px auto}.form-grid{grid-template-columns:1fr}.field-full{grid-column:auto}.page-head{align-items:flex-start;flex-direction:column}.stats{gap:9px}.stat{padding:13px}.stat-value{font-size:22px}}
    </style>
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route(auth()->user()->role === 'resident' ? 'resident.portal' : 'dashboard') }}">Dormitory Manager</a>
    @if (auth()->user()->role !== 'resident')
    <nav class="nav" aria-label="Main navigation">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('rooms.index') }}">Rooms</a>
        <a href="{{ route('beds.index') }}">Beds</a>
        <a href="{{ route('residents.index') }}">Residents</a>
        <a href="{{ route('reservations.index') }}">Reservations</a>
        <a href="{{ route('allocations.index') }}">Allocations</a>
        <a href="{{ route('payments.index') }}">Payments</a>
        <a href="{{ route('expenses.index') }}">Expenses</a>
        <a href="{{ route('maintenance.index') }}">Maintenance</a>
        <a href="{{ route('reports.index') }}">Reports</a>
        @if (auth()->user()?->role === 'admin')
            <a href="{{ route('users.index') }}">Users</a>
        @endif
    </nav>
    @else
    <nav class="nav" aria-label="Main navigation"><a href="{{ route('resident.portal') }}">Resident portal</a></nav>
    @endif
    <div class="userbar">
        <span>{{ auth()->user()->name }}</span>
        <form method="post" action="{{ route('logout') }}">@csrf<button type="submit">Sign out</button></form>
    </div>
</header>
<main class="container">
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
    @if ($errors->any())<div class="alert alert-error">Please correct the highlighted fields.</div>@endif
    @yield('content')
</main>
</body>
</html>
