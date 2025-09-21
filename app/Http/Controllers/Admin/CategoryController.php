<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('pages.admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        try {
            // semua request disimpan ke variabel data
            $data = $request->all();

            //Validasi Request
            $request->validate([
                'name' => 'required|string|max:100'
            ]);

            //Simpan Ke Database
            Category::create($data);

            //Redirect Back Ketika Berhasil
            return back()->with('success', 'Kategori Berhasil Ditambahkan');
        } catch (\Throwable $th) {
            return back()->with('error', $th->getMessage());
        }
    }

    public function edit($id)
    {
        //cari data berdasarkan id
        $category = Category::find($id);
        return view('pages.admin.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        try {
            // semua request disimpan ke variabel data
            $data = $request->all();

            //Validasi Request
            $request->validate([
                'name' => 'required|string|max:100'
            ]);

            //cari data berdasarkan id
            $category = Category::find($id);

            // update data
            $category->update($data);

            return to_route('admin.category.index')->with('success', 'Kategori Berhasil Dirubah');

            //Redirect Back Ketika Berhasil
            return back()->with('success', 'Kategori Berhasil Ditambahkan');
        } catch (\Throwable $th) {
            return back()->with('error', $th->getMessage());
        }
    }

    public function destroy($id)
    {
        $category = Category::find($id);

        if ($category) {
            $category->delete();
            return back()->with('success', 'Kategori Berhasil Dihapus');
        }

        // Tambahkan penanganan jika kategori tidak ditemukan
        return back()->with('error', 'Kategori tidak ditemukan.');
    }
}
