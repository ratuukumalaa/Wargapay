<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class WargaController extends Controller
{
    public function index()
    {
        if (!Session::get('user')) {
            return redirect()->route('login');
        }

        $warga = DB::table('warga')->get()->sortBy('alamat', SORT_NATURAL | SORT_FLAG_CASE)->values();
        return view('warga.index', compact('warga'));
    }

    public function create()
    {
        if (!Session::get('user')) {
            return redirect()->route('login');
        }
        return view('warga.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
        ]);

        DB::table('warga')->insert([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('warga.index')
            ->with('success', 'Data warga berhasil ditambahkan!');
    }

    public function edit($id)
    {
        if (!Session::get('user')) {
            return redirect()->route('login');
        }

        $warga = DB::table('warga')->where('id', $id)->first();
        return view('warga.edit', compact('warga'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
        ]);

        DB::table('warga')->where('id', $id)->update([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('warga.index')
            ->with('success', 'Data warga berhasil diupdate!');
    }

    public function destroy($id)
    {
        DB::table('warga')->where('id', $id)->delete();
        return redirect()->route('warga.index')
            ->with('success', 'Data warga berhasil dihapus!');
    }
}