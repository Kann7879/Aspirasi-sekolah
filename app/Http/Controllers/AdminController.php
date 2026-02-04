<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\Kategori;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'total' => Aspirasi::count(),
            'menunggu' => Aspirasi::where('status','menunggu')->count(),
            'diproses' => Aspirasi::where('status','diproses')->count(),
            'selesai' => Aspirasi::where('status','selesai')->count(),
            'aspirasis' => Aspirasi::with(['user', 'kategori'])
                        ->latest()
                        ->take(10)
                        ->get()
        ]);
    }

    public function index()
    {
        $aspirasi = Aspirasi::with(['user', 'kategori'])->get();
        $kategori = Kategori::all();
        
        return view('admin.aspirasi', compact('aspirasi', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'status' => 'required',
            'feedback' => 'nullable'
        ]);

        $aspirasi = Aspirasi::findOrFail($id);

        $aspirasi->update([
            'kategori_id' => $request->kategori_id,
            'status' => $request->status,
            'feedback' => $request->feedback
        ]);

        // Redirect ke DASHBOARD bukan ke halaman aspirasi
        return redirect('/admin/dashboard')
            ->with('success', '✅ Aspirasi berhasil diperbarui!');
    }
    
    public function edit($id)
    {
        return view('admin.aspirasi-edit', [
            'aspirasi' => Aspirasi::findOrFail($id),
            'kategori' => Kategori::all()
        ]);
    }
}