
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - Inventory IT</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #172554;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar h4 {
            color: white;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        /* KONTEN UTAMA */
        .main-content {
    margin-left: 250px;
    width: calc(100% - 250px);
    min-height: 100vh;
    padding: 30px;
    box-sizing: border-box;
    overflow-x: auto;
    position: relative;
}
        /* TOPBAR */
        .topbar {
            background: white;
            padding: 18px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        /* CARD */
        .content-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
            width: 100%;
            max-width: 100%;
        }

        /* TABEL */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                min-height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 15px;
                overflow-x: hidden;
            }

            .topbar {
                padding: 15px;
                flex-wrap: wrap;
                gap: 15px;
            }

            .content-card {
                padding: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <h4>
            <i class="bi bi-pc-display"></i> INVENTORY IT
        </h4>

        <small class="text-secondary px-3">MENU UTAMA</small>

        <!-- KATEGORI ASET -->
        <a href="{{ route('categories.index') }}"
           class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="bi bi-grid me-2"></i>
            Kategori Aset
        </a>

        <!-- DATA ASET -->
        <a href="{{ route('assets.index') }}"
           class="{{ request()->routeIs('assets.*') ? 'active' : '' }}">
            <i class="bi bi-laptop me-2"></i>
            Data Aset
        </a>

        <!-- LOKASI -->
        <a href="#">
            <i class="bi bi-geo-alt me-2"></i>
            Lokasi
        </a>

        <!-- DEPARTEMEN -->
        <a href="#">
            <i class="bi bi-building me-2"></i>
            Departemen
        </a>

        <!-- MUTASI -->
        <a href="#">
            <i class="bi bi-arrow-left-right me-2"></i>
            Mutasi Aset
        </a>

        <!-- MAINTENANCE -->
        <a href="#">
            <i class="bi bi-tools me-2"></i>
            Maintenance
        </a>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- TOPBAR -->
        <div class="topbar d-flex justify-content-between align-items-center">

            <div>
                <h5 class="mb-0">Inventory IT Management</h5>
                <small class="text-muted">
                    Sistem Pengelolaan Aset IT Perusahaan
                </small>
            </div>

            <div class="d-flex align-items-center gap-3 flex-wrap">

                <span class="badge bg-primary p-2">
                    {{ Auth::user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </button>
                </form>

            </div>

        </div>

        <!-- ISI HALAMAN -->
        @yield('content')

    </main>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
