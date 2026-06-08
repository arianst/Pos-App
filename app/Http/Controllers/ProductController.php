<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        confirmDelete('Apakah Anda yakin ingin menghapus produk ini?');
        return view('product.index', compact('products'));
    }

    public function store(Request $request)
    {
        $id = $request->id;
        $request->validate([
            'nama_produk'       => 'required|unique:products,nama_produk,' . $request->id,
            'harga_jual'       => 'required|numeric|min:0',
            'harga_beli_pokok' => 'required|numeric|min:0',
            'kategori_id'     => 'nullable|exists:kategoris,id',
            'stok'             => 'required|numeric|min:0',
            'stok_minimal'     => 'required|numeric|min:0',
        ],[
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.unique' => 'Nama produk sudah ada.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'harga_jual.numeric' => 'Harga jual harus berupa angka.',
            'harga_jual.min' => 'Harga jual tidak boleh negatif.',
            'harga_beli_pokok.required' => 'Harga beli pokok wajib diisi.',
            'harga_beli_pokok.numeric' => 'Harga beli pokok harus berupa angka.',
            'harga_beli_pokok.min' => 'Harga beli pokok tidak boleh negatif.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.numeric' => 'Stok harus berupa angka.',
            'stok.min' => 'Stok tidak boleh negatif.',
            'stok_minimal.required' => 'Stok minimal wajib diisi.',
            'stok_minimal.numeric' => 'Stok minimal harus berupa angka.',
            'stok_minimal.min' => 'Stok minimal tidak boleh negatif.',
        ]);


        $newRequest = [
                'id' => $id,
                'nama_produk' => $request->nama_produk,
                'harga_jual' => $request->harga_jual,
                'harga_beli_pokok' => $request->harga_beli_pokok,
                'kategori_id' => $request->kategori_id,
                'stok' => $request->stok,
                'stok_minimal' => $request->stok_minimal,
                'is_active' => $request->is_active ? true : false,
            ];

            if (!$id) {
                $newRequest['sku'] = Product::nomorSku();
            }

        Product::UpdateOrCreate(
            ['id' => $id],
            $newRequest
        );
        toast()->success('Data berhasil disimpan');
        return redirect()->route('master-data.produk.index');
    }

    public function destroy(String $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        toast()->success('Data berhasil dihapus');
        return redirect()->route('master-data.produk.index');
    }
}
