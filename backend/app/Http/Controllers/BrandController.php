<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        return response()->json(
            Brand::orderBy('id')->get(),
            200
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100|unique:brands,name',
            'country' => 'nullable|max:100'
        ]);

        $brand = Brand::create([
            'name' => $request->name,
            'country' => $request->country,
            'status' => true
        ]);

        return response()->json([
            'message' => 'Marca registrada correctamente',
            'brand' => $brand
        ],201);
    }

    public function show(Brand $brand)
    {
        return response()->json($brand);
    }

    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name' => 'required|max:100|unique:brands,name,' . $brand->id,
            'country' => 'nullable|max:100'
        ]);

        $brand->update([
            'name'=>$request->name,
            'country'=>$request->country
        ]);

        return response()->json([
            'message'=>'Marca actualizada',
            'brand'=>$brand
        ]);
    }

    public function destroy(Brand $brand)
    {
        $brand->delete();

        return response()->json([
            'message'=>'Marca eliminada'
        ]);
    }
}