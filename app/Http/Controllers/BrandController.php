<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::with('products')->get();
        return response()->json($brands);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:brands,name',
        ]);

        $brand = Brand::create($data);
        return response()->json($brand, 201);
    }

    public function show($id)
    {
        $brand = Brand::with('products')->findOrFail($id);
        return response()->json($brand);
    }

    public function updatebrand(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|unique:brands,name,' . $brand->id,
        ]);

        $brand->update($data);
        return response()->json($brand);
    }

    public function destroybrand($id)
    {
        $brand = Brand::findOrFail($id);
        $brand->delete();
        return response()->json(['message' => 'Brand deleted successfully']);
    }
}
