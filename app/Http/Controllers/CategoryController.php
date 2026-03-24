<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $user_id = Auth::id();

        $categories = Category::where('user_id', $user_id)->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $user_id = Auth::id();

        Category::create([
            'user_id' => $user_id,
            'name' => $request->name,
            'icon' => $request->icon 
        ]);

        return redirect('/categories')->with('success', 'Berhasil menambahkan kategori');
    }

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();

        return redirect('/categories')->with('success', 'Berhasil menghapus kategori');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $category->update([
            'name' => $request->name,
            'icon' => $request->icon
        ]);

        return redirect('/categories')->with('success', 'Berhasil memperbarui kategori');
    }
}
