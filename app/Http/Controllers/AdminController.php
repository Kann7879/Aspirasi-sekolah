<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\Kategori;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function index()
    {
        // ambil aspirasi + user + kategori
        $aspirasi = Aspirasi::with(['user', 'kategori'])->get();
        $kategori = Kategori::all();

        return view('admin.aspirasi', compact('aspirasi', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'status' => 'required'
        ]);

        $aspirasi = Aspirasi::findOrFail($id);

        $aspirasi->update([
            'kategori_id' => $request->kategori_id,
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status aspirasi diperbarui');
    }
}
