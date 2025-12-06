<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $imagePath = $request->file('image')->store('categories', 'public');

        Category::create([
            'name' => $request->name,
            'image' => $imagePath,
        ]);

        return redirect()->route('products.index')->with('success', 'Categoría creada correctamente');
    }
    public function create()
{
    return view('categories.create'); // tu vista donde está el formulario
}
    
public function index()
{
    $categories = Category::all();
    return view('categories.index', compact('categories'));
}

public function destroy($id)
{
    $category = Category::findOrFail($id);

    // Opcional: eliminar la imagen física
    if ($category->image) {
        Storage::disk('public')->delete($category->image);
    }

    // Opcional: eliminar productos asociados (si quieres)
    // Products::where('category_id', $id)->delete();

    $category->delete();

    return redirect()->back()->with('success', 'Categoría eliminada correctamente');
}




    }
    

