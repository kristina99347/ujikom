<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Member Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #f7f5ff;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 220px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #ffdfe5, #e8e8ff);
            padding-top: 20px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.08);
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            font-size: 15px;
            color: #4b5563;
            font-weight: 500;
            margin-bottom: 4px;
            border-radius: 10px;
            transition: 0.2s;
            text-decoration: none;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #e0d7f5;
            color: #6366f1;
            font-weight: 600;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 220px;
            padding: 30px;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            height: 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
            padding: 0 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            border-radius: 0 0 15px 15px;
            margin-bottom: 20px;
        }

        /* ===== PASTEL CARD ===== */
        .card-pastel {
            border-radius: 15px;
            border: none;
            background: #fff;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.06);
            transition: 0.3s;
        }

        .card-pastel:hover {
            transform: translateY(-3px);
        }

        h3 {
            font-weight: 700;
            color: #4c4b63;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h5 class="text-center mb-4 fw-bold">🌸 Member Panel</h5>
        <a href="{{ route('member.dashboard') }}" class="{{ request()->routeIs('member.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('member.toko') }}" class="{{ request()->routeIs('member.toko*') ? 'active' : '' }}">Toko Saya</a>
        <a href="{{ route('member.produk') }}" class="{{ request()->routeIs('member.produk*') ? 'active' : '' }}">Produk Saya</a>
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-danger">
           Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- TOPBAR -->
        <div class="topbar">
            <h3>@yield('title')</h3>
        </div>

        <!-- PAGE CONTENT -->
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
