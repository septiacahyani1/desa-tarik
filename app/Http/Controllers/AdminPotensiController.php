<?php

namespace App\Http\Controllers;

use App\Models\Potensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPotensiController extends Controller
{
    // Menampilkan halaman Potensi Desa untuk Warga
    public function indexWarga()
    {
        $potensis = Potensi::latest()->get();
        return view('potensi', compact('potensis'));
    }

    // Menampilkan halaman Kelola Potensi Desa untuk Admin
    public function index()
    {
        $potensis = Potensi::latest()->get();
        return view('admin.potensi', compact('potensis'));
    }

    // Menyimpan data Potensi Desa baru
    public function store(Request $request)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'kategori'  => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'alamat'    => 'nullable|string|max:255',
            'no_wa'     => 'nullable|string|max:20',
            'link_maps' => 'nullable|url',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('potensi', 'public');
        }

        Potensi::create([
            'judul'     => $request->judul,
            'kategori'  => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'alamat'    => $request->alamat,
            'no_wa'     => $request->no_wa,
            'link_maps' => $request->link_maps,
            'gambar'    => $gambarPath,
        ]);

        return redirect()->back()->with('success', 'Data potensi desa berhasil ditambahkan!');
    }

    // Memperbarui data Potensi Desa
    public function update(Request $request, $id)
    {
        $potensi = Potensi::findOrFail($id);

        $request->validate([
            'judul'     => 'required|string|max:255',
            'kategori'  => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'alamat'    => 'nullable|string|max:255',
            'no_wa'     => 'nullable|string|max:20',
            'link_maps' => 'nullable|url',
            'gambar'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($potensi->gambar && Storage::disk('public')->exists($potensi->gambar)) {
                Storage::disk('public')->delete($potensi->gambar);
            }
            $potensi->gambar = $request->file('gambar')->store('potensi', 'public');
        }

        $potensi->update([
            'judul'     => $request->judul,
            'kategori'  => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'alamat'    => $request->alamat,
            'no_wa'     => $request->no_wa,
            'link_maps' => $request->link_maps,
            'gambar'    => $potensi->gambar,
        ]);

        return redirect()->back()->with('success', 'Data potensi desa berhasil diperbarui!');
    }

    // Menghapus data Potensi Desa
    public function destroy($id)
    {
        $potensi = Potensi::findOrFail($id);

        if ($potensi->gambar && Storage::disk('public')->exists($potensi->gambar)) {
            Storage::disk('public')->delete($potensi->gambar);
        }

        $potensi->delete();

        return redirect()->back()->with('success', 'Data potensi desa berhasil dihapus!');
    }
}