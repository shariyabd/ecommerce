@extends('layouts.app')

@section('content')
    {{-- Navbar — same as dashboard --}}
    <nav class="navbar">
        <a href="{{ route('inventory.products.index') }}" class="brand">📦 Inventory Management</a>
        <div class="nav-right">
            <span class="user-name">{{ session('sso_user.name', 'User') }}</span>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div style="display:flex; min-height:calc(100vh - 56px);">
        {{-- Sidebar --}}
        <aside class="inv-sidebar">
            <a href="{{ route('inventory.products.index') }}"
               class="{{ request()->routeIs('inventory.products.*', 'inventory.dashboard') ? 'active' : '' }}">
                🏷️ Products
            </a>
            <a href="{{ route('inventory.journal-entries') }}"
               class="{{ request()->routeIs('inventory.journal-entries') ? 'active' : '' }}">
                📒 Journal Entries
            </a>
            <a href="{{ route('inventory.reports') }}"
               class="{{ request()->routeIs('inventory.reports') ? 'active' : '' }}">
                📊 Financial Report
            </a>
            <div style="flex:1;"></div>
            <a href="{{ route('dashboard') }}" style="font-size:.8rem; color:#6b7280;">
                ← Back to Dashboard
            </a>
        </aside>

        {{-- Main --}}
        <main class="inv-main">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            @yield('inv-content')
        </main>
    </div>

    <style>
        /* ─── Sidebar ─── */
        .inv-sidebar {
            width: 230px;
            background: #fff;
            border-right: 1px solid #e5e7eb;
            padding: 1.25rem .75rem;
            display: flex;
            flex-direction: column;
            gap: .25rem;
        }

        .inv-sidebar a {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .6rem .9rem;
            color: #374151;
            text-decoration: none;
            border-radius: 8px;
            font-size: .875rem;
            font-weight: 500;
            transition: all .15s;
        }

        .inv-sidebar a:hover {
            background: #f0fdf4;
            color: #166534;
        }

        .inv-sidebar a.active {
            background: #166534;
            color: #fff;
        }

        /* ─── Main Area ─── */
        .inv-main {
            flex: 1;
            padding: 1.75rem 2rem;
            overflow-y: auto;
        }

        /* ─── Page Header ─── */
        .page-header {
            margin-bottom: 1.5rem;
        }

        .page-header h1 {
            font-size: 1.4rem;
            font-weight: 700;
            color: #111827;
        }

        .page-header p {
            color: #6b7280;
            font-size: .875rem;
            margin-top: .2rem;
        }

        /* ─── Stat Cards ─── */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: .75rem;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 1.1rem 1.25rem;
            box-shadow: 0 1px 4px rgba(0,0,0,.04);
        }

        .stat-card .label {
            font-size: .7rem;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: .04em;
            font-weight: 600;
        }

        .stat-card .value {
            font-size: 1.35rem;
            font-weight: 700;
            margin-top: .25rem;
            color: #111827;
        }

        .stat-card .value.green { color: #166534; }
        .stat-card .value.red { color: #dc2626; }
        .stat-card .value.blue { color: #2563eb; }
        .stat-card .value.yellow { color: #ca8a04; }

        /* ─── Tables ─── */
        .table-wrap {
            overflow-x: auto;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            background: #fff;
            box-shadow: 0 1px 4px rgba(0,0,0,.04);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: .875rem;
        }

        thead {
            background: #f0fdf4;
        }

        th {
            padding: .65rem 1rem;
            text-align: left;
            font-weight: 600;
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #166534;
            white-space: nowrap;
        }

        td {
            padding: .65rem 1rem;
            border-top: 1px solid #f3f4f6;
            white-space: nowrap;
            color: #374151;
        }

        tbody tr:hover {
            background: #fafafa;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }

        /* ─── Override app.blade buttons for inventory ─── */
        .inv-main .btn {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            width: auto;
            padding: .55rem 1.1rem;
            font-size: .875rem;
        }

        .btn-sm {
            padding: .35rem .75rem;
            font-size: .8125rem;
        }

        .btn-success {
            background: #16a34a;
            color: #fff;
        }

        .btn-success:hover {
            background: #15803d;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid #d1d5db;
            color: #374151;
        }

        .btn-outline:hover {
            border-color: #166534;
            color: #166534;
            background: #f0fdf4;
        }

        /* ─── Forms ─── */
        .form-group {
            margin-bottom: 1.15rem;
        }

        .form-group label {
            display: block;
            font-size: .8125rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: .35rem;
        }

        .form-control {
            width: 100%;
            padding: .6rem .9rem;
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            color: #1f2937;
            font-size: .875rem;
            font-family: inherit;
            transition: border-color .15s, box-shadow .15s;
        }

        .form-control:focus {
            outline: none;
            border-color: #166534;
            box-shadow: 0 0 0 3px rgba(22,101,52,.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: .75rem;
        }

        /* ─── Badges ─── */
        .badge {
            display: inline-block;
            padding: .15rem .55rem;
            font-size: .75rem;
            font-weight: 600;
            border-radius: 999px;
        }

        .badge-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .badge-danger {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .badge-info {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
        }

        /* ─── Journal Entry Cards ─── */
        .journal-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: .75rem;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,.04);
        }

        .journal-card .j-header {
            padding: .9rem 1.15rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: background .15s;
        }

        .journal-card .j-header:hover {
            background: #f9fafb;
        }

        .journal-card .j-header .j-title {
            font-weight: 600;
            font-size: .9rem;
            color: #111827;
        }

        .journal-card .j-header .j-date {
            font-size: .8rem;
            color: #6b7280;
        }

        .journal-card .j-body {
            border-top: 1px solid #e5e7eb;
        }

        /* ─── Filter Bar ─── */
        .filter-bar {
            display: flex;
            align-items: flex-end;
            gap: .75rem;
            margin-bottom: 1.25rem;
            flex-wrap: wrap;
        }

        .filter-bar .form-group {
            margin-bottom: 0;
        }

        .hidden { display: none; }

        /* ─── Responsive ─── */
        @media (max-width: 768px) {
            .inv-sidebar {
                display: none;
            }

            .inv-main {
                padding: 1.25rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .stat-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
@endsection
