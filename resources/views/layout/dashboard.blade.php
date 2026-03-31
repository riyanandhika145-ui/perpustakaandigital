<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #eef3f8;
        }

        /* Topbar dashboard */
        .dash-topbar {
            background: #0b2348;
            padding: 16px 0;
        }
        .dash-topbar a.dash-brand {
            font-weight: 900;
            color: #fff;
            font-size: 20px;
            text-decoration: none;
        }

        .btn-logout {
            border: 1px solid rgba(255,255,255,.45);
            color: #fff;
            padding: 10px 16px;
            border-radius: 14px;
            font-weight: 800;
        }
        .btn-logout:hover {
            background: rgba(255,255,255,.08);
            color: #fff;
        }

        /* Sidebar */
        .sidebar {
            background: #ffffff;
            border-radius: 22px;
            box-shadow: 0 10px 30px rgba(2, 8, 23, 0.08);
            padding: 18px;
            position: sticky;
            top: 18px;
        }
        .sidebar-title {
            font-weight: 900;
            color: #0b2348;
            margin-bottom: 12px;
        }
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 14px;
            color: #0b2348;
            font-weight: 800;
            margin-bottom: 8px;
        }
        .sidebar a:hover {
            background: #eef3f8;
        }
        .sidebar a.active {
            background: #0b2348;
            color: #fff;
        }

        /* Content card */
        .content-card {
            background: #ffffff;
            border-radius: 22px;
            box-shadow: 0 10px 30px rgba(2, 8, 23, 0.08);
            padding: 22px;
        }
    </style>
</head>
<body>

    {{-- Topbar --}}
    <header class="dash-topbar">
        <div class="container d-flex justify-content-between align-items-center">
         <a href="{{ 
            Auth::user()->role === 'admin' ? route('admin.dashboard') :
            (Auth::user()->role === 'petugas' ? route('petugas.dashboard') :
            route('user.dashboard')) 
        }}" class="dash-brand"></a>

            <div class="d-flex align-items-center gap-3">
                <div class="text-white fw-bold">
                    <i class="bi bi-person-circle"></i> {{ Auth::user()->name ?? 'User' }}
                </div>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <section class="dash-wrap py-4">
        <div class="container">
            <div class="row g-4">

                {{-- Sidebar --}}
                {{-- Sidebar --}}
<div class="col-lg-3">
    <div class="sidebar">
        <div class="sidebar-title">Menu</div>
        <a href="{{ url('/dashboard') }}" class="{{ Request::is('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ url('/data') }}" class="{{ Request::is('books*') ? 'active' : '' }}">
            <i class="bi bi-book"></i> Data Buku
        </a>
        <a href="{{ url('/categories') }}" class="{{ Request::is('categories*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i> Kategori Buku
        </a>
        <a href="{{ url('/members') }}" class="{{ Request::is('members*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Manajemen Role
        </a>
        <a href="{{ url('/loans') }}" class="{{ Request::is('loans*') ? 'active' : '' }}">
            <i class="bi bi-journal-check"></i> Peminjaman
        </a>
        <a href="{{ url('/settings') }}" class="{{ Request::is('settings*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i> Laporan Peminjaman
        </a>
    </div>
</div>


                {{-- Konten --}}
                <div class="col-lg-9">
                    @yield('content')
                </div>

            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
