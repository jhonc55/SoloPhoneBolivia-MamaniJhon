<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        return Sale::with([
            'customer',
            'user',
            'details.product'
        ])->latest()->get();
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            $sale = Sale::create([
                'customer_id' => $request->customer_id,
                'user_id' => $request->user_id,
                'invoice_number' => 'FAC-' . time(),
                'sale_date' => now(),
                'total' => $request->total,
                'status' => true,
            ]);

            foreach ($request->details as $item) {

                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    throw new \Exception(
                        "Stock insuficiente para {$product->name}"
                    );
                }

                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $product->decrement(
                    'stock',
                    $item['quantity']
                );
            }

            DB::commit();

            return response()->json([
                'message' => 'Venta registrada correctamente',
                'sale' => $sale->load(
                    'customer',
                    'details.product'
                )
            ], 201);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }
        public function salesByMonth()
    {
        $sales = \App\Models\Sale::selectRaw("
            EXTRACT(MONTH FROM sale_date) as month,
            SUM(total) as total
        ")
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        return response()->json($sales);
    }
}