<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel To-Do App')</title>

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --success-soft: #d1fae5;
            --warning-soft: #fef3c7;
            --danger-soft:  #fee2e2;
        }

        body {
            background: #f8fafc;
            font-family: 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh;
        }

        /* ── Navbar ── */
        .navbar-brand { font-weight: 700; font-size: 1.3rem; letter-spacing: -.3px; }
        .navbar-custom { background: var(--primary); box-shadow: 0 2px 8px rgba(79,70,229,.25); }

        /* ── Stat cards ── */
        .stat-card {
            border: none;
            border-radius: 12px;
            padding: 1.2rem 1.5rem;
            transition: transform .15s;
        }
        .stat-card:hover { transform: translateY(-2px); }

        /* ── Task card ── */
        .task-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            transition: box-shadow .15s, transform .15s;
            background: #fff;
        }
        .task-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,.08); transform: translateY(-1px); }
        .task-card.completed { opacity: .7; background: #f9fafb; }
        .task-card.completed .task-title { text-decoration: line-through; color: #94a3b8; }

        /* ── Priority badges ── */
        .badge-high   { background: #fee2e2; color: #dc2626; }
        .badge-medium { background: #fef3c7; color: #d97706; }
        .badge-low    { background: #d1fae5; color: #059669; }

        /* ── Form card ── */
        .form-card { border: none; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,.07); }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 .2rem rgba(79,70,229,.2);
        }

        /* ── Buttons ── */
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-hover); border-color: var(--primary-hover); }
        .btn-check-circle { width: 32px; height: 32px; border-radius: 50%; border: 2px solid #cbd5e1;
            background: transparent; display: flex; align-items: center; justify-content: center;
            transition: all .15s; cursor: pointer; }
        .btn-check-circle:hover { border-color: #22c55e; background: #f0fdf4; }
        .btn-check-circle.done { border-color: #22c55e; background: #22c55e; color: #fff; }

        /* ── Filter pills ── */
        .filter-pill { border-radius: 20px; padding: .35rem 1rem; font-size: .85rem;
            border: 1.5px solid #e2e8f0; color: #64748b; background: #fff; text-decoration: none;
            transition: all .15s; }
        .filter-pill:hover, .filter-pill.active {
            background: var(--primary); color: #fff; border-color: var(--primary); }

        /* ── Empty state ── */
        .empty-state { padding: 3rem; text-align: center; color: #94a3b8; }
        .empty-icon { font-size: 3.5rem; margin-bottom: 1rem; opacity: .4; }
    </style>
</head>
<body>

    {{-- ── Navbar ── --}}
    <nav class="navbar navbar-dark navbar-custom mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('tasks.index') }}">
                <i class="bi bi-check2-square me-2"></i>TaskFlow
            </a>
            <a href="{{ route('tasks.create') }}" class="btn btn-light btn-sm fw-semibold">
                <i class="bi bi-plus-lg me-1"></i>New Task
            </a>
        </div>
    </nav>

    <div class="container pb-5">

        {{-- ── Flash messages ── --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 mb-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 mb-3" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    {{-- Bootstrap 5 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>