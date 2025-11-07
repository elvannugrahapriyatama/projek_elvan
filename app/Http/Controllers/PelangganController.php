<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pelanggan = Pelanggan::all();
        return view('pelanggan.index',compact('pelanggan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         {
         $request->validate([
            'nama pelanggan'     => 'required|exists:kasirs,id',
            'alamat' => 'required|string|max:255',
            'no_tlp'        => 'required|integer|min:1',
            'email' => 'required|string|max:255',
        ]);

        $pelanggan = pelanggan::find($request->id_barang);

        // Check if there is enough pelanggan before adding the new record
        if ($pelanggan->username < $request->nama) {
            return redirect()->back()->with('error', 'nama pelanggan tidak ada.');
        }

        nama_pelanggan::create($request->all());

        // Update pelanggan
        $pelanggan->username -= $request->nama;
        $pelanggan->save();

        //jika sudah menambahkan data baru, maka halaman akan dikembalikan ke nama_pelanggan.index
        return redirect()->route('nama_pelanggan.index')->with('success', 'Nama pelanggan berhasil ditambahkan.');
    }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pelanggan =Pelanggan::find($id);
        return view('pelanggan.edit',compact('pelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $request->validate(
            [
            'nama pelanggan'     => 'required|max:45',
            'alamat' => 'required',
            ]
    );

        $pelanggan = Kasir::find($id);
        $pelanggan->update([
            // Update pelanggan
                'nama pelanggan' => $request -> nama_pelanggan,
                'no tlp'  => $request -> no_tlp,
                'email' => ($request->email),
        ]);

        return redirect()->route('nama_pelanggan.index')->with('success', 'Nama Pelanggan berhasil di edit.');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         //cari data pelanggan yang akan di hapus
        $pelanggan = Pelanggan::find($id);
        $pelanggan->delete();
        return redirect()->route('pelanggan.index')->with('success','Pelanggan Berhasil di hapus');
    }
}
