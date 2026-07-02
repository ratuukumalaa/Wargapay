<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Iuran Warga RT.02</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { font-family: 'Segoe UI', sans-serif; }
        body { background: #f8fafc; }

        .sidebar {
            background: #ffffff;
            min-height: 100vh;
            width: 250px;
            position: fixed;
            top: 0; left: 0;
            border-right: 1px solid #e2e8f0;
            padding: 24px 16px;
        }
        .sidebar-brand {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }
        .sidebar-subtitle {
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 32px;
        }
        .nav-label {
            font-size: 11px;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 12px;
            margin-bottom: 8px;
        }
        .sidebar .nav-link {
            color: #64748b;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 2px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover {
            background: #f1f5f9;
            color: #1e293b;
        }
        .sidebar .nav-link.active {
            background: #eff6ff;
            color: #2563eb;
            font-weight: 600;
        }
        .sidebar .nav-link i {
            width: 20px;
        }

        .main-content { margin-left: 250px; padding: 28px; }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }
        .topbar h4 {
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }
        .topbar .greeting {
            font-size: 14px;
            color: #64748b;
            background: white;
            padding: 8px 16px;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            transition: all 0.2s;
        }
        .stat-card:hover {
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transform: translateY(-2px);
        }
        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
        .stat-label {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 4px;
        }
        .stat-value {
            font-size: 22px;
            font-weight: 700;
            color: #1e293b;
        }
        .stat-value.sm {
            font-size: 16px;
        }

        .card {
            background: white;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 20px;
        }
        .card-title {
            font-size: 15px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 16px;
        }

        .badge-lunas {
            background: #dcfce7;
            color: #16a34a;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
        .badge-belum {
            background: #fee2e2;
            color: #dc2626;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
    </style>
</head>
<body>

{{-- Sidebar --}}
<div class="sidebar">
    <div class="sidebar-brand">WARGAPAY</div>
    <div class="sidebar-subtitle">RT.02 Panel Admin</div>

    <div class="nav-label">Menu</div>
    <nav class="nav flex-column mb-3">
        <a href="{{ route('dashboard') }}" class="nav-link active">
            <i class="fas fa-chart-pie me-2"></i> Dashboard
        </a>
        <a href="{{ route('warga.index') }}" class="nav-link">
            <i class="fas fa-users me-2"></i> Data Warga
        </a>
        <a href="{{ route('iuran.index') }}" class="nav-link">
            <i class="fas fa-money-bill-wave me-2"></i> Data Iuran
        </a>
        <a href="{{ route('pengeluaran.index') }}" class="nav-link">
            <i class="fas fa-wallet me-2"></i> Pengeluaran
        </a>
    </nav>

    <div class="mt-auto" style="position:absolute; bottom:24px; left:16px; right:16px;">
        <a href="{{ route('logout') }}" class="nav-link text-danger">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
        </a>
    </div>
</div>

{{-- Main Content --}}
<div class="main-content">

    {{-- Topbar --}}
    <div class="topbar">
        <h4>Dashboard</h4>
        <div class="d-flex align-items-center gap-3">
            <form method="GET" action="{{ route('dashboard') }}" class="d-flex gap-2">
                <select name="bulan" class="form-select form-select-sm" style="width: 120px; border-radius: 8px;" onchange="this.form.submit()">
                    @foreach($bulanList as $b)
                        <option value="{{ $b }}" {{ $bulanDipilih == $b ? 'selected' : '' }}>{{ $b }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm" style="border-radius: 8px; display: none;"><i class="fas fa-filter"></i></button>
            </form>
            <span class="greeting">HAI HAI HAI, {{ Session::get('nama_admin') }}!</span>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label">Total Warga</p>
                        <div class="stat-value">{{ $totalWarga }}</div>
                    </div>
                    <div class="stat-icon" style="background:#eff6ff; color:#2563eb">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label">Pemasukan {{ $bulanDipilih }}</p>
                        <div class="stat-value sm">Rp {{ number_format($totalIuranBulanIni, 0, ',', '.') }}</div>
                    </div>
                    <div class="stat-icon" style="background:#f0fdf4; color:#16a34a">
                        <i class="fas fa-arrow-trend-up"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label">Pengeluaran {{ $bulanDipilih }}</p>
                        <div class="stat-value sm">Rp {{ number_format($totalPengeluaranBulanIni, 0, ',', '.') }}</div>
                    </div>
                    <div class="stat-icon" style="background:#fef2f2; color:#dc2626">
                        <i class="fas fa-arrow-trend-down"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label">Saldo Kas</p>
                        <div class="stat-value sm">Rp {{ number_format($saldo, 0, ',', '.') }}</div>
                    </div>
                    <div class="stat-icon" style="background:#fefce8; color:#ca8a04">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Status & Donut --}}
    <div class="row g-3 mb-4">
        <div class="col-md-5">
            <div class="card">
                <div class="card-title">Status Iuran {{ $bulanDipilih }}</div>
                <div class="d-flex gap-3">
                    <div class="flex-fill text-center p-3 rounded-3" style="background:#f0fdf4; border:1px solid #bbf7d0">
                        <div style="font-size:28px; font-weight:700; color:#16a34a">{{ $sudahBayar }}</div>
                        <span class="badge-lunas">Sudah Bayar</span>
                    </div>
                    <div class="flex-fill text-center p-3 rounded-3" style="background:#fef2f2; border:1px solid #fecaca">
                        <div style="font-size:28px; font-weight:700; color:#dc2626">{{ $belumBayar }}</div>
                        <span class="badge-belum">Belum Bayar</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="card">
                <div class="card-title">Persentase Pembayaran {{ $bulanDipilih }}</div>
                <div style="max-width: 250px; margin: 0 auto;">
                    <canvas id="donutChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Bar Chart --}}
    <div class="card">
        <div class="card-title">Grafik Pemasukan & Pengeluaran 2026</div>
        <canvas id="barChart" height="70"></canvas>
    </div>

</div>

<script>
const iuranData = @json($iuranPerBulan);
const pengeluaranData = @json($pengeluaranPerBulan);
const bulanUrut = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

const iuranMap = {};
iuranData.forEach(i => iuranMap[i.bulan] = i.total);
const pengeluaranMap = {};
pengeluaranData.forEach(p => pengeluaranMap[p.bulan] = p.total);

const pemasukanArr = bulanUrut.map(b => iuranMap[b] || 0);
const pengeluaranArr = bulanUrut.map(b => pengeluaranMap[b] || 0);

new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: bulanUrut,
        datasets: [
            {
                label: 'Pemasukan',
                data: pemasukanArr,
                backgroundColor: '#bfdbfe',
                borderColor: '#2563eb',
                borderWidth: 1.5,
                borderRadius: 6,
            },
            {
                label: 'Pengeluaran',
                data: pengeluaranArr,
                backgroundColor: '#fecaca',
                borderColor: '#dc2626',
                borderWidth: 1.5,
                borderRadius: 6,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' },
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: '#f1f5f9' },
                ticks: {
                    callback: val => 'Rp ' + val.toLocaleString('id-ID')
                }
            },
            x: { grid: { display: false } }
        }
    }
});

new Chart(document.getElementById('donutChart'), {
    type: 'doughnut',
    data: {
        labels: ['Sudah Bayar', 'Belum Bayar'],
        datasets: [{
            data: [{{ $sudahBayar }}, {{ $belumBayar }}],
            backgroundColor: ['#86efac', '#fca5a5'],
            borderColor: ['#16a34a', '#dc2626'],
            borderWidth: 1.5,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } },
        cutout: '65%'
    }
});
</script>

</body>
</html>