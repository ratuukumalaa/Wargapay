<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pengeluaran - RT.02</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { font-family: 'Segoe UI', sans-serif; }
        body { background: #f8fafc; }
        .sidebar { background: #ffffff; min-height: 100vh; width: 250px; position: fixed; top: 0; left: 0; border-right: 1px solid #e2e8f0; padding: 24px 16px; }
        .sidebar-brand { font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 8px; }
        .sidebar-subtitle { font-size: 12px; color: #94a3b8; margin-bottom: 32px; }
        .nav-label { font-size: 11px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; padding: 0 12px; margin-bottom: 8px; }
        .sidebar .nav-link { color: #64748b; padding: 10px 12px; border-radius: 8px; margin-bottom: 2px; font-size: 14px; font-weight: 500; }
        .sidebar .nav-link:hover { background: #f1f5f9; color: #1e293b; }
        .sidebar .nav-link.active { background: #eff6ff; color: #2563eb; font-weight: 600; }
        .sidebar .nav-link i { width: 20px; }
        .main-content { margin-left: 250px; padding: 28px; }
        .card { background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 24px; max-width: 500px; }
        .form-label { font-size: 14px; font-weight: 600; color: #374151; }
        .form-control { border-radius: 8px; border: 1px solid #e2e8f0; font-size: 14px; }
        .btn-simpan { background: #2563eb; color: white; border: none; padding: 10px 24px; border-radius: 8px; font-size: 14px; font-weight: 500; }
        .btn-batal { background: #f1f5f9; color: #64748b; border: none; padding: 10px 24px; border-radius: 8px; font-size: 14px; text-decoration: none; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">WARGAPAY</div>
    <div class="sidebar-subtitle">RT.02 Panel Admin</div>
    <div class="nav-label">Menu</div>
    <nav class="nav flex-column">
        <a href="{{ route('dashboard') }}" class="nav-link"><i class="fas fa-chart-pie me-2"></i> Dashboard</a>
        <a href="{{ route('warga.index') }}" class="nav-link"><i class="fas fa-users me-2"></i> Data Warga</a>
        <a href="{{ route('iuran.index') }}" class="nav-link"><i class="fas fa-money-bill-wave me-2"></i> Data Iuran</a>
        <a href="{{ route('pengeluaran.index') }}" class="nav-link active"><i class="fas fa-wallet me-2"></i> Pengeluaran</a>
    </nav>
    <div style="position:absolute; bottom:24px; left:16px; right:16px;">
        <a href="{{ route('logout') }}" class="nav-link text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>
</div>

<div class="main-content">
    <h4 style="font-weight:700; color:#1e293b; margin-bottom:24px">Tambah Pengeluaran</h4>

    <div class="card">
        <form method="POST" action="{{ route('pengeluaran.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Bayar listrik pos" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Jumlah (Rp)</label>
                <input type="number" name="jumlah" class="form-control" placeholder="Contoh: 150000" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn-simpan">Simpan</button>
                <a href="{{ route('pengeluaran.index') }}" class="btn-batal">Batal</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>