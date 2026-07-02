<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Session::get('user')) {
            return redirect()->route('login');
        }

        // Total iuran masuk per bulan
        $iuranPerBulan = DB::table('iuran')
            ->select('bulan', DB::raw('SUM(jumlah) as total'))
            ->where('status', 'lunas')
            ->where('tahun', 2026)
            ->groupBy('bulan')
            ->get();

        $namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

        // Total pengeluaran per bulan
        $pengeluaranData = DB::table('pengeluaran')
            ->select(DB::raw('MONTH(tanggal) as bulan_angka'), DB::raw('SUM(jumlah) as total'))
            ->whereYear('tanggal', 2026)
            ->groupBy('bulan_angka')
            ->get();

        $pengeluaranPerBulan = $pengeluaranData->map(function($item) use ($namaBulan) {
            return (object) [
                'bulan' => $namaBulan[$item->bulan_angka],
                'total' => $item->total
            ];
        });

        // Filter bulan
        $bulanList = array_slice($namaBulan, 1);
        if (request()->has('bulan')) {
            Session::put('filter_bulan', request('bulan'));
        }
        $bulanDipilih = Session::get('filter_bulan', 'Januari');
        $bulanIni = array_search($bulanDipilih, $namaBulan);
        if (!$bulanIni) $bulanIni = 1;

        // Total iuran bulan ini
        $totalIuranBulanIni = DB::table('iuran')
            ->where('status', 'lunas')
            ->where('bulan', $bulanDipilih)
            ->where('tahun', 2026)
            ->sum('jumlah');

        // Total pengeluaran bulan ini
        $totalPengeluaranBulanIni = DB::table('pengeluaran')
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', 2026)
            ->sum('jumlah');

        // Total warga
        $totalWarga = DB::table('warga')->count();

        // Warga belum bayar bulan ini
        $belumBayar = DB::table('iuran')
            ->where('status', 'belum')
            ->where('bulan', $bulanDipilih)
            ->where('tahun', 2026)
            ->count();

        // Warga sudah bayar bulan ini
        $sudahBayar = DB::table('iuran')
            ->where('status', 'lunas')
            ->where('bulan', $bulanDipilih)
            ->where('tahun', 2026)
            ->count();

        // Saldo kas
        $totalPemasukan = DB::table('iuran')->where('status', 'lunas')->sum('jumlah');
        $totalPengeluaran = DB::table('pengeluaran')->sum('jumlah');
        $saldo = $totalPemasukan - $totalPengeluaran;

        return view('dashboard.index', compact(
            'iuranPerBulan',
            'pengeluaranPerBulan',
            'totalIuranBulanIni',
            'totalPengeluaranBulanIni',
            'totalWarga',
            'belumBayar',
            'sudahBayar',
            'saldo',
            'bulanList',
            'bulanDipilih'
        ));
    }
}