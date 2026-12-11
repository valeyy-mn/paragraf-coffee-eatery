<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - Paragraf Coffee & Eatery</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --cream: #F7F7F5;
            --light: #E8E7E2;
            --stone: #C5C2B9;
            --gray: #77766E;
            --dark: #353631;
        }

        body {
            background: var(--cream);
            color: var(--dark);
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 245px;
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            overscroll-behavior: contain;
            scrollbar-width: thin;
            scrollbar-color: var(--stone) transparent;
            -webkit-overflow-scrolling: touch;
            background: #fff;
            border-right: 1px solid var(--light);
            padding: 25px 18px;
            z-index: 1000;
        }

        .sidebar::-webkit-scrollbar { width: 6px; }
        .sidebar::-webkit-scrollbar-thumb { background: var(--stone); border-radius: 10px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }

        .brand {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand small {
            display: block;
            color: var(--gray);
            font-size: 11px;
            font-weight: 400;
            letter-spacing: 0;
        }

        .nav-label {
            margin: 30px 10px 10px;
            font-size: 10px;
            color: var(--gray);
            font-weight: 700;
            letter-spacing: 1px;
        }

        .sidebar .nav-link {
            color: var(--gray);
            padding: 11px 13px;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: var(--dark);
            background: var(--light);
        }

        .sidebar .nav-link i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 245px;
            padding: 30px;
        }

        .topbar {
            background: #fff;
            border: 1px solid var(--light);
            border-radius: 12px;
            padding: 16px 22px;
            margin-bottom: 25px;
        }

        .content-card {
            background: #fff;
            border: 1px solid var(--light);
            border-radius: 12px;
            padding: 24px;
        }

        .btn-dark-custom {
            background: var(--dark);
            color: #fff;
            border: none;
        }

        .btn-dark-custom:hover {
            background: #55564F;
            color: #fff;
        }

        .form-control,
        .form-select {
            border-color: var(--stone);
            padding: 10px 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--gray);
            box-shadow: 0 0 0 3px rgba(119,118,110,.10);
        }

        .table thead th {
            background: var(--cream);
            color: var(--gray);
            font-size: 12px;
            font-weight: 600;
            padding: 13px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px 13px;
            vertical-align: middle;
        }

        .badge-active {
            background: #E5EFE8;
            color: #386447;
        }

        .badge-inactive {
            background: var(--light);
            color: var(--gray);
        }

        .menu-thumbnail {
            width: 58px;
            height: 58px;
            object-fit: cover;
            border-radius: 8px;
            background: var(--cream);
        }

        .pagination .page-link {
            color: var(--dark);
            border-color: var(--light);
        }

        .pagination .active > .page-link {
            background: var(--dark);
            border-color: var(--dark);
            color: white;
        }

        @media(max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                max-height: none;
                overflow: visible;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            PARAGRAF
            <small>Coffee & Eatery</small>
        </div>

        <div class="nav-label">MENU UTAMA</div>

        <nav class="nav flex-column">

            @if(auth()->user()->role === 'kitchen')
                {{-- Role dapur langsung menggunakan satu halaman antrean pesanan. --}}
            @elseif(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i> Dashboard Admin
                </a>
            @else
                <a href="{{ route('cashier.dashboard') }}" class="nav-link {{ request()->routeIs('cashier.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i> Dashboard
                </a>
            @endif

            @if(auth()->user()->role === 'cashier' || auth()->user()->role === 'admin')
                <a href="{{ route('cashier.orders.index') }}" class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('cashier.orders.*') ? 'active' : '' }}">
                    <span><i class="bi bi-receipt"></i> Pesanan & Pembayaran</span>
                    <span id="pending-orders-badge" class="badge rounded-pill text-bg-danger {{ ($pendingOrderCount ?? 0) > 0 ? '' : 'd-none' }}">{{ $pendingOrderCount ?? 0 }}</span>
                </a>
                <a href="{{ route('cashier.transactions.index') }}" class="nav-link {{ request()->routeIs('cashier.transactions.*') ? 'active' : '' }}"><i class="bi bi-clock-history"></i> Riwayat Transaksi</a>
            @endif

            @if(auth()->user()->role === 'cashier')
                <div class="nav-label">KEUANGAN KASIR</div>
                <a href="{{ route('cashier.cash-transactions.index') }}" class="nav-link {{ request()->routeIs('cashier.cash-transactions.*') ? 'active' : '' }}"><i class="bi bi-arrow-left-right"></i> Pemasukan & Pengeluaran</a>
                <a href="{{ route('cashier.sessions.close') }}" class="nav-link {{ request()->routeIs('cashier.sessions.close*') ? 'active' : '' }}"><i class="bi bi-calculator"></i> Tutup Kasir</a>
            @endif

            @if(auth()->user()->role === 'admin')
                <div class="nav-label">ADMINISTRASI</div>
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="bi bi-people"></i> Manajemen Pengguna</a>
                <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><i class="bi bi-bar-chart"></i> Laporan Penjualan</a>
                <a href="{{ route('admin.activities.index') }}" class="nav-link {{ request()->routeIs('admin.activities.*') ? 'active' : '' }}"><i class="bi bi-clock-history"></i> Riwayat Aktivitas</a>
                <a href="{{ route('admin.cashier-sessions.index') }}" class="nav-link {{ request()->routeIs('admin.cashier-sessions.*') ? 'active' : '' }}"><i class="bi bi-wallet2"></i> Sesi Kasir</a>
            @endif

            @if(auth()->user()->role !== 'kitchen')
            <div class="nav-label">MANAJEMEN</div>

            <a href="{{ route('cashier.categories.index') }}"
               class="nav-link {{ request()->routeIs('cashier.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i>
                Kategori
            </a>

            <a href="{{ route('cashier.menus.index') }}"
               class="nav-link {{ request()->routeIs('cashier.menus.*') ? 'active' : '' }}">
                <i class="bi bi-cup-hot"></i>
                Menu
            </a>


            <a href="{{ route('cashier.tables.index') }}"
            class="nav-link {{ request()->routeIs('cashier.tables.*') ? 'active' : '' }}">
                <i class="bi bi-grid-3x3-gap"></i>
                Tables
            </a>
            @endif

            @if(auth()->user()->role === 'kitchen')
                <a href="{{ route('kitchen.orders.index') }}"
                   class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('kitchen.orders.*') ? 'active' : '' }}">
                    <span><i class="bi bi-list-check"></i> Antrean Pesanan</span>
                    <span id="kitchen-pending-badge" class="badge rounded-pill text-bg-danger {{ ($kitchenQueuedCount ?? 0) > 0 ? '' : 'd-none' }}">{{ $kitchenQueuedCount ?? 0 }}</span>
                </a>
            @endif
        </nav>

        <div class="mt-5 pt-4 border-top">

            <div class="small fw-semibold">
                {{ auth()->user()->name }}
            </div>

            <div class="text-muted small mb-3">
                {{ ['admin' => 'Admin / Owner', 'cashier' => 'Kasir', 'kitchen' => 'Dapur / Barista'][auth()->user()->role] ?? 'Pengguna' }}
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="btn btn-outline-secondary btn-sm w-100">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout
                </button>
            </form>

        </div>

    </aside>

    <main class="main-content">

        <div class="topbar d-flex justify-content-between align-items-center">
            <div>
                <div class="fw-semibold">@yield('page-title')</div>
                <small class="text-muted">Paragraf Coffee & Eatery</small>
            </div>

            <div class="small text-muted">
                {{ now()->format('d M Y') }}
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @if(in_array(auth()->user()->role, ['cashier', 'admin'], true))
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const badge = document.getElementById('pending-orders-badge');
        if (!badge) return;
        const refreshPendingOrders = async () => {
            try {
                const response = await fetch(@json(route('cashier.notifications.order-count')), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!response.ok) return;
                const data = await response.json();
                badge.textContent = data.count;
                badge.classList.toggle('d-none', Number(data.count) < 1);
            } catch (error) {}
        };
        refreshPendingOrders();
        window.setInterval(refreshPendingOrders, 15000);
    });
    </script>
    @endif

    @if(auth()->user()->role === 'kitchen')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const badge = document.getElementById('kitchen-pending-badge');
        const refreshKitchenBadge = async () => {
            try {
                const response = await fetch(@json(route('kitchen.notifications')), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!response.ok) return;
                const data = await response.json();
                if (badge) {
                    badge.textContent = data.count;
                    badge.classList.toggle('d-none', Number(data.count) < 1);
                }
            } catch (error) {
                // Pertahankan angka terakhir jika koneksi sementara terputus.
            }
        };
        refreshKitchenBadge();
        window.setInterval(refreshKitchenBadge, 8000);
    });
    </script>
    @endif

    @stack('scripts')

</body>
</html>
