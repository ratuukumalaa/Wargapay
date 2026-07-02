<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class IuranController extends Controller
{
    public function index(Request $request)
    {
        if (!Session::get('user')) {
            return redirect()->route('login');
        }

        $bulanList = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

        if ($request->has('bulan')) {
            Session::put('filter_bulan', $request->bulan);
        }
        if ($request->has('tahun')) {
            Session::put('filter_tahun', $request->tahun);
        }

        $bulanDipilih = Session::get('filter_bulan', 'Januari');
        $tahun = Session::get('filter_tahun', 2026);

        $iuran = DB::table('iuran')
            ->join('warga', 'iuran.warga_id', '=', 'warga.id')
            ->select('iuran.*', 'warga.nama', 'warga.alamat')
            ->where('iuran.bulan', $bulanDipilih)
            ->where('iuran.tahun', $tahun)
            ->get()
            ->sortBy('alamat', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $totalLunas = $iuran->where('status', 'lunas')->count();
        $totalBelum = $iuran->where('status', 'belum')->count();
        $totalUang = $iuran->where('status', 'lunas')->sum('jumlah');

        return view('iuran.index', compact(
            'iuran',
            'bulanList',
            'bulanDipilih',
            'tahun',
            'totalLunas',
            'totalBelum',
            'totalUang'
        ));
    }

    public function toggle($id)
    {
        $iuran = DB::table('iuran')->where('id', $id)->first();

        if ($iuran->status == 'belum') {
            DB::table('iuran')->where('id', $id)->update([
                'status' => 'lunas',
                'tanggal' => now()->toDateString(),
            ]);
            $newStatus = 'lunas';
            $newTanggal = now()->toDateString();
        } else {
            DB::table('iuran')->where('id', $id)->update([
                'status' => 'belum',
            ]);
            $newStatus = 'belum';
            $newTanggal = '-';
        }

        if (request()->ajax() || request()->wantsJson()) {
            $bulanDipilih = $iuran->bulan;
            $tahun = $iuran->tahun;

            $allIuran = DB::table('iuran')
                ->where('bulan', $bulanDipilih)
                ->where('tahun', $tahun)
                ->get();

            $totalLunas = $allIuran->where('status', 'lunas')->count();
            $totalBelum = $allIuran->where('status', 'belum')->count();
            $totalUang = $allIuran->where('status', 'lunas')->sum('jumlah');

            return response()->json([
                'success' => true,
                'status' => $newStatus,
                'tanggal' => $newTanggal,
                'totalLunas' => $totalLunas . ' warga',
                'totalBelum' => $totalBelum . ' warga',
                'totalUang' => 'Rp ' . number_format($totalUang, 0, ',', '.')
            ]);
        }
        return back();
    }
}