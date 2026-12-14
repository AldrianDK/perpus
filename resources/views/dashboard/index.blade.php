<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Perpustakaan</title>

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

        .role {
            background: #ffffff22;
            padding: 7px 12px;
            border-radius: 6px;
            text-transform: capitalize;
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

        .sidebar a:hover {
            background: #e9f0f8;
            color: #1e3a5f;
        }

        .content {
            flex: 1;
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

            .cards {
                grid-template-columns: 1fr;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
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

            <a href="{{ route('dashboard') }}">
                Dashboard
            </a>

            <a href="{{ route('buku.index') }}">
                Buku
            </a>

            <a href="{{ route('kategori.index') }}">
                Kategori
            </a>

            <a href="{{ route('anggota.index') }}">
                Anggota
            </a>

            <a href="{{ route('petugas.index') }}">
                Petugas
            </a>

            <a href="{{ route('admin.index') }}">
                Admin
            </a>

            <a href="{{ route('peminjaman.index') }}">
                Peminjaman
            </a>

            <a href="{{ route('pengembalian.index') }}">
                Pengembalian
            </a>

        </aside>


        <!-- CONTENT -->

        <main class="content">

            <h1>Dashboard</h1>

            <p class="welcome">
                Selamat datang di Sistem Perpustakaan.
                <strong>Admin</strong>.
            </p>


            <!-- Statistik -->

            <div class="cards">

                <div class="card">
                    <h3>Total Buku</h3>
                    <div class="number">
                        {{ $totalBuku }}
                    </div>
                </div>


                <div class="card">
                    <h3>Total Anggota</h3>
                    <div class="number">
                        {{ $totalAnggota }}
                    </div>
                </div>


                <div class="card">
                    <h3>Sedang Dipinjam</h3>
                    <div class="number">
                        {{ $Dipinjam }}
                    </div>
                </div>


                <div class="card">
                    <h3>Terlambat</h3>
                    <div class="number">
                        {{ $Terlambat }}
                    </div>
                </div>

            </div>
            
            <!-- Data Terlambat -->

            <div class="menu-section" style="margin-bottom: 30px;">

                <h2>Data Peminjaman Terlambat</h2>

                @if($dataTerlambat->count() > 0)

                    <div style="overflow-x: auto;">

                        <table style="width: 100%; border-collapse: collapse;">

                            <thead>
                                <tr style="background: #1e3a5f; color: white;">

                                    <th style="padding: 12px; text-align: left;">
                                        No
                                    </th>

                                    <th style="padding: 12px; text-align: left;">
                                        Nama Anggota
                                    </th>

                                    <th style="padding: 12px; text-align: left;">
                                        Judul Buku
                                    </th>

                                    <th style="padding: 12px; text-align: left;">
                                        Tanggal Jatuh Tempo
                                    </th>

                                    <th style="padding: 12px; text-align: left;">
                                        Status
                                    </th>

                                </tr>
                            </thead>

                            <tbody>

                                @foreach($dataTerlambat as $item)

                                    <tr style="border-bottom: 1px solid #ddd;">

                                        <td style="padding: 12px;">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td style="padding: 12px;">
                                            {{ $item->peminjaman->anggota->nama_anggota }}
                                        </td>

                                        <td style="padding: 12px;">
                                            {{ $item->buku->judul_buku }}
                                        </td>

                                        <td style="padding: 12px;">
                                            {{ $item->tgl_jatuhtempo }}
                                        </td>

                                        <td style="padding: 12px;">
                                            <span style="
                                                background: #dc3545;
                                                color: white;
                                                padding: 5px 10px;
                                                border-radius: 5px;
                                            ">
                                                Terlambat
                                            </span>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <p style="color: #777;">
                        Tidak ada peminjaman yang terlambat.
                    </p>

                @endif

            </div>
            </div>

        </main>

    </div>

</body>
</html>