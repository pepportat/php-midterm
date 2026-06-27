<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TaskFlow')</title>

    {{-- Bootstrap base --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@300;400;500&family=Fraunces:ital,wght@0,300;0,600;1,300&display=swap" rel="stylesheet">

    <style>
        /* ── Design tokens ── */
        :root {
            --bg:        #0e0f11;
            --surface:   #16181c;
            --surface2:  #1e2128;
            --border:    #2a2d35;
            --text:      #e8e9ec;
            --muted:     #6b7280;
            --accent:    #6ee7b7;
            --warn:      #fbbf24;
            --danger:    #f87171;
            --pending:   #fbbf24;
            --done:      #6ee7b7;
        }

        /* ── Base ── */
        *, *::before, *::after { box-sizing: border-box; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Mono', monospace;
            font-size: 13px;
            min-height: 100vh;
        }

        h1, h2, h3 {
            font-family: 'Fraunces', serif;
            font-weight: 300;
            letter-spacing: -0.02em;
        }

        /* ── Navbar ── */
        .app-nav {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 2rem;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .app-nav .brand {
            font-family: 'Fraunces', serif;
            font-weight: 600;
            font-size: 16px;
            color: var(--accent);
            text-decoration: none;
            letter-spacing: -0.03em;
        }

        .app-nav .brand span {
            color: var(--muted);
            font-weight: 300;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .nav-link {
            color: var(--muted);
            text-decoration: none;
            font-size: 12px;
            transition: color 0.2s;
        }

        .nav-link:hover {
            color: var(--text);
        }

        /* ── Container ── */
        .app-body {
            max-width: 900px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem;
        }

        /* ── Flash message ── */
        .flash {
            background: color-mix(in srgb, var(--accent) 10%, transparent);
            border: 1px solid color-mix(in srgb, var(--accent) 30%, transparent);
            color: var(--accent);
            border-radius: 6px;
            padding: 10px 16px;
            margin-bottom: 1.5rem;
            font-size: 12px;
        }

        /* ── Buttons ── */
        .btn-accent {
            background: var(--accent);
            color: #0e0f11;
            border: none;
            padding: 7px 16px;
            border-radius: 6px;
            font-family: 'DM Mono', monospace;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: opacity 0.15s;
        }
        .btn-accent:hover { opacity: 0.85; color: #0e0f11; }

        .btn-ghost {
            background: transparent;
            color: var(--muted);
            border: 1px solid var(--border);
            padding: 5px 12px;
            border-radius: 6px;
            font-family: 'DM Mono', monospace;
            font-size: 11px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s;
        }
        .btn-ghost:hover { border-color: var(--text); color: var(--text); }

        .btn-danger-ghost {
            background: transparent;
            color: var(--muted);
            border: 1px solid transparent;
            padding: 5px 12px;
            border-radius: 6px;
            font-family: 'DM Mono', monospace;
            font-size: 11px;
            cursor: pointer;
            transition: all 0.15s;
        }
        .btn-danger-ghost:hover { color: var(--danger); border-color: var(--danger); }

        /* ── Filter pills ── */
        .filter-bar {
            display: flex;
            gap: 6px;
            margin-bottom: 1.5rem;
        }

        .pill {
            padding: 4px 14px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--muted);
            font-family: 'DM Mono', monospace;
            font-size: 11px;
            text-decoration: none;
            transition: all 0.15s;
        }
        .pill:hover { border-color: var(--text); color: var(--text); }
        .pill.active-all    { background: var(--surface2); border-color: var(--text); color: var(--text); }
        .pill.active-pending{ background: color-mix(in srgb, var(--warn) 15%, transparent); border-color: var(--warn); color: var(--warn); }
        .pill.active-done   { background: color-mix(in srgb, var(--done) 15%, transparent); border-color: var(--done); color: var(--done); }

        /* ── Task table ── */
        .task-table {
            width: 100%;
            border-collapse: collapse;
        }

        .task-table th {
            text-align: left;
            padding: 10px 14px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
        }

        .task-table td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        .task-table tr:last-child td { border-bottom: none; }

        .task-table tr { transition: background 0.1s; }
        .task-table tr:hover td { background: var(--surface2); }

        .task-title { font-weight: 500; color: var(--text); }
        .task-desc  { color: var(--muted); font-size: 11px; margin-top: 2px; }

        /* ── Status badge ── */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: all 0.2s;
        }
        .status-badge::before {
            content: '';
            width: 5px; height: 5px;
            border-radius: 50%;
            background: currentColor;
        }
        .status-pending {
            color: var(--pending);
            background: color-mix(in srgb, var(--pending) 12%, transparent);
            border: 1px solid color-mix(in srgb, var(--pending) 30%, transparent);
        }
        .status-done {
            color: var(--done);
            background: color-mix(in srgb, var(--done) 12%, transparent);
            border: 1px solid color-mix(in srgb, var(--done) 30%, transparent);
        }

        /* ── Toggle button ── */
        .toggle-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
        }
        .toggle-btn .status-badge:hover { opacity: 0.7; }

        .toggle-btn.loading .status-badge {
            opacity: 0.5;
            pointer-events: none;
        }

        /* ── Due date ── */
        .due-date { color: var(--muted); font-size: 11px; }
        .due-date.overdue { color: var(--danger); }
        .due-done { color: var(--done); }
        .due-future { color: var(--warn); }

        /* ── Empty state ── */
        .empty-state {
            text-align: center;
            padding: 4rem 0;
            color: var(--muted);
        }
        .empty-state .icon { font-size: 2rem; margin-bottom: 1rem; }

        /* ── Pagination ── */
        .pagination { gap: 4px; }
        .page-link {
            background: var(--surface) !important;
            border: 1px solid var(--border) !important;
            color: var(--muted) !important;
            font-family: 'DM Mono', monospace;
            font-size: 12px;
            border-radius: 6px !important;
            padding: 5px 11px;
            transition: all 0.15s;
        }
        .page-link:hover { border-color: var(--text) !important; color: var(--text) !important; }
        .page-item.active .page-link {
            background: var(--accent) !important;
            border-color: var(--accent) !important;
            color: #0e0f11 !important;
        }
        .page-item.disabled .page-link { opacity: 0.3; }

        /* ── Form styles ── */
        .form-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 2rem;
        }
        .form-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
            margin-bottom: 6px;
        }
        .form-control, .form-select {
            background: var(--bg) !important;
            border: 1px solid var(--border) !important;
            color: var(--text) !important;
            font-family: 'DM Mono', monospace !important;
            font-size: 13px !important;
            border-radius: 6px !important;
            padding: 8px 12px !important;
            transition: border-color 0.15s !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent) !important;
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--accent) 15%, transparent) !important;
            outline: none !important;
        }
        .form-control::placeholder { color: var(--muted) !important; }

        input[type="date"]::-webkit-calendar-picker-indicator { filter: invert(1); }

        .alert-danger-custom {
            background: color-mix(in srgb, var(--danger) 10%, transparent);
            border: 1px solid color-mix(in srgb, var(--danger) 30%, transparent);
            color: var(--danger);
            border-radius: 6px;
            padding: 12px 16px;
            margin-bottom: 1rem;
            font-size: 12px;
        }
    </style>
</head>
<body>

<nav class="app-nav">
    <div class="nav-left">
        <a href="{{ route('tasks.index') }}" class="brand">Activites</a>
        <a href="{{ route('groups.index') }}" class="brand">Groups</a>
    </div>
    <div class="nav-right">
        @auth
            <a href="{{ route('tasks.create') }}" class="btn-accent">Plan activity</a>
            <a href="{{ route('groups.create') }}" class="btn-accent">Create Group</a>
            <a href="{{ route('profile.edit') }}" class="nav-link">Profile</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit" class="nav-link" style="background:none; border:none; cursor:pointer; padding:0;">Logout</button>
            </form>
        @endauth
        @guest
            <a href="{{ route('login') }}" class="nav-link">Login</a>
            <a href="{{ route('register') }}" class="nav-link">Register</a>
        @endguest
    </div>
</nav>

<div class="app-body">

    @if(session('success'))
        <div class="flash">✓ &nbsp;{{ session('success') }}</div>
    @endif

    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>