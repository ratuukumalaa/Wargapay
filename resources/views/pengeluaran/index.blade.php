<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengeluaran - RT.02</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { font-family: 'Segoe UI', sans-serif; }
        body { background: #f8fafc; }
        .sidebar { background: #ffffff; min-height: 100vh; width: 250px; position: fixed; top: 0; left: 0; border-right: 1px solid #e2e8f0; padding: 24px 16px; }
        .sidebar-brand { font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 8px; }
        .sidebar-subtitle { font-size: 12px; color: #94a3b8; margin-bottom: 32px; }
        .nav-label { font-size: 11px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; padding: 0 12px; margin-bottom: 8px; }
        .sidebar .nav-link { color: #64748b; padding: 10px 12px; border-radius: 8px; margin-bottom: 2px; font-size: 14px; font-weight: 500; transition: all 0.2s; }
        .sidebar .nav-link:hover { background: #f1f5f9; color: #1e293b; }
        .sidebar .nav-link.active { background: #eff6ff; color: #2563eb; font-weight: 600; }
        .sidebar .nav-link i { width: 20px; }
        .main-content { margin-left: 250px; padding: 28px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; }
        .topbar h4 { font-weight: 700; color: #1e293b; margin: 0; }
        .card { background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 20px; }
        .table th { font-size: 13px; font-weight: 600; color: #64748b; border-bottom: 1px solid #e2e8f0; }
        .table td { font-size: 14px; color: #1e293b; vertical-align: middle; }
        .btn-tambah { background: #2563eb; color: white; border: none; padding: 8px 16px; border-radius: 8px; font-size: 14px; font-weight: 500; text-decoration: none; }
        .btn-hapus { background: #fef2f2; color: #dc2626; border: none; padding: 5px 12px; border-radius: 6px; font-size: 13px; }
        .stat-box { background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 16px 20px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">WARGAPAY</div>
    <div class="sidebar-subtitle">RT.02 Panel Admin</div>
    <div class="nav-label">Menu</div>
    <nav class="nav flex-column mb-3">
        <a href="{{ route('dashboard') }}" class="nav-link">
            <i class="fas fa-chart-pie me-2"></i> Dashboard
        </a>
        <a href="{{ route('warga.index') }}" class="nav-link">
            <i class="fas fa-users me-2"></i> Data Warga
        </a>
        <a href="{{ route('iuran.index') }}" class="nav-link">
            <i class="fas fa-money-bill-wave me-2"></i> Data Iuran
        </a>
        <a href="{{ route('pengeluaran.index') }}" class="nav-link active">
            <i class="fas fa-wallet me-2"></i> Pengeluaran
        </a>
    </nav>
    <div style="position:absolute; bottom:24px; left:16px; right:16px;">
        <a href="{{ route('logout') }}" class="nav-link text-danger">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
        </a>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <h4>Data Pengeluaran</h4>
        <a href="{{ route('pengeluaran.create') }}" class="btn-tambah">
            <i class="fas fa-plus me-1"></i> Tambah Pengeluaran
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-3 mb-3">{{ session('success') }}</div>
    @endif

    {{-- Stat --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-box">
                <p style="font-size:13px; color:#64748b; margin-bottom:4px">Total Pengeluaran</p>
                <h4 style="font-weight:700; color:#dc2626">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-box">
                <p style="font-size:13px; color:#64748b; margin-bottom:4px">Jumlah Transaksi</p>
                <h4 style="font-weight:700; color:#1e293b">{{ count($pengeluaran) }} transaksi</h4>
            </div>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span style="font-size:14px; color:#64748b">Semua data pengeluaran</span>
            <input type="text" id="searchInput" class="form-control" style="width:250px; font-size:14px" placeholder="Cari keterangan...">
        </div>

        <table class="table table-hover" id="pengeluaranTable">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Keterangan</th>
                    <th>Jumlah</th>
                    <th>Tanggal</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengeluaran as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->keterangan }}</td>
                    <td style="color:#dc2626; font-weight:600">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
                    <td style="font-size:13px; color:#64748b">{{ date('d M Y', strtotime($p->tanggal)) }}</td>
                    <td>
                        <form action="{{ route('pengeluaran.destroy', $p->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-hapus" onclick="return confirm('Hapus pengeluaran ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center" style="color:#94a3b8; padding:40px">
                        Belum ada data pengeluaran
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    const val = this.value.toLowerCase();
    document.querySelectorAll('#pengeluaranTable tbody tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(val) ? '' : 'none';
    });
});
</script>

</body>
</html>