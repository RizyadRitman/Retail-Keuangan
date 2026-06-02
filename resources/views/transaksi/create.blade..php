<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #dbeafe, #ecfeff);
            color: #1f2937;
        }

        .container {
            width: 540px;
            margin: 50px auto;
            background: white;
            padding: 32px;
            border-radius: 24px;
            box-shadow: 0 18px 40px rgba(0,0,0,0.10);
        }

        h1 {
            text-align: center;
            margin-top: 0;
            color: #1d4ed8;
        }

        p {
            text-align: center;
            color: #6b7280;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 13px;
            border-radius: 12px;
            border: 1px solid #d1d5db;
            font-size: 14px;
        }

        .btn {
            width: 100%;
            margin-top: 25px;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 16px;
            text-decoration: none;
            color: #2563eb;
            font-weight: bold;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Tambah Transaksi</h1>
    <p>Masukkan data pemasukan atau pengeluaran retail.</p>

    @if ($errors->any())
        <div class="error">
            <strong>Data belum lengkap.</strong>
        </div>
    @endif

    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf

        <label>Tanggal</label>
        <input type="date" name="tanggal" required>

        <label>Jenis Transaksi</label>
        <select name="jenis" required>
            <option value="">-- Pilih Jenis --</option>
            <option value="pemasukan">Pemasukan</option>
            <option value="pengeluaran">Pengeluaran</option>
        </select>

        <label>Keterangan</label>
        <input type="text" name="keterangan" placeholder="Contoh: Penjualan barang / beli stok" required>

        <label>Jumlah</label>
        <input type="number" name="jumlah" placeholder="Masukkan nominal" required>

        <button type="submit" class="btn">Simpan Transaksi</button>
    </form>

    <a href="{{ route('transaksi.index') }}" class="back">Kembali ke Dashboard</a>
</div>

</body>
</html>