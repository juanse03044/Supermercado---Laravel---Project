<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Products;
use App\Models\Category;

class ProductController extends Controller
{
    // LISTAR
   public function index()
{
    $products = Products::with('category')->get();
    $categories = Category::all();

    return view('products.index', compact('products', 'categories'));
}


    // FORMULARIO CREAR
  public function create()
{
    $categories = Category::all();
    return view('products.crearProducts', compact('categories'));
}


    // GUARDAR PRODUCTO
    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_price' => 'required|numeric',
            'product_image' => 'required|image|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);

        $imagePath = $request->file('product_image')->store('product_images', 'public');

        Products::create([
            'product_name' => $request->product_name,
            'product_price' => $request->product_price,
            'product_image' => $imagePath,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('products.index')->with('success', 'Producto creado!');
    }

    // MOSTRAR UN PRODUCTO
    public function show($id)
    {
        $product = Products::findOrFail($id);
        return view('products.show', compact('product'));
    }

    // FORMULARIO EDITAR
    public function edit($id)
    {
        $product = Products::findOrFail($id);
        $categories = Category::all();

        return view('products.edit', compact('product', 'categories'));
    }

    // ACTUALIZAR PRODUCTO
    public function update(Request $request, $id)
    {
        $product = Products::findOrFail($id);

        $request->validate([
            'product_name' => 'required',
            'product_price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'product_image' => 'nullable|image'
        ]);

        $product->product_name = $request->product_name;
        $product->product_price = $request->product_price;
        $product->category_id = $request->category_id;

        if($request->hasFile('product_image')){
            $path = $request->file('product_image')->store('products', 'public');
            $product->product_image = $path;
        }

        $product->save();

        return redirect()->route('products.index')->with('success', 'Producto actualizado correctamente');
    }

    // ELIMINAR PRODUCTO
    public function destroy($id)
    {
        $product = Products::findOrFail($id);

        Storage::disk('public')->delete($product->product_image);

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Producto eliminado');
    }

    // FILTRAR POR CATEGORÍA
public function byCategory($id)
{
    $category = Category::findOrFail($id);
    $products = Products::where('category_id', $id)->get();
    $categories = Category::all();

    return view('categories.show', compact('products', 'category', 'categories'));
}

}
