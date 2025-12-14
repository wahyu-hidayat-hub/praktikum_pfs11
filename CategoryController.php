<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    // UBAH BAGIAN INI (STORE)
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|max:255']);
        
        Category::create(['name' => $request->name]);

        // Ganti return JSON menjadi Redirect ke halaman index
        return redirect()->route('categories.index'); 
    }

    // ... function show, edit biarkan ...

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    // UBAH BAGIAN INI (UPDATE)
    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required|max:255']);
        
        $category = Category::findOrFail($id);
        $category->update(['name' => $request->name]);

        // Ganti return JSON menjadi Redirect
        return redirect()->route('categories.index');
    }

    // UBAH BAGIAN INI (DESTROY)
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        // Ganti return JSON menjadi Redirect
        return redirect()->route('categories.index');
    }
}