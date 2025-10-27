<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9fafb;
        }

        /* Sidebar */
        .sidebar {
            min-height: 100vh;
            width: 240px;
            background: #ffffff;
            box-shadow: 2px 0 8px rgba(0,0,0,0.05);
            padding: 20px;
        }
        .sidebar h2 {
            font-weight: 700;
            font-size: 1.8rem;
            letter-spacing: 1px;
            color: #000;
            margin-bottom: 30px;
        }
        .sidebar .nav-link {
            display: flex;
            align-items: center;
            font-weight: 700;
            color: #000;
            text-transform: uppercase;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 6px;
            text-decoration: none !important;
            transition: background 0.2s, color 0.2s;
        }
        .sidebar .nav-link i {
            font-size: 1.2rem;
            margin-right: 10px;
            color: #000;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #f1f5f9;
            color: #000;
        }

        /* Main content */
        .content {
            padding: 30px;
            flex-grow: 1;
        }

        /* Card Hover Effect */
        .hover-card {
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            border: none;
            border-radius: 12px;
        }
        .hover-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.12);
        }

        /* Modern Green Table */
        .table-modern {
            border-collapse: separate;
            border-spacing: 0 4px; /* tighter rows */
            width: 100%;
        }
        .table-modern thead th {
            font-weight: 700; /* bold headers */
            font-size: 1rem; /* bigger than content */
            text-transform: uppercase;
            border: none;
            background-color: #d1fae5; /* soft green header bg */
            color: #065f46; /* dark green text */
            padding: 10px 12px;
        }
        .table-modern tbody tr {
            background: #ffffff;
            border-radius: 6px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.05);
        }
        .table-modern tbody td {
            font-size: 0.85rem; /* smaller than header */
            font-weight: 400;
            border: none;
            padding: 6px 12px; /* narrower padding */
            vertical-align: middle;
        }
        .table-modern tbody tr:hover {
            background: #f0fdf4; /* light green hover */
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar bg-white shadow-sm p-3">
            <h2 class="mb-4 fw-bold" style="font-size: 1.8rem; letter-spacing: 1px;">
                {{ config('app.name') }}
            </h2>

            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> DASHBOARD
            </a>
            <a href="{{ route('products.index') }}" class="nav-link {{ request()->is('products*') ? 'active' : '' }}">
                <i class="bi bi-box-seam me-2"></i> PRODUCTS
            </a>
            <a href="{{ route('orders.index') }}" class="nav-link {{ request()->is('orders') ? 'active' : '' }}">
                <i class="bi bi-receipt-cutoff me-2"></i> ORDERS
            </a>
            <a href="{{ route('reports.index') }}" class="nav-link {{ request()->is('reports') ? 'active' : '' }}">
                <i class="bi bi-graph-up-arrow me-2"></i> REPORTS
            </a>
            <a href="{{ route('orders.cancelled') }}" class="nav-link {{ request()->is('orders/cancelled') ? 'active' : '' }}">
                <i class="bi bi-x-circle me-2"></i> CANCELLED
            </a>
        </div>

        <!-- Main Content -->
        <div class="content w-100">
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
