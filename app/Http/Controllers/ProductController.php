<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Products;

class ProductController extends Controller
{
    // LISTAR
    public function index()
    {
        $products = Products::all();
        return view('products.index', compact('products'));
    }

    // FORMULARIO CREAR
    public function create()
    {
        return view('products.crearProducts');
    }

    // GUARDAR PRODUCTO
    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_price' => 'required|numeric',
            'product_image' => 'required|image|max:2048',
            'category' => 'required|string|max:255',
        ]);

        $imagePath = $request->file('product_image')->store('product_images', 'public');

        Products::create([
            'product_name' => $request->product_name,
            'product_price' => $request->product_price,
            'product_image' => $imagePath,
            'category' => $request->category,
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
        return view('products.edit', compact('product'));
    }

    // ACTUALIZAR PRODUCTO
    public function update(Request $request, $id)
{
    $product = Products::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'price' => 'required|numeric',
        'description' => 'required',
        'image' => 'nullable|image'
    ]);

    $product->name = $request->name;
    $product->price = $request->price;
    $product->description = $request->description;

    if($request->hasFile('image')){
        $path = $request->file('image')->store('products', 'public');
        $product->image = $path;
    }

    $product->save();

    return redirect()->route('products.index')->with('success', 'Producto actualizado correctamente');
}

    // ELIMINAR PRODUCTO
    public function destroy($id)
    {
        $product = Products::findOrFail($id);

        // Borrar imagen física
        Storage::disk('public')->delete($product->product_image);

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Producto eliminado');
    }

    // FILTRO BEBIDAS
    public function bebidas()
    {
        $products = Products::where('category', 'bebidas')->get();
        return view('products.bebidas', compact('products'));
    }

    // FILTRO COMIDAS
    public function comidas()
    {
        $products = Products::where('category', 'comidas')->get();
        return view('products.comidas', compact('products'));
    }
}
