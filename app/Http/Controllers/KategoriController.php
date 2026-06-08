<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
        confirmDelete('Hapus kategori', 'Apakah anda yakin ingin menghapus kategori ini?');
        return view('kategori.index', compact('kategori'));
    }

    public function store(Request $request)
    {
        $id = $request->id;
        $request -> validate([
            'nama_kategori' => 'required|unique:kategoris,nama_kategori,' . $id,
            'deskripsi' => 'required|max:255|min:10',
        ],
        [
            'nama_kategori.required' => 'Nama kategori wajib diisi',
            'nama_kategori.unique' => 'Nama kategori sudah ada',
            'deskripsi.required' => 'Deskripsi wajib diisi',
            'deskripsi.max' => 'Deskripsi maksimal 255 karakter',
            'deskripsi.min' => 'Deskripsi minimal 10 karakter',
        ]);

        Kategori::updateOrCreate(
            ['id' => $id],
            [
                'nama_kategori' => $request->nama_kategori,
                'slug' => Str::slug($request->nama_kategori),
                'deskripsi' => $request->deskripsi,
            ]
        );
        toast('Data berhasil disimpan', 'success');
        return redirect()->route('master-data.kategori.index');
    }

    public function destroy(String $id)
    {
        $kategori = Kategori::FindOrFail($id);
        $kategori->delete();
        toast()->success('Data berhasil dihapus', 'success');
        return redirect()->route('master-data.kategori.index');
    }
}
