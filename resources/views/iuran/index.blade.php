<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Iuran - RT.02</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
        .btn-lunas {
            background: #dcfce7;
            color: #16a34a;
            border: 1px solid #bbf7d0;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-lunas:hover { background: #16a34a; color: white; }
        .btn-belum {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-belum:hover { background: #dc2626; color: white; }
        .stat-box {
            background: white;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 16px 20px;
        }
        .filter-form select {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 8px 12px;
            font-size: 14px;
            color: #1e293b;
        }
        .filter-form button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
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
        <a href="{{ route('dashboard') }}" class="nav-link">
            <i class="fas fa-chart-pie me-2"></i> Dashboard
        </a>
        <a href="{{ route('warga.index') }}" class="nav-link">
            <i class="fas fa-users me-2"></i> Data Warga
        </a>
        <a href="{{ route('iuran.index') }}" class="nav-link active">
            <i class="fas fa-money-bill-wave me-2"></i> Data Iuran
        </a>
        <a href="{{ route('pengeluaran.index') }}" class="nav-link">
            <i class="fas fa-wallet me-2"></i> Pengeluaran
        </a>
    </nav>
    <div style="position:absolute; bottom:24px; left:16px; right:16px;">
        <a href="{{ route('logout') }}" class="nav-link text-danger">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
        </a>
    </div>
</div>

{{-- Main Content --}}
<div class="main-content">
    <div class="topbar">
        <h4>Data Iuran</h4>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('iuran.index') }}" class="filter-form d-flex gap-2 mb-4">
        <select name="bulan" onchange="this.form.submit()">
            @foreach($bulanList as $b)
                <option value="{{ $b }}" {{ $bulanDipilih == $b ? 'selected' : '' }}>{{ $b }}</option>
            @endforeach
        </select>
        <select name="tahun" onchange="this.form.submit()">
            <option value="2026" {{ $tahun == 2026 ? 'selected' : '' }}>2026</option>
            <option value="2025" {{ $tahun == 2025 ? 'selected' : '' }}>2025</option>
        </select>
        <button type="submit" style="display: none;"><i class="fas fa-filter me-1"></i> Filter</button>
    </form>

    {{-- Stat --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-box">
                <p style="font-size:13px; color:#64748b; margin-bottom:4px">✅ Sudah Bayar</p>
                <h4 id="stat-total-lunas" style="font-weight:700; color:#16a34a">{{ $totalLunas }} warga</h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-box">
                <p style="font-size:13px; color:#64748b; margin-bottom:4px">❌ Belum Bayar</p>
                <h4 id="stat-total-belum" style="font-weight:700; color:#dc2626">{{ $totalBelum }} warga</h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-box">
                <p style="font-size:13px; color:#64748b; margin-bottom:4px">Total Terkumpul</p>
                <h4 id="stat-total-uang" style="font-weight:700; color:#1e293b">Rp {{ number_format($totalUang, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span style="font-size:14px; color:#64748b">Bulan: <strong>{{ $bulanDipilih }} {{ $tahun }}</strong></span>
            <input type="text" id="searchInput" class="form-control" style="width:250px; font-size:14px" placeholder="Cari nama warga...">
        </div>

        <table class="table table-hover" id="iuranTable">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Jumlah</th>
                    <th>Tanggal Bayar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($iuran as $i => $data)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $data->nama }}</td>
                    <td><span style="background:#f1f5f9; padding:3px 10px; border-radius:6px; font-size:13px">{{ $data->alamat }}</span></td>
                    <td>Rp {{ number_format($data->jumlah, 0, ',', '.') }}</td>
                    <td class="tanggal-bayar" style="font-size:13px; color:#64748b">
                        {{ $data->status == 'lunas' ? $data->tanggal : '-' }}
                    </td>
                    <td>
                        <form class="toggle-form" action="{{ route('iuran.toggle', $data->id) }}" method="POST">
                            @csrf
                            @if($data->status == 'lunas')
                                <button type="submit" class="btn-lunas">✅ Lunas</button>
                            @else
                                <button type="submit" class="btn-belum">❌ Belum</button>
                            @endif
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    const val = this.value.toLowerCase();
    document.querySelectorAll('#iuranTable tbody tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(val) ? '' : 'none';
    });
});

// Ajax toggle iuran status to prevent page reload and keep scroll position
document.querySelectorAll('.toggle-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const actionUrl = this.getAttribute('action');
        const csrfToken = this.querySelector('input[name="_token"]').value;
        const button = this.querySelector('button[type="submit"]');
        const row = this.closest('tr');
        const tanggalCell = row.querySelector('.tanggal-bayar');
        
        button.disabled = true;
        button.style.opacity = '0.7';
        
        fetch(actionUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: new FormData(this)
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Update button state
                if (data.status === 'lunas') {
                    button.className = 'btn-lunas';
                    button.innerHTML = '✅ Lunas';
                } else {
                    button.className = 'btn-belum';
                    button.innerHTML = '❌ Belum';
                }
                
                // Update date cell
                if (tanggalCell) {
                    tanggalCell.textContent = data.tanggal;
                }
                
                // Update stats
                const totalLunasEl = document.getElementById('stat-total-lunas');
                const totalBelumEl = document.getElementById('stat-total-belum');
                const totalUangEl = document.getElementById('stat-total-uang');
                
                if (totalLunasEl) totalLunasEl.textContent = data.totalLunas;
                if (totalBelumEl) totalBelumEl.textContent = data.totalBelum;
                if (totalUangEl) totalUangEl.textContent = data.totalUang;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Fallback: submit form normally if AJAX fails
            this.submit();
        })
        .finally(() => {
            button.disabled = false;
            button.style.opacity = '1';
        });
    });
});
</script>

</body>
</html>