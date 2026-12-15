<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')SPK TOPSIS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #1e293b;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px 15px;
        }

        .sidebar .brand {
            color: white;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            padding: 15px 0 25px;
            border-bottom: 1px solid #475569;
            margin-bottom: 20px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #2563eb;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px;
        }

        .topbar {
            background-color: white;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">

        <div class="brand">
            SPK TOPSIS
            <div class="small fw-normal mt-1">Penilaian Kinerja Mitra</div>
        </div>

        <a href="{{ route('dashboard') }}"
            class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('mitra.index') }}"
            class="nav-link {{ request()->routeIs('mitra.*') ? 'active' : '' }}">
            Data Mitra
        </a>

        <a href="{{ route('kriteria.index') }}"
            class="nav-link {{ request()->routeIs('kriteria.*') ? 'active' : '' }}">
            Data Kriteria
        </a>

        <a href="{{ route('periode.index') }}"
            class="nav-link {{ request()->routeIs('periode.*') ? 'active' : '' }}">
            Periode Penilaian
        </a>

        <a href="{{ route('penilaian.index') }}"
            class="nav-link {{ request()->routeIs('penilaian.*') ? 'active' : '' }}">
            Data Penilaian
        </a>

        <a href="{{ route('topsis.index') }}"
            class="nav-link {{ request()->routeIs('topsis.*') ? 'active' : '' }}">
            <p>Perhitungan TOPSIS</p>
        </a>

        <a href="{{ route('hasil.index') }}"
            class="nav-link {{ request()->routeIs('hasil.*') ? 'active' : '' }}">
            <p>Hasil Perangkingan</p>
        </a>

        <hr class="border-secondary">

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger w-100">
                Logout
            </button>
        </form>

    </div>

    <div class="main-content">

        <div class="topbar d-flex justify-content-between align-items-center">
            <div>
                <strong>Administrator</strong>
            </div>

            <div class="text-muted">
                {{ session('nama') }}
            </div>
        </div>

        @yield('content')

    </div>

</body>

</html>