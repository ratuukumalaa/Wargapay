<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PengeluaranController extends Controller
{
    public function index()
    {
        if (!Session::get('user')) {
            return redirect()->route('login');
        }

        $pengeluaran = DB::table('pengeluaran')
            ->orderBy('tanggal', 'desc')
            ->get();

        $totalPengeluaran = $pengeluaran->sum('jumlah');

        return view('pengeluaran.index', compact('pengeluaran', 'totalPengeluaran'));
    }

    public function create()
    {
        if (!Session::get('user')) {
            return redirect()->route('login');
        }
        return view('pengeluaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'keterangan' => 'required',
            'jumlah' => 'required|numeric',
            'tanggal' => 'required|date',
        ]);

        DB::table('pengeluaran')->insert([
            'keterangan' => $request->keterangan,
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        DB::table('pengeluaran')->where('id', $id)->delete();
        return redirect()->route('pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil dihapus!');
    }
}