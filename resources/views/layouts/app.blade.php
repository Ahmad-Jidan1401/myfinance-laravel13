<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'MyFinance')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #263248;
        }

        /* Navbar */
        .navbar {
            background: #ffffff;
            padding: 20px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        }

        .brand {
            color: #2563eb;
            font-size: 25px;
            font-weight: bold;
        }

        .brand span {
            color: #263248;
        }

        .nav-link {
            text-decoration: none;
            color: #64748b;
            font-size: 14px;
        }

        .nav-link:hover {
            color: #2563eb;
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .page-title {
            margin-bottom: 8px;
            font-size: 26px;
        }

        .subtitle {
            color: #718096;
            margin-bottom: 28px;
        }

        /* Button */
        .btn {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #334155;
        }

        /* Dashboard Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .card-label {
            color: #718096;
            font-size: 14px;
            margin-bottom: 13px;
        }

        .card-value {
            font-size: 25px;
            font-weight: bold;
        }

        .income {
            color: #16a36a;
        }

        .expense {
            color: #e34d59;
        }

        .balance {
            color: #2563eb;
        }

        /* Table */
        .table-card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            min-width: 650px;
        }

        .table th,
        .table td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf0f5;
            text-align: left;
            font-size: 14px;
        }

        .table th {
            color: #718096;
            background: #f8fafc;
        }

        /* Transaction Badge */
        .badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .badge-income {
            color: #15803d;
            background: #dcfce7;
        }

        .badge-expense {
            color: #b91c1c;
            background: #fee2e2;
        }

        /* Alert */
        .alert {
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
            background: #dcfce7;
            color: #166534;
        }

        .empty {
            padding: 35px;
            text-align: center;
            color: #94a3b8;
        }

        /* Form */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce3ed;
            border-radius: 8px;
            font-size: 14px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        /* Grafik laporan keuangan */
        .chart-card {
            background: #ffffff;
            padding: 25px;
            border-radius: 13px;
            margin-bottom: 30px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .chart-row {
            display: grid;
            grid-template-columns: 110px 1fr 140px;
            align-items: center;
            gap: 15px;
            margin-top: 25px;
        }

        .chart-label {
            font-size: 14px;
            font-weight: bold;
        }

        .chart-track {
            height: 16px;
            background: #edf1f7;
            border-radius: 20px;
            overflow: hidden;
        }

        .chart-bar-income {
            height: 100%;
            background: #16a36a;
            border-radius: 20px;
        }

        .chart-bar-expense {
            height: 100%;
            background: #e34d59;
            border-radius: 20px;
        }

        .chart-amount {
            font-size: 13px;
            text-align: right;
            font-weight: bold;
        }

        /* Footer */
        .footer {
            text-align: center;
            color: #94a3b8;
            padding: 25px;
            font-size: 13px;
        }

        /* Responsive */
        @media (max-width: 700px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .navbar {
                padding: 18px 20px;
            }

            .container {
                margin-top: 25px;
            }

            .chart-row {
                grid-template-columns: 1fr;
                gap: 8px;
            }

            .chart-amount {
                text-align: left;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">

        <div class="brand">
            My<span>Finance</span>
        </div>

        <div style="display:flex; gap:25px; align-items:center;">

            <a href="{{ route('transactions.index') }}" class="nav-link">
                Dashboard
            </a>

            <a href="{{ route('transactions.report') }}" class="nav-link">
                Laporan
            </a>

        </div>

    </nav>

    <!-- Main Content -->
    <main class="container">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        MyFinance &copy; {{ date('Y') }} -
        Aplikasi Pencatatan Keuangan Pribadi
    </footer>

</body>
</html>