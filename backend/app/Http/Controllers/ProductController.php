<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return Product::with('category','brand')->get();
    }

    public function store(Request $request)
    {
        $product = Product::create($request->all());

        return response()->json($product,201);
    }

    public function show(Product $product)
    {
        return $product;
    }

    public function update(Request $request, Product $product)
    {
        $product->update($request->all());

        return $product;
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'message'=>'Producto eliminado'
        ]);
    }

    public function statistics()
    {
        return response()->json([
            'products' => \App\Models\Product::count(),
            'customers' => \App\Models\Customer::count(),
            'sales' => \App\Models\Sale::count(),
            'revenue' => \App\Models\Sale::sum('total'),
            'low_stock' => \App\Models\Product::whereColumn(
                'stock',
                '<=',
                'minimum_stock'
            )->count(),
        ]);
    }

    public function salesChart()
    {
        $products = \App\Models\Product::with('saleDetails')->get();

        $data = $products->map(function ($product) {

            return [
                'name' => $product->name,
                'quantity' => $product->saleDetails->sum('quantity')
            ];

        });

        return response()->json($data);
    }

    public function publicCatalog(Request $request)
    {
        $query = Product::with('category', 'brand');

        if ($request->category_id) {
            $query->where(
                'category_id',
                $request->category_id
            );
        }

        if ($request->brand_id) {
            $query->where(
                'brand_id',
                $request->brand_id
            );
        }

        if ($request->search) {
            $query->where(
                'name',
                'like',
                '%' . $request->search . '%'
            );
        }

        return $query->get();
    }


}