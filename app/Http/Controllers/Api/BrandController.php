<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Brand::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Brand $brand, Request $request)
    {
        $brand = Brand::create($request->all());
        return response()->json($brand, 201);
    }

/**
 * Display the specified resource.
 */
public function show(string $id)
{
    $brand = Brand::findOrFail($id);
    return response()->json($brand);
}

    /**
     * Update the specified resource in storage.
     */
    public function updateBrand(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);
        $brand->update($request->all());
        return response()->json($brand);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function deleteBrand(string $id)
    {
        $brand = Brand::findOrFail($id);
        $brand->delete();
        return response()->json(['message' => 'Brand deleted successfully']);
    }
}
