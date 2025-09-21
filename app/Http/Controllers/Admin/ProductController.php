<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        $categories = Category::all();
        return view('pages.admin.products.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // semua request disimpan ke variabel data
            $data = $request->all();

            //Validasi Request
            $request->validate([
                'name' => 'required|string|max:100',
                'category_id' => 'required|exists:categories,id',
                'price' => 'required|numeric',
                'stock' => 'required|integer',
                'description' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            ]);

            // cek jika ada file gambar
            if ($request->hasfile('image')) {
                $image = $request->file('image');
                $imagename = Str::random(20) . '.' . $image->getClientOriginalExtension();
                $image->storeAs('products', $imagename, 'public');
                $data['image'] = $imagename;
            }

            $data['slug'] = Str::slug($request->name);

            //Simpan Ke Database
            Product::create($data);

            //Redirect Back Ketika Berhasil
            return back()->with('success', 'Produk Berhasil Ditambahkan');
        } catch (\Throwable $th) {
            return back()->with('error', $th->getMessage());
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
        $product = Product::find($id);
        $categories = Category::all();
        return view('pages.admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            // semua request disimpan ke variabel data
            $data = $request->all();

            //Validasi Request
            $request->validate([
                'name' => 'required|string|max:100',
                'category_id' => 'required|exists:categories,id',
                'price' => 'required|numeric',
                'stock' => 'required|integer',
                'description' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            ]);

            // cek jika ada file gambar
            if ($request->hasfile('image')) {
                $image = $request->file('image');
                $imagename = Str::random(20) . '.' . $image->getClientOriginalExtension();
                $image->storeAs('products', $imagename, 'public');
                $data['image'] = $imagename;
            }

            $data['slug'] = Str::slug($request->name);

            $product = Product::find($id);

            //Simpan Ke Database
            $product->update($data);

            //Redirect Back Ketika Berhasil
            return to_route('admin.product.index')->with('success', 'Produk Berhasil Dirubah');
        } catch (\Throwable $th) {
            return back()->with('error', $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::find($id);

        if ($product) {
            $product->delete();
            return back()->with('success', 'Produk Berhasil Dihapus');
        }

        // Tambahkan penanganan jika kategori tidak ditemukan
        return back()->with('error', 'Kategori tidak ditemukan.');
    }
}
