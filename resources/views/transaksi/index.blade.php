<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Retail Keuangan</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #1f2937;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: linear-gradient(180deg, #111827, #1e3a8a);
            color: white;
            padding: 25px 20px;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .nav-item {
            padding: 13px 15px;
            border-radius: 12px;
            margin-bottom: 10px;
            background: rgba(255,255,255,0.10);
        }

        .nav-item.active {
            background: #2563eb;
        }

        .content {
            margin-left: 260px;
            padding: 30px;
        }

        .hero {
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            padding: 28px;
            border-radius: 24px;
            color: white;
            margin-bottom: 25px;
            box-shadow: 0 15px 35px rgba(37,99,235,0.25);
        }

        .hero h1 {
            margin: 0;
            font-size: 32px;
        }

        .hero p {
            margin: 8px 0 0;
            opacity: 0.9;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 20px;
            box-shadow: 0 10px 28px rgba(0,0,0,0.07);
        }

        .card span {
            font-size: 14px;
            color: #6b7280;
        }

        .card h2 {
            margin: 10px 0 0;
            font-size: 28px;
        }

        .green {
            color: #059669;
        }

        .red {
            color: #dc2626;
        }

        .blue {
            color: #2563eb;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .topbar h2 {
            margin: 0;
        }

        .btn-add {
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: bold;
            box-shadow: 0 8px 18px rgba(37,99,235,0.25);
        }

        .alert {
            background: #dcfce7;
            color: #166534;
            padding: 13px 16px;
            border-radius: 12px;
            margin-bottom: 15px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            overflow: hidden;
            border-radius: 20px;
            box-shadow: 0 10px 28px rgba(0,0,0,0.07);
        }

        th {
            background: #111827;
            color: white;
            padding: 15px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }

        tr:hover {
            background: #f8fafc;
        }

        .badge {
            padding: 7px 11px;
            border-radius: 999px;
            font-weight: bold;
            font-size: 12px;
        }

        .badge-in {
            background: #dcfce7;
            color: #166534;
        }

        .badge-out {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn-edit {
            background: #f59e0b;
            color: white;
            padding: 8px 12px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-delete {
            background: #dc2626;
            color: white;
            padding: 9px 12px;
            border-radius: 9px;
            border: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .empty {
            text-align: center;
            color: #6b7280;
            padding: 30px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo">Retail Finance</div>
    <div class="nav-item active">Dashboard</div>
    <div class="nav-item">Pemasukan</div>
    <div class="nav-item">Pengeluaran</div>
    <div class="nav-item">Laporan</div>
</div>

<div class="content">
    <div class="hero">
        <h1>Dashboard Keuangan Retail</h1>
        <p>Kelola pemasukan, pengeluaran, dan saldo usaha retail secara sederhana.</p>
    </div>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="summary">
        <div class="card">
            <span>Total Pemasukan</span>
            <h2 class="green">Rp{{ number_format($totalPemasukan, 0, ',', '.') }}</h2>
        </div>

        <div class="card">
            <span>Total Pengeluaran</span>
            <h2 class="red">Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}</h2>
        </div>

        <div class="card">
            <span>Saldo Akhir</span>
            <h2 class="blue">Rp{{ number_format($saldo, 0, ',', '.') }}</h2>
        </div>
    </div>

    <div class="topbar">
        <h2>Riwayat Transaksi</h2>
        <a href="{{ route('transaksi.create') }}" class="btn-add">+ Tambah Transaksi</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Keterangan</th>
                <th>Jumlah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksis as $transaksi)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $transaksi->tanggal }}</td>
                    <td>
                        @if ($transaksi->jenis == 'pemasukan')
                            <span class="badge badge-in">Pemasukan</span>
                        @else
                            <span class="badge badge-out">Pengeluaran</span>
                        @endif
                    </td>
                    <td>{{ $transaksi->keterangan }}</td>
                    <td>
                        <strong>
                            Rp{{ number_format($transaksi->jumlah, 0, ',', '.') }}
                        </strong>
                    </td>
                    <td>
                        <a href="{{ route('transaksi.edit', $transaksi->id) }}" class="btn-edit">Edit</a>

                        <form action="{{ route('transaksi.destroy', $transaksi->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn-delete" onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">Belum ada transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>