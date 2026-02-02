<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\Kategori;

class SiswaController extends Controller
{
    public function dashboard()
    {
        return view('siswa.dashboard');
    }

    // form input aspirasi
    public function create()
    {
        $kategori = Kategori::all(); // 🔥 ambil dari database
        return view('siswa.input', compact('kategori'));
    }

    // simpan aspirasi
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'judul' => 'required|max:100',
            'isi' => 'required',
        ]);

        Aspirasi::create([
            'user_id' => auth()->id(),
            'kategori_id' => $request->kategori_id,
            'judul' => $request->judul,
            'isi' => $request->isi,
            'status' => 'menunggu',
        ]);

        return redirect()->route('siswa.dashboard')
            ->with('success', 'Aspirasi berhasil dikirim');
    }

    // histori aspirasi
    public function history()
    {
        $aspirasi = Aspirasi::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('siswa.history', compact('aspirasi'));
    }
}
