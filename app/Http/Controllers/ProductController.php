<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $products = Product::all();
        return view('dashboard', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
          return view('product.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validatedData = $request->validate([
        'nama_produk' => 'required',
        'kategori'    => 'required',
        'stok'        => 'required|integer',
        'gambar'      => 'required|file|mimes:jpeg,png,jpg,gif,svg',
    ]);

    // Simpan gambar dulu
    if ($request->file('gambar')) {
    $validatedData['gambar'] = $request->file('gambar')->store('post-images', 'public');
}
    

    // Baru simpan ke DB
    Product::create($validatedData);

    // Redirect pakai nama route, bukan string
    return redirect('dashboard');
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
