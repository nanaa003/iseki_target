<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('Id_Category', 'desc')->get();
        return view('admins.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate(['Name_Category' => 'required|max:55']);

        Category::create(['Name_Category' => $request->Name_Category]);

        return redirect()->route('admins.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['Name_Category' => 'required|max:55']);

        Category::findOrFail($id)->update(['Name_Category' => $request->Name_Category]);

        return redirect()->route('admins.categories.index')->with('success', 'Kategori berhasil diubah.');
    }

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();

        return redirect()->route('admins.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
