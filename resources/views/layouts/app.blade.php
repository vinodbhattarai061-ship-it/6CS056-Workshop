<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Training Institute')</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f8fafc;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #475569;
            --border: #cbd5e1;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --danger: #dc2626;
            --success-bg: #dcfce7;
            --success-text: #166534;
            --error-bg: #fee2e2;
            --error-text: #991b1b;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }
        header {
            background: var(--card);
            border-bottom: 1px solid var(--border);
            padding: 1rem 1.5rem;
        }
        nav {
            max-width: 960px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .brand {
            font-weight: 700;
            color: var(--text);
            text-decoration: none;
        }
        .nav-links {
            display: flex;
            gap: 1rem;
        }
        .nav-links a {
            color: var(--muted);
            text-decoration: none;
            font-weight: 500;
        }
        .nav-links a:hover {
            color: var(--primary);
        }
        main {
            max-width: 960px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 1.5rem;
        }
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }
        h1 { margin: 0; font-size: 1.5rem; }
        .alert-success {
            background: var(--success-bg);
            color: var(--success-text);
            padding: 0.75rem 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
        }
        .alert-error {
            background: var(--error-bg);
            color: var(--error-text);
            padding: 0.75rem 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
        }
        .alert-error h3 {
            margin: 0 0 0.5rem 0;
            font-size: 1rem;
        }
        .alert-error ul {
            margin: 0;
            padding-left: 1.25rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0.5rem;
        }
        th, td {
            border: 1px solid var(--border);
            padding: 0.625rem 0.75rem;
            text-align: left;
        }
        th { background: #f1f5f9; }
        .btn {
            display: inline-block;
            padding: 0.45rem 0.85rem;
            border-radius: 6px;
            border: 1px solid transparent;
            background: var(--primary);
            color: #fff;
            text-decoration: none;
            font-size: 0.9rem;
            cursor: pointer;
        }
        .btn:hover { background: var(--primary-dark); }
        .btn-secondary {
            background: #e2e8f0;
            color: var(--text);
        }
        .btn-secondary:hover { background: #cbd5e1; }
        .btn-danger {
            background: var(--danger);
            color: #fff;
        }
        .actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.35rem;
        }
        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
        }
        input[type="text"],
        input[type="email"],
        input[type="number"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 0.5rem 0.65rem;
            border: 1px solid var(--border);
            border-radius: 6px;
            font: inherit;
        }
        textarea { min-height: 90px; }
        .detail-row { margin-bottom: 0.75rem; }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="{{ route('home') }}" class="brand">Training Institute</a>
            <div class="nav-links">
                <a href="{{ route('students.index') }}">Students</a>
                <a href="{{ route('courses.index') }}">Courses</a>
            </div>
        </nav>
    </header>

    <main>
        <div class="card">
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            @yield('content')
        </div>
    </main>
</body>
</html>
