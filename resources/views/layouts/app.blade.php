<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Mural Monitoring')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f8; color: #222; }
        nav { background: #2c3e50; padding: 12px 24px; display: flex; gap: 16px; align-items: center; }
        nav a, nav button { color: #fff; text-decoration: none; background: none; border: 0; cursor: pointer; font-size: 15px; }
        nav .spacer { flex: 1; }
        main { max-width: 1000px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 14px; }
        th { background: #ecf0f1; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; box-sizing: border-box; margin-top: 4px; }
        .btn { display: inline-block; padding: 8px 14px; background: #2980b9; color: #fff; border: 0; border-radius: 4px; text-decoration: none; cursor: pointer; font-size: 14px; }
        .btn-danger { background: #c0392b; }
        .btn-gray { background: #7f8c8d; }
        .error { color: #c0392b; font-size: 13px; margin-top: 4px; }
        .alert { padding: 10px; margin-bottom: 12px; border-radius: 4px; }
        .success { background: #d5f5e3; }
        .badge { padding: 2px 8px; border-radius: 10px; color: #fff; font-size: 12px; }
        .urgent { background: #c0392b; } .scheduled { background: #e67e22; } .routine { background: #27ae60; }
        .filters { display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap; }
        .filters div { flex: 1; min-width: 150px; }
    </style>
</head>
<body>
    @auth
    <nav>
        <a href="{{ route('inspections.index') }}">Inspections</a>
        <a href="{{ route('reports.index') }}">Reports</a>
        <span class="spacer"></span>
        <span style="color:#fff">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </nav>
    @endauth

    <main>
        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>