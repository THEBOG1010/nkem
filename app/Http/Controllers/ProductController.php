<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // GET all products
    public function index()
    {
        $products = Product::with('brand')->get();
        return response()->json($products);
    }

    // POST create product
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'brand_id' => 'required|exists:brands,id',
        ]);

        $product = Product::create($data);
        return response()->json($product, 201);
    }

    // GET single product
    public function show($id)
    {
        $product = Product::with('brand')->findOrFail($id);
        return response()->json($product);
    }

    // PUT update product
    public function updateproduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|string',
            'description' => 'nullable|string',
            'price' => 'sometimes|numeric',
            'brand_id' => 'sometimes|exists:brands,id',
        ]);

        $product->update($data);
        return response()->json($product);
    }

    // DELETE product
    public function destroyproduct($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return response()->json(['message' => 'Product deleted successfully']);
    }
}


