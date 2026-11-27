<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ulasan;

class UlasanController extends Controller
{
    // Menyimpan ulasan
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'required'
        ]);

        Ulasan::create($request->all());

        return redirect('/#ulasan')->with('success', 'Ulasan berhasil dikirim!');
    }

    // Menampilkan halaman edit
    public function edit($id)
    {
        $ulasan = Ulasan::findOrFail($id);

        return view('edit_ulasan', compact('ulasan'));
    }

    // Memperbarui ulasan
    public function update(Request $request, Ulasan $ulasan)
    {
    $request->validate([
        'nama' => 'required',
        'rating' => 'required|integer|min:1|max:5',
        'ulasan' => 'required'
    ]);

    $ulasan->update([
        'nama' => $request->nama,
        'rating' => $request->rating,
        'ulasan' => $request->ulasan
    ]);

    return redirect('/#ulasan')->with('success', 'Ulasan berhasil diperbarui!');
    }

    // Menghapus ulasan
    public function destroy($id)
    {
        $ulasan = Ulasan::findOrFail($id);
        $ulasan->delete();

        return redirect('/#ulasan')->with('success', 'Ulasan berhasil dihapus!');
    }
}