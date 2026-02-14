<?php

namespace App\Http\Controllers;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // LIHAT DATA BUKU
    public function index()
    {
        $buku = Buku::all();
        return view('data_buku', compact('buku'));
    }

    // FORM TAMBAH DATA BUKU
    public function create()
    {
       return view('tambah_data_buku');
    }

    // PROSES SIMPAN BUKU
    public function store(Request $request)
    {
         // Simpan data langsung tanpa validasi
            Buku::create([
                'judul_buku'  => $request->judul_buku,
                'penulis'     => $request->penulis,
                'penerbit'    => $request->penerbit,
                'tahun'       => $request->tahun,
                'stok_buku'   => $request->stok_buku,
            ]);
        return redirect('data_buku')->with('success', 'Buku berhasil ditambahkan!'); 
    }

    // TAMPIL FORM EDIT
    public function edit($id_buku)
    {
        //
    }

    // PROSES UPDATE
    public function update(Request $request, $id)
    {
        //
    }

    // HAPUS DATA BUKU
    public function destroy($id_buku)
    {
        $buku = Buku::findOrFail($id_buku);
        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus');
    }

}
