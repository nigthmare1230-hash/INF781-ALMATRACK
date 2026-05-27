{{-- ARCHIVO: resources/views/layouts/app.blade.php --}}
{{-- Layout principal de AlmaTrack con diseño industrial/utilitario --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AlmaTrack — @yield('title', 'Panel de Control')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:        #0f1117;
            --surface:   #1a1d27;
            --border:    #2a2d3e;
            --accent:    #f59e0b;
            --accent2:   #3b82f6;
            --danger:    #ef4444;
            --success:   #10b981;
            --text:      #e2e8f0;
            --muted:     #64748b;
            --mono:      'Space Mono', monospace;
            --sans:      'DM Sans', sans-serif;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: var(--bg); color: var(--text); font-family: var(--sans); min-height: 100vh; }

        /* NAV */
        nav {
            background: var(--surface);
            border-bottom: 2px solid var(--accent);
            padding: 0 2rem;
            display: flex; align-items: center; justify-content: space-between;
            height: 60px;
        }
        .nav-brand {
            font-family: var(--mono);
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--accent);
            letter-spacing: 2px;
            text-decoration: none;
        }
        .nav-brand span { color: var(--text); }
        .nav-links { display: flex; gap: 0.25rem; align-items: center; }
        .nav-links a {
            color: var(--muted);
            text-decoration: none;
            padding: 0.4rem 0.9rem;
            font-size: 0.85rem;
            font-weight: 500;
            border-radius: 4px;
            transition: all .15s;
            font-family: var(--mono);
        }
        .nav-links a:hover, .nav-links a.active { color: var(--text); background: var(--border); }
        .nav-user {
            display: flex; align-items: center; gap: 0.75rem;
            font-size: 0.8rem; font-family: var(--mono);
        }
        .nav-user .role-badge {
            background: var(--accent);
            color: #000;
            padding: 0.2rem 0.6rem;
            border-radius: 3px;
            font-weight: 700;
            font-size: 0.7rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .btn-logout {
            background: none; border: 1px solid var(--border);
            color: var(--muted); cursor: pointer; padding: 0.35rem 0.8rem;
            border-radius: 4px; font-family: var(--mono); font-size: 0.75rem;
            transition: all .15s;
        }
        .btn-logout:hover { border-color: var(--danger); color: var(--danger); }

        /* MAIN */
        .main-wrap { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        .page-title {
            font-family: var(--mono);
            font-size: 1.4rem;
            color: var(--accent);
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--border);
        }
        .page-title span { color: var(--muted); font-size: 0.85rem; font-weight: 400; }

        /* ALERTS */
        .alert {
            padding: 0.85rem 1.2rem;
            border-radius: 6px;
            margin-bottom: 1.25rem;
            font-size: 0.9rem;
            border-left: 4px solid;
            display: flex; align-items: center; gap: 0.5rem;
        }
        .alert-success { background: rgba(16,185,129,.1); border-color: var(--success); color: var(--success); }
        .alert-error   { background: rgba(239,68,68,.1);  border-color: var(--danger);  color: var(--danger); }
        .alert-warning { background: rgba(245,158,11,.1); border-color: var(--accent);  color: var(--accent); }

        /* TABLE */
        .table-wrap { background: var(--surface); border: 1px solid var(--border); border-radius: 8px; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th {
            background: var(--border);
            padding: 0.75rem 1rem;
            text-align: left;
            font-family: var(--mono);
            font-size: 0.72rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--muted);
        }
        td { padding: 0.85rem 1rem; border-top: 1px solid var(--border); font-size: 0.9rem; }
        tr:hover td { background: rgba(255,255,255,.02); }

        /* BUTTONS */
        .btn {
            display: inline-flex; align-items: center; gap: 0.4rem;
            padding: 0.5rem 1.1rem; border-radius: 5px; font-size: 0.85rem;
            font-weight: 500; text-decoration: none; cursor: pointer; border: none;
            transition: all .15s; font-family: var(--sans);
        }
        .btn-primary   { background: var(--accent);  color: #000; }
        .btn-primary:hover { background: #d97706; }
        .btn-secondary { background: var(--accent2); color: #fff; }
        .btn-secondary:hover { background: #2563eb; }
        .btn-danger    { background: var(--danger); color: #fff; }
        .btn-danger:hover { background: #dc2626; }
        .btn-ghost     { background: var(--border); color: var(--text); }
        .btn-ghost:hover { background: var(--border); filter: brightness(1.2); }
        .btn-sm { padding: 0.3rem 0.7rem; font-size: 0.78rem; }

        /* FORM */
        .form-card { background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: 1.75rem; }
        .form-group { margin-bottom: 1.2rem; }
        label { display: block; font-size: 0.8rem; font-family: var(--mono); color: var(--muted); margin-bottom: 0.4rem; letter-spacing: .5px; }
        input[type=text], input[type=email], input[type=number], input[type=password], select, textarea {
            width: 100%; background: var(--bg); border: 1px solid var(--border);
            color: var(--text); padding: 0.6rem 0.85rem; border-radius: 5px;
            font-size: 0.9rem; font-family: var(--sans);
            transition: border-color .15s;
        }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--accent); }
        .form-error { color: var(--danger); font-size: 0.8rem; margin-top: 0.3rem; }

        /* BADGES */
        .badge {
            display: inline-block; padding: 0.18rem 0.55rem; border-radius: 3px;
            font-size: 0.7rem; font-family: var(--mono); font-weight: 700;
            text-transform: uppercase; letter-spacing: .5px;
        }
        .badge-success { background: rgba(16,185,129,.15); color: var(--success); border: 1px solid var(--success); }
        .badge-warning { background: rgba(245,158,11,.15); color: var(--accent);  border: 1px solid var(--accent); }
        .badge-danger  { background: rgba(239,68,68,.15);  color: var(--danger);  border: 1px solid var(--danger); }
        .badge-info    { background: rgba(59,130,246,.15); color: var(--accent2); border: 1px solid var(--accent2); }

        /* ACTIONS ROW */
        .actions-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem; }

        /* CHECKBOX GRID */
        .checkbox-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 0.5rem; }
        .checkbox-item { display: flex; align-items: center; gap: 0.5rem; padding: 0.4rem 0; }
        .checkbox-item input[type=checkbox] { accent-color: var(--accent); width: 15px; height: 15px; }
        .checkbox-item label { margin: 0; font-family: var(--sans); font-size: 0.85rem; cursor: pointer; color: var(--text); }

        /* PAGINATION */
        .pagination { display: flex; gap: 0.4rem; justify-content: center; margin-top: 1.25rem; }
        .pagination a, .pagination span {
            padding: 0.4rem 0.75rem; border-radius: 4px; font-size: 0.82rem;
            font-family: var(--mono); background: var(--surface); border: 1px solid var(--border);
            color: var(--text); text-decoration: none;
        }
        .pagination .active { background: var(--accent); color: #000; border-color: var(--accent); }
    </style>
</head>
<body>
<nav>
    <a href="{{ route('dashboard') }}" class="nav-brand">ALMA<span>TRACK</span></a>

    @auth
    <div class="nav-links">
        <a href="{{ route('dashboard') }}"  class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
        @can('ver productos')
        <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">Productos</a>
        @endcan
        @can('ver productos')
        <a href="{{ route('movements.index') }}" class="{{ request()->routeIs('movements.*') ? 'active' : '' }}">Movimientos</a>
        @endcan
        @can('gestionar roles')
        <a href="{{ route('roles.index') }}" class="{{ request()->routeIs('roles.*') ? 'active' : '' }}">Roles</a>
        @endcan
    </div>
    <div class="nav-user">
        <span>{{ auth()->user()->name }}</span>
        @foreach(auth()->user()->getRoleNames() as $rol)
            <span class="role-badge">{{ $rol }}</span>
        @endforeach
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Salir</button>
        </form>
    </div>
    @endauth
</nav>

<div class="main-wrap">
    @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">⛔ {{ session('error') }}</div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning">⚠️ {{ session('warning') }}</div>
    @endif

    @yield('content')
</div>
</body>
</html>
