<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\menu;


class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tambahmenu');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'nama_menu'    => 'required|string|max:100|unique:menu,nama_menu',
        'harga'        => 'required|integer',
        'jenis_menu'   => 'required|in:makanan,minuman,snack',
        'image'        => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

          if ($request->hasFile('image')) {
            $path = $request->file('image')->store('menu', 'public');
          } else {
            $path = null;
          }
        
        menu::create([
        'nama_menu' => $request->nama_menu,
        'harga'     => $request->harga,
        'jenis_menu'=> $request->jenis_menu,
        'image'     => $path,
        ]);

        return redirect()->route('menu.create')->with (key: 'succes', value:'Produk Berhasil di Tambahkan!!');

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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
