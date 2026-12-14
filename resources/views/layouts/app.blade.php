<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Perpustakaan')</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        .navbar {
            background: #1e3a5f;
            color: white;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            font-size: 22px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logout {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
        }

        .container {
            display: flex;
            min-height: calc(100vh - 65px);
        }

        .sidebar {
            width: 230px;
            flex-shrink: 0;
            background: white;
            padding: 25px 15px;
            box-shadow: 2px 0 8px rgba(0,0,0,0.05);
        }

        .sidebar h3 {
            margin-bottom: 20px;
            padding-left: 10px;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #333;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #e9f0f8;
            color: #1e3a5f;
        }

        .content {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .content h1 {
            margin-bottom: 8px;
        }

        .welcome {
            color: #777;
            margin-bottom: 25px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.06);
        }

        .card h3 {
            color: #777;
            font-size: 15px;
            margin-bottom: 12px;
        }

        .card .number {
            font-size: 32px;
            font-weight: bold;
            color: #1e3a5f;
        }

        .menu-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        .menu-section h2 {
            margin-bottom: 20px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .menu-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            text-decoration: none;
            color: #333;
        }

        .menu-card:hover {
            background: #f5f8fc;
        }

        .menu-card h3 {
            margin-bottom: 8px;
            color: #1e3a5f;
        }

        .menu-card p {
            color: #777;
            font-size: 14px;
        }

        @media (max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .menu-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                display: none;
            }

            .content {
                padding: 20px;
            }

            .cards,
            .menu-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            background: white;
            border-radius: 8px;
        }

        .crud-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .crud-table th,
        .crud-table td {
            border: 1px solid #ddd;
            padding: 12px 15px;
            text-align: left;
            vertical-align: middle;
        }

        .crud-table thead th {
            background: #1e3a5f;
            color: white;
            font-weight: 600;
        }

        .crud-table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }

        .crud-table tbody tr:hover {
            background: #e9f0f8;
        }

        .crud-table th {
            white-space: nowrap;
        }
        
        .add-button {
            display: inline-block;
            margin-bottom: 15px;
            background: #1e3a5f;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
        }

        .edit-button {
            display: inline-block;
            background: #1e3a5f;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
        }

        .delete-button {
            display: inline-block;
            background: #dc2626;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
        }

        .show-button {
            display: inline-block;
            background: #25eb3f;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
        }


        /* PAGE HEADER */
        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 26px;
            color: #1e3a5f;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #777;
            font-size: 14px;
        }

        /* FORM CARD */
        .form-card,
        .detail-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.06);
            max-width: 900px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        .form-control {
            display: block;
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            font-family: Arial, sans-serif;
            background: white;
        }

        .form-control:focus {
            outline: none;
            border-color: #1e3a5f;
            box-shadow: 0 0 0 3px rgba(30,58,95,0.12);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .field-error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 6px;
        }

        /* FORM BUTTONS */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .btn {
            display: inline-block;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
            font-family: Arial, sans-serif;
        }

        .btn-primary {
            background: #1e3a5f;
            color: white;
        }

        .btn-primary:hover {
            background: #294d78;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #565e64;
        }

        /* DETAIL PAGE */
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0;
        }

        .detail-item {
            padding: 18px 15px;
            border-bottom: 1px solid #eee;
        }

        .detail-item.full-width {
            grid-column: 1 / -1;
        }

        .detail-label {
            display: block;
            color: #777;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .detail-value {
            font-size: 15px;
            font-weight: 600;
            color: #333;
            overflow-wrap: anywhere;
        }

        .stock-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 5px;
            background: #e9f0f8;
            color: #1e3a5f;
        }

        /* RESPONSIVE FORM */
        @media (max-width: 700px) {
            .form-grid,
            .detail-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full-width,
            .detail-item.full-width {
                grid-column: auto;
            }

            .form-card,
            .detail-card {
                padding: 18px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .form-actions .btn {
                text-align: center;
            }
        }

        .book-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .book-info {
            padding: 9px 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background: white;
        }

        .book-info strong {
            display: block;
            color: #333;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .book-info small {
            color: #777;
            font-size: 12px;
        }

        .loan-book-section {
            margin-top: 25px;
        }

        .loan-book-section h2 {
            font-size: 19px;
            color: #1e3a5f;
            margin-bottom: 8px;
        }

        .loan-book-section > p {
            color: #777;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .loan-book-item {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 18px;
            margin-bottom: 15px;
            background: #fafbfc;
        }

        .loan-book-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .loan-book-header h3 {
            color: #1e3a5f;
            font-size: 15px;
        }

        .btn-add {
            background: #198754;
            color: white;
        }

        .btn-add:hover {
            background: #146c43;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 7px 12px;
        }

        .btn-delete:hover {
            background: #bb2d3b;
        }

        .loan-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .loan-table th,
        .loan-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        .loan-table th {
            background: #1e3a5f;
            color: white;
        }

        .loan-table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }

        @media (max-width: 700px) {
            .loan-book-header {
                align-items: flex-start;
                gap: 10px;
                flex-direction: column;
            }
        }

        .return-table td {
            vertical-align: middle;
        }

        .return-fine {
            color: #dc3545;
            font-weight: 600;
        }

        .return-fine.no-fine {
            color: #198754;
        }

    </style>

    @stack('styles')
</head>

<body>

    <nav class="navbar">
        <h2>Perpustakaan</h2>

        <div class="user-info">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <div class="container">

        <!-- SIDEBAR -->
        <aside class="sidebar">
            <h3>Menu</h3>

            <a href="{{ route('dashboard') }}"
                class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('buku.index') }}"
                class="{{ request()->routeIs('buku.*') ? 'active' : '' }}">
                Buku
            </a>

            <a href="{{ route('kategori.index') }}"
                class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                Kategori
            </a>

            <a href="{{ route('anggota.index') }}"
                class="{{ request()->routeIs('anggota.*') ? 'active' : '' }}">
                Anggota
            </a>

            <a href="{{ route('petugas.index') }}"
                class="{{ request()->routeIs('petugas.*') ? 'active' : '' }}">
                Petugas
            </a>

            <a href="{{ route('admin.index') }}"
                class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">
                Admin
            </a>

            <a href="{{ route('peminjaman.index') }}"
                class="{{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                Peminjaman
            </a>

            <a href="{{ route('pengembalian.index') }}"
                class="{{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">
                Pengembalian
            </a>
        </aside>

        <!-- CONTENT -->
        <main class="content">

            @yield('content')

        </main>

    </div>

    @stack('scripts')

</body>
</html>