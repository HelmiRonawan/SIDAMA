<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - SIDAMA</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, Helvetica, sans-serif; background: #f1f5f9; color: #1e293b; min-height: 100vh; }

        /* ===== NAVBAR ===== */
        nav {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #fff;
            padding: 0 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 60px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-brand {
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #fff;
            text-decoration: none;
        }
        .nav-brand span { color: #60a5fa; }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
            flex: 1;
            margin: 0 24px;
        }
        .nav-link {
            color: #94a3b8;
            text-decoration: none;
            font-size: 14px;
            padding: 6px 14px;
            border-radius: 6px;
            transition: all 0.2s;
        }
        .nav-link:hover { color: #fff; background: rgba(255,255,255,0.08); }
        .nav-link.active { color: #fff; background: rgba(96,165,250,0.2); border: 1px solid rgba(96,165,250,0.3); }
        .nav-right { display: flex; align-items: center; gap: 12px; }
        .nav-user { font-size: 13px; color: #cbd5e1; }
        .badge-role {
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 99px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .badge-admin    { background: #fef08a; color: #713f12; }
        .badge-petugas  { background: #bfdbfe; color: #1e3a5f; }
        .badge-mobile   { background: #d1fae5; color: #064e3b; }
        .btn-logout {
            background: #ef4444;
            color: #fff;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            transition: background 0.2s;
        }
        .btn-logout:hover { background: #dc2626; }

        /* ===== CONTENT ===== */
        .container { padding: 28px 32px; max-width: 1280px; margin: 0 auto; }

        /* ===== ALERTS ===== */
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success { background: #dcfce7; color: #166534; border-left: 4px solid #22c55e; }
        .alert-error   { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }

        /* ===== TABLE ===== */
        .table-wrap { background: #fff; border-radius: 10px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 11px 14px; font-size: 14px; text-align: left; }
        th { background: #f8fafc; color: #475569; font-weight: 600; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid #e2e8f0; }
        td { border-bottom: 1px solid #f1f5f9; color: #334155; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f8fafc; }

        /* ===== BUTTONS ===== */
        .btn { display: inline-block; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; text-decoration: none; border: none; transition: all 0.2s; }
        .btn-primary   { background: #2563eb; color: #fff; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-warning   { background: #f59e0b; color: #fff; }
        .btn-warning:hover { background: #d97706; }
        .btn-danger    { background: #ef4444; color: #fff; }
        .btn-danger:hover { background: #dc2626; }
        .btn-ghost     { background: none; border: none; cursor: pointer; padding: 0; }
        .link-edit     { color: #2563eb; font-size: 14px; text-decoration: none; margin-right: 10px; }
        .link-edit:hover { text-decoration: underline; }
        .link-delete   { color: #dc2626; font-size: 14px; background: none; border: none; cursor: pointer; padding: 0; }
        .link-delete:hover { text-decoration: underline; }

        /* ===== FORM ===== */
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; margin-bottom: 5px; font-size: 14px; font-weight: 500; color: #374151; }
        .form-control {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.2s;
            background: #fff;
        }
        .form-control:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.12); }
        .form-errors { background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 6px; margin-bottom: 18px; font-size: 14px; border-left: 4px solid #ef4444; }
        .form-errors ul { margin: 0; padding-left: 18px; }

        /* ===== PAGE HEADER ===== */
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .page-header h2 { font-size: 20px; font-weight: 700; color: #0f172a; }

        /* ===== SEARCH ===== */
        .search-bar { display: flex; gap: 8px; margin-bottom: 16px; }
        .search-bar input { flex: 1; max-width: 320px; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; }
        .search-bar button { padding: 8px 16px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; }
        .search-bar a { padding: 8px 14px; color: #64748b; text-decoration: none; font-size: 14px; }

        /* ===== PAGINATION ===== */
        .pagination-wrap { padding: 12px 16px; display: flex; justify-content: flex-end; }
        .pagination-wrap .pagination { display: flex; gap: 4px; list-style: none; }
        .pagination-wrap .pagination li a,
        .pagination-wrap .pagination li span {
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 13px;
            text-decoration: none;
            border: 1px solid #e2e8f0;
            color: #374151;
        }
        .pagination-wrap .pagination li.active span { background: #2563eb; color: #fff; border-color: #2563eb; }
        .pagination-wrap .pagination li a:hover { background: #f1f5f9; }

        /* ===== STAT CARDS ===== */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card { background: #fff; border-radius: 10px; padding: 20px 24px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); border-left: 4px solid #2563eb; }
        .stat-card.green  { border-color: #22c55e; }
        .stat-card.purple { border-color: #8b5cf6; }
        .stat-card .stat-num { font-size: 32px; font-weight: 700; color: #0f172a; }
        .stat-card .stat-label { font-size: 13px; color: #64748b; margin-top: 2px; }

        /* ===== FORM CARD ===== */
        .form-card { background: #fff; border-radius: 10px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); padding: 28px 32px; max-width: 560px; }

        /* ===== EMPTY STATE ===== */
        .empty-state { text-align: center; padding: 40px; color: #94a3b8; font-size: 15px; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('dashboard') }}" class="nav-brand">SID<span>AMA</span></a>

        <div class="nav-links">
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('mahasiswa.index') }}"
               class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">
                Data Mahasiswa
            </a>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('users.index') }}"
               class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                Manajemen User
            </a>
            @endif
        </div>

        <div class="nav-right">
            @php $role = auth()->user()->role; @endphp
            <span class="badge-role {{ $role === 'admin' ? 'badge-admin' : ($role === 'petugas' ? 'badge-petugas' : 'badge-mobile') }}">
                {{ auth()->user()->role_label }}
            </span>
            <span class="nav-user">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>

