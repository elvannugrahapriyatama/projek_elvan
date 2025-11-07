<?php

namespace App\Http\Controllers;

use App\Models\Kasir;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kasir = Kasir::all();
        return view('kasir.index',compact('kasir'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('kasir.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
     // dd($request->all());
    // Validasi input
    $validated = $request->validate([
        'nama_kasir' => 'required|string|max:255',
        'username'   => 'required|string|max:255|unique:kasirs,username',
        'password'   => 'required|string|min:6',
    ]);

    // Enkripsi password
    $validated['password'] = bcrypt($validated['password']);

    // Simpan ke database
    Kasir::create($validated);

    // Redirect kembali ke halaman index dengan pesan sukses
    return redirect()->route('kasir.index')
        ->with('success', 'Nama Kasir berhasil ditambahkan.');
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
        $kasir =Kasir::find($id);
        return view('kasir.edit',compact('kasir'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $request->validate(
            [
            'nama kasir'     => 'required|max:45',
            'kasir' => 'required',
            ]
    );

        $kasir = Kasir::find($id);
        $kasir->update([
            // Update kasir
                'nama kasir' => $request -> nama_kasir,
                'user name'  => $request -> user_name,
                'password' => bcrypt($request->password),
        ]);

        return redirect()->route('nama_kasir.index')->with('success', 'Nama Kasir berhasil di edit.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //cari data kasir yang akan di hapus
        $kasir = Kasir::find($id);
        $kasir->delete();
        return redirect()->route('kasir.index')->with('success','Kasir Berhasil di hapus');
    }
}
